@startuml 01_class_diagram_journey1

title Class Diagram — Air Permeability Test (Journey 1)

skinparam classAttributeIconSize 0
skinparam classFontStyle Bold
skinparam packageStyle rectangle

' ─────────────────────────────────────────
'  ACTORS
' ─────────────────────────────────────────
class QCTechnician {
  + technicianId : String
  + name : String
  + inputParameters(form: TestParameterForm) : void
  + clickCalculate() : void
  + viewResult(result: TestResult) : void
  + saveHistory() : void
  + exportReport(format: String) : void
}

class LabManager {
  + managerId : String
  + name : String
  + enterSpecificationLimits(spec: SpecificationTarget) : void
  + viewPassFailStatus(result: TestResult) : void
}

class Researcher {
  + researcherId : String
  + name : String
  + viewHistory(history: TestHistory) : void
  + deleteAllHistory() : void
}

' ─────────────────────────────────────────
'  FORM & INPUT
' ─────────────────────────────────────────
class TestParameterForm {
  + sampleName : String
  + testArea : Double
  + pressure : Double
  + airflowRate : Double
  + unit : UnitType
  + defaultArea : Double = 20.0   ' cm² (ISO 9237)
  + defaultPressure : Double = 100.0 ' Pa (ISO 9237)
  + validate() : Boolean
  + convertUnit(value: Double, from: UnitType) : Double
}

enum UnitType {
  MM_PER_S
  L_PER_MIN
  ML_PER_S
}

' ─────────────────────────────────────────
'  CALCULATION ENGINE
' ─────────────────────────────────────────
class AirPermeabilityCalculator {
  - formula : String = "AP = (Q × 167) / A"
  + calculate(form: TestParameterForm) : TestResult
  + classifyFabric(apValue: Double) : FabricClassification
  - applyFormula(Q: Double, A: Double) : Double
}

enum FabricClassification {
  VERY_DENSE
  DENSE
  MEDIUM
  OPEN
  VERY_OPEN
}

' ─────────────────────────────────────────
'  RESULT & SPECIFICATION
' ─────────────────────────────────────────
class TestResult {
  + sampleName : String
  + apValue : Double
  + apValueRounded : Double
  + unit : String = "mm/s"
  + classification : FabricClassification
  + formulaSubstitution : String
  + passFailStatus : PassFailStatus
  + timestamp : DateTime
  + evaluateAgainstSpec(spec: SpecificationTarget) : PassFailStatus
}

class SpecificationTarget {
  + minValue : Double
  + maxValue : Double
  + standard : String = "ISO 9237"
  + isSet : Boolean
  + isWithinRange(apValue: Double) : Boolean
}

enum PassFailStatus {
  PASS
  FAIL
  NO_TARGET_SPECIFICATION
}

' ─────────────────────────────────────────
'  HISTORY & EXPORT
' ─────────────────────────────────────────
class TestHistory {
  - records : List<TestResult>
  + addRecord(result: TestResult) : void
  + deleteAll() : void
  + getAll() : List<TestResult>
  + isEmpty() : Boolean
  + recordCount : Integer
}

class ReportExporter {
  + exportFormat : ExportFormat
  + isActive : Boolean
  + generateReport(history: TestHistory) : Report
  + copyToClipboard(report: Report) : void
  + downloadFile(report: Report, format: ExportFormat) : void
  - validateHistoryNotEmpty(history: TestHistory) : Boolean
}

enum ExportFormat {
  TXT
  CSV
}

class Report {
  + generatedAt : DateTime
  + records : List<TestResult>
  + content : String
}

' ─────────────────────────────────────────
'  RELATIONSHIPS
' ─────────────────────────────────────────
QCTechnician      "1"  --> "1"    TestParameterForm      : fills
QCTechnician      "1"  --> "1"    AirPermeabilityCalculator : triggers
QCTechnician      "1"  --> "1"    TestHistory            : saves to
QCTechnician      "1"  --> "1"    ReportExporter         : uses

LabManager        "1"  --> "1"    SpecificationTarget    : sets
LabManager        "1"  --> "1"    TestResult             : reviews

Researcher        "1"  --> "1"    TestHistory            : browses
Researcher        "1"  --> "1"    TestHistory            : clears

TestParameterForm "1"  --> "1"    UnitType               : uses
TestParameterForm "1"  --> "1"    AirPermeabilityCalculator : fed into

AirPermeabilityCalculator "1" --> "1" TestResult          : produces
AirPermeabilityCalculator "1" --> "1" FabricClassification : assigns

TestResult        "1"  --> "1"    PassFailStatus         : carries
TestResult        "0..1" --> "1"  SpecificationTarget    : evaluated against
TestResult        "1"  --> "1"    FabricClassification   : labeled with

TestHistory       "1"  o--  "0..*" TestResult            : stores
ReportExporter    "1"  --> "1"    TestHistory            : reads from
ReportExporter    "1"  --> "1"    Report                 : creates
ReportExporter    "1"  --> "1"    ExportFormat           : outputs in
Report            "1"  --> "0..*" TestResult             : contains

@enduml
