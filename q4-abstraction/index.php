<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 4: Abstraction.
 
require_once __DIR__ .'/CsvExporter.php';
require_once __DIR__ .'/MarkdownExporter.php';
require_once __DIR__ .'/saveReport.php';

$scores = [
    ['Student' => 'Akousa Dampo', 'Lab 1' => 18, 'Lab 2' =>18],
    ['Student' => 'Akwasi Boateng', 'Lab 1' => 17, 'Lab 2' =>17],
    ['Student' => 'Akousa Dampo', 'Lab 1' => 16, 'Lab 2' =>19],
];

$date = '2026-12-08';

$csv = new CsvExporter('Lab Scores', $date);
$markdown= new MarkdownExporter('Lab Scores', $date);

echo "===CSV Export===" . PHP_EOL;
echo $csv->export($scores) . PHP_EOL . PHP_EOL;

echo "===Markdown Export===" . PHP_EOL;
echo $markdown->export($scores) . PHP_EOL . PHP_EOL;


$csvFile = saveReport($csv, $scores, 'lab-scores');
$mdFile = saveReport($markdown, $scores, 'lab-scores');

echo "Saved to: $csvFile" . PHP_EOL;
echo "Saved to: $mdFile" . PHP_EOL . PHP_EOL;

//to confirm that Reporter cannot be instantiated directly.
try{
    $test = new ReportExporter('Test', $date);
} catch (Error $e){
    echo "Error caught: " . $e->getMessage() .PHP_EOL;
}
