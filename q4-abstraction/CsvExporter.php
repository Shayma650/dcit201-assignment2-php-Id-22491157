<?php
declare(strict_types=1);

    // Name: Shaimawu Naagapugu Ibrahim
    // Student ID: 22491157
    // Question: 4 - Abstraction

    require_once 'ReportExporter.php';

    class CsvExporter extends ReportExporter
    {
        private function formatCsvLine(array $values): string
        {
            $formatted = array_map(
                function ($value): string {
                    $value = (string) $value;

                    if (
                        str_contains($value, ',') ||
                        str_contains($value, '"') ||
                        str_contains($value, "\n")
                    ) {
                        $value = '"' . str_replace('"', '""', $value) . '"';
                    }

                    return $value;
                },
                $values
            );

            return implode(',', $formatted);
        }

        protected function formatHeader(array $columns): string
        {
            return $this->formatCsvLine($columns);
        }

        protected function formatRow(array $row): string
        {
            return $this->formatCsvLine(array_values($row));
        }

        protected function formatFooter(int $count): string
        {
            return $this->formatCsvLine(['Total records', (string) $count])
                . "\n"
                . $this->formatCsvLine([
                    $this->stamp($this->date)
                ]);
        }

        public function getFileExtension(): string
        {
            return 'csv';
        }
    }

?>