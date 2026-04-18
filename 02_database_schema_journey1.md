@startuml 02_database_schema_journey1

title ERD — Air Permeability Test Database Schema (Journey 1)

skinparam linetype ortho
skinparam classAttributeIconSize 0
skinparam classFontStyle Bold
skinparam classFontSize 12
skinparam packageStyle rectangle
hide circle

' ─────────────────────────────────────────
'  USER / ACTOR TABLES
' ─────────────────────────────────────────

entity "users" as USERS {
  * user_id        : UUID          <<PK>>
  --
  * full_name      : VARCHAR(100)
  * email          : VARCHAR(150)
  * role           : ENUM('qc_technician',
  \t\t\t\t\t\t   'lab_manager',
  \t\t\t\t\t\t   'researcher')
  * password_hash  : VARCHAR(255)
  * created_at     : TIMESTAMP
    updated_at     : TIMESTAMP
}

' ─────────────────────────────────────────
'  SESSION TABLE
' ─────────────────────────────────────────

entity "test_sessions" as SESSION {
  * session_id     : UUID          <<PK>>
  --
  * user_id        : UUID          <<FK>>
  * started_at     : TIMESTAMP
    ended_at       : TIMESTAMP
  * is_active      : BOOLEAN
}

' ─────────────────────────────────────────
'  TEST PARAMETER FORM
' ─────────────────────────────────────────

entity "test_parameters" as PARAMS {
  * param_id       : UUID          <<PK>>
  --
  * session_id     : UUID          <<FK>>
  * created_by     : UUID          <<FK>>
  * sample_name    : VARCHAR(150)
  * test_area_cm2  : DECIMAL(10,4)
  * pressure_pa    : DECIMAL(10,4)
  * airflow_rate   : DECIMAL(10,4)
  * airflow_unit   : ENUM('mm_per_s',
  \t\t\t\t\t\t   'l_per_min',
  \t\t\t\t\t\t   'ml_per_s')
  * airflow_converted_mls : DECIMAL(10,4)
  * default_area_applied  : BOOLEAN
  * default_pressure_applied : BOOLEAN
  * created_at     : TIMESTAMP
}

' ─────────────────────────────────────────
'  TEST RESULTS
' ─────────────────────────────────────────

entity "test_results" as RESULTS {
  * result_id      : UUID          <<PK>>
  --
  * param_id       : UUID          <<FK>>
  * session_id     : UUID          <<FK>>
  * ap_value_mms   : DECIMAL(10,2)
  * formula_used   : VARCHAR(50)
  * formula_substitution : TEXT
  * classification_id    : INT     <<FK>>
  * calculated_at  : TIMESTAMP
}

' ─────────────────────────────────────────
'  FABRIC CLASSIFICATION LOOKUP
' ─────────────────────────────────────────

entity "fabric_classifications" as CLASS {
  * classification_id  : INT       <<PK>>
  --
  * label          : ENUM('very_dense',
  \t\t\t\t\t\t   'dense',
  \t\t\t\t\t\t   'medium',
  \t\t\t\t\t\t   'open',
  \t\t\t\t\t\t   'very_open')
  * ap_range_min   : DECIMAL(10,2)
  * ap_range_max   : DECIMAL(10,2)
  * display_color  : VARCHAR(7)
}

' ─────────────────────────────────────────
'  SPECIFICATION TARGETS (OPTIONAL)
' ─────────────────────────────────────────

entity "specification_targets" as SPEC {
  * spec_id        : UUID          <<PK>>
  --
  * result_id      : UUID          <<FK>>
  * set_by         : UUID          <<FK>>
  * standard_ref   : VARCHAR(50)
  * min_value_mms  : DECIMAL(10,2)
  * max_value_mms  : DECIMAL(10,2)
  * created_at     : TIMESTAMP
}

' ─────────────────────────────────────────
'  PASS/FAIL EVALUATION
' ─────────────────────────────────────────

entity "pass_fail_evaluations" as EVAL {
  * evaluation_id  : UUID          <<PK>>
  --
  * result_id      : UUID          <<FK>>
  * spec_id        : UUID          <<FK, NULL>>
  * status         : ENUM('pass',
  \t\t\t\t\t\t   'fail',
  \t\t\t\t\t\t   'no_target_specification')
  * evaluated_at   : TIMESTAMP
  * is_locked      : BOOLEAN
}

' ─────────────────────────────────────────
'  TEST HISTORY (SESSION-SCOPED VIEW)
' ─────────────────────────────────────────

entity "test_history" as HIST {
  * history_id     : UUID          <<PK>>
  --
  * session_id     : UUID          <<FK>>
  * result_id      : UUID          <<FK>>
  * evaluation_id  : UUID          <<FK>>
  * sequence_no    : INT
  * is_deleted     : BOOLEAN
  * recorded_at    : TIMESTAMP
}

' ─────────────────────────────────────────
'  EXPORT REPORTS
' ─────────────────────────────────────────

entity "export_reports" as EXPORT {
  * export_id      : UUID          <<PK>>
  --
  * session_id     : UUID          <<FK>>
  * exported_by    : UUID          <<FK>>
  * export_format  : ENUM('txt', 'csv')
  * export_method  : ENUM('download',
  \t\t\t\t\t\t   'clipboard')
  * record_count   : INT
  * file_content   : TEXT
  * generated_at   : TIMESTAMP
}

' ─────────────────────────────────────────
'  EXPORT ↔ HISTORY (JUNCTION)
' ─────────────────────────────────────────

entity "export_history_items" as EXP_HIST {
  * export_item_id : UUID          <<PK>>
  --
  * export_id      : UUID          <<FK>>
  * history_id     : UUID          <<FK>>
}

' ─────────────────────────────────────────
'  RELATIONSHIPS
' ─────────────────────────────────────────

' One user → many sessions
USERS          ||--o{ SESSION       : "starts"

' One user → many parameter forms
USERS          ||--o{ PARAMS        : "fills in"

' One session → many parameter forms
SESSION        ||--o{ PARAMS        : "contains"

' One parameter form → exactly one test result
PARAMS         ||--||  RESULTS      : "produces"

' One session → many test results
SESSION        ||--o{ RESULTS       : "aggregates"

' Many test results → one classification (lookup)
CLASS          ||--o{ RESULTS       : "classifies"

' One test result → zero or one specification target
RESULTS        ||--o|  SPEC         : "evaluated against"

' One lab manager (user) → many specification targets
USERS          ||--o{ SPEC          : "sets"

' One test result → exactly one pass/fail evaluation
RESULTS        ||--||  EVAL         : "yields"

' One specification target → zero or one evaluation
SPEC           |o--o|  EVAL         : "drives"

' One session → many history entries
SESSION        ||--o{ HIST          : "records"

' One test result → many history entries
RESULTS        ||--o{ HIST          : "logged in"

' One evaluation → many history entries
EVAL           ||--o{ HIST          : "referenced by"

' One session → many export reports
SESSION        ||--o{ EXPORT        : "generates"

' One user → many export reports
USERS          ||--o{ EXPORT        : "initiates"

' Export ↔ History (many-to-many via junction)
EXPORT         ||--o{ EXP_HIST      : "includes"
HIST           ||--o{ EXP_HIST      : "included in"

@enduml
