<?php
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class UserModel
{
    public $conn;
    public function __construct()
    {
        $this->conn = connectDB();
    }

    public function Register($data)
    {
        $sql = "INSERT INTO users (`username`, `password`, `email`) 
        VALUES (:username, :password, :email)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':username', ($data['username']));
        $stmt->bindParam(':password', ($data['password']));
        $stmt->bindParam(':email', ($data['email']));
        $stmt->execute();
        return $this->conn->lastInsertId();
    }
    public function Login($data)
    {
        $sql = "SELECT * FROM users where username = :username and password = :password limit 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':username', ($data['username']));
        $stmt->bindParam(':password', ($data['password']));
        $stmt->execute();
        return $stmt->fetch();
    }
}
