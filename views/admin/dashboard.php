<?php
ob_start();
require_once 'models/Article.php';
require_once 'models/Category.php';
require_once 'models/Comment.php';
$articleModel = new Article();
$categoryModel = new Category();
$commentModel = new Comment();
$articleCount = count($articleModel->getAll());
$categoryCount = count($categoryModel->getAll());
$commentCount = count($commentModel->getAll());
?>
<div class="card">
    <div class="card-body">
        <h2 class="card-title">Chào Mừng Đến Với Bảng Điều Khiển</h2>
        <p>Quản lý nội dung website tin tức của bạn tại đây.</p>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title">Tổng Bài Viết</h5>
                        <p class="card-text"><?php echo $articleCount; ?> bài viết</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">Tổng Danh Mục</h5>
                        <p class="card-text"><?php echo $categoryCount; ?> danh mục</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5 class="card-title">Tổng Bình Luận</h5>
                        <p class="card-text"><?php echo $commentCount; ?> bình luận</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Bài Viết</h5>
                        <a href="index.php?controller=article&action=index" class="btn btn-primary">Quản Lý</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Danh Mục</h5>
                        <a href="index.php?controller=category&action=index" class="btn btn-primary">Quản Lý</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Bình Luận</h5>
                        <a href="index.php?controller=comment&action=index" class="btn btn-primary">Quản Lý</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once 'views/admin/layouts/main.php';
?>