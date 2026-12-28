<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q4(Abstraction-Exportable)*/

interface Exportable 
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}