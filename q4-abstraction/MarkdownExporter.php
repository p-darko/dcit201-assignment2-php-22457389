<?php
declare(strict_types=1);
// Name: Prince Boama-Darko | Student ID: 22457389 | Question 4

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter {
    protected function formatHeader(array $columns): string {
        return "# " . $this->title
            . "\n| " . implode(" | ", $columns) . " |"
            . "\n| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
    }

    protected function formatRow(array $row): string {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string {
        return "md";
    }
}
