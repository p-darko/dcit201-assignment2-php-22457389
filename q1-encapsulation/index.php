<?php
declare(strict_types=1);
// Name: Prince Boama-Darko | Student ID: 22457389 | Question 1

require_once "StudentRecord.php";

$student = new StudentRecord("22457389", "Prince Boama-Darko");

echo "DCIT 201 (85): " . ($student->addScore("DCIT 201", 85) ? "true" : "false") . "\n";
echo "DCIT 203 (76): " . ($student->addScore("DCIT 203", 76) ? "true" : "false") . "\n";
echo "MATH 223 (62): " . ($student->addScore("MATH 223", 62) ? "true" : "false") . "\n";
echo "STAT 221 (47): " . ($student->addScore("STAT 221", 47) ? "true" : "false") . "\n\n";

echo "Score above 100 (DCIT 205, 105): " . ($student->addScore("DCIT 205", 105) ? "true" : "false") . "\n";
echo "Duplicate course (DCIT 201, 90): " . ($student->addScore("DCIT 201", 90) ? "true" : "false") . "\n";
echo "Bad course code (dcit201, 80): " . ($student->addScore("dcit201", 80) ? "true" : "false") . "\n\n";

echo "Course count: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "MATH 223: " . $student->getGrade("MATH 223") . "\n";
echo "STAT 221: " . $student->getGrade("STAT 221") . "\n";
echo "DCIT 299 (not added): " . $student->getGrade("DCIT 299") . "\n\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name caught: " . $e->getMessage() . "\n";
}

try {
    $s = $student->scores;
} catch (Error $e) {
    echo "Private \$scores caught: " . $e->getMessage() . "\n";
}

try {
    $student->studentId = "99999999";
} catch (Error $e) {
    echo "Readonly \$studentId caught: " . $e->getMessage() . "\n";
}
