<?php
$categories = isset($categories) ? $categories : [];
$articles = isset($articles) ? $articles : [];
$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$category_name = $category['name'] ?? 'Danh mục không xác định';
require_once 'views/layouts/header.php';
require_once 'views/layouts/nav.php';
?>

<div class="main-content--section py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="text-primary fw-bold mb-4"><?php echo htmlspecialchars($category_name); ?></h2>

                <?php if (!empty($articles)): ?>
                    <div class="row  g-4">
                        <?php foreach ($articles as $article): ?>
                            <div class="col-12 col-md-6">
                                <div class="card h-100 shadow-sm">
                                    <img src="<?php echo htmlspecialchars($article['image'] ?? ''); ?>" class="card-img-top img-fluid" alt="<?php echo htmlspecialchars($article['title'] ?? ''); ?>" style="max-height: 200px; object-fit: cover;">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($article['title'] ?? ''); ?></h5>
                                        <p class="card-text text-muted"><small><?php echo htmlspecialchars($article['created_at'] ?? ''); ?></small></p>
                                        <a href="index.php?controller=client&action=show&id=<?php echo $article['id']; ?>" class="btn btn-primary btn-sm">Xem chi tiết</a>
                                    </div>
                                </div>
                                <br>

                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-center text-muted">Không có bài viết nào trong danh mục này.</p>
                <?php endif; ?>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h4 class="mb-0">Danh mục</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <?php foreach ($categories as $cat): ?>
                                <li class="list-group-item">
                                    <a href="index.php?controller=client&action=category&category_id=<?php echo $cat['id']; ?>" class="text-decoration-none text-dark <?php echo $category_id == $cat['id'] ? 'fw-bold' : ''; ?>">
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'views/layouts/footer.php';
?>