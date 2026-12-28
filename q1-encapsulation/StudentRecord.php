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

    public function setName(string $name): void {
        $trimmedName = trim($name);
        if ($trimmedName === "") {
                throw new InvalidArgumentException("Name cannot be empty");
    }
    $this->name = $trimmedName;
    }
    public function getName(): string {
        return $this->name;
    }
    public function addScore(string $courseCode, float $score): bool {
        if (preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) !== 1) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }
    public function getScore(string $courseCode): ?float {
        return $this->scores[$courseCode] ??null ;   
    }
    public function getCourseCount(): int {
        return count($this->scores);
    } 
    public function getAverage(): float {
        if (count($this->scores) === 0) {
            return 0.0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }
        public function getGrade(string $courseCode): string {
        if (!array_key_exists($courseCode, $this->scores)) {
            return "N/A";
        }

        return match (true) {
            $this->scores[$courseCode] >= 80 && $this->scores[$courseCode] <= 100 => "A",
            $this->scores[$courseCode] >= 75 && $this->scores[$courseCode] < 80 => "B+",
            $this->scores[$courseCode] >= 70 && $this->scores[$courseCode] < 75 => "B",
            $this->scores[$courseCode] >= 65 && $this->scores[$courseCode] < 70 => "C+",
            $this->scores[$courseCode] >= 60 && $this->scores[$courseCode] < 65 => "C",
            $this->scores[$courseCode] >= 55 && $this->scores[$courseCode] < 60 => "D+",
            $this->scores[$courseCode] >= 50 && $this->scores[$courseCode] < 55 => "D",
            $this->scores[$courseCode] >= 45 && $this->scores[$courseCode] < 50 => "E",
            $this->scores[$courseCode] >= 0 && $this->scores[$courseCode] < 45 => "F",
            default => "N/A",
        };
    }

}
