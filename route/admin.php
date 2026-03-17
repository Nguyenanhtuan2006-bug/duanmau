<?php

// Phân quyền 

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] != 'admin') {
        echo "Bạn không đủ trình:)))";
    } else {
        $action = $_GET['action'] ?? '/';
        // Để bảo bảo tính chất chỉ gọi 1 hàm Controller để xử lý request thì mình sử dụng match
        match ($action) {
            // Trang chủ
            '/' => (new AdminController())->Index(),
            'logout' => (new AdminController())->Logout(),
            'profile' => (new AdminController())->Profile(),


            // Sản phẩm 
            'addproduct' => (new AdminController())->AddProduct(),
            'additemproduct' => (new AdminController())->Additemproduct(),
            'listproduct' => (new AdminController())->ListProduct(),
            'deleteproduct' => (new AdminController())->DeleteProduct(),
            'updateproduct' => (new AdminController())->UpdateProduct(),
            'updateitemproduct' => (new AdminController())->Updateitemproduct(),

            // Danh mục 
            'addcategory' => (new AdminController())->AddCategory(),
            'listcategory' => (new AdminController())->ListCategory(),
            'deletecategory' => (new AdminController())->DeleteCategory(),
            'updatecategory' => (new AdminController())->UpdateCategory(),
            'updateitemcategory' => (new AdminController())->UpdateitemCategory(),
        };
    }
}
