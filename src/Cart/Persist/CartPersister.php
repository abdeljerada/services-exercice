<?php

declare(strict_types=1);

namespace App\Cart\Persist;

use App\DTO\Cart;
use App\DTO\Promotion as PromotionDTO;

class CartPersister
{
    /**
     * @param Cart $cart
     * @param PromotionDTO[] $promotions
     *
     * @return bool
     */
    public function persist(Cart $cart, array $promotions = []): bool
    {
        // Simule la persistance en base de données
        // En réalité, on enregistrerait le panier en DB/Session/API
        
        // Logique fictive : si le prix net est négatif, on ne persiste pas
        if ($cart->getTotalNetPrice() < 0) {
            return false;
        }
        
        // Simulation d'une sauvegarde réussie
        return true;
    }
}
