<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your cart · Techva</title>
    <link rel="stylesheet" href="../store-pages.css">
    <script src="../store.js" defer></script>
</head>
<body data-store-api="store-api.php" data-login-url="../login.php?return=customer/cart.php">
<header class="store-header">
    <a class="store-logo" href="../index.php"><span class="store-logo-mark">T</span>techva<span class="logo-dot">.</span></a>
    <nav class="store-nav" aria-label="Main navigation"><a href="../index.php">Discover</a><a href="../index.php#catalogue">Shop</a><a href="wishlist.php">Saved items</a></nav>
    <div class="header-actions"><a class="header-link" href="wishlist.php">♡ <span>Saved</span><b data-wishlist-count>0</b></a><a class="header-link" href="cart.php">▣ <span>Cart</span><b data-cart-count>0</b></a><a class="account-link" href="<?= !empty($_SESSION["username"]) ? "../logout.php" : "../login.php?return=customer/cart.php" ?>"><?= !empty($_SESSION["username"]) ? "Sign out" : "Sign in" ?></a></div>
</header>
<main class="collection-page">
    <div class="collection-heading"><div><p class="eyebrow">YOUR BAG</p><h1>Shopping cart</h1><p>Review your picks before you continue exploring.</p></div><a class="back-link" href="../index.php#catalogue">← Continue shopping</a></div>
    <p class="store-message" id="store-message" role="status" hidden></p>
    <div class="collection-layout">
        <section class="collection-list" data-collection-list="cart" aria-label="Cart items"><p class="collection-loading">Loading your cart…</p></section>
        <aside class="summary-card"><h2>Order summary</h2><div class="summary-row"><span>Items</span><strong data-summary-count>0</strong></div><div class="summary-row summary-total"><span>Subtotal</span><strong data-summary-total>Rs. 0.00</strong></div><p class="checkout-note">Your cart is saved on this device. Online checkout will be available once order processing is connected.</p></aside>
    </div>
</main>
<footer class="store-footer"><a class="store-logo" href="../index.php"><span class="store-logo-mark">T</span>techva<span class="logo-dot">.</span></a><p>Thoughtful finds for everyday life.</p><span>© <?= date("Y") ?> Techva</span></footer>
</body>
</html>
