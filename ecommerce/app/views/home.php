<div class="main-banner" id="top">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div class="left-content">
                    <div class="thumb">
                        <div class="inner-content">
                            <h4>We Are Hexashop</h4>
                            <span>Awesome, clean &amp; creative HTML5 Template</span>
                            <div class="main-border-button"><a href="/categorie/1">Discover Now</a></div>
                        </div>
                        <img src="/assets/images/left-banner-image.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="right-content">
                    <div class="row">
                        <?php
                        $banners = [
                            ['Women', 'Best Clothes For Women', 'baner-right-image-01.jpg', '/categorie/2'],
                            ['Men', 'Best Clothes For Men', 'baner-right-image-02.jpg', '/categorie/1'],
                            ['Kids', 'Best Clothes For Kids', 'baner-right-image-03.jpg', '/categorie/3'],
                            ['Accessories', 'Best Trend Accessories', 'baner-right-image-04.jpg', '/categorie/1'],
                        ];
                        ?>
                        <?php foreach ($banners as $banner): ?>
                            <div class="col-lg-6">
                                <div class="right-first-image">
                                    <div class="thumb">
                                        <div class="inner-content">
                                            <h4><?= htmlspecialchars($banner[0]) ?></h4>
                                            <span><?= htmlspecialchars($banner[1]) ?></span>
                                        </div>
                                        <div class="hover-content">
                                            <div class="inner">
                                                <h4><?= htmlspecialchars($banner[0]) ?></h4>
                                                <p>Discover our latest <?= htmlspecialchars(strtolower($banner[0])) ?> collection.</p>
                                                <div class="main-border-button"><a href="<?= $banner[3] ?>">Discover More</a></div>
                                            </div>
                                        </div>
                                        <img src="/assets/images/<?= $banner[2] ?>" alt="<?= htmlspecialchars($banner[0]) ?>">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>