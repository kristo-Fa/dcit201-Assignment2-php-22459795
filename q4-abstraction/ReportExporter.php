<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q4(Abstraction - ReportExporter)*/
require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return sprintf(
            "Total Records: %d | %s",
            $count,
            $this->stamp($this->date)
        );
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return "No data to export.";
        }

        $columns = array_keys($rows);
        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}