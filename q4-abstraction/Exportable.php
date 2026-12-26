<?php
declare(strict_types=1);

// Name: Shaimawu Naagapugu Ibrahim
// Student ID: 22491157
// Question: 4 - Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

?>