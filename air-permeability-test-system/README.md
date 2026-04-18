# Air Permeability Test System

Internal Laravel web application for digitizing ISO 9237 air permeability testing.

The app supports:
- Parameter input per test session
- AP calculation using ISO 9237 formula
- Fabric classification from database ranges
- Pass/Fail evaluation against optional specification targets
- Session-scoped history tracking
- TXT/CSV export of session history

## Tech Stack

- PHP 8.2+
- Laravel 13
- MySQL 8 (Docker, database only)

## Core Business Rules

- Formula: `AP = (Q x 167) / A`
- Unit conversion: `L/min -> mL/s` before formula
- AP result rounded to 2 decimal places
- Fabric classification is resolved from `fabric_classifications` table (not hardcoded)
- Pass/Fail is locked after evaluation (`is_locked = true`)
- History is scoped by `session_id` only
- Export returns `422` when session history is empty

## Architecture

Business logic is implemented using a service layer.

- Controllers: `app/Http/Controllers/AirPermeability`
- Form Requests: `app/Http/Requests/AirPermeability`
- API Resources: `app/Http/Resources/AirPermeability`
- Services: `app/Services/AirPermeability`
- Enums: `app/Enums`

The AP formula is implemented only in:
- `app/Services/AirPermeability/AirPermeabilityService.php`

## API Routes

All endpoints are under `/api/air-permeability` and session-scoped where applicable.

```text
POST   /api/air-permeability/sessions
POST   /api/air-permeability/sessions/{session}/parameters
POST   /api/air-permeability/sessions/{session}/calculate
POST   /api/air-permeability/sessions/{session}/specifications
GET    /api/air-permeability/sessions/{session}/history
DELETE /api/air-permeability/sessions/{session}/history
POST   /api/air-permeability/sessions/{session}/export
```

## Database Setup (Docker: DB only)

Start MySQL container:

```bash
docker compose up -d
```

The default DB config is set in `.env` and `.env.example`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ap_test_db
DB_USERNAME=ap_user
DB_PASSWORD=secret
```

## Local Development Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Application default URL:
- `http://127.0.0.1:8000`

## Seed Data

`FabricClassificationSeeder` seeds classification ranges:
- `very_dense`
- `dense`
- `medium`
- `open`
- `very_open`

## Example API Flow

1. Create a session
2. Save test parameters
3. Calculate AP result
4. Optionally set specification limits
5. View or clear session history
6. Export history as `txt` or `csv`

## Testing

Run tests:

```bash
php artisan test
```

## Notes

- This is an internal app, not a public API product.
- Database IDs are UUIDs.
- No manual pass/fail override is allowed by design.
