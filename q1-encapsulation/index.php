<?php

require "StudentRecord.php";

$record = new StudentRecord("10912345", "Ama Mensah");

echo "STUDENT ACADEMIC RECORD\n";
echo "Student ID: " . $record->studentId . "\n";
echo "Name: " . $record->getName() . "\n";

echo "\nADDING SCORES\n";
echo str_pad("Test", 20) . str_pad("Course", 12) . str_pad("Score", 8) . "Result\n";

$tests = [
    ["Valid score", "DCIT 201", 85],
    ["Valid score", "MATH 223", 72],
    ["Valid score", "STAT 111", 58],
    ["Score above 100", "DCIT 203", 105],
    ["Duplicate course", "DCIT 201", 60],
    ["Bad course code", "dcit201", 60]
];

foreach ($tests as $test) {
    if ($record->addScore($test[1], $test[2])) {
        $result = "Added";
    } else {
        $result = "Rejected";
    }

    echo str_pad($test[0], 20) . str_pad($test[1], 12) . str_pad($test[2], 8) . $result . "\n";
}

echo "\nGRADES\n";
echo str_pad("Course", 12) . str_pad("Score", 12) . "Grade\n";

$courses = ["DCIT 201", "MATH 223", "STAT 111", "UGRC 110"];

foreach ($courses as $course) {
    $score = $record->getScore($course);

    if ($score === null) {
        $score = "Not added";
    }

    echo str_pad($course, 12) . str_pad($score, 12) . $record->getGrade($course) . "\n";
}

echo "\nSUMMARY\n";
echo "Number of courses: " . $record->getCourseCount() . "\n";
echo "Average score: " . $record->getAverage() . "\n";

echo "\nPROTECTION TESTS\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name: " . $e->getMessage() . "\n";
}

try {
    echo $record->scores["DCIT 201"];
} catch (Error $e) {
    echo "Reading \$scores: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = "11111111";
} catch (Error $e) {
    echo "Changing \$studentId: " . $e->getMessage() . "\n";
}co