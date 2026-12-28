<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q4(Abstraction - MarkdownExporter)*/
require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "md";
    }

    protected function formatHeader(array $columns): string
    {
        $output = sprintf("# %s\n\n", $this->title);
        $output .= "| " . implode(" | ", $columns) . " |\n";
        $delimiters = array_fill(0, count($columns), "---");
        $output .= "| " . implode(" | ", $delimiters) . " |\n";
        return $output;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |\n";
    }

    protected function formatFooter(int $count): string
    {
        return sprintf("\n*%s*\n", parent::formatFooter($count));
    }
}