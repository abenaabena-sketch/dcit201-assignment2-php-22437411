<?php
declare(strict_types=1);

// Name: Esther Donkor
// Student ID: 23437411
// Question 1: Encapsulation - Test Program

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n";

$student = new StudentRecord("23437411", "Esther Donkor");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Add valid scores
echo "Adding Scores:\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("DCIT 202", 75.0));
var_dump($student->addScore("DCIT 203", 68.0));

// Test invalid score
echo "\nTesting score above 100:\n";
var_dump($student->addScore("DCIT 204", 105.0));

// Test duplicate course
echo "\nTesting duplicate course:\n";
var_dump($student->addScore("DCIT 201", 90.0));

// Test invalid course code
echo "\nTesting invalid course code:\n";
var_dump($student->addScore("dcit 205", 80.0));

// Display results
echo "\nAcademic Results:\n";

echo "Course Count: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 202 Grade: " . $student->getGrade("DCIT 202") . "\n";
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
echo "Missing Course Grade: " . $student->getGrade("DCIT 999") . "\n";

// Test empty student name
echo "\nTesting Empty Name:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error caught: " . $e->getMessage() . "\n";
}

// Test private scores
echo "\nTesting Private Scores:\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Access denied: " . $e->getMessage() . "\n";
}

// Test readonly student ID
echo "\nTesting Readonly Student ID:\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Modification denied: " . $e->getMessage() . "\n";
}
