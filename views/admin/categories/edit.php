<?php
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Sửa Danh Mục</h2>
    </div>
    <div class="card-body">
        <?php if (isset($error) && $error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if (isset($success) && $success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <form method="POST" action="index.php?controller=category&action=edit&id=<?php echo $category['id']; ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Tên Danh Mục</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Cập Nhật
            </button>
            <a href="index.php?controller=category&action=index" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Hủy
            </a>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once 'views/admin/layouts/main.php';
?>