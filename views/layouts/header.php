<?php
ob_start();
$loggedIn = isset($_SESSION['client_user_id']);
$username = isset($_SESSION['client_username']) ? $_SESSION['client_username'] : '';
?>

<!DOCTYPE html>
<html dir="ltr" lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tin Tức - Trang Chủ</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,600,700">
    <link rel="stylesheet" href="assets/client/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/client/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/client/css/fontawesome-stars-o.min.css">
    <link rel="stylesheet" href="assets/client/style.css">
    <link rel="stylesheet" href="assets/client/css/responsive-style.css">
    <link rel="stylesheet" href="assets/client/css/colors/theme-color-1.css" id="changeColorScheme">
    <link rel="stylesheet" href="assets/client/css/custom.css">
</head>

<body>
    <!-- Preloader Start -->
    <div id="preloader">
        <div class="preloader bg--color-1--b" data-preloader="1">
            <div class="preloader--inner"></div>
        </div>
    </div>
    <!-- Preloader End -->

    <!-- Wrapper Start -->
    <div class="wrapper">
        <!-- Header Section Start -->
        <header class="header--section header--style-1">
            <!-- Header Topbar Start -->
            <div class="header--topbar bg--color-2">
                <div class="container">
                    <div class="float--left float--xs-none text-xs-center">
                        <ul class="header--topbar-info nav">
                            <li><i class="fa fm fa-map-marker"></i>Việt Nam</li>
                            <li><i class="fa fm fa-mixcloud"></i>28<sup>0</sup>C</li>
                        </ul>
                    </div>

                    <div class="float--right float--xs-none text-xs-center">
                        <ul class="header--topbar-action nav">
                            <?php if ($loggedIn): ?>
                                <li><a href="#"><i class="fa fm fa-user-o"></i>Chào, <?php echo htmlspecialchars($username); ?> | <a href="index.php?controller=user&action=logout">Đăng xuất</a></a></li>
                            <?php else: ?>
                                <li><a href="index.php?controller=user&action=login"><i class="fa fm fa-user-o"></i>Đăng ký / Đăng nhập</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Header Topbar End -->

            <!-- Header Mainbar Start -->
            <div class="header--mainbar">
                <div class="container">
                    <div class="header--logo float--left float--sm-none text-sm-center">
                        <h1 class="h1">
                            <a href="index.php" class="btn-link">
                                Tin Tức
                            </a>
                        </h1>
                    </div>

                    <div class="header--ad float--right float--sm-none hidden-xs">
                        <a href="#">
                            <img src="assets/client/img/ads-assets/ad-728x90-01.jpg" alt="Quảng cáo">
                        </a>
                    </div>
                </div>
            </div>
            <!-- Header Mainbar End -->