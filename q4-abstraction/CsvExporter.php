<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q4(Abstraction - CsvExporter)*/
require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "csv";
    }

    protected function formatHeader(array $columns): string
    {
        $output = sprintf("# %s\n", $this->title);
        $output .= implode(",", $columns) . "\n";
        return $output;
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_values($row)) . "\n";
    }

    protected function formatFooter(int $count): string
    {
        return sprintf("# %s\n", parent::formatFooter($count));
    }
}