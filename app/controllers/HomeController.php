<?php

class HomeController extends Controller
{
    public function index()
    {
        $products = $this->model('Product')->getFeatured();
        $this->view('home/index', ['products' => $products]);
    }
}