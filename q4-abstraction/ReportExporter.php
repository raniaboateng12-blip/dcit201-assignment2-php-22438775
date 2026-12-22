<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 4: Abstraction.
 
require_once __DIR__ .'/Exportable.php';
require_once __DIR__ .'/Timestampable.php';

abstract class ReportExporter implements Exportable{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date){
        $this->title = $title;
        $this->date = $date;
    }

    //abstract methods for formatHeader  and formatRow.
    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    //protected function for formatFooter.
protected function formatFooter(int $count): string{
    return 'Records: ' . $count . ' | ' . $this->stamp($this->date);
}

//final public function for export.
final public function export(array $rows): string {
    if(empty($rows)){
        return $this->title . "\n" . $this->formatFooter(0);
    }

    $columns = array_keys($rows[0]);
    $output =  $this->formatHeader($columns) .PHP_EOL;

    foreach($rows as $row){
       $output .=  $this->formatRow($row) .PHP_EOL;
    }

    $output .= $this->formatFooter(count($rows));

    return $output;
}
}