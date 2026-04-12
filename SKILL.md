Laravel Feature Development   Tech Pack Management System
Anchor User Story
As a vendor, I want to view the tech pack, so that I understand product requirements before creating a sample.
Field: Value
Priority: High
Estimate: 3 SP


1. System Architecture & Flow
1.1 Sequence Flow: Viewing Tech Packs
This flow ensures that vendors only proceed with sample creation if the data is finalized, while still providing visibility for draft stages.
Main Flow:
Vendor requests the Tech Pack page via tech_pack_id.
System invokes TechPackService to fetch the record.
System validates if status is AVAILABLE or FINALIZED.
System fetches related Design, Measurements, and BOM (Bill of Materials).
Vendor views the complete technical details.
Failure/Edge Flows:
F1 (Not Found): System returns a 404 NOT FOUND error.
F2 (Incomplete): If status is DRAFT or INCOMPLETE, the system renders a 200 response with a Warning Banner: "Tech Pack is not finalized." Content remains visible but read-only.
F3 (Missing Records): If specific sections (e.g., BOM) are missing, the system renders an empty state for that section rather than throwing an error.
1.2 Class Diagram & Relationships
The system utilizes UUIDs for all identifiers to ensure data integrity across fashion supply chain integrations.
TechPack: The central aggregate root.
1:1 with Design (visual specs).
1:N with Measurement (size grading: chest, waist, hip).
1:N with BOM (material line items).
Vendor: The external actor who interacts with the Tech Pack.
Sample: Created by a Vendor (1:N) based on a specific Tech Pack (N:1).

2· Database Design & Infrastructure
2.1 Reproducible Environment (Docker)
To ensure every developer works in an identical environment with native UUID and Decimal precision support, this project uses Docker.

docker-compose.yml

YAML
services:
  db:
    image: postgres:15-alpine
    container_name: techpack_db
    restart: always
    environment:
      POSTGRES_DB: techpack_system
      POSTGRES_USER: sail
      POSTGRES_PASSWORD: password
    ports:
      - "5432:5432"
    volumes:
      - db_data:/var/lib/postgresql/data

volumes:
  db_data:
2.2 SQL Table Structures (PostgreSQL)
SQL
TABLE tech_packs (
id           UUID          PK,
title        VARCHAR(255)  NOT NULL,
status       VARCHAR(20)   NOT NULL DEFAULT 'DRAFT',
created_at   TIMESTAMP     NOT NULL DEFAULT NOW()
)

TABLE designs (
id            UUID          PK,
tech_pack_id  UUID          FK(tech_packs.id) NOT NULL UNIQUE,
description   TEXT,
file_url      VARCHAR(500),
created_at    TIMESTAMP     NOT NULL DEFAULT NOW()
)

TABLE measurements (
id            UUID          PK,
tech_pack_id  UUID          FK(tech_packs.id) NOT NULL,
size_label    VARCHAR(10)   NOT NULL,
chest         DECIMAL(6,2),
waist         DECIMAL(6,2),
hip           DECIMAL(6,2),
unit          VARCHAR(10)   DEFAULT 'cm',
created_at    TIMESTAMP     NOT NULL DEFAULT NOW()
)

TABLE bom_items (
id             UUID           PK,
tech_pack_id   UUID           FK(tech_packs.id) NOT NULL,
item_code      VARCHAR(100)   NOT NULL,
material_name  VARCHAR(255)   NOT NULL,
quantity       DECIMAL(10,3)  NOT NULL,
unit           VARCHAR(20)    NOT NULL,
created_at     TIMESTAMP      NOT NULL DEFAULT NOW()
)

TABLE samples (
id            UUID          PK,
vendor_id     UUID          FK(vendors.id) NOT NULL,
tech_pack_id  UUID          FK(tech_packs.id) NOT NULL,
status        VARCHAR(20)   NOT NULL DEFAULT 'PENDING',
created_at    TIMESTAMP     NOT NULL DEFAULT NOW()
)
3. Logic & Implementation Layer
3.1 Model Definition (using HasUuids)
PHP
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TechPack extends Model
{
    use HasUuids; // Enables UUID auto-generation

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function design(): HasOne { return $this->hasOne(Design::class); }
    public function measurements(): HasMany { return $this->hasMany(Measurement::class); }
    public function bomItems(): HasMany { return $this->hasMany(BOM::class); }
}

3.2 Service Layer Logic (Handling F2 Failure Flow)
PHP
namespace App\Services;

use App\Models\TechPack;

class TechPackService
{
    public function getDetailsForVendor(string $uuid): array
    {
        $techPack = TechPack::with(['design', 'measurements', 'bomItems'])
            ->findOrFail($uuid); // Triggers F1 (404) if missing

        $isFinalized = in_array($techPack->status, ['AVAILABLE', 'FINALIZED']);

        return [
            'techPack'    => $techPack,
            'isFinalized' => $isFinalized,
            'warning'     => !$isFinalized ? "Tech Pack is not finalized." : null,
        ];
    }
}


4. Testing Strategy
Tests are mapped 1:1 to the Acceptance Criteria (AC) and Sequence Flows defined in the town hall documentation.
4.1 Feature Test: Vendor View Scenarios
PHP
namespace Tests\Feature\Vendor;

use App\Models\TechPack;
use Tests\TestCase;

class ViewTechPackTest extends TestCase
{
    /** @test */
    public function ac1_vendor_sees_full_details_when_finalized()
    {
        $techPack = TechPack::factory()->create(['status' => 'FINALIZED']);
        
        $response = $this->actingAs($this->vendor)
                         ->get("/vendor/tech-packs/{$techPack->id}");

        $response->assertStatus(200);
        $response->assertDontSee("Tech Pack is not finalized.");
    }

    /** @test */
    public function f2_vendor_sees_warning_banner_when_draft()
    {
        $techPack = TechPack::factory()->create(['status' => 'DRAFT']);
        
        $response = $this->actingAs($this->vendor)
                         ->get("/vendor/tech-packs/{$techPack->id}");

        $response->assertStatus(200);
        $response->assertSee("Tech Pack is not finalized.");
    }
}

5. MAIN FLOW

Vendor → System: Request TechPack page (tech_pack_id)

System → TechPackService: Fetch TechPack record with relations (Design, Measurement, BOM)

TechPackService → System: Return TechPack data

System: Validate TechPack.status is AVAILABLE or FINALIZED

System → Vendor: Render full technical details and product requirements

6. FAILURE / EDGE FLOW
F1. TechPack not found → System returns 404 NOT FOUND
F2. TechPack.status is DRAFT or INCOMPLETE → System renders 200 with Warning Banner: "Tech Pack is not finalized"
F3. Missing specific detail records → System renders empty state for the affected section (Design/Measurement/BOM)


7. Final Checklist for PR Review
[ ] UUIDs: All primary and foreign keys use the UUID type.
[ ] Validation: TechPackService correctly distinguishes between FINALIZED and DRAFT statuses.
[ ] Precision: Measurements use DECIMAL(6,2) and BOM quantities use DECIMAL(10,3) for garment accuracy.
[ ] UI Feedback: Warning banner is implemented for F2 scenarios.
[ ] Clean Code: Controllers remain thin by delegating data resolution to the Service or Action classes.
