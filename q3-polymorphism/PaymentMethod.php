<?php
// NAME: Josiah Nana Kwaku Nhyira Antwi
// ID: 22444852
// QUESTION 3

declare(strict_types = 1);

interface PaymentMethod {
    public function getName(): string;
    public function getFee(float $amount): float;
}

?>