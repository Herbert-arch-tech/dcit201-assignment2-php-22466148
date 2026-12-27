<?php

require_once "ReportExporter.php";

class CsvExporter extends ReportExporter
{
    public function formatHeader(array $columns)
    {
        return implode(",", $columns) . "\n";
    }

    public function formatRow(array $row)
    {
        return implode(",", $row) . "\n";
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
