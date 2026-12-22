<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 1: Encapsulation.

require_once __DIR__ . '/StudentRecord.php';

$student =new StudentRecord('22438775', 'Rania Akoto Boateng');
echo "Student: {$student->getName()} ({$student->studentId})\n";

//valid score being added
echo 'STAT 223: ' . ($student->addScore('STAT 223', 88.0) ? 'added' : 'rejected') . "\n";
echo 'DCIT 201: ' . ($student->addScore('DCIT 201', 80.0) ? 'added' : 'rejected') . "\n";
echo 'MATH 223: ' . ($student->addScore('MATH 223', 85.0) ? 'added' : 'rejected') . "\n";

//Things that should be rejected
echo 'Duplicate: ' . ($student->addScore('DCIT 201', 90.0) ? 'added' : 'rejected') . "\n";
echo 'Over 100:' . ($student->addScore('INFS 221', 112.0) ? 'added' : 'rejected') . "\n";
echo 'Bad code: ' . ($student->addScore('stat 223', 88.0) ? 'added' : 'rejected') . "\n";

//check average and grade.
echo 'STAT 223 score: ' . ($student->getScore('STAT 223') ??'none'). "\n";
echo 'Courses saved: ' . $student->getCourseCount() . "\n";
echo 'Average: ' . $student->getAverage(). "\n";
echo 'Grades -> STAT 223: ' . $student->getGrade('STAT 223')
.' , DCIT 201: ' . $student->getGrade('DCIT 201')
.' , MATH 223: ' . $student->getGrade('MATH 223')
.' , CBAS 210: ' . $student->getGrade('CBAS 210') . "\n";

//Course not being able to accessed from outside and Students Id cannot be changed.
try{
    $student->setName(' ');
}catch (InvalidArgumentException $e){
    echo 'Name guard:' .$e->getMessage() . "\n";
}
try{
    $scores = $student->scores;
    }catch (Error $e){
    echo 'Scores guard:' . $e->getMessage() ."\n";
    }

try{
    $student->studentId='99999999';
    }catch (Error $e){
    echo 'ID lock: ' .$e->getMessage() ."\n";
    }



