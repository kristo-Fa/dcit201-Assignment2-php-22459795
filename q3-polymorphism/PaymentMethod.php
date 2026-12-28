<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q3(Polymorphism-PaymentMethod)*/
interface PaymentMethod 
{ 
    public function getName(): string; 
    public function getFee(float $amount): float; 
}