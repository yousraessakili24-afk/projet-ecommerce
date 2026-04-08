<?php

namespace App\Cart;

use App\Entity\Cart;
use App\Entity\CartItem;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    public function __construct(private RequestStack $requestStack)
    {
    }

    private function getSession()
    {
        return $this->requestStack->getSession();
    }

    public function add(CartItem $item, Cart $cart): Cart
    {
        $cartItems = $this->getSession()->get('cart', []);
        $productId = $item->getProduct()->getId();
        if (isset($cartItems[$productId])) {
            $cartItems[$productId]['quantity'] += $item->getQuantity();
        } else {
            $cartItems[$productId] = [
                'product_id' => $productId,
                'title' => $item->getProduct()->getTitle(),
                'price' => $item->getPrice(),
                'quantity' => $item->getQuantity(),
            ];
        }
        $this->getSession()->set('cart', $cartItems);
        return $cart;
    }

    public function remove(CartItem $item, Cart $cart): Cart
    {
        $cartItems = $this->getSession()->get('cart', []);
        unset($cartItems[$item->getProduct()->getId()]);
        $this->getSession()->set('cart', $cartItems);
        return $cart;
    }

    public function getCart(string $identifier): Cart
    {
        $cart = new Cart();
        $cartItems = $this->getSession()->get('cart', []);
        foreach ($cartItems as $item) {
            $cartItem = new CartItem();
            $cartItem->setPrice($item['price']);
            $cartItem->setQuantity($item['quantity']);
            $cartItem->setTitle($item['title']);
            $cart->addCartItem($cartItem);
        }
        return $cart;
    }

    public function clearCart(string $identifier): void
    {
        $this->getSession()->remove('cart');
    }
}
