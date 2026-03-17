<?php
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class ProductModel
{
    public $conn;
    public function __construct()
    {
        $this->conn = connectDB();
    }
    // Viết lệnh lấy 1 sản phẩm
    public function getOneProduct($id)
    {
        $sql = "SELECT * FROM products WHERE id = :id ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // Viết truy vấn danh sách sản phẩm
    public function getAllProduct()
    {
        $sql = "SELECT * FROM `products`";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function AddProductModel($data)
    {
        
        $sql = 'INSERT INTO `products`(`name`, `price`, `description`, `image`, `category_id`)
        VALUES (:name, :price, :description, :image, :category_id)';
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':image', $data['image']);
        $stmt->bindParam(':category_id', $data['category_id']);
        $stmt->execute();
    }
    public function deleteProduct($id)
    {
        $sql = "DELETE FROM `products` WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    public function UpdateProduct($data, $id)
    {
       
        $sql = ' UPDATE `products` SET `name`= :name,`price` = :price,`description` = :description,
        `image` = :image,`category_id`= :category_id where id = :id ';
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':image', $data['image']);
        $stmt->bindParam(':category_id', $data['category_id']);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }
}
