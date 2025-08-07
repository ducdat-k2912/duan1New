<?php
require_once 'config/database.php';

class Article
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll($search = '', $category_id = 0, $limit = 0)
    {
        $query = "SELECT a.*, c.name as category_name, u.username as author 
             FROM articles a 
             LEFT JOIN categories c ON a.category_id = c.id 
             LEFT JOIN users u ON a.user_id = u.id 
             WHERE 1=1";

        $params = [];

        if ($search) {
            $query .= " AND a.title LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        if ($category_id) {
            $query .= " AND a.category_id = :category_id";
            $params[':category_id'] = $category_id;
        }

        $query .= " ORDER BY a.created_at DESC";

        // ✅ Nối LIMIT trực tiếp (ép kiểu an toàn)
        if ($limit > 0) {
            $query .= " LIMIT " . (int)$limit;
        }

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getById($id)
    {
        $query = "SELECT a.*, c.name as category_name 
                 FROM articles a 
                 LEFT JOIN categories c ON a.category_id = c.id 
                 WHERE a.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($title, $content, $image, $category_id, $user_id)
    {
        $query = "INSERT INTO articles (title, content, image, category_id, user_id) 
                 VALUES (:title, :content, :image, :category_id, :user_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':user_id', $user_id);
        return $stmt->execute();
    }

    public function update($id, $title, $content, $image, $category_id)
    {
        $query = "UPDATE articles SET title = :title, content = :content, image = :image, category_id = :category_id 
                 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':category_id', $category_id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $query = "DELETE FROM articles WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
