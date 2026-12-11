<?php
session_start();
if (empty($_SESSION["username"])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../connect.php";
$user = null;
$profileError = "";
try {
    $stmt = $conn->prepare("SELECT username, email, address FROM `login` WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $_SESSION["username"]);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} catch (Throwable $error) {
    $profileError = "We couldn't load your account details right now.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My account · Techva</title>
    <link rel="stylesheet" href="../store-pages.css">
</head>
<body>
<header class="store-header">
    <a class="store-logo" href="../index.php"><span class="store-logo-mark">T</span>techva<span class="logo-dot">.</span></a>
    <nav class="store-nav" aria-label="Account navigation"><a href="../index.php">Discover</a><a href="../index.php#catalogue">Shop</a><a href="wishlist.php">Saved items</a></nav>
    <div class="header-actions"><a class="header-link" href="wishlist.php">♡ <span>Saved</span></a><a class="header-link" href="cart.php">▣ <span>Cart</span></a><a class="account-link" href="../logout.php">Sign out</a></div>
</header>
<main class="collection-page">
    <div class="collection-heading"><div><p class="eyebrow">YOUR TECHVA</p><h1>My account</h1><p>Manage your details and get back to the things you love.</p></div></div>
    <?php if ($profileError !== ""): ?>
        <p class="profile-notice" role="alert"><?= htmlspecialchars($profileError, ENT_QUOTES, "UTF-8") ?></p>
    <?php elseif ($user): ?>
        <section class="profile-card">
            <div class="profile-avatar"><?= htmlspecialchars(strtoupper(substr($user["username"], 0, 1)), ENT_QUOTES, "UTF-8") ?></div>
            <div class="profile-details"><p class="eyebrow">ACCOUNT DETAILS</p><h2><?= htmlspecialchars($user["username"], ENT_QUOTES, "UTF-8") ?></h2><dl><div><dt>Email</dt><dd><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></dd></div><div><dt>Address</dt><dd><?= htmlspecialchars($user["address"], ENT_QUOTES, "UTF-8") ?></dd></div></dl><div class="profile-actions"><a class="button button-dark" href="../index.php#catalogue">Browse products <span>→</span></a><a class="text-link" href="../logout.php">Sign out</a></div></div>
        </section>
    <?php else: ?>
        <p class="profile-notice">This account could not be found. Please sign in again.</p>
    <?php endif; ?>
</main>
<footer class="store-footer"><a class="store-logo" href="../index.php"><span class="store-logo-mark">T</span>techva<span class="logo-dot">.</span></a><p>Thoughtful finds for everyday life.</p><span>© <?= date("Y") ?> Techva</span></footer>
</body>
</html>
