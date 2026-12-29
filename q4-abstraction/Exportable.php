<?php 
// NAME: Josiah Nana Kwaku Nhyira Antwi
// ID: 22444852
// QUESTION 4

declare(strict_types = 1);

interface Exportable {
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

?>