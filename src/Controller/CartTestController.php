<?php

namespace App\Controller;

use App\Cart\Handler\CartHandler;
use App\DTO\Cart;
use App\DTO\PercentagePromotion;
use App\DTO\RegularPromotion;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class CartTestController extends AbstractController
{
    #[Route('/cart/test', name: 'app_cart_test')]
    public function test(CartHandler $cartHandler): JsonResponse
    {
        // Créer un panier de 1500 DH
        $cart = new Cart(1500.00);
        
        // Appliquer deux promotions
        $promotions = [
            new RegularPromotion(200.00),   // -200 DH
            new PercentagePromotion(10.00), // -10%
        ];
        
        // Gérer le panier
        $result = $cartHandler->handle($cart, $promotions);
        
        return $this->json([
            'success' => $result,
            'raw_price' => $cart->getTotalRawPrice(),
            'net_price' => $cart->getTotalNetPrice(),
            'applied_promotions' => count($cart->getAppliedPromotions()),
        ]);
    }
}
