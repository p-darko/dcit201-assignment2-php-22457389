<?php
declare(strict_types=1);
// Name: Prince Boama-Darko - Student ID: 22457389 - Question 1

class StudentRecord {
    
    public function __construct(
        public readonly string $studentId,
        private string $name
    ){
    if (strlen($studentId) !== 8 || !ctype_digit($studentId)) {
            throw new InvalidArgumentException("StudentID should be exactly 8 digits.");
        }
    }
    private array $scores = [];

    private function setName(string $name): void {
        $trimmedName = trim($name);
        if ($trimmedName === "") {
                throw new InvalidArgumentException("Name cannot be empty");
    }
    $this->name = $trimmedName;
    }
    public function getName(): string {
        return $this->name;
    }
}
