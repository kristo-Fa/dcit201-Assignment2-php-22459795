/* how it was runned 
cd q4-abstraction
php index.php
cd ..

Output
QUESTION 4: REPORT EXPORTER TEST 

--- CSV EXPORT OUTPUT ---\n
 DCIT 201 Lab Score Summary
0,1,2,3
10987654,Ama Mensah,DCIT 201,85.5,A
10987655,Kofi Osei,DCIT 201,72.0,B
10987656Kwame Appiah,DCIT 201,64.0,C
10987657,Abena Boakye,DCIT 201,91.0,A
Total Records: 4 | Generated on 2026-12-28
\n--- MARKDOWN EXPORT OUTPUT ---\n
 DCIT 201 Lab Score Summary

| 0 | 1 | 2 | 3 |
| --- | --- | --- | --- |
| 10987654 | Ama Mensah | DCIT 201 | 85.5 | A |
| 10987655 | Kofi Osei | DCIT 201 | 72.0 | B |
| 10987656 | Kwame Appiah | DCIT 201 | 64.0 | C |
| 10987657 | Abena Boakye | DCIT 201 | 91.0 | A |

*Total Records: 4 | Generated on 2026-12-28*
\n
--- SAVING REPORT FILES ---
CSV Report Saved To: output/student_scores.csv
Markdown Report Saved To: output/student_scores.md

--- TESTING ABSTRACT CLASS INSTANTIATION (TRY/CATCH) ---
Attempting to instantiate abstract class ReportExporter directly...
Caught Error: Cannot instantiate abstract class ReportExporter

The Template Method Pattern is used. The export() method defines the fixed workflow for generating a report: extracting column keys, formatting the header, processing each row, and appending the footer. Declaring export() as final prevents subclasses from overriding and changing this workflow.

The formatHeader() and formatRow() methods are abstract because their formatting differs between output formats. Concrete subclasses must implement them according to their format—for example, comma-separated values for CSV and pipe-separated tables for Markdown

Interface (Exportable): Defines a contract specifying what operations an exporter must provide: export() and getFileExtension(). It allows client code such as saveReport() to work with any compatible exporter.
Abstract Class (ReportExporter): Provides a partial blueprint with shared properties, common footer formatting, and the fixed export() algorithm. It requires subclasses to implement format-specific methods.

Trait (Timestampable): Provides reusable functionality through the stamp() method. It allows classes to reuse timestamp formatting without requiring an inheritance relationship.

I used ai tools to help explain and correct the redlines i had in my code .
*/