<?php

class OrderController extends Controller
{
    public function index()
    {
        $orders = $this->model('Order')->getByUserId($_SESSION['user']['id']);
        $this->view('order/index', ['orders' => $orders]);
    }

    public function viewOrder($orderId)
    {
        $order = $this->model('Order')->getById($orderId);
        $this->view('order/view', ['order' => $order]);
    }
}