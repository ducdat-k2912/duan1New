<?php
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Sửa Bài Viết</h2>
    </div>
    <div class="card-body">
        <?php if (isset($error) && $error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if (isset($success) && $success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <form method="POST" action="index.php?controller=article&action=edit&id=<?php echo $article['id']; ?>" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Tiêu Đề</label>
                <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">Danh Mục</label>
                <select class="form-select" id="category_id" name="category_id" required>
                    <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>" <?php echo $category['id'] == $article['category_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Nội Dung</label>
                <textarea class="form-control" id="content" name="content" rows="10" required><?php echo htmlspecialchars($article['content']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Hình Ảnh</label>
                <?php if ($article['image']): ?>
                    <div class="mb-2">
                        <img src="<?php echo $article['image']; ?>" alt="Hình Ảnh Hiện Tại" style="max-width: 200px; height: auto;">
                    </div>
                    <input type="hidden" name="existing_image" value="<?php echo $article['image']; ?>">
                <?php endif; ?>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Cập Nhật
            </button>
            <a href="index.php?controller=article&action=index" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Hủy
            </a>
        </form>
    </div>
</div>
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('content');
</script>
<?php
$content = ob_get_clean();
require_once 'views/admin/layouts/main.php';
?>