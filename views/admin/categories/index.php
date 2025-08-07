<?php
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Quản Lý Danh Mục</h2>
        <a href="index.php?controller=category&action=create" class="btn btn-success float-end">
            <i class="fas fa-plus"></i> Tạo Danh Mục Mới
        </a>
    </div>
    <div class="card-body">
        <form method="GET" action="index.php" class="mb-3">
            <input type="hidden" name="controller" value="category">
            <input type="hidden" name="action" value="index">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo tên danh mục" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
                </div>
            </div>
        </form>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên Danh Mục</th>
                    <th>Ngày Tạo</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?php echo $category['id']; ?></td>
                    <td><?php echo htmlspecialchars($category['name']); ?></td>
                    <td><?php echo $category['created_at']; ?></td>
                    <td>
                        <a href="index.php?controller=category&action=edit&id=<?php echo $category['id']; ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Sửa
                        </a>
                        <a href="index.php?controller=category&action=delete&id=<?php echo $category['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa danh mục này?')">
                            <i class="fas fa-trash"></i> Xóa
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once 'views/admin/layouts/main.php';
?>