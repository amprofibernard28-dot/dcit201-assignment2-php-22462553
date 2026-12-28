<?php
declare(strict_types=1);
// Name: Bernard Amprofi | Student ID: 22462553 | Question 1

require_once __DIR__ . '/StudentRecord.php';

function result(bool $added): string
{
    return $added ? 'added' : 'rejected';
}

$record = new StudentRecord('22462553', '  Bernard Amprofi  ');
echo "Record: {$record->studentId} - {$record->getName()}\n";
echo 'Average with no scores: ' . $record->getAverage() . "\n";

echo 'DCIT 201, 82: ' . result($record->addScore('DCIT 201', 82)) . "\n";
echo 'DCIT 203, 76.5: ' . result($record->addScore('DCIT 203', 76.5)) . "\n";
echo 'MATH 223, 64: ' . result($record->addScore('MATH 223', 64)) . "\n";
echo 'UGRC 210, 105: ' . result($record->addScore('UGRC 210', 105)) . "\n";
echo 'UGRC 210, -1: ' . result($record->addScore('UGRC 210', -1)) . "\n";
echo 'DCIT 201 again: ' . result($record->addScore('DCIT 201', 90)) . "\n";
echo 'dcit201, 70: ' . result($record->addScore('dcit201', 70)) . "\n";

echo 'Courses: ' . $record->getCourseCount() . "\n";
echo 'Score for DCIT 203: ' . $record->getScore('DCIT 203') . "\n";
echo 'Average: ' . $record->getAverage() . "\n";

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: " . $record->getGrade($code) . "\n";
}

try {
    new StudentRecord('123', 'Ama');
} catch (InvalidArgumentException $e) {
    echo 'Bad ID: ' . $e->getMessage() . "\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name: ' . $e->getMessage() . "\n";
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo 'Reading $scores: ' . $e->getMessage() . "\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo 'Changing $studentId: ' . $e->getMessage() . "\n";
}
