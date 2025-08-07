<?php
require_once 'config/database.php';

class User
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Lấy tất cả người dùng
     * @return array Danh sách người dùng
     */
    public function getAll()
    {
        $query = "SELECT * FROM users";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy thông tin người dùng theo tên đăng nhập
     * @param string $username Tên đăng nhập
     * @return array|null Thông tin người dùng hoặc null nếu không tìm thấy
     */
    public function getByUsername($username)
    {
        $query = "SELECT * FROM users WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Tạo tài khoản người dùng mới
     * @param string $username Tên đăng nhập
     * @param string $password Mật khẩu đã mã hóa
     * @param string|null $email Email của người dùng (tùy chọn)
     * @return bool True nếu tạo thành công, False nếu thất bại
     */
    public function create($username, $password, $email = null)
    {
        $query = "INSERT INTO users (username, password, email, role) 
                 VALUES (:username, :password, :email, 'user')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR | PDO::PARAM_NULL);
        return $stmt->execute();
    }

    /**
     * Lấy thông tin người dùng theo ID
     * @param int $id ID của người dùng
     * @return array|null Thông tin người dùng hoặc null nếu không tìm thấy
     */
    public function getById($id)
    {
        $query = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Kiểm tra xem tên đăng nhập đã tồn tại chưa
     * @param string $username Tên đăng nhập
     * @return bool True nếu tên đăng nhập đã tồn tại, False nếu chưa
     */
    public function usernameExists($username)
    {
        $query = "SELECT COUNT(*) as count FROM users WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }
}
