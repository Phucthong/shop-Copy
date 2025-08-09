<?php
$routes = [
    '/' => 'HomeController@index',
    '/products' => 'ProductController@index',
    '/cart' => 'CartController@index',
    '/checkout' => 'CheckoutController@index',
    '/login' => 'AuthController@login',
    '/register' => 'AuthController@register',
    '/contact' => 'ContactController@index',
    '/orders' => 'OrderController@index',

    // Admin
    '/admin' => 'AdminController@index',
    '/admin/users' => 'UserController@index',
    '/admin/roles' => 'RoleController@index',
    '/admin/categories' => 'CategoryController@index',
    '/admin/products' => 'AdminProductController@index',
    '/admin/orders' => 'AdminOrderController@index',
    '/admin/feedback' => 'FeedbackController@index',
];
