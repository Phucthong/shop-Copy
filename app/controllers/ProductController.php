<?php

class ProductController extends Controller
{
    public function index()
    {
        $products = $this->model('Product')->getAll();
        $this->view('product/index', ['products' => $products]);
    }

    public function viewProduct($id)
    {
        $product = $this->model('Product')->getById($id);
        $this->view('product/view', ['product' => $product]);
    }
}