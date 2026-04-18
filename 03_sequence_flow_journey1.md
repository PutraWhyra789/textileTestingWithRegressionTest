@startuml 03_sequence_flow_journey1

title Sequence Diagram — Air Permeability Test Flow (Journey 1)

skinparam sequenceMessageAlign center
skinparam sequenceArrowThickness 1.5
skinparam participantFontStyle Bold
skinparam noteFontSize 11

actor       "QC Technician"   as TECH
actor       "Lab Manager"     as MGR
actor       "Researcher"      as RES
participant "Parameter\nInput Form"       as FORM
participant "Calculation\nEngine"         as CALC
participant "Result &\nClassification"    as RESULT
participant "Specification\nValidator"    as SPEC
participant "Test History\nTable"         as HIST
participant "Report\nExporter"            as EXP

== PHASE 1 — Initiation: Access & Parameter Input ==

TECH -> FORM : Open application
activate FORM
FORM --> TECH : Display form with ISO 9237 defaults\n(area = 20 cm², pressure = 100 Pa)\n+ unit selection options

TECH -> FORM : Fill fields:\nsampleName, testArea,\npressure, airflowRate, unit
FORM -> FORM : validate()\nnote: all fields must be positive numeric values

alt Validation FAILED
  FORM --> TECH : Show validation error message\n(non-numeric or missing field)
else Validation PASSED
  FORM --> TECH : Activate [Calculate] button
end

deactivate FORM

== PHASE 2 — Sample Development: Calculate Permeability ==

TECH -> CALC : Click [Calculate]
activate CALC

CALC -> CALC : Check unit type
alt Unit is L/min
  CALC -> CALC : Convert to mL/s
end

CALC -> CALC : Apply ISO 9237 formula:\nAP = (Q × 167) / A
CALC -> CALC : Round result to 2 decimal places

CALC -> RESULT : Pass apValue + formulaSubstitution
activate RESULT
RESULT --> TECH : Display result card:\n- AP value in mm/s\n- Formula + substitution values\n(within 1 second)

deactivate CALC

== PHASE 3 — Sample Submission: Classification Display ==

RESULT -> RESULT : classifyFabric(apValue)
note right of RESULT
  Classification ranges (predefined):
  • Very Dense
  • Dense
  • Medium
  • Open
  • Very Open
end note

RESULT --> TECH : Display fabric classification\nwith visual scale indicator
deactivate RESULT

== PHASE 4 — Review & Feedback: Spec Validation ==

MGR -> SPEC : Enter min / max specification limits\n(optional, per ISO 9237)
activate SPEC

alt Specification target IS provided
  SPEC -> SPEC : isWithinRange(apValue)
  alt AP within range
    SPEC --> MGR : Display green [PASS] badge
  else AP outside range
    SPEC --> MGR : Display red [FAIL] badge
  end
else Specification target NOT provided
  SPEC --> MGR : Display "No Target Specification"\n(no error thrown)
end

deactivate SPEC

== PHASE 5 — Completion: Save History ==

TECH -> HIST : (Auto) Save result after calculation
activate HIST
HIST -> HIST : addRecord(TestResult)
note right of HIST
  Stored per session:
  sampleName, apValue,
  classification, pressure,
  PASS/FAIL status
end note
HIST --> TECH : Record appears in history table
deactivate HIST

RES -> HIST : View test history table
activate HIST
HIST --> RES : Display all records\n(sampleName, AP, class, pressure, status)
deactivate HIST

opt Researcher clicks [Delete All]
  RES -> HIST : deleteAll()
  activate HIST
  HIST --> RES : Confirmation prompt
  RES -> HIST : Confirm
  HIST -> HIST : Clear all records
  HIST --> RES : History table is empty
  deactivate HIST
end

== PHASE 5 — Completion: Export Report ==

TECH -> EXP : Click [Export]
activate EXP

EXP -> HIST : isEmpty()?
activate HIST
HIST --> EXP : return isEmpty
deactivate HIST

alt History IS empty
  EXP --> TECH : Disable Export button\nor show warning message
else History has records
  EXP -> EXP : generateReport(history)\n(sampleName, AP, class, pressure, status)
  EXP --> TECH : Offer: Copy to Clipboard\nor Download as .txt / .csv
  TECH -> EXP : Choose export action
  EXP --> TECH : File downloaded / clipboard populated
end

deactivate EXP

@enduml
