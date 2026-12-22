<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 4: Abstraction.

interface Exportable {
    public function export(array $rows): string;
     public function getFileExtension(): string;
}