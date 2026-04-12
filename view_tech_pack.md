Prompt:
•Context File: SKILL.md
Skills:
Task: Generate code for the following user story: "As a vendor, I want to view the tech pack, so that I understand product requirements before creating a sample."
Input: @parameter string $id // tech_pack_id
Output: @return array ['techPack' => TechPack, 'isFinalized' => bool, 'warning' => string|null] // view data
• Rules:
  - UUIDs: All primary and foreign keys must use UUID type
  - F1: Returns 404 when tech pack not found (findOrFail)
  - F2: Returns 200 with warning "Tech Pack is not finalized." when status is DRAFT or INCOMPLETE
  - F3: Returns empty state for missing sections (Design/Measurement/BOM)
  - Service must handle all business logic, controller stays thin
• What Changed:
  - Created docker-compose.yml with PostgreSQL 15 (outside app directory)
  - Created 5 migrations: tech_packs, designs, measurements, bom_items, samples (+ vendors)
  - Created 6 models using HasUuids trait with relationships
  - Created TechPackService with failure flows F1/F2/F3
  - Created TechPackController with show method
  - Created route /vendor/tech-packs/{id}
  - Created Blade view (show.blade.php) with tech pack details
  - Created landing page (index.blade.php) listing all tech packs
  - Added $fillable to TechPack model
  - Created TechPackSeeder for test data
  - Created 8 feature tests covering AC1, F1, F2, F3 (all passing)
Commit Message: feat: implement tech pack viewing for vendors with F1/F2/F3 failure flows