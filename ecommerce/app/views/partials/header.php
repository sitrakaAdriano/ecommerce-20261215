<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <a href="/" class="logo">
                        <img src="/assets/images/logo.png" alt="Hexashop">
                    </a>
                    <ul class="nav">
                        <li class="scroll-to-section"><a href="/" class="active">Home</a></li>
                        <?php foreach ($categories as $categorie): ?>
                            <li class="scroll-to-section">
                                <a href="/categorie/<?= (int) $categorie['id'] ?>">
                                    <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                        <li class="submenu">
                            <a href="javascript:;">Pages</a>
                            <ul>
                                <li><a href="/categorie/1">Products</a></li>
                                <li><a href="/produit/1">Single Product</a></li>
                            </ul>
                        </li>
                        <li><a href="/admin/produits">Admin</a></li>
                    </ul>
                    <a class="menu-trigger"><span>Menu</span></a>
                </nav>
            </div>
        </div>
    </div>
</header>