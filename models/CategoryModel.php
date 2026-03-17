<?php
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class CategoryModel
{
    public $conn;
    public function __construct()
    {
        $this->conn = connectDB();
    }
    // Viết lệnh lấy 1 sản phẩm
    public function getOneCategory($id)
    {
        $sql = "SELECT * FROM Categories where categories.id = :id ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Viết truy vấn danh sách danh mục
    public function getAllCategory()
    {
        $sql = "SELECT * FROM categories";
        $stmt = $this->conn->query($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Viết truy vấn thêm mới danh mục 
    public function AddCategoryModel($data)
    {
        $sql = 'INSERT INTO categories(`name`, `type`) VALUES (:name, :type)';
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':name', ($data['name']));
        $stmt->bindParam(':type', ($data['type']));
        $stmt->execute();
        return $this->conn->lastInsertId();
    }
    // Viết truy vấn xóa danh mục 
    public function deleteCategory($id)
    {
        $sql = "DELETE FROM `categories` WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    // Viết truy vấn sửa danh mục 
    public function UpdateCategory($data)
    {
        $sql = "UPDATE `categories` SET`name`=:name,
        `type`=:type WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        // $stmt->bindParam(':id', $id);
        $stmt->bindParam(':id', ($data['id']));
        $stmt->bindParam(':name', ($data['name']));
        $stmt->bindParam(':type', ($data['type']));
        $stmt->execute();
    }
}
