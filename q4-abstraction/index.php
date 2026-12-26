<?php
declare(strict_types=1);

// Name: Shaimawu Naagapugu Ibrahim
// Student ID: 22491157
// Question: 3 - Polymorphism

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';


echo "\n\n        REPORT EXPORTER TEST\n";
echo "========================================\n\n";

// Student score records
$rows = [
    [
        'Student ID' => '22491157',
        'Student Name' => 'Shaymawu Ibrahim',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Student ID' => '22491158',
        'Student Name' => 'John Doe',
        'Course' => 'DCIT 201',
        'Score' => 76
    ],
    [
        'Student ID' => '22491159',
        'Student Name' => 'Ama Owusu',
        'Course' => 'DCIT 201',
        'Score' => 68
    ]
];

$date = date('Y-m-d');

// Create exporter objects
$csvExporter = new CsvExporter(
    'DCIT 201 Student Scores',
    $date
);

$markdownExporter = new MarkdownExporter(
    'DCIT 201 Student Scores',
    $date
);

// Export CSV report
echo "--- CSV REPORT ---\n\n";

$csvReport = $csvExporter->export($rows);

echo $csvReport . "\n";

// Export Markdown report
echo "\n--- MARKDOWN REPORT ---\n\n";

$markdownReport = $markdownExporter->export($rows);

echo $markdownReport . "\n";

// Save both reports
echo "\n--- SAVING REPORTS ---\n";

try {
    $csvPath = saveReport(
        $csvExporter,
        $rows,
        'student-report'
    );

    echo "CSV report saved: " . $csvPath . "\n";

    $markdownPath = saveReport(
        $markdownExporter,
        $rows,
        'student-report'
    );

    echo "Markdown report saved: " . $markdownPath . "\n";
} catch (RuntimeException | InvalidArgumentException $e) {
    echo "Saving failed: " . $e->getMessage() . "\n";
}

// Display file extensions
echo "\n--- FILE EXTENSIONS ---\n";

echo "CSV extension: "
    . $csvExporter->getFileExtension() . "\n";

echo "Markdown extension: "
    . $markdownExporter->getFileExtension() . "\n";

// Test abstract class instantiation
echo "\n--- ABSTRACT CLASS TEST ---\n";

try {
    $report = new ReportExporter(
        'Test Report',
        $date
    );
} catch (Error $e) {
    echo "Instantiation denied: " . $e->getMessage() . "\n";
}

echo "\n========================================\n";
echo "          TEST COMPLETED\n\n";


?>