<?php
declare(strict_types=1);
// Name: Bernard Amprofi | Student ID: 22462553 | Question 4

require_once __DIR__ . '/exporters.php';

// Make "output" mean the folder next to this file
chdir(__DIR__);

$rows = [
    ['Student ID' => '22462553', 'Name' => 'Bernard Amprofi', 'Score' => 18],
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 17],
    ['Student ID' => '10000002', 'Name' => 'Owusu, Kofi', 'Score' => 15],
];

$title = 'DCIT 201 Lab Scores';
$date = date('Y-m-d');

$exporters = [new CsvExporter($title, $date), new MarkdownExporter($title, $date)];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter($title, $date);
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}
