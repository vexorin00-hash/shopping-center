<?php
$activeNav = $activeNav ?? "";
?>
<aside class="sidebar">
    <a class="sidebar-brand" href="../index.php" aria-label="Techva home">
        <span class="brand-mark">T</span>
        <span class="brand-copy">techva<span class="brand-dot">.</span><small>CONTROL CENTER</small></span>
    </a>
    <p class="nav-caption">WORKSPACE</p>
    <nav aria-label="Admin navigation">
        <a class="<?= $activeNav === "products" ? "is-active" : "" ?>" href="product.php"><span class="nav-icon">▦</span><span>Products</span></a>
        <a class="<?= $activeNav === "users" ? "is-active" : "" ?>" href="users.php"><span class="nav-icon">♙</span><span>Users</span></a>
        <a class="<?= $activeNav === "cart" ? "is-active" : "" ?>" href="cart.php"><span class="nav-icon">▣</span><span>Cart</span></a>
        <a class="<?= $activeNav === "wishlist" ? "is-active" : "" ?>" href="wishlist.php"><span class="nav-icon">♡</span><span>Wishlist</span></a>
    </nav>
    <div class="sidebar-bottom">
        <a href="../index.php"><span class="nav-icon">↗</span><span>View storefront</span></a>
        <a href="../logout.php" class="sidebar-logout"><span class="nav-icon">⇥</span><span>Sign out</span></a>
        <div class="sidebar-note"><span class="status-dot"></span> Store dashboard</div>
    </div>
</aside>
