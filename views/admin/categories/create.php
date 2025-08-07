<?php
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Tạo Danh Mục Mới</h2>
    </div>
    <div class="card-body">
        <?php if (isset($error) && $error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if (isset($success) && $success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <form method="POST" action="index.php?controller=category&action=create">
            <div class="mb-3">
                <label for="name" class="form-label">Tên Danh Mục</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Tạo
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