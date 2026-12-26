<?php
declare(strict_types=1);

    // Name: Shaimawu Naagapugu Ibrahim
    // Student ID: 22491157
    // Question: 4 - Abstraction

    require_once 'Exportable.php';

    function saveReport(
        Exportable $e,
        array $rows,
        string $basename
    ): string {
        if (
            trim($basename) === '' ||
            basename($basename) !== $basename ||
            $basename === '.' ||
            $basename === '..'
        ) {
            throw new InvalidArgumentException(
                "Invalid report filename."
            );
        }

        $outputDirectory = __DIR__ . '/output';

        if (
            !is_dir($outputDirectory) &&
            !mkdir($outputDirectory, 0775, true) &&
            !is_dir($outputDirectory)
        ) {
            throw new RuntimeException(
                "Unable to create output directory."
            );
        }

        $extension = $e->getFileExtension();
        $filePath = $outputDirectory . '/' . $basename . '.' . $extension;

        $content = $e->export($rows);

        if (file_put_contents($filePath, $content) === false) {
            throw new RuntimeException(
                "Unable to save report: " . $filePath
            );
        }

        return 'output/' . $basename . '.' . $extension;
    }

?>