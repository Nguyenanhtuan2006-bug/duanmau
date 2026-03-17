<?php
class AdminController
{
    public function Index()
    {
        $result = $this->modelCategory->getAllCategory();
        require_once './views/admin/listcategory.php';
    }
    // Khởi tạo 
    public $modelCategory;
    public $modelProduct;
    public function __construct()
    {
        $this->modelCategory = new CategoryModel();
        $this->modelProduct = new ProductModel();
    }
    // Đăng xuất
    public function Logout()
    {
        require_once './views/client/login.php';
    }
    // Thêm mới 
    public function AddCategory()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $type = $_POST['type'] ?? null;

            // Set mặc định chó mèo 
            if (stripos($name, 'chó') !== false) {
                $type = 1;
            } elseif (stripos($name, 'mèo') !== false) {
                $type = 2;
            } else {
                $type = 0;
            }
            $id = $this->modelCategory->AddCategoryModel([
                'name' => $name,
                'type' => $type
            ]);

            header('Location: ' . BASE_URL . '?mode=admin&action=listcategory');
            exit();
        } else {
            require_once './views/admin/addcategory.php';
        }
    }
    public function AddProduct()
    {
        $data_category = $this->modelCategory->getAllCategory();
        require_once './views/admin/addproduct.php';
    }
    // Profile 
    public function Profile()
    {
        require_once "./views/admin/profile.php";
    }

    // Danh sách
    public function ListCategory()
    {
        $result = $this->modelCategory->getAllCategory();
        require_once './views/admin/listcategory.php';
    }
    public function ListProduct()
    {
        $result = $this->modelProduct->getAllProduct();
        require_once './views/admin/listproduct.php';
    }
    // Thêm sửa
    public function Additemproduct()
    {


        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $image = null;
            if (isset($_FILES["image"]) && $_FILES["image"]['error'] == UPLOAD_ERR_OK) {
                $image = uploadFile($_FILES["image"], "uploads/imgproduct/");
            }
            $data = $_POST;
            $data['image'] = $image;
            $this->modelProduct->AddProductModel($data);

            header('Location: ' . BASE_URL . '?mode=admin&action=listproduct');
            exit();
        } else {
            require_once './views/admin/addproduct.php';
        }
    }
    public function Updateitemcategory()
    {
        $id = $_GET['id'];
        $data_category = $this->modelCategory->getOneCategory($id);
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $_POST;
            $this->modelCategory->UpdateCategory($data, $id);

            header('Location: ' . BASE_URL . '?mode=admin&action=listcategory');
            exit();
        } else {

            require_once "./views/admin/addcategory.php";
        }
    }
    public function Updateitemproduct()
    {
        $id = $_GET['id'];
        $data_product = $this->modelProduct->getOneProduct($id);
        $image = $data_product['image'];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            if (isset($_FILES["image"]) && $_FILES["image"]['error'] == UPLOAD_ERR_OK) {
                $image = uploadFile($_FILES["image"], "uploads/imgproduct/");
            }
            $data = $_POST;
            $data['image'] = $image;
            $this->modelProduct->UpdateProduct($data, $id);

            header('Location: ' . BASE_URL . '?mode=admin&action=listproduct');
            exit();
        } else {
            require_once './views/admin/addproduct.php';
        }
    }

    // Sửa
    public function UpdateCategory()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $datacate = [
                'id' => $_POST['id'],
                'name' => $_POST['name'],
                'type' => $_POST['type'],
            ];
            $this->modelCategory->UpdateCategory($datacate);
            header('Location: ' . BASE_URL . '?mode=admin&action=listcategory');
            exit;
        } else {
            $id = $_GET['id'];
            $data_category = $this->modelCategory->getOneCategory($id);
            require_once './views/admin/updatecategory.php';
        }
    }
    public function UpdateProduct()
    {
        $id = $_GET['id'];
        $data_category = $this->modelCategory->getAllCategory();
        $data_product = $this->modelProduct->getOneProduct($id);
        require_once './views/admin/updateproduct.php';
    }

    // Xóa
    public function DeleteProduct()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];

            $this->modelProduct->deleteProduct($id);

            header('Location: ' . BASE_URL . '?mode=admin&action=listproduct');
            exit();
        } else {
            header('Location: ' . BASE_URL . '?mode=admin&action=listproduct');
            exit();
        }
    }
    public function DeleteCategory()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];

            $this->modelCategory->deleteCategory($id);

            header('Location: ' . BASE_URL . '?mode=admin&action=listcategory');
            exit();
        } else {
            header('Location: ' . BASE_URL . '?mode=admin&action=listcategory');
            exit();
        }
    }
}
