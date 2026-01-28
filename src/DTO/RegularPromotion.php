<?php

declare(strict_types=1);

namespace App\DTO;

class RegularPromotion extends Promotion
{
    public function compute(float $initialPrice): float
    {
        // Validation : la promotion ne peut pas dépasser le prix initial
        if ($this->value > $initialPrice) {
            return 0.00;
        }
        
        // Validation : valeur positive
        if ($this->value < 0) {
            return $initialPrice;
        }
        
        return $initialPrice - $this->value;
    }
}
