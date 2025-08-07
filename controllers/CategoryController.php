<?php
require_once 'models/Category.php';

class CategoryController {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new Category();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?controller=admin&action=login");
            exit;
        }
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $categories = $this->categoryModel->getAll($search);
        require_once 'views/admin/categories/index.php';
    }

    public function create() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?controller=admin&action=login");
            exit;
        }
        $error = '';
        $success = '';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            if (strlen($name) < 3) {
                $error = "Tên danh mục phải từ 3 ký tự";
            } else {
                $this->categoryModel->create($name);
                $success = "Tạo danh mục thành công";
            }
        }
        require_once 'views/admin/categories/create.php';
    }

    public function edit() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?controller=admin&action=login");
            exit;
        }
        $id = $_GET['id'];
        $error = '';
        $success = '';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            if (strlen($name) < 3) {
                $error = "Tên danh mục phải từ 3 ký tự";
            } else {
                $this->categoryModel->update($id, $name);
                $success = "Cập nhật danh mục thành công";
            }
        }
        $category = $this->categoryModel->getById($id);
        require_once 'views/admin/categories/edit.php';
    }

    public function delete() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?controller=admin&action=login");
            exit;
        }
        $id = $_GET['id'];
        $this->categoryModel->delete($id);
        header("Location: index.php?controller=category&action=index");
    }
}
?>