<?php
session_start();
require_once __DIR__ . "/connect.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
if (!$id) {
    http_response_code(404);
    $product = null;
} else {
    $stmt = $conn->prepare("SELECT id, product_name, rate, description, image, stock FROM `product` WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$product) {
        http_response_code(404);
    }
}

function productEscape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product ? productEscape($product["product_name"]) . " · Techva" : "Product not found · Techva" ?></title>
    <link rel="stylesheet" href="style.css?v=20261211-cart-design-6">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script src="store.js" defer></script>
</head>
<body data-store-api="customer/store-api.php" data-login-url="login.php?return=<?= rawurlencode("single_product.php?id=" . (int) ($id ?: 0)) ?>">
<nav class="navbar">
    <a class="logo" href="index.php">Techva</a>
    <div class="profile">
        <a class="store-quick-link" href="customer/wishlist.php"><i class="fa-regular fa-heart" aria-hidden="true"></i><span class="quick-link-label">Saved</span><b data-wishlist-count>0</b></a>
        <a class="store-quick-link" href="customer/cart.php"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i><span class="quick-link-label">Cart</span><b data-cart-count>0</b></a>
        <a href="index.php"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i><span>Back to products</span></a>
    </div>
</nav>

<main class="single-product-page">
    <?php if (!$product): ?>
        <section class="single-product-not-found">
            <h1>Product not found</h1>
            <p>This product may have been removed from the store.</p>
            <a class="cart-btn" href="index.php">Browse products</a>
        </section>
    <?php else:
        $productId = (int) $product["id"];
        $stock = max(0, (int) ($product["stock"] ?? 0));
        $productName = (string) $product["product_name"];
        $safeName = productEscape($productName);
    ?>
        <a class="single-product-back" href="index.php">← Back to products</a>
        <article class="single-product-card">
            <div class="single-product-image">
                <?php if (trim((string) ($product["image"] ?? "")) !== ""): ?>
                    <img src="<?= productEscape($product["image"]) ?>" alt="<?= $safeName ?>">
                <?php else: ?>
                    <span class="product-placeholder"><i class="fa-regular fa-image" aria-hidden="true"></i><small>Image coming soon</small></span>
                <?php endif; ?>
            </div>
            <div class="single-product-details">
                <p class="single-product-eyebrow">TECHVA PRODUCT</p>
                <h1><?= $safeName ?></h1>
                <p class="single-product-price">Rs. <?= number_format((float) $product["rate"], 2) ?></p>
                <p class="single-product-stock <?= $stock > 0 ? "" : "is-out-of-stock" ?>"><?= $stock > 0 ? $stock . " in stock" : "Out of stock" ?></p>
                <div class="single-product-description"><?= nl2br(productEscape($product["description"] ?? "")) ?></div>
                <button class="cart-btn single-product-cart" type="button" data-store-action="cart_add" data-product-id="<?= $productId ?>" aria-label="Add <?= $safeName ?> to cart" <?= $stock < 1 ? "disabled" : "" ?>>
                    <i class="fa-solid fa-cart-plus" aria-hidden="true"></i><span>Add to cart</span>
                </button>
            </div>
        </article>
    <?php endif; ?>
</main>
</body>
</html>
