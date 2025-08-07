<?php
session_start();
require_once 'config/database.php';
require_once 'models/Article.php';
require_once 'models/Category.php';
require_once 'models/Comment.php';
require_once 'controllers/UserController.php';

$controller = isset($_GET['controller']) ? $_GET['controller'] : 'client';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

$controllerFile = 'controllers/' . ucfirst($controller) . 'Controller.php';
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerClass = ucfirst($controller) . 'Controller';
    if (class_exists($controllerClass)) {
        $controllerInstance = new $controllerClass();
        if (method_exists($controllerInstance, $action)) {
            $controllerInstance->$action();
        } else {
            if ($controller === 'article' && $action === 'show') {
                $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
                $articleModel = new Article();
                $commentModel = new Comment();
                $article = $articleModel->getById($id);
                $comments = $commentModel->getByArticleId($id);
                $error = '';
                $success = '';
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    if (!isset($_SESSION['client_user_id'])) {
                        $error = "Vui lòng đăng nhập để bình luận";
                    } else {
                        $content = trim($_POST['content']);
                        if (strlen($content) < 5) {
                            $error = "Bình luận phải từ 5 ký tự";
                        } else {
                            $commentModel->create($id, $_SESSION['client_user_id'], $content);
                            $success = "Bình luận đã được gửi";
                            $comments = $commentModel->getByArticleId($id);
                        }
                    }
                }
                require_once 'views/articles/show.php';
            } else {
                echo "Hành động không tồn tại";
            }
        }
    } else {
        echo "Lớp controller không tồn tại";
    }
} else {
    echo "Controller không tồn tại";
}
