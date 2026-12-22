<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 4: Abstraction.

require_once __DIR__ .'/ReportExporter.php';

class MarkdownExporter extends ReportExporter{
    public function getFileExtension(): string {
        return 'md';
    }
protected function formatHeader(array $columns): string{
    $heading = '## ' .$this->title;
    $headingLine = ' | ' .implode(' | ', $columns) . '|';
    $divider = ' | ' .implode(' | ', array_fill(0, count($columns), '---')) . '|';

    return $heading . PHP_EOL . PHP_EOL . $headingLine . PHP_EOL .  $divider;
}
  
protected function formatRow(array $row): string{
 $values = array_map('strval', array_values($row));
 return ' | ' . implode(' | ', $values) . '|';
}
}