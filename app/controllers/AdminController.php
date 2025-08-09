<?php

class AdminController extends Controller
{
    public function index()
    {
        $this->view('admin/dashboard');
    }

    public function manageProducts()
    {
        $products = $this->model('Product')->getAll();
        $this->view('admin/products', ['products' => $products]);
    }

    public function manageOrders()
    {
        $orders = $this->model('Order')->getAll();
        $this->view('admin/orders', ['orders' => $orders]);
    }
}