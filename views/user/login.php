<?php
require_once 'views/layouts/header.php';
require_once 'views/layouts/nav.php';
?>

<!-- Main Content Section Start -->
<div class="main-content--section pbottom--30">
    <div class="container">
        <div class="row">
            <div class="main--content col-md-8 col-md-offset-2" data-sticky-content="true">
                <div class="sticky-content-inner">
                    <div class="post--item post--single pd--30-0">
                        <div class="post--title">
                            <h2 class="h4">Đăng nhập</h2>
                        </div>
                        <div class="post--content">
                            <?php if (isset($error) && $error): ?>
                                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                            <?php endif; ?>
                            <?php if (isset($success) && $success): ?>
                                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                            <?php endif; ?>
                            <form action="index.php?controller=user&action=login" method="POST" data-form="validate">
                                <div class="form-group">
                                    <label for="username">Tên đăng nhập</label>
                                    <input type="text" name="username" id="username" class="form-control" placeholder="Nhập tên đăng nhập" required>
                                </div>
                                <div class="form-group">
                                    <label for="password">Mật khẩu</label>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Nhập mật khẩu" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Đăng nhập</button>
                                <p class="mt-3">Chưa có tài khoản? <a href="index.php?controller=user&action=register">Đăng ký ngay</a></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Main Content Section End -->

<?php
require_once 'views/layouts/footer.php';
?>