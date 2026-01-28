<?php

declare(strict_types=1);

namespace App\Cart\Handler;

use App\DTO\Promotion as PromotionDTO;
use App\Cart\Persist\CartPersister;
use App\Cart\Promotion\Promotion;
use App\DTO\Cart;

final class CartHandler
{
    // Injection des dépendances via le constructeur
    public function __construct(
        private CartPersister $cartPersister,
        private Promotion $promotionApplier,
    ) {
    }

    /**
     * @param Cart $cart
     * @param PromotionDTO[] $promotions
     *
     * @return bool
     */
    public function handle(Cart $cart, array $promotions = []): bool
    {
        // Vérifie que toutes les promotions sont des instances de PromotionDTO
        foreach ($promotions as $promotion) {
            if (!$promotion instanceof PromotionDTO) {
                return false;
            }
        }

        // Applique les promotions avant la persistance
        foreach ($promotions as $promotion) {
            $this->promotionApplier->apply($promotion, $cart);
        }

        // Validation : prix positifs
        if ($cart->getTotalRawPrice() <= 0 || $cart->getTotalNetPrice() <= 0) {
            return false;
        }

        return $this->cartPersister->persist($cart);
    }
}
