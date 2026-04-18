# skill.md — Air Permeability Test System (Journey 1)

---

## 1. OVERVIEW

A Laravel web app that digitizes the ISO 9237 Air Permeability Test workflow.
It handles parameter input, calculates AP values, classifies fabric, evaluates
Pass/Fail against optional spec targets, tracks test history per session, and
exports results as TXT or CSV.

**Actors:** QC Technician, Lab Manager, Researcher

---

## 2. INPUTS

### Parameter Form

| Field         | Type    | Default  | Validation                                   |
|---------------|---------|----------|----------------------------------------------|
| sample_name   | string  | —        | required, max:150                            |
| test_area     | decimal | 20.00    | required, numeric, gt:0                      |
| pressure      | decimal | 100.00   | required, numeric, gt:0                      |
| airflow_rate  | decimal | —        | required, numeric, gt:0                      |
| airflow_unit  | enum    | mm_per_s | required, in:mm_per_s,l_per_min,ml_per_s     |

### Specification Target (optional, Lab Manager only)

| Field    | Validation                       |
|----------|----------------------------------|
| spec_min | nullable, numeric, gt:0          |
| spec_max | nullable, numeric, gt:spec_min   |

---

## 3. OUTPUTS

| Output               | Description                                              |
|----------------------|----------------------------------------------------------|
| ap_value_mms         | AP in mm/s, 2 decimal places                             |
| formula_substitution | e.g. "AP = (120 × 167) / 20 = 1002.00 mm/s"             |
| classification       | Very Dense / Dense / Medium / Open / Very Open           |
| pass_fail_status     | PASS / FAIL / NO_TARGET_SPECIFICATION                    |
| history records      | Per-session list of all test results                     |
| export file          | .txt or .csv of session history                          |

---

## 4. BUSINESS RULES

- All 5 parameter fields required before Calculate runs; inputs must be > 0.
- Unit conversion: L/min → mL/s before applying formula.
- Formula: `AP = (Q × 167) / A` (ISO 9237), result rounded to 2 decimal places.
- Classification assigned automatically from predefined AP ranges (not editable).
- Spec target is optional. If absent, status shows NO_TARGET_SPECIFICATION.
- History auto-saves after each calculation, scoped to session_id.
- Export disabled if session has 0 history records.
- Pass/Fail result is locked after evaluation (no manual override).

### Classification Ranges

| Label      | AP Range (mm/s) |
|------------|-----------------|
| Very Dense | 0.00 – 20.00    |
| Dense      | 20.01 – 80.00   |
| Medium     | 80.01 – 200.00  |
| Open       | 200.01 – 500.00 |
| Very Open  | > 500.00        |

---

## 5. ARCHITECTURE

### Directory Structure

```
app/
├── Http/
│   ├── Controllers/AirPermeability/
│   │   ├── TestParameterController.php
│   │   ├── SpecificationController.php
│   │   ├── TestHistoryController.php
│   │   └── ExportReportController.php
│   ├── Requests/AirPermeability/
│   │   ├── StoreTestParameterRequest.php
│   │   ├── StoreSpecificationRequest.php
│   │   └── ExportReportRequest.php
│   └── Resources/AirPermeability/
│       ├── TestResultResource.php
│       └── TestHistoryResource.php
├── Models/
│   ├── TestSession.php
│   ├── TestParameter.php
│   ├── TestResult.php
│   ├── FabricClassification.php
│   ├── SpecificationTarget.php
│   ├── PassFailEvaluation.php
│   ├── TestHistory.php
│   └── ExportReport.php
├── Services/AirPermeability/
│   ├── AirPermeabilityService.php
│   ├── UnitConversionService.php
│   ├── FabricClassificationService.php
│   ├── SpecificationEvaluatorService.php
│   └── ReportExporterService.php
└── Enums/
    ├── AirflowUnit.php
    ├── FabricClassificationLabel.php
    └── PassFailStatus.php

database/migrations/
├── create_test_sessions_table.php
├── create_test_parameters_table.php
├── create_fabric_classifications_table.php
├── create_test_results_table.php
├── create_specification_targets_table.php
├── create_pass_fail_evaluations_table.php
├── create_test_histories_table.php
└── create_export_reports_table.php
```

### API Routes

```
POST   /api/air-permeability/sessions
POST   /api/air-permeability/sessions/{session}/parameters
POST   /api/air-permeability/sessions/{session}/calculate
POST   /api/air-permeability/sessions/{session}/specifications
GET    /api/air-permeability/sessions/{session}/history
DELETE /api/air-permeability/sessions/{session}/history
POST   /api/air-permeability/sessions/{session}/export
```

### Core Services

**AirPermeabilityService** — runs `AP = (Q × 167) / A`, delegates to
UnitConversionService and FabricClassificationService, persists TestResult
and auto-creates a TestHistory entry.

**UnitConversionService** — converts L/min → mL/s; mm/s and mL/s pass through.

**FabricClassificationService** — queries `fabric_classifications` table for
the matching AP range, falls back to `very_open` for values above all ranges.

**SpecificationEvaluatorService** — returns PASS, FAIL, or
NO_TARGET_SPECIFICATION based on whether a SpecificationTarget is set.

**ReportExporterService** — throws if history is empty, otherwise builds CSV
or TXT content from session history records.

---

## 6. KEY MIGRATIONS

```php
// test_sessions
$table->uuid('session_id')->primary();
$table->foreignUuid('user_id')->constrained();
$table->boolean('is_active')->default(true);
$table->timestamps();

// test_parameters
$table->uuid('param_id')->primary();
$table->foreignUuid('session_id')->constrained('test_sessions', 'session_id');
$table->string('sample_name', 150);
$table->decimal('test_area_cm2', 10, 4);
$table->decimal('pressure_pa', 10, 4);
$table->decimal('airflow_rate', 10, 4);
$table->enum('airflow_unit', ['mm_per_s', 'l_per_min', 'ml_per_s']);
$table->decimal('airflow_converted_mls', 10, 4);
$table->timestamps();

// fabric_classifications (seeded)
$table->id('classification_id');
$table->enum('label', ['very_dense','dense','medium','open','very_open'])->unique();
$table->decimal('ap_range_min', 10, 2);
$table->decimal('ap_range_max', 10, 2);

// test_results
$table->uuid('result_id')->primary();
$table->foreignUuid('param_id')->constrained('test_parameters', 'param_id');
$table->foreignUuid('session_id')->constrained('test_sessions', 'session_id');
$table->decimal('ap_value_mms', 10, 2);
$table->text('formula_substitution');
$table->foreignId('classification_id')->constrained('fabric_classifications', 'classification_id');
$table->timestamp('calculated_at')->useCurrent();

// pass_fail_evaluations
$table->uuid('evaluation_id')->primary();
$table->foreignUuid('result_id')->constrained('test_results', 'result_id');
$table->foreignUuid('spec_id')->nullable()->constrained('specification_targets', 'spec_id');
$table->enum('status', ['PASS','FAIL','NO_TARGET_SPECIFICATION']);
$table->boolean('is_locked')->default(true);

// test_histories
$table->uuid('history_id')->primary();
$table->foreignUuid('session_id')->constrained('test_sessions', 'session_id');
$table->foreignUuid('result_id')->constrained('test_results', 'result_id');
$table->integer('sequence_no');
$table->boolean('is_deleted')->default(false);
$table->timestamp('recorded_at')->useCurrent();
$table->index(['session_id', 'sequence_no']);
```

### Seeder

```php
// FabricClassificationSeeder.php
DB::table('fabric_classifications')->insert([
    ['label' => 'very_dense', 'ap_range_min' => 0.00,   'ap_range_max' => 20.00  ],
    ['label' => 'dense',      'ap_range_min' => 20.01,  'ap_range_max' => 80.00  ],
    ['label' => 'medium',     'ap_range_min' => 80.01,  'ap_range_max' => 200.00 ],
    ['label' => 'open',       'ap_range_min' => 200.01, 'ap_range_max' => 500.00 ],
    ['label' => 'very_open',  'ap_range_min' => 500.01, 'ap_range_max' => 999999 ],
]);
```

---

## 7. DOCKER (Database Only)

For local development, only the database runs in Docker. The Laravel app runs
normally via `php artisan serve`.

### docker-compose.yml

```yaml
version: "3.9"

services:
  db:
    image: mysql:8.0
    container_name: ap_test_db
    restart: unless-stopped
    ports:
      - "3306:3306"
    environment:
      MYSQL_DATABASE: ap_test_db
      MYSQL_USER: ap_user
      MYSQL_PASSWORD: secret
      MYSQL_ROOT_PASSWORD: root_secret
    volumes:
      - ap_test_db_data:/var/lib/mysql

volumes:
  ap_test_db_data:
    driver: local
```

### .env (DB section)

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ap_test_db
DB_USERNAME=ap_user
DB_PASSWORD=secret
```

### Dev Setup

```bash
# Start the database
docker compose up -d

# Install dependencies and run the app normally
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=FabricClassificationSeeder
php artisan serve
```
