<?php
class HomeController
{
    public $modelUser;
    public $productModel;
    private $cartModel;

    public function __construct()
    {
        // ✅ Start session 1 lần duy nhất
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $this->modelUser = new UserModel();
        $this->productModel = new ProductModel();
        $this->cartModel = new CartModel();
    }

    // Trang chủ
    public function Index()
    {
        $data = $this->productModel->getAllProduct();
        require_once './views/client/home.php';
    }

    public function Intro()
    {
        require_once './views/client/intro.php';
    }

    public function Home()
    {
        $data = $this->productModel->getAllProduct();
        require_once './views/client/home.php';
    }

    public function Product()
    {
        $data = $this->productModel->getAllProduct();
        require_once './views/client/product.php';
    }

    // ================= REGISTER =================
    public function Register()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $id = $this->modelUser->Register($_POST);

            if ($id > 0) {
                header("Location: " . BASE_URL . "?action=login");
                exit();
            } else {
                echo "<script>alert('Đăng ký thất bại!')</script>";
            }
        }

        require_once "./views/client/register.php";
    }

    // ================= LOGIN =================
    public function Login()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $result = $this->modelUser->Login($_POST);

            // ❌ Sai tài khoản
            if (empty($result)) {
                echo "<script>
                    alert('Sai tài khoản hoặc mật khẩu!');
                    window.location.href='?action=login';
                </script>";
                exit();
            }

            // ✅ Lưu session
            $_SESSION['user'] = [
                'id' => $result['id'],
                'username' => $result['username'],
                'role' => $result['role'] ?? 'user'
            ];

            // ✅ Phân quyền
            if (isset($result['role']) && $result['role'] === 'admin') {
                header("Location: " . BASE_URL . "?mode=admin");
            } else {
                header("Location: " . BASE_URL . "?action=home");
            }
            exit();
        }

        require_once "./views/client/login.php";
    }

    // ================= LOGOUT =================
    public function Logout()
    {
        session_destroy();
        header("Location: " . BASE_URL . "?action=login");
        exit();
    }
    public function Profile()
    {
        require_once "./views/profile.php";
    }

    // ================= DETAIL =================
    public function Detail()
    {
        $id = $_GET['id'] ?? 0;

        if ($id <= 0) {
            header('Location: ' . BASE_URL);
            exit();
        }

        $result = $this->productModel->getOneProduct($id);

        if (empty($result)) {
            header('Location: ' . BASE_URL);
            exit();
        }

        $value = $result;
        require_once "./views/client/detail.php";
    }

    // ================= ADD TO CART (AJAX) =================
    public function AddToCart()
    {
        header('Content-type:application/json');

        $userid = $_SESSION['user']['id'] ?? 0;

        // ❌ chưa login
        if ($userid == 0) {
            echo json_encode([
                "status" => false,
                "message" => "Bạn cần đăng nhập"
            ]);
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $productid = $_POST['productid'];
            $quantity = $_POST['quantity'];

            $this->cartModel->AddToCart($userid, $productid, $quantity);

            $data = $this->cartModel->getAllProductInCart($userid);

            echo json_encode([
                "status" => true,
                "message" => "Thêm giỏ hàng thành công",
                "data" => $data
            ]);
            exit();
        }
    }

    // ================= CART =================
    public function Shop()
    {
        $userid = $_SESSION['user']['id'] ?? 0;

        if ($userid == 0) {
            header("Location: " . BASE_URL . "?action=login");
            exit();
        }

        $result = $this->cartModel->getAllProductInCart($userid);
        require_once "./views/client/cart.php";
    }

    // ================= DELETE CART =================
    public function Deletecart()
    {
        if (isset($_GET['id'])) {
            $this->cartModel->deletecart($_GET['id']);
        }

        header('Location: ' . BASE_URL . '?mode=client&action=shop');
        exit();
    }

    // ================= UPDATE CART =================
    public function Updatecart()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $cartid = $_POST['cartid'] ?? 0;
            $quantity = $_POST['quantity'] ?? 0;

            $this->cartModel->updatecart([
                'cartid' => $cartid,
                'quantity' => $quantity
            ]);

            header('Location: ' . BASE_URL . '?mode=client&action=shop');
            exit();
        }

        $id = $_GET['id'] ?? 0;

        if ($id <= 0) {
            header("Location:" . BASE_URL . "?mode=client&action=shop");
            exit();
        }

        $data = $this->cartModel->getOneCart($id);
        require_once './views/client/updatecart.php';
    }
}
