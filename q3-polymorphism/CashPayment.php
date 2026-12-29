<?php 
// NAME: Josiah Nana Kwaku Nhyira Antwi
// ID: 22444852
// QUESTION 3

declare(strict_types = 1);

class CashPayment implements PaymentMethod {
    public function getName(): string {
        return "Cash";
    }

    public function getFee(float $amount): float {
        return 0.0;
    }
}

?>