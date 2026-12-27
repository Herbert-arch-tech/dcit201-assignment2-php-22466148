<?php

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract public function formatHeader(array $columns);

    abstract public function formatRow(array $row);

    public function formatFooter(int $count)
    {
        return "\nTotal records: " . $count . "\n\n" . $this->stamp($this->date) . "\n";
    }

    final public function export(array $rows): string
    {
        $result = "";

        if (count($rows) > 0) {
            $columns = array_keys($rows[0]);
            $result = $result . $this->formatHeader($columns);
        }

        foreach ($rows as $row) {
            $result = $result . $this->formatRow($row);
        }

        $result = $result . $this->formatFooter(count($rows));

        return $result;
    }
}
