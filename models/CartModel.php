<?php
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class CartModel
{
    public $conn;
    public function __construct()
    {
        $this->conn = connectDB();
    }

    // Viết hàm kiểm tra user có giỏ hàng chưa 
    public function FindCartbyUser($userid)
    {
        $sql = "SELECT * FROM `cart` where userid = :userid";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(array('userid' => $userid));
        $result = $stmt->fetch();
        if (empty($result)) {
            return 0;
        } else {
            return $result['id'];
        }
    }
    public function AddToCart($userid, $productid, $quantity = 1)
    {
        // Kiểm tra giỏ hàng có User chưa 
        $cartid = $this->FindCartbyUser($userid);
        if ($cartid == 0) {
            $sql = "INSERT INTO `cart`(`userid`) VALUES (:userid)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute(array('userid' => $userid));
            $cartid = $this->conn->lastInsertId();
        }
        // Lúc này có cartid rồi
        if ($cartid > 0) {
            $sql = "SELECT * FROM `cartdetail` where cartid = :cartid and productid = :productid";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute(array('cartid' => $cartid, 'productid' => $productid));
            $result = $stmt->fetch();
            if (empty($result)) {
                $sqlinsert = "INSERT INTO `cartdetail`(`cartid`, `productid`, `quantity`) 
                VALUES (:cartid,:productid,:quantity)";
                $stmtinsert = $this->conn->prepare($sqlinsert);
                $stmtinsert->execute(array('cartid' => $cartid, 'productid' => $productid, 'quantity' => $quantity));
            } else {
                // Cập nhật số lượng cho sản phẩm
                $idcartdetail = $result['id'];
                $sqlud = "UPDATE `cartdetail` SET quantity = :quantity where id=:id";
                $stmtud = $this->conn->prepare($sqlud);
                $stmtud->execute(array('id' => $idcartdetail, 'quantity' => $result['quantity'] + $quantity));
            }
        }
    }
    // Giỏ  hàng
    public function getAllProductInCart($userid)
    {
        $sql = "SELECT c.id AS id, c.cartid, p.id AS productid, p.name, p.image, p.price, c.quantity
            FROM cartdetail c
            LEFT JOIN products p ON p.id = c.productid
            LEFT JOIN cart ON cart.id = c.cartid
            WHERE cart.userid = :userid";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(array('userid' => $userid));
        return $stmt->fetchAll();
    }
    // Danh sách giỏ hàng 
    public function deletecart($id)
    {
        $sql = "DELETE FROM `cartdetail` WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    public function updatecart($datacart)
    {
        $sql = "UPDATE `cartdetail` SET 
        `quantity`=:quantity WHERE id = :cartid";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':cartid', ($datacart['cartid']));
        $stmt->bindParam(':quantity', ($datacart['quantity']));
        $stmt->execute();
    }
    // Lấy 1 sản phẩm
    public function getOneCart($id)
    {
        $sql = "SELECT c.id AS id, c.quantity, c.cartid, p.id AS productid, p.name, p.price, p.image
            FROM cartdetail c
            JOIN products p ON p.id = c.productid
            WHERE c.id = :id ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
