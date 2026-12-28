<?php
declare(strict_types=1);

/*Gyewohene Kristo-Fa Osei
22459795   
Q4(Abstraction - Timestampable Trait)
 */

trait Timestampable
{
    public function stamp(string $date): string
    {
        return sprintf("Generated on %s", $date);
    }
}