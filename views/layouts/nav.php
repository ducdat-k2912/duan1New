<?php
$categories = isset($categories) ? $categories : [];
$search = isset($_GET['search']) ? $_GET['search'] : '';
$categoryArticles = isset($categoryArticles) ? $categoryArticles : ['world-news' => []];
?>

<!-- Header Navbar Start -->
<div class="header--navbar style--1 navbar bd--color-1 bg--color-1" data-trigger="sticky">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#headerNav" aria-expanded="false" aria-controls="headerNav">
                <span class="sr-only">Chuyển đổi điều hướng</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
        </div>

        <div id="headerNav" class="navbar-collapse collapse float--left">
            <ul class="header--menu-links nav navbar-nav" data-trigger="hoverIntent">
                <li class="dropdown ">
                    <a href="index.php">Trang chủ</a>
                </li>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                        <li><a href="index.php?controller=client&action=category&category_id=<?php echo $category['id'] ?? ''; ?>"><?php echo htmlspecialchars($category['name'] ?? ''); ?></a></li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>

        <form action="index.php?controller=client&action=search" method="GET" class="float--right" data-form="validate">
            <input type="hidden" name="controller" value="client">
            <input type="hidden" name="action" value="search">
            <input type="search" name="search" placeholder="Tìm kiếm..." class="header--search-control form-control" value="<?php echo htmlspecialchars($search); ?>" required>
            <button type="submit" class="header--search-btn btn"><i class="header--search-icon fa fa-search"></i></button>
        </form>
    </div>
</div>
<!-- Header Navbar End -->

<style>
    .float--right {
        float: right;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .header--search-control {
        padding: 8px 12px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 25px;
        outline: none;
        width: 220px;
        transition: all 0.3s ease;
        background-color: white;
    }

    .header--search-control:focus {
        border-color: #90b7e0ff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
    }

    .header--search-btn {
        background-color: #007bff;
        border: none;
        padding: 8px 12px;
        border-radius: 50%;
        cursor: pointer;
        color: white;
        transition: background-color 0.3s ease;
    }

    .header--search-btn:hover {
        background-color: #0056b3;
    }

    .header--search-icon {
        font-size: 16px;
    }
</style>