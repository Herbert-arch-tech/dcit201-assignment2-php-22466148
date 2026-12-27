<?php

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

$rows = [
    ["ID" => "10912345", "Name" => "Ama Mensah", "Score" => 85],
    ["ID" => "10923456", "Name" => "Kofi Owusu", "Score" => 72],
    ["ID" => "10934567", "Name" => "Esi Boateng", "Score" => 64]
];

$date = date("Y-m-d");

$csv = new CsvExporter("Lab Scores", $date);
$markdown = new MarkdownExporter("Lab Scores", $date);

echo "CSV EXPORT\n\n";
echo $csv->export($rows);

echo "\nMARKDOWN EXPORT\n\n";
echo $markdown->export($rows);

echo "\nSAVED FILES\n";
echo saveReport($csv, $rows, "lab_scores") . "\n";
echo saveReport($markdown, $rows, "lab_scores") . "\n";

echo "\nABSTRACT CLASS TEST\n";

try {
    $report = new ReportExporter("Lab Scores", $date);
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
