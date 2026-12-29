<?php 
// NAME: Josiah Nana Kwaku Nhyira Antwi
// ID: 22444852
// QUESTION 4

declare(strict_types = 1);

trait Timestampable {
    public function stamp(string $date): string {
        return "Generated on {$date}";
    }
}

?>