<?php
declare(strict_types=1);

    // Name: Shaimawu Naagapugu Ibrahim
    // Student ID: 22491157
    // Question: 4 - Abstraction

    require_once 'Exportable.php';
    require_once 'Timestampable.php';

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
            return "Total records: " . $count . "\n"
                . $this->stamp($this->date);
        }

        final public function export(array $rows): string
        {
            if (empty($rows)) {
                return $this->formatHeader([])
                    . "\n"
                    . $this->formatFooter(0);
            }

            $columns = array_keys($rows[0]);

            $output = [
                $this->formatHeader($columns)
            ];

            foreach ($rows as $row) {
                $output[] = $this->formatRow($row);
            }

            $output[] = $this->formatFooter(count($rows));

            return implode("\n", $output);
        }
    }


?>