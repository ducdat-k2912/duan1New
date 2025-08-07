<?php
require_once 'views/layouts/header.php';
require_once 'views/layouts/nav.php';
?>

<!-- News Ticker Start -->
<div class="news--ticker">
    <div class="container">
        <div class="news-updates--list" data-marquee="true">
            <ul class="nav">
                <?php foreach ($featuredArticles as $article): ?>
                    <li>
                        <h3 class="h3"><a href="index.php?controller=client&action=show&id=<?php echo $article['id']; ?>"><?php echo htmlspecialchars(substr($article['title'], 0, 60)); ?>...</a></h3>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<!-- News Ticker End -->

<!-- Main Content Section Start -->
<div class="main-content--section pbottom--30">
    <div class="container">
        <!-- Main Content Start -->
        <div class="main--content">
            <!-- Post Items Start -->
            <div class="post--items post--items-1 pd--30-0">
                <div class="row gutter--15">
                    <?php if (!empty($featuredArticles)): ?>
                        <div class="col-md-6">
                            <div class="post--item post--layout-1 post--title-larger">
                                <div class="post--img">
                                    <a href="index.php?controller=client&action=show&id=<?php echo $featuredArticles[0]['id']; ?>" class="thumb"><img src="<?php echo htmlspecialchars($featuredArticles[0]['image']); ?>" alt=""></a>
                                    <a href="index.php?controller=client&action=index&category_id=<?php echo $featuredArticles[0]['category_id']; ?>" class="cat"><?php echo htmlspecialchars($featuredArticles[0]['category_name']); ?></a>
                                    <a href="#" class="icon"><i class="fa fa-flash"></i></a>
                                    <div class="post--info">
                                        <ul class="nav meta">
                                            <li><a href="#"><?php echo htmlspecialchars($featuredArticles[0]['author']); ?></a></li>
                                            <li><a href="#"><?php echo date('j F Y', strtotime($featuredArticles[0]['created_at'])); ?></a></li>
                                        </ul>
                                        <div class="title">
                                            <h2 class="h4"><a href="index.php?controller=client&action=show&id=<?php echo $featuredArticles[0]['id']; ?>" class="btn-link"><?php echo htmlspecialchars($featuredArticles[0]['title']); ?></a></h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row gutter--15">
                                <?php for ($i = 1; $i < min(7, count($featuredArticles)); $i++): ?>
                                    <div class="col-xs-6 <?php echo $i > 2 ? 'hidden-sm hidden-xs' : 'col-xss-12'; ?>">
                                        <div class="post--item post--layout-1 post--title-large">
                                            <div class="post--img">
                                                <a href="index.php?controller=client&action=show&id=<?php echo $featuredArticles[$i]['id']; ?>" class="thumb"><img src="<?php echo htmlspecialchars($featuredArticles[$i]['image']); ?>" alt=""></a>
                                                <a href="index.php?controller=client&action=index&category_id=<?php echo $featuredArticles[$i]['category_id']; ?>" class="cat"><?php echo htmlspecialchars($featuredArticles[$i]['category_name']); ?></a>
                                                <a href="#" class="icon"><i class="fa fa-flash"></i></a>
                                                <div class="post--info">
                                                    <ul class="nav meta">
                                                        <li><a href="#"><?php echo htmlspecialchars($featuredArticles[$i]['author']); ?></a></li>
                                                        <li><a href="#"><?php echo date('j F Y', strtotime($featuredArticles[$i]['created_at'])); ?></a></li>
                                                    </ul>
                                                    <div class="title">
                                                        <h2 class="h4"><a href="index.php?controller=client&action=show&id=<?php echo $featuredArticles[$i]['id']; ?>" class="btn-link"><?php echo htmlspecialchars(substr($featuredArticles[$i]['title'], 0, 50)); ?>...</a></h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <!-- Post Items End -->
        </div>
        <!-- Main Content End -->


        <hr>
        <div class="row gutter--15">
            <?php for ($i = 1; $i < min(7, count($featuredArticles)); $i++): ?>
                <div class="col-xs-6 <?php echo $i > 2 ? 'hidden-sm hidden-xs' : 'col-xss-12'; ?>">
                    <div class="post--item post--layout-1 post--title-large">
                        <div class="post--img">
                            <a href="index.php?controller=client&action=show&id=<?php echo $featuredArticles[$i]['id']; ?>" class="thumb"><img src="<?php echo htmlspecialchars($featuredArticles[$i]['image']); ?>" alt=""></a>
                            <a href="index.php?controller=client&action=index&category_id=<?php echo $featuredArticles[$i]['category_id']; ?>" class="cat"><?php echo htmlspecialchars($featuredArticles[$i]['category_name']); ?></a>
                            <a href="#" class="icon"><i class="fa fa-flash"></i></a>
                            <div class="post--info">
                                <ul class="nav meta">
                                    <li><a href="#"><?php echo htmlspecialchars($featuredArticles[$i]['author']); ?></a></li>
                                    <li><a href="#"><?php echo date('j F Y', strtotime($featuredArticles[$i]['created_at'])); ?></a></li>
                                </ul>
                                <div class="title">
                                    <h2 class="h4"><a href="index.php?controller=client&action=show&id=<?php echo $featuredArticles[$i]['id']; ?>" class="btn-link"><?php echo htmlspecialchars(substr($featuredArticles[$i]['title'], 0, 50)); ?>...</a></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>

        <hr>
    </div>
    <div class="row">
        <!-- Main Content Start -->
        <div class="main--content col-md-8 col-sm-7" data-sticky-content="true">
            <div class="sticky-content-inner">
                <div class="row">
                    <!-- Tin Thế Giới Start -->
                    <?php if (!empty($categoryArticles['world-news'])): ?>
                        <div class="col-md-6 ptop--30 pbottom--30">
                            <div class="post--items-title" data-ajax="tab">
                                <h2 class="h4">Tin Thế Giới</h2>
                                <div class="nav">
                                    <a href="#" class="prev btn-link" data-ajax-action="load_prev_world_news_posts"><i class="fa fa-long-arrow-left"></i></a>
                                    <span class="divider">/</span>
                                    <a href="#" class="next btn-link" data-ajax-action="load_next_world_news_posts"><i class="fa fa-long-arrow-right"></i></a>
                                </div>
                            </div>
                            <div class="post--items post--items-2" data-ajax-content="outer">
                                <ul class="nav row gutter--15" data-ajax-content="inner">
                                    <?php foreach ($categoryArticles['world-news'] as $index => $article): ?>
                                        <li class="col-xs-12">
                                            <div class="post--item post--layout-<?php echo $index == 0 ? 1 : 2; ?>">
                                                <div class="post--img">
                                                    <a href="index.php?controller=client&action=show&id=<?php echo $article['id']; ?>" class="thumb"><img src="<?php echo htmlspecialchars($article['image']); ?>" alt=""></a>
                                                    <a href="index.php?controller=client&action=index&category_id=<?php echo $article['category_id']; ?>" class="cat"><?php echo htmlspecialchars($article['category_name']); ?></a>
                                                    <a href="#" class="icon"><i class="fa fa-flash"></i></a>
                                                    <div class="post--info">
                                                        <ul class="nav meta">
                                                            <li><a href="#"><?php echo htmlspecialchars($article['author']); ?></a></li>
                                                            <li><a href="#"><?php echo date('j F Y', strtotime($article['created_at'])); ?></a></li>
                                                        </ul>
                                                        <div class="title">
                                                            <h3 class="h4"><a href="index.php?controller=client&action=show&id=<?php echo $article['id']; ?>" class="btn-link"><?php echo htmlspecialchars(substr($article['title'], 0, 60)); ?>...</a></h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <?php if ($index < count($categoryArticles['world-news']) - 1): ?>
                                            <li class="col-xs-12">
                                                <hr class="divider">
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>
                    <!-- Tin Thế Giới End -->

                    <!-- Công Nghệ Start -->
                    <?php if (!empty($categoryArticles['technology'])): ?>
                        <div class="col-md-6 ptop--30 pbottom--30">
                            <div class="post--items-title" data-ajax="tab">
                                <h2 class="h4">Công Nghệ</h2>
                                <div class="nav">
                                    <a href="#" class="prev btn-link" data-ajax-action="load_prev_technology_posts"><i class="fa fa-long-arrow-left"></i></a>
                                    <span class="divider">/</span>
                                    <a href="#" class="next btn-link" data-ajax-action="load_next_technology_posts"><i class="fa fa-long-arrow-right"></i></a>
                                </div>
                            </div>
                            <div class="post--items post--items-3" data-ajax-content="outer">
                                <ul class="nav" data-ajax-content="inner">
                                    <?php foreach ($categoryArticles['technology'] as $index => $article): ?>
                                        <li>
                                            <div class="post--item post--layout-<?php echo $index == 0 ? 1 : 3; ?>">
                                                <div class="post--img">
                                                    <a href="index.php?controller=client&action=show&id=<?php echo $article['id']; ?>" class="thumb"><img src="<?php echo htmlspecialchars($article['image']); ?>" alt=""></a>
                                                    <a href="index.php?controller=client&action=index&category_id=<?php echo $article['category_id']; ?>" class="cat"><?php echo htmlspecialchars($article['category_name']); ?></a>
                                                    <a href="#" class="icon"><i class="fa fa-heart-o"></i></a>
                                                    <div class="post--info">
                                                        <ul class="nav meta">
                                                            <li><a href="#"><?php echo htmlspecialchars($article['author']); ?></a></li>
                                                            <li><a href="#"><?php echo date('j F Y', strtotime($article['created_at'])); ?></a></li>
                                                        </ul>
                                                        <div class="title">
                                                            <h3 class="h4"><a href="index.php?controller=client&action=show&id=<?php echo $article['id']; ?>" class="btn-link"><?php echo htmlspecialchars(substr($article['title'], 0, 60)); ?>...</a></h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>
                    <!-- Công Nghệ End -->

                    <!-- Tài Chính Start -->
                    <?php if (!empty($categoryArticles['finance'])): ?>
                        <div class="col-md-12 ptop--30 pbottom--30">
                            <div class="post--items-title" data-ajax="tab">
                                <h2 class="h4">Tài Chính</h2>
                                <div class="nav">
                                    <a href="#" class="prev btn-link" data-ajax-action="load_prev_finance_posts"><i class="fa fa-long-arrow-left"></i></a>
                                    <span class="divider">/</span>
                                    <a href="#" class="next btn-link" data-ajax-action="load_next_finance_posts"><i class="fa fa-long-arrow-right"></i></a>
                                </div>
                            </div>
                            <div class="post--items post--items-2" data-ajax-content="outer">
                                <ul class="nav row" data-ajax-content="inner">
                                    <?php foreach ($categoryArticles['finance'] as $index => $article): ?>
                                        <li class="col-md-6">
                                            <div class="post--item post--layout-2">
                                                <div class="post--img">
                                                    <a href="index.php?controller=client&action=show&id=<?php echo $article['id']; ?>" class="thumb"><img src="<?php echo htmlspecialchars($article['image']); ?>" alt=""></a>
                                                    <a href="index.php?controller=client&action=index&category_id=<?php echo $article['category_id']; ?>" class="cat"><?php echo htmlspecialchars($article['category_name']); ?></a>
                                                    <a href="#" class="icon"><i class="fa fa-star-o"></i></a>
                                                    <div class="post--info">
                                                        <ul class="nav meta">
                                                            <li><a href="#"><?php echo htmlspecialchars($article['author']); ?></a></li>
                                                            <li><a href="#"><?php echo date('j F Y', strtotime($article['created_at'])); ?></a></li>
                                                        </ul>
                                                        <div class="title">
                                                            <h3 class="h4"><a href="index.php?controller=client&action=show&id=<?php echo $article['id']; ?>" class="btn-link"><?php echo htmlspecialchars(substr($article['title'], 0, 60)); ?>...</a></h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <?php if ($index < count($categoryArticles['finance']) - 1): ?>
                                            <li class="col-xs-12 hidden-md hidden-lg">
                                                <hr class="divider">
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>
                    <!-- Tài Chính End -->

                    <!-- Phong Cách Sống Start -->
                    <?php if (!empty($categoryArticles['lifestyle'])): ?>
                        <div class="col-md-6 ptop--30 pbottom--30">
                            <div class="post--items-title" data-ajax="tab">
                                <h2 class="h4">Phong Cách Sống</h2>
                                <div class="nav">
                                    <a href="#" class="prev btn-link" data-ajax-action="load_prev_lifestyle_posts"><i class="fa fa-long-arrow-left"></i></a>
                                    <span class="divider">/</span>
                                    <a href="#" class="next btn-link" data-ajax-action="load_next_lifestyle_posts"><i class="fa fa-long-arrow-right"></i></a>
                                </div>
                            </div>
                            <div class="post--items post--items-2" data-ajax-content="outer">
                                <ul class="nav row gutter--15" data-ajax-content="inner">
                                    <?php foreach ($categoryArticles['lifestyle'] as $index => $article): ?>
                                        <li class="col-xs-12">
                                            <div class="post--item post--layout-<?php echo $index == 0 ? 1 : 2; ?>">
                                                <div class="post--img">
                                                    <a href="index.php?controller=client&action=show&id=<?php echo $article['id']; ?>" class="thumb"><img src="<?php echo htmlspecialchars($article['image']); ?>" alt=""></a>
                                                    <a href="index.php?controller=client&action=index&category_id=<?php echo $article['category_id']; ?>" class="cat"><?php echo htmlspecialchars($article['category_name']); ?></a>
                                                    <a href="#" class="icon"><i class="fa fa-heart-o"></i></a>
                                                    <div class="post--info">
                                                        <ul class="nav meta">
                                                            <li><a href="#"><?php echo htmlspecialchars($article['author']); ?></a></li>
                                                            <li><a href="#"><?php echo date('j F Y', strtotime($article['created_at'])); ?></a></li>
                                                        </ul>
                                                        <div class="title">
                                                            <h3 class="h4"><a href="index.php?controller=client&action=show&id=<?php echo $article['id']; ?>" class="btn-link"><?php echo htmlspecialchars(substr($article['title'], 0, 60)); ?>...</a></h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <?php if ($index < count($categoryArticles['lifestyle']) - 1): ?>
                                            <li class="col-xs-12">
                                                <hr class="divider">
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>
                    <!-- Phong Cách Sống End -->
                </div>
            </div>
        </div>
        <!-- Main Content End -->
    </div>
</div>
</div>
<!-- Main Content Section End -->

<?php
require_once 'views/layouts/footer.php';
?>