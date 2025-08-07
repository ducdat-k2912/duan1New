<?php
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2>Quản Lý Bình Luận</h2>
    </div>
    <div class="card-body">
        <?php if (isset($success) && $success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nội Dung</th>
                    <th>Tác Giả</th>
                    <th>Bài Viết </th>
                    <th>Ngày Tạo</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($comments as $comment): ?>
                    <tr>
                        <td><?php echo $comment['id']; ?></td>
                        <td><?php echo htmlspecialchars(substr($comment['content'], 0, 50)) . (strlen($comment['content']) > 50 ? '...' : ''); ?></td>
                        <td><?php echo htmlspecialchars($comment['author_name']); ?></td>
                        <td><?php echo $comment['article_title']; ?></td>
                        <td><?php echo $comment['created_at']; ?></td>
                        <td>
                            <a href="index.php?controller=article&action=show&id=<?php echo $comment['article_id']; ?>" class="btn btn-info btn-sm" target="_blank">
                                <i class="fas fa-eye"></i> Xem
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