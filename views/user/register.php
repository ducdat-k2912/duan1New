<!-- views/user/register.php -->
<?php
require_once 'views/layouts/header.php';
require_once 'views/layouts/nav.php';
?>

<div class="main-content--section pbottom--30">
    <div class="container">
        <div class="row">
            <div class="main--content col-md-8 col-md-offset-2" data-sticky-content="true">
                <div class="sticky-content-inner">
                    <div class="post--item post--single pd--30-0">
                        <div class="post--title">
                            <h2 class="h4">Đăng ký</h2>
                        </div>
                        <div class="post--content">
                            <?php if (isset($error) && $error): ?>
                                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                            <?php endif; ?>
                            <?php if (isset($success) && $success): ?>
                                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                            <?php endif; ?>
                            <form action="index.php?controller=user&action=register" method="POST" data-form="validate">
                                <div class="form-group">
                                    <label for="username">Tên đăng nhập</label>
                                    <input type="text" name="username" id="username" class="form-control" placeholder="Nhập tên đăng nhập" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" id="email" class="form-control" placeholder="Nhập email" required>
                                </div>
                                <div class="form-group">
                                    <label for="password">Mật khẩu</label>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Nhập mật khẩu" required>
                                </div>
                                <div class="form-group">
                                    <label for="confirm_password">Xác nhận mật khẩu</label>
                                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Xác nhận mật khẩu" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Đăng ký</button>
                                <p class="mt-3">Đã có tài khoản? <a href="index.php?controller=user&action=login">Đăng nhập ngay</a></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'views/layouts/footer.php';
?>