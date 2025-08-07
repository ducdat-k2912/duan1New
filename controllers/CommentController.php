<?php
require_once 'models/Comment.php';
require_once 'models/Article.php';

class CommentController {
    private $commentModel;
    private $articleModel;

    public function __construct() {
        $this->commentModel = new Comment();
        $this->articleModel = new Article();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?controller=admin&action=login");
            exit;
        }
        $comments = $this->commentModel->getAll();
        require_once 'views/admin/comments/index.php';
    }

    public function create() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?controller=admin&action=login");
            exit;
        }
        $error = '';
        $success = '';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $article_id = (int)$_POST['article_id'];
            $user_id = $_SESSION['user_id'];
            $content = trim($_POST['content']);
            if (strlen($content) < 5) {
                $error = "Nội dung bình luận phải từ 5 ký tự";
            } else {
                $this->commentModel->create($article_id, $user_id, $content);
                $success = "Tạo bình luận thành công";
            }
        }
        $articles = $this->articleModel->getAll();
        require_once 'views/admin/comments/create.php';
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
            $content = trim($_POST['content']);
            if (strlen($content) < 5) {
                $error = "Nội dung bình luận phải từ 5 ký tự";
            } else {
                $this->commentModel->update($id, $content);
                $success = "Cập nhật bình luận thành công";
            }
        }
        $comment = $this->commentModel->getById($id);
        $articles = $this->articleModel->getAll();
        require_once 'views/admin/comments/edit.php';
    }

    public function delete() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?controller=admin&action=login");
            exit;
        }
        $id = $_GET['id'];
        $this->commentModel->delete($id);
        header("Location: index.php?controller=comment&action=index");
    }
}
?>