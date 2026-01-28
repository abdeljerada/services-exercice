<?php

declare(strict_types=1);

namespace App\DTO;

class PercentagePromotion extends Promotion
{
    public function compute(float $initialPrice): float
    {
        // Validation : pourcentage entre 0 et 100
        if ($this->value < 0 || $this->value > 100) {
            return $initialPrice;
        }
        
        return $initialPrice * (1 - 0.01 * $this->value);
    }
}
