<?php
declare(strict_types=1);

    // Name: Shaimawu Naagapugu Ibrahim
    // Student ID: 22491157
    // Question: 4 - Abstraction

    require_once 'ReportExporter.php';

    class MarkdownExporter extends ReportExporter
    {
        protected function formatHeader(array $columns): string
        {
            $output = "# " . $this->title . "\n\n";

            if (empty($columns)) {
                return $output;
            }

            $output .= "| " . implode(" | ", $columns) . " |\n";
            $output .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";

            return $output;
        }

        protected function formatRow(array $row): string
        {
            $values = array_map(
                fn($value) => str_replace(
                    '|',
                    '\|',
                    (string) $value
                ),
                array_values($row)
            );

            return "| " . implode(" | ", $values) . " |";
        }

        protected function formatFooter(int $count): string
        {
            return "\n\n" . parent::formatFooter($count);
        }

        public function getFileExtension(): string
        {
            return 'md';
        }
    }

?>