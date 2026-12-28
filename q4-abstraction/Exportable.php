<?php
declare(strict_types=1);
// Name: Prince Boama-Darko | Student ID: 22457389 | Question 4

interface Exportable {
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
