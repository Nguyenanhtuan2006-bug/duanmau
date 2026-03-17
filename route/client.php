<?php
$action = $_GET['action'] ?? '/';

// Để bảo bảo tính chất chỉ gọi 1 hàm Controller để xử lý request thì mình sử dụng match

match ($action) {
    // Trang chủ
    '/' => (new HomeController())->Index(),
    'login' => (new HomeController())->Login(),
    'intro' => (new HomeController())->Intro(),
    'home' => (new HomeController())->Home(),
    'product' => (new HomeController())->Product(),
    'register' => (new HomeController())->Register(),
    'profile' => (new AdminController())->Profile(),

    //Các hành động chính của Trang chủ cần có 
    'addtocart' => (new HomeController())->AddToCart(),
    'shop' => (new HomeController())->Shop(),
    'detail' => (new HomeController())->Detail(),
    'updatecart' => (new HomeController())->Updatecart(),
    'deletecart' => (new HomeController())->Deletecart(),
};
