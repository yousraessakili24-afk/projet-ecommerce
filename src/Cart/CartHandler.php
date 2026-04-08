<?php

namespace App\Cart;

use App\Entity\Cart;
use App\Entity\CartItem;

class CartHandler
{
    public function handle(Cart $cart, CartInterface $strategy): Cart
    {
        return $strategy->getCart('cart');
    }
}
