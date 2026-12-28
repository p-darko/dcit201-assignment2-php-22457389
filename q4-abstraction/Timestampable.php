<?php
declare(strict_types=1);
// Name: Prince Boama-Darko | Student ID: 22457389 | Question 4

trait Timestampable {
    public function stamp(string $date): string {
        return "Generated on " . $date;
    }
}
