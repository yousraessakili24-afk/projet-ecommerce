<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Cart\CartInterface;
use App\Entity\Cart;
use App\Entity\CartItem;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartController extends AbstractController
{
    #[Route('/cart', name: 'app_cart')]
    public function index(
        #[Autowire(service: 'App\Cart\SessionCart')]
        CartInterface $cartStrategy
    ): Response
    {
        $handler = new CartHandler();
        $cart = $handler->handle(new Cart(), $cartStrategy);
        return $this->render('cart/index.html.twig', [
            'cart' => $cart,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function add(
        int $id,
        Request $request,
        ProductRepository $productRepository,
        #[Autowire(service: 'App\Cart\SessionCart')]
        CartInterface $cartStrategy
    ): Response
    {
        $product = $productRepository->find($id);
        $quantity = $request->request->getInt('quantity', 1);

        $cartItem = new CartItem();
        $cartItem->setProduct($product);
        $cartItem->setPrice($product->getSellPrice());
        $cartItem->setQuantity($quantity);

        $handler = new CartHandler();
        $cart = new Cart();
        $handler->handle($cart, $cartStrategy);
        $cartStrategy->add($cartItem, $cart);

        return $this->redirectToRoute('app_cart');
    }
}
