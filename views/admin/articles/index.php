<?php
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Quản Lý Bài Viết</h2>
        <a href="index.php?controller=article&action=create" class="btn btn-success float-end">
            <i class="fas fa-plus"></i> Tạo Bài Viết Mới
        </a>
    </div>
    <div class="card-body">
        <form method="GET" action="index.php" class="mb-3">
            <input type="hidden" name="controller" value="article">
            <input type="hidden" name="action" value="index">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo tiêu đề" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                </div>
                <div class="col-md-4">
                    <select name="category_id" class="form-select">
                        <option value="0">Tất cả danh mục</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" <?php echo isset($_GET['category_id']) && $_GET['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Lọc</button>
                </div>
            </div>
        </form>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Hình Ảnh</th>
                    <th>Tiêu Đề</th>
                    <th>Danh Mục</th>
                    <th>Tác Giả</th>
                    <th>Ngày Tạo</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                    <tr>
                        <td><?php echo $article['id']; ?></td>
                        <td>
                            <?php if ($article['image']): ?>
                                <img src="<?php echo $article['image']; ?>" alt="Hình Ảnh Bài Viết" style="max-width: 100px; height: auto;">
                            <?php else: ?>
                                Không Có Hình
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($article['title']); ?></td>
                        <td><?php echo htmlspecialchars($article['category_name']); ?></td>
                        <td><?php echo htmlspecialchars($article['author']); ?></td>
                        <td><?php echo $article['created_at']; ?></td>
                        <td>
                            <a href="index.php?controller=article&action=edit&id=<?php echo $article['id']; ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i> Sửa
                            </a>
                            <a href="index.php?controller=article&action=delete&id=<?php echo $article['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa bài viết này?')">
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