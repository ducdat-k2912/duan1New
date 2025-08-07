<?php
require_once 'models/User.php';
require_once 'models/Category.php';
require_once 'models/Article.php';

class UserController
{
    private $userModel;
    private $categoryModel;
    private $articleModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->categoryModel = new Category();
        $this->articleModel = new Article();
    }

    public function login()
    {
        $error = '';
        $success = '';
        $categories = $this->categoryModel->getAll();
        $categoryArticles = [];
        $worldNewsCategory = $this->categoryModel->getBySlug('world-news');
        $categoryArticles['world-news'] = $worldNewsCategory ? $this->articleModel->getAll('', $worldNewsCategory['id'], 5) : [];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if (empty($username) || empty($password)) {
                $error = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu";
            } else {
                $user = $this->userModel->getByUsername($username);
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['client_user_id'] = $user['id'];
                    $_SESSION['client_username'] = $user['username'];
                    $success = "Đăng nhập thành công! Đang chuyển hướng...";
                    header("Refresh: 2; url=index.php");
                } else {
                    $error = "Tên đăng nhập hoặc mật khẩu không đúng";
                }
            }
        }

        require_once 'views/user/login.php';
    }

    public function register()
    {
        $error = '';
        $success = '';
        $categories = $this->categoryModel->getAll();
        $categoryArticles = [];
        $worldNewsCategory = $this->categoryModel->getBySlug('world-news');
        $categoryArticles['world-news'] = $worldNewsCategory ? $this->articleModel->getAll('', $worldNewsCategory['id'], 5) : [];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $confirm_password = trim($_POST['confirm_password'] ?? '');
            $email = trim($_POST['email'] ?? '');

            if (empty($username) || empty($password) || empty($confirm_password) || empty($email)) {
                $error = "Vui lòng nhập đầy đủ thông tin";
            } elseif ($password !== $confirm_password) {
                $error = "Mật khẩu xác nhận không khớp";
            } elseif (strlen($password) < 6) {
                $error = "Mật khẩu phải có ít nhất 6 ký tự";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Email không hợp lệ";
            } elseif ($this->userModel->usernameExists($username)) {
                $error = "Tên đăng nhập đã tồn tại";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                if ($this->userModel->create($username, $hashedPassword, $email)) {
                    $success = "Đăng ký thành công! Vui lòng đăng nhập.";
                    header("Refresh: 2; url=index.php?controller=user&action=login");
                } else {
                    $error = "Đăng ký thất bại. Vui lòng thử lại.";
                }
            }
        }

        require_once 'views/user/register.php';
    }

    public function logout()
    {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
