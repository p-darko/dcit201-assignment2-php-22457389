<?php
declare(strict_types=1);
// Name: Prince Boama-Darko | Student ID: 22457389 | Question 4

require_once "Exportable.php";
require_once "Timestampable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";

function saveReport(Exportable $e, array $rows, string $basename): string {
    if (!is_dir("output")) {
        mkdir("output", 0777, true);
    }
    $path = "output/" . $basename . "." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

$rows = [
    ["Student" => "Ama Mensah", "Course" => "DCIT 201", "Score" => 85],
    ["Student" => "Kofi Boateng", "Course" => "DCIT 201", "Score" => 72],
    ["Student" => "Esi Owusu", "Course" => "DCIT 201", "Score" => 64],
];

$csv = new CsvExporter("Lab Scores", "2026-12-28");
$md = new MarkdownExporter("Lab Scores", "2026-12-28");

echo $csv->export($rows) . "\n\n";
echo $md->export($rows) . "\n\n";

echo saveReport($csv, $rows, "lab_scores") . "\n";
echo saveReport($md, $rows, "lab_scores") . "\n";

try {
    $r = new ReportExporter("Lab Scores", "2026-12-28");
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}
