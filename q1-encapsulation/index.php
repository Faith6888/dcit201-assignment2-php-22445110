<?php
declare(strict_types=1);

// Faith Haruna
// 22445110
// Question 1 - Encapsulation

require_once 'StudentRecord.php';

try {
    $student = new StudentRecord("12345678", "John Mensah");

    echo "Student Name: " . $student->getName() . PHP_EOL;
    echo "Student ID: " . $student->studentId . PHP_EOL;

    echo "\n--- Adding Scores ---\n";

    var_dump($student->addScore("DCIT 201", 85));
    var_dump($student->addScore("MATH 201", 78));
    var_dump($student->addScore("STAT 201", 92));

    var_dump($student->addScore("DCIT 202", 105));

    var_dump($student->addScore("DCIT 201", 90));

    var_dump($student->addScore("dcit201", 80));

    echo "\n--- Academic Summary ---\n";

    echo "Course Count: " . $student->getCourseCount() . PHP_EOL;
    echo "Average: " . $student->getAverage() . PHP_EOL;

    echo "\n--- Grades ---\n";

    echo "DCIT 201: " . $student->getGrade("DCIT 201") . PHP_EOL;
    echo "MATH 201: " . $student->getGrade("MATH 201") . PHP_EOL;
    echo "STAT 201: " . $student->getGrade("STAT 201") . PHP_EOL;
    echo "DCIT 203: " . $student->getGrade("DCIT 203") . PHP_EOL;

    echo "\n--- Testing Exceptions ---\n";

    try {
        $student->setName(" ");
    } catch (InvalidArgumentException $e) {
        echo "Name Error: " . $e->getMessage() . PHP_EOL;
    }

    try {
        var_dump($student->scores);
    } catch (Error $e) {
        echo "Access Error: Cannot access private scores." . PHP_EOL;
    }

    try {
        $student->studentId = "87654321";
    } catch (Error $e) {
        echo "Readonly Error: Cannot change student ID." . PHP_EOL;
    }

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage();
}
