<?php

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = $_SESSION['cart'] ?? [];
        $this->view('checkout/index', ['cart' => $cart]);
    }

    public function confirmOrder()
    {
        $cart = $_SESSION['cart'] ?? [];
        if (!empty($cart)) {
            $orderId = $this->model('Order')->createOrder($cart);
            unset($_SESSION['cart']);
            $this->view('checkout/success', ['orderId' => $orderId]);
        } else {
            header('Location: /cart');
        }
    }
}