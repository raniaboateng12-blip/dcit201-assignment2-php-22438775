<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 1: Encapsulation.

class StudentRecord{
//Constructor.
public function __construct(
    public readonly string $studentId,
    private string $name
){
    if (strlen($studentId) !==8){
        throw new InvalidArgumentException('Invalid Student ID, must be 8.');
    }
    for ($i=0; $i<8; $i++){
        if ($studentId[$i] < '0' ||$studentId[$i] > '9'){
            throw new InvalidArgumentException('Invalid Student ID, must be 8.'); 
        }
    }

    //setName
$this->setName($name);
}
//Scores in private array, with course code and key.
/**@var array<string, float> */
private array $scores = [];



public function setName(string $name):void
{
    //trim the name and reject an empty name.
    $trimmed = trim($name);
    if ($trimmed === ''){
         throw new InvalidArgumentException('Student name cannot be empty.'); 
         }
$this->name =$trimmed;
}

public function getName(): string
{
    return  $this->name;
}

//addScore.
public function addScore(string $courseCode, float $score):bool
{
    if(array_key_exists($courseCode, $this->scores)){
        return false;
    }
    if(!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)){
        return false;
    }

if ($score < 0.0 || $score > 100.0 ){
    return false;
}
$this->scores[$courseCode]=$score;
return true;
}
// Add getscore, get average, getcoursecount.
public function getScore(string $courseCode): ?float
{
    return $this->scores[$courseCode]?? null; 
}
public function getCourseCount():int
{
    return count($this->scores);
}
public function getAverage():float
{
    if($this->scores === []){
        return 0.0;
    }
    return array_sum($this->scores) /count($this->scores);
}

//getter for grade.
public function getGrade(string $courseCode):string
{
    if (!array_key_exists($courseCode, $this->scores)){
        return 'N/A';
    }
    $score= $this->scores[$courseCode];
    return match (true){
       $score >= 80.0 => 'A',
       $score >= 75.0 => 'B+',
       $score >= 70.0 => 'B',
       $score >= 65.0 => 'C+',
       $score >= 60.0 => 'C',
       $score >= 55.0 => 'D+',
       $score >= 45.0 => 'E',
       default => 'F',
    };
}
}