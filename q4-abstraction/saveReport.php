<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 4: Abstraction.

require_once __DIR__ .'/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string {
    $folder = __DIR__ . '/output';

    if(!is_dir($folder)){
        mkdir($folder, 0755, true);
    }

    $ext = $e->getFileExtension();
    $fullPath = $folder . '/' .$basename . '.'. $ext;
    $reportText = $e->export($rows);

    file_put_contents($fullPath, $reportText .PHP_EOL);

    return'q4-abstraction/output/' . $basename .'.'. $ext;
}
