<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved items · Techva</title>
    <link rel="stylesheet" href="../store-pages.css">
    <script src="../store.js" defer></script>
</head>
<body data-store-api="store-api.php" data-login-url="../login.php?return=customer/wishlist.php">
<header class="store-header">
    <a class="store-logo" href="../index.php"><span class="store-logo-mark">T</span>techva<span class="logo-dot">.</span></a>
    <nav class="store-nav" aria-label="Main navigation"><a href="../index.php">Discover</a><a href="../index.php#catalogue">Shop</a><a href="cart.php">Cart</a></nav>
    <div class="header-actions"><a class="header-link" href="wishlist.php">♡ <span>Saved</span><b data-wishlist-count>0</b></a><a class="header-link" href="cart.php">▣ <span>Cart</span><b data-cart-count>0</b></a><a class="account-link" href="<?= !empty($_SESSION["username"]) ? "../logout.php" : "../login.php?return=customer/wishlist.php" ?>"><?= !empty($_SESSION["username"]) ? "Sign out" : "Sign in" ?></a></div>
</header>
<main class="collection-page">
    <div class="collection-heading"><div><p class="eyebrow">YOUR COLLECTION</p><h1>Saved items</h1><p>Keep your favourite finds close by.</p></div><a class="back-link" href="../index.php#catalogue">← Browse products</a></div>
    <p class="store-message" id="store-message" role="status" hidden></p>
    <section class="wishlist-section"><h2>Favorites</h2><div class="collection-list" data-collection-list="favorites" aria-label="Favorite products"><p class="collection-loading">Loading favorites…</p></div></section>
    <section class="wishlist-section"><h2>Saved for later</h2><div class="collection-list" data-collection-list="saved" aria-label="Saved products"><p class="collection-loading">Loading saved products…</p></div></section>
</main>
<footer class="store-footer"><a class="store-logo" href="../index.php"><span class="store-logo-mark">T</span>techva<span class="logo-dot">.</span></a><p>Thoughtful finds for everyday life.</p><span>© <?= date("Y") ?> Techva</span></footer>
</body>
</html>
