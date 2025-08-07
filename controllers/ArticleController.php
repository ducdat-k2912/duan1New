<?php
require_once 'models/Article.php';
require_once 'models/Category.php';

class ArticleController {
    private $articleModel;
    private $categoryModel;

    public function __construct() {
        $this->articleModel = new Article();
        $this->categoryModel = new Category();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?controller=admin&action=login");
            exit;
        }
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
        $articles = $this->articleModel->getAll($search, $category_id);
        $categories = $this->categoryModel->getAll();
        require_once 'views/admin/articles/index.php';
    }

    public function create() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?controller=admin&action=login");
            exit;
        }
        $error = '';
        $success = '';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $title = trim($_POST['title']);
            $content = trim($_POST['content']);
            $category_id = (int)$_POST['category_id'];
            $user_id = $_SESSION['user_id'];
            $image = null;

            if (strlen($title) < 5 || strlen($content) < 20) {
                $error = "Tiêu đề phải từ 5 ký tự và nội dung từ 20 ký tự";
            } else {
                if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                    $allowed = ['jpg', 'jpeg', 'png'];
                    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    if (in_array(strtolower($ext), $allowed) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {
                        $target_dir = "assets/uploads/";
                        if (!is_dir($target_dir)) {
                            mkdir($target_dir, 0777, true);
                        }
                        $image = $target_dir . uniqid() . '.' . $ext;
                        move_uploaded_file($_FILES['image']['tmp_name'], $image);
                    } else {
                        $error = "Hình ảnh không hợp lệ (chỉ chấp nhận jpg, jpeg, png, tối đa 2MB)";
                    }
                }
                if (!$error) {
                    $this->articleModel->create($title, $content, $image, $category_id, $user_id);
                    $success = "Tạo bài viết thành công";
                }
            }
        }
        $categories = $this->categoryModel->getAll();
        require_once 'views/admin/articles/create.php';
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
            $title = trim($_POST['title']);
            $content = trim($_POST['content']);
            $category_id = (int)$_POST['category_id'];
            $image = $_POST['existing_image'];

            if (strlen($title) < 5 || strlen($content) < 20) {
                $error = "Tiêu đề phải từ 5 ký tự và nội dung từ 20 ký tự";
            } else {
                if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                    $allowed = ['jpg', 'jpeg', 'png'];
                    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    if (in_array(strtolower($ext), $allowed) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {
                        $target_dir = "assets/uploads/";
                        if (!is_dir($target_dir)) {
                            mkdir($target_dir, 0777, true);
                        }
                        $image = $target_dir . uniqid() . '.' . $ext;
                        move_uploaded_file($_FILES['image']['tmp_name'], $image);
                    } else {
                        $error = "Hình ảnh không hợp lệ (chỉ chấp nhận jpg, jpeg, png, tối đa 2MB)";
                    }
                }
                if (!$error) {
                    $this->articleModel->update($id, $title, $content, $image, $category_id);
                    $success = "Cập nhật bài viết thành công";
                }
            }
        }
        $article = $this->articleModel->getById($id);
        $categories = $this->categoryModel->getAll();
        require_once 'views/admin/articles/edit.php';
    }

    public function delete() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?controller=admin&action=login");
            exit;
        }
        $id = $_GET['id'];
        $this->articleModel->delete($id);
        header("Location: index.php?controller=article&action=index");
    }
}
?>