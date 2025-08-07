<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảng Điều Khiển Quản Trị - Website Tin Tức</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
</head>
<body>
    <div class="d-flex">
        <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
            <h4 class="text-center">Bảng Điều Khiển</h4>
            <hr>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-white" href="index.php?controller=admin&action=index">
                        <i class="fas fa-home"></i> Tổng Quan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="index.php?controller=article&action=index">
                        <i class="fas fa-newspaper"></i> Bài Viết
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="index.php?controller=category&action=index">
                        <i class="fas fa-list"></i> Danh Mục
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="index.php?controller=comment&action=index">
                        <i class="fas fa-comments"></i> Bình Luận
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="index.php?controller=admin&action=logout">
                        <i class="fas fa-sign-out-alt"></i> Đăng Xuất
                    </a>
                </li>
            </ul>
        </div>
        <div class="flex-grow-1 p-4">
            <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                <div class="container-fluid">
                    <span class="navbar-brand">Xin chào, <?php echo $_SESSION['user_id']; ?></span>
                </div>
            </nav>
            <div class="container-fluid">
                <?php echo $content; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/admin.js"></script>
</body>
</html>