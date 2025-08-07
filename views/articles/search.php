<?php
$categories = isset($categories) ? $categories : [];
$articles = isset($articles) ? $articles : [];
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
require_once 'views/layouts/header.php';
require_once 'views/layouts/nav.php';
?>

<div class="main-content--section py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="text-primary fw-bold mb-4">Kết quả tìm kiếm cho: "<?php echo htmlspecialchars($search_query); ?>"</h2>

                <?php if (!empty($search_query) && !empty($articles)): ?>
                    <div class="row g-4">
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
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php elseif (!empty($search_query)): ?>
                    <p class="text-center text-muted">Không tìm thấy bài viết nào với từ khóa "<?php echo htmlspecialchars($search_query); ?>"</p>
                <?php else: ?>
                    <p class="text-center text-muted">Vui lòng nhập từ khóa để tìm kiếm.</p>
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
                                    <a href="index.php?controller=client&action=category&category_id=<?php echo $cat['id']; ?>" class="text-decoration-none text-dark">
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