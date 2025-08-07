<?php
require_once 'models/User.php';

class AdminController
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?controller=admin&action=login");
            exit;
        }
        require_once 'views/admin/dashboard.php';
    }

    public function login()
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $userModel = new User();
            $user = $userModel->getByUsername($username);
            if ($user && password_verify($password, $user['password']) && $user['role'] == 'admin') {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['admin'];
                header("Location: index.php?controller=admin&action=index");
                exit;
            } else {
                $error = "Tên đăng nhập hoặc mật khẩu không đúng";
            }
        }
        require_once 'views/admin/auth/login.php';
    }

    public function logout()
    {
        unset($_SESSION['user_id']);
        header("Location: index.php?controller=admin&action=login");
    }
}
