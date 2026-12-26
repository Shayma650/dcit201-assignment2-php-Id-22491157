<?php
declare(strict_types=1);

    // Name: Shaimawu Naagapugu Ibrahim
    // Student ID: 22491157
    // Question: 1 - Encapsulation

    require_once 'StudentRecord.php';

    echo "\n\n   STUDENT ACADEMIC RECORD TEST\n";
    echo "====================================\n\n";

    try {
        $record = new StudentRecord("22491157", "Shaimawu Naagapugu Ibrahim");

        echo "Student: " . $record->getName() . "\n";
        echo "Student ID: " . $record->studentId . "\n\n";

        // Test valid score additions
        echo "--- Adding Valid Scores ---\n";

        var_dump($record->addScore("DCIT 201", 85.0));
        var_dump($record->addScore("DCIT 202", 76.0));
        var_dump($record->addScore("DCIT 203", 68.0));
        var_dump($record->addScore("DCIT 204", 42.0));

        // Test invalid score
        echo "\n--- Testing Invalid Score ---\n";
        var_dump($record->addScore("DCIT 205", 105.0));

        // Test duplicate course
        echo "\n--- Testing Duplicate Course ---\n";
        var_dump($record->addScore("DCIT 201", 90.0));

        // Test badly formatted course code
        echo "\n--- Testing Invalid Course Code ---\n";
        var_dump($record->addScore("dcit 206", 75.0));

        // Display academic statistics
        echo "\n--- Academic Statistics ---\n";

        echo "Course Count: " . $record->getCourseCount() . "\n";
        echo "Average Score: " . $record->getAverage() . "\n";

        // Display grades
        echo "\n--- Course Grades ---\n";

        $courses = [
            "DCIT 201",
            "DCIT 202",
            "DCIT 203",
            "DCIT 204",
            "DCIT 299"
        ];

        foreach ($courses as $course) {
            echo $course . ": " . $record->getGrade($course) . "\n";
        }

        // Test empty name rejection
        echo "\n--- Testing Empty Name ---\n";

        try {
            $record->setName("   ");
        } catch (InvalidArgumentException $e) {
            echo "Rejected: " . $e->getMessage() . "\n";
        }

        // Test private property access
        echo "\n--- Testing Private Property ---\n";

        try {
            var_dump($record->scores);
        } catch (Error $e) {
            echo "Access denied: " . $e->getMessage() . "\n";
        }

        // Test readonly property modification
        echo "\n--- Testing Readonly Student ID ---\n";

        try {
            $record->studentId = "87654321";
        } catch (Error $e) {
            echo "Modification denied: " . $e->getMessage() . "\n";
        }
    } catch (Throwable $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }

    echo "\n====================================\n";
    echo "       TESTING COMPLETED\n\n";

?>