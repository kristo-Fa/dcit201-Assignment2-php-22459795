<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795    
Q4(Abstraction - Driver Program)*/

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';

    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $filename = sprintf(
        "%s/%s.%s",
        $outputDir,
        $basename,
        $e->getFileExtension()
    );

    $content = $e->export($rows);
    file_put_contents($filename, $content);

    return sprintf(
        "output/%s.%s",
        $basename,
        $e->getFileExtension()
    );
}
echo " QUESTION 4: REPORT EXPORTER TEST \n\n";
$studentScores = [
    [
        "Student ID" => "10987654",
        "Name" => "Ama Mensah",
        "Course" => "DCIT 201",
        "Score" => "85.5",
        "Grade" => "A"
    ],
    [
        "Student ID" => "10987655",
        "Name" => "Kofi Osei",
        "Course" => "DCIT 201",
        "Score" => "72.0",
        "Grade" => "B"
    ],
    [
        "Student ID" => "10987656",
        "Name" => "Kwame Appiah",
        "Course" => "DCIT 201",
        "Score" => "64.0",
        "Grade" => "C"
    ],
    [
        "Student ID" => "10987657",
        "Name" => "Abena Boakye",
        "Course" => "DCIT 201",
        "Score" => "91.0",
        "Grade" => "A"
    ]
];

$today = "2026-12-28";
$reportTitle = "DCIT 201 Lab Score Summary";

$csvExporter = new CsvExporter($reportTitle, $today); 
$mdExporter = new MarkdownExporter($reportTitle, $today);

echo "--- CSV EXPORT OUTPUT ---\\n";
echo $csvExporter->export($studentScores) . "\\n";

echo "--- MARKDOWN EXPORT OUTPUT ---\\n"; 
echo $mdExporter->export($studentScores) . "\\n";

echo "--- SAVING REPORT FILES ---\n";
$csvPath = saveReport($csvExporter, $studentScores, "student_scores");
echo "CSV Report Saved To: " . $csvPath . "\n";
$mdPath = saveReport($mdExporter, $studentScores, "student_scores");
echo "Markdown Report Saved To: " . $mdPath . "\n\n";


echo "--- TESTING ABSTRACT CLASS INSTANTIATION (TRY/CATCH) ---\n";
try {
    echo "Attempting to instantiate abstract class ReportExporter directly...\n";
    $abstractObj = new class("Title", "2026-12-28") extends ReportExporter {
        protected function formatHeader(array $columns): string {
            return "";
        }

        protected function formatRow(array $row): string {
            return "";
        }
    };

    eval('$directAbstract = new ReportExporter("Test", "2026-12-28");');
} catch (Error $e) {
    echo "Caught Error: " . $e->getMessage() . "\n";
}