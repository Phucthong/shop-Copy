<?php

class CartController extends Controller
{
    public function index()
    {
        $cart = $_SESSION['cart'] ?? [];
        $this->view('cart/index', ['cart' => $cart]);
    }

    public function addToCart($productId)
    {
        $product = $this->model('Product')->getById($productId);
        if ($product) {
            $_SESSION['cart'][$productId] = $product;
        }
        header('Location: /cart');
    }

    public function removeFromCart($productId)
    {
        unset($_SESSION['cart'][$productId]);
        header('Location: /cart');
    }
}