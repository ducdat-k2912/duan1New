<?php
require_once 'models/Article.php';
require_once 'models/Category.php';
require_once 'models/Comment.php';

class ClientController
{
    private $articleModel;
    private $categoryModel;
    private $commentModel;

    public function __construct()
    {
        $this->articleModel = new Article();
        $this->categoryModel = new Category();
        $this->commentModel = new Comment();
    }

    public function index()
    {
        $category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';

        $categories = $this->categoryModel->getAll();
        $featuredArticles = $this->articleModel->getAll('', 0, 7);
        $categoryArticles = [];
        $categorySlugs = ['world-news', 'technology', 'finance', 'lifestyle'];
        foreach ($categorySlugs as $slug) {
            $category = $this->categoryModel->getBySlug($slug);
            $categoryArticles[$slug] = $category ? $this->articleModel->getAll('', $category['id'], 5) : [];
        }
        $articles = $this->articleModel->getAll($search, $category_id);

        require_once 'views/articles/index.php';
    }

    public function show()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $article = $this->articleModel->getById($id);
        $comments = $this->commentModel->getByArticleId($id);
        $categories = $this->categoryModel->getAll();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_SESSION['client_user_id']) || !$_SESSION['client_user_id']) {
                $error = "Vui lòng đăng nhập để bình luận";
            } else {
                $content = trim($_POST['content'] ?? '');
                if (strlen($content) < 5) {
                    $error = "Bình luận phải từ 5 ký tự";
                } else {
                    $this->commentModel->create($id, $_SESSION['client_user_id'], $content);
                    $success = "Bình luận đã được gửi";
                    $comments = $this->commentModel->getByArticleId($id);
                }
            }
        }

        if (!$article) {
            header("Location: index.php?controller=client&action=index");
            exit;
        }

        require_once 'views/articles/show.php';
    }

    public function category()
    {
        $category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
        $category = $this->categoryModel->getById($category_id);
        $articles = $category ? $this->articleModel->getAll('', $category_id) : [];

        if (!$category) {
            header("Location: index.php?controller=client&action=index");
            exit;
        }

        $categories = $this->categoryModel->getAll();
        require_once 'views/articles/category.php';
    }

    public function search()
    {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $articles = !empty($search) ? $this->articleModel->getAll($search) : [];

        $categories = $this->categoryModel->getAll();

        require_once 'views/articles/search.php';
    }
}
