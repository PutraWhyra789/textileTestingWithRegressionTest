Prompt:
Read the files SKILL.md, 01_class_diagram_journey1.md, 02_database_schema_journey1.md, and 03_sequence_flow_journey1.md, then implement a full Laravel internal app for the Air Permeability Test System.

Follow this order:
1. Create a new Laravel project
2. Implement enums, models, migrations, seeders, and UUID keys
3. Implement service layer (AirPermeabilityService, UnitConversionService, FabricClassificationService, SpecificationEvaluatorService, ReportExporterService)
4. Implement API controllers, form requests, API resources, and routes under /api/air-permeability/sessions/{session}
5. Configure DB-only Docker and MySQL .env values
6. Replace default Laravel landing with an internal frontend dashboard (Blade + web controller + web routes)
7. Validate using migrate:fresh --seed, route:list, and php artisan test

•Context File: SKILL.md, 01_class_diagram_journey1.md, 02_database_schema_journey1.md, 03_sequence_flow_journey1.md
Skills: 
Task: Generate code for the following user story: "As a QC technician, lab manager, and researcher, I want to run ISO 9237 air permeability sessions end-to-end so that I can input parameters, calculate AP, classify fabric, evaluate pass/fail against optional specs, track session history, and export reports."
Input: @parameter string $sessionId, array $parameterPayload, array $specPayload, array $exportPayload
Output: @return array $resultData //@return Boolean true
• Rules:
- UUIDs: All primary keys use UUID and HasUuids
- Formula: AP = (Q x 167) / A implemented only in AirPermeabilityService
- Unit conversion: L/min -> mL/s before formula execution
- Classification source: must be database-driven from fabric_classifications (no hardcoded ranges in PHP)
- Pass/Fail lock: evaluation is always persisted with is_locked = true (no manual override)
- History scope: history queries and delete actions are session-only
- Export guard: return validation error (422 for API) when session history is empty
- Architecture: Controllers stay thin; business logic lives in app/Services/AirPermeability
- Validation: all endpoint inputs validated through Form Requests
- API output: endpoint responses returned via API Resources
• What Changed:
- Created new Laravel project: air-permeability-test-system
- Added enums: AirflowUnit, PassFailStatus, FabricClassificationLabel
- Added models with relationships + UUID support: TestSession, TestParameter, TestResult, FabricClassification, SpecificationTarget, PassFailEvaluation, TestHistory, ExportReport, ExportHistoryItem
- Updated user schema/model to UUID auth key (users.user_id, password_hash, role enum)
- Added migrations for all air-permeability tables + export junction table: test_sessions, test_parameters, fabric_classifications, test_results, specification_targets, pass_fail_evaluations, test_histories, export_reports, export_history_items
- Added seeders: FabricClassificationSeeder with all 5 ISO range labels
- Updated DatabaseSeeder to create seeded users for qc_technician, lab_manager, researcher
- Implemented services in app/Services/AirPermeability for AP compute, conversion, DB classification, spec evaluation, and TXT/CSV export with empty-history guard
- Implemented API Form Requests: StoreTestSessionRequest, StoreTestParameterRequest, StoreSpecificationRequest, ExportReportRequest
- Implemented API Resources: TestSessionResource, TestParameterResource, TestResultResource, TestHistoryResource, ExportReportResource, ActionStatusResource
- Implemented API Controllers: TestParameterController, SpecificationController, TestHistoryController, ExportReportController
- Implemented API routes in routes/api.php and enabled API routing in bootstrap/app.php
- Added DB-only Docker setup in air-permeability-test-system/docker-compose.yml
- Updated .env and .env.example for MySQL connection (ap_test_db / ap_user)
- Updated project README with domain-specific setup and usage documentation
- Built frontend dashboard for internal use with AirPermeabilityWebController + resources/views/air-permeability/dashboard.blade.php
- Replaced welcome route with dashboard and added web actions for session create/switch, parameter save, calculate, spec evaluation, history clear, and export
- Added clipboard export interaction in UI
- Validation and checks executed successfully: php artisan route:list, php artisan migrate:fresh --seed, php artisan test
Commit Message: "feat: implement end-to-end air permeability system with service-layer API, session-scoped history/export, and internal dashboard UI"
