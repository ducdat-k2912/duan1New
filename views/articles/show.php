<?php
$categories = $categories ?? [];
require_once 'views/layouts/header.php';
require_once 'views/layouts/nav.php';
?>

<div class="main-content--section py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <!-- Bài viết -->
            <div class="col-lg-9">
                <article class="bg-white p-4 rounded shadow-sm mb-4">
                    <h1 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($article['title'] ?? ''); ?></h1>
                    <p class="text-muted small"><i class="fa fa-calendar-alt me-1"></i> <?php echo htmlspecialchars($article['created_at'] ?? ''); ?></p>
                    <?php if (!empty($article['image'])): ?>
                        <img src="<?php echo htmlspecialchars($article['image']); ?>" class="img-fluid rounded my-3 shadow-sm" style="max-height: 450px; object-fit: cover; width: 100%;" alt="Ảnh bài viết">
                    <?php endif; ?>
                    <div class="fs-6 lh-lg text-dark">
                        <?php echo nl2br(htmlspecialchars($article['content'] ?? '')); ?>
                    </div>
                </article>

                <!-- Bình luận -->
                <section class="bg-white p-4 rounded shadow-sm">
                    <h4 class="mb-4 border-bottom pb-2 text-primary">Bình luận</h4>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>

                    <!-- Form bình luận -->
                    <form action="index.php?controller=client&action=show&id=<?php echo $id; ?>" method="POST" class="mb-4">
                        <div class="form-floating mb-3">
                            <textarea name="content" class="form-control border rounded-3 shadow-sm" placeholder="Viết bình luận..." id="floatingComment" style="height: 120px" required></textarea>
                            <label for="floatingComment">Viết bình luận của bạn...</label>
                        </div>
                        <button type="submit" class="btn btn-primary px-4"><i class="fa fa-paper-plane me-1"></i> Gửi</button>
                    </form>

                    <!-- Danh sách bình luận -->
                    <?php if (!empty($comments)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($comments as $comment): ?>
                                <div class="list-group-item py-3 border-start border-4 border-primary bg-light rounded mb-2">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0 text-dark"><?php echo htmlspecialchars($comment['author_name'] ?? 'Ẩn danh'); ?></h6>
                                        <small class="text-muted"><?php echo htmlspecialchars($comment['created_at'] ?? ''); ?></small>
                                    </div>
                                    <p class="mb-0 text-dark"><?php echo nl2br(htmlspecialchars($comment['content'] ?? '')); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">Chưa có bình luận nào.</p>
                    <?php endif; ?>
                </section>
            </div>

            <!-- Sidebar danh mục -->
            <div class="col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white text-center">
                        <h6 class="mb-0"><i class="fa fa-folder-open me-2"></i>Danh mục</h6>
                    </div>
                    <div class="card-body p-3">
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($categories as $cat): ?>
                                <li class="mb-2">
                                    <a href="index.php?controller=client&action=category&category_id=<?php echo $cat['id']; ?>"
                                        class="btn btn-outline-secondary w-100 text-start <?php echo (isset($_GET['category_id']) && $_GET['category_id'] == $cat['id']) ? 'active btn-primary text-white' : ''; ?>">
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

<?php require_once 'views/layouts/footer.php'; ?>