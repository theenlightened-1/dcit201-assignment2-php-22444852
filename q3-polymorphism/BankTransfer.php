<?php 
// NAME: Josiah Nana Kwaku Nhyira Antwi
// ID: 22444852
// QUESTION 3

declare(strict_types = 1);

class BankTransfer implements PaymentMethod {
    public function __construct(private string $bankName) {}

    public function getName(): string {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float {
        return 3.50;
    }
}

?>