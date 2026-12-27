<?php

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    public function formatHeader(array $columns)
    {
        $result = "# " . $this->title . "\n\n";
        $result = $result . "| " . implode(" | ", $columns) . " |\n";
        $result = $result . "|";

        foreach ($columns as $column) {
            $result = $result . " --- |";
        }

        return $result . "\n";
    }

    public function formatRow(array $row)
    {
        return "| " . implode(" | ", $row) . " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
