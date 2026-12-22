<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 4: Abstraction.

require_once __DIR__ .'/ReportExporter.php';

class CsvExporter extends ReportExporter{
    public function getFileExtension(): string {
        return 'csv';
    }
protected function formatHeader(array $columns): string{
    return $this->title . PHP_EOL . $this->joinCsvRow($columns);
}
protected function formatRow(array $row): string{
     return $this->joinCsvRow(array_values($row));
}
private function joinCsvRow(array $fields): string{
    $stream =fopen('php://temp', 'r+');
    fputcsv($stream, $fields);
    rewind($stream);
    $line = stream_get_contents($stream);
    fclose($stream);

    return rtrim((string) $line, "\r\n");
}
}