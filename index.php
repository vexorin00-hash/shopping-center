<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
require_once __DIR__ . "/connect.php";

$products = [];
$productLoadError = "";
$searchInput = $_GET["search"] ?? "";
$searchQuery = is_string($searchInput) ? trim($searchInput) : "";
try {
    $columnsResult = $conn->query("SHOW COLUMNS FROM `product`");
    $columns = [];
    while ($column = $columnsResult->fetch_assoc()) {
        $columns[] = $column["Field"];
    }

    $descriptionColumn = in_array("description", $columns, true) ? "`description`" : "''";
    $imageColumn = in_array("image", $columns, true) ? "`image`" : "''";
    $stockColumn = in_array("stock", $columns, true) ? "`stock`" : (in_array("qty", $columns, true) ? "`qty`" : "0");
    $selectProducts = "SELECT id, product_name, rate, {$descriptionColumn} AS description, {$imageColumn} AS image, {$stockColumn} AS stock FROM `product`";
    if ($searchQuery !== "") {
        $result = $conn->prepare($selectProducts . " WHERE LOWER(product_name) LIKE LOWER(?) OR LOWER({$descriptionColumn}) LIKE LOWER(?) ORDER BY id DESC");
        $searchPattern = "%" . $searchQuery . "%";
        $result->bind_param("ss", $searchPattern, $searchPattern);
        $result->execute();
        $productsResult = $result->get_result();
    } else {
        $productsResult = $conn->query($selectProducts . " ORDER BY id DESC");
    }
    while ($product = $productsResult->fetch_assoc()) {
        $products[] = $product;
    }
    if ($searchQuery !== "" && isset($result) && $result instanceof mysqli_stmt) {
        $result->close();
    }
} catch (Throwable $error) {
    $productLoadError = "Products are temporarily unavailable. Please try again in a moment.";
}

function renderHomeProduct(array $product, bool $interactive = true): void
{
    $productId = (int) ($product["id"] ?? 0);
    $productName = (string) ($product["product_name"] ?? "Product");
    $description = trim((string) ($product["description"] ?? ""));
    $image = trim((string) ($product["image"] ?? ""));
    $stock = max(0, (int) ($product["stock"] ?? 0));
    $price = (float) ($product["rate"] ?? 0);
    $safeName = htmlspecialchars($productName, ENT_QUOTES, "UTF-8");
    ?>
    <article class="product-card">
        <div class="product-image">
            <?php if ($image !== ""): ?>
                <a class="product-image-link" href="single_product.php?id=<?= $productId ?>" aria-label="View <?= $safeName ?> details" <?= $interactive ? "" : "tabindex=\"-1\" aria-hidden=\"true\"" ?>>
                    <img src="<?= htmlspecialchars($image, ENT_QUOTES, "UTF-8") ?>" alt="<?= $safeName ?>" loading="lazy">
                </a>
            <?php else: ?>
                <a class="product-image-link product-placeholder" href="single_product.php?id=<?= $productId ?>" aria-label="View <?= $safeName ?> details" <?= $interactive ? "" : "tabindex=\"-1\" aria-hidden=\"true\"" ?>><i class="fa-regular fa-image" aria-hidden="true"></i><small>Image coming soon</small></a>
            <?php endif; ?>
        </div>
        <h3><?= $safeName ?></h3>
        <p class="product-date">Rs. <?= number_format($price, 2) ?> <span class="product-stock-dot">·</span> <?= $stock > 0 ? $stock . " in stock" : "Out of stock" ?></p>
        <?php if ($description !== ""): ?><p class="product-description"><?= htmlspecialchars($description, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
        <div class="product-info">
            <button class="fav-btn" type="button" data-store-action="favorite_toggle" data-product-id="<?= $productId ?>" data-product-name="<?= $safeName ?>" aria-label="Add <?= $safeName ?> to favorites" <?= $interactive ? "" : "tabindex=\"-1\" aria-hidden=\"true\"" ?>>
                <i class="fa-regular fa-heart" aria-hidden="true"></i>
            </button>
            <button class="cart-btn" type="button" data-store-action="cart_add" data-product-id="<?= $productId ?>" aria-label="Add <?= $safeName ?> to cart" <?= $interactive ? "" : "tabindex=\"-1\" aria-hidden=\"true\"" ?> <?= $stock < 1 ? "disabled" : "" ?>>
                <i class="fa-solid fa-cart-plus" aria-hidden="true"></i><span>Add to cart</span>
            </button>
        </div>
    </article>
    <?php
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Techva</title>
    <link rel="stylesheet" href="style.css?v=20261211-cart-design-6">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script src="store.js" defer></script>
</head>
<body data-store-api="customer/store-api.php" data-login-url="login.php?return=index.php">
<nav class="navbar">
<h2 class="logo">Techva</h2>
<ul>
<li><a href="#">Home</a></li>
<li><a href="#">Services</a></li>
<li><a href="#">About</a></li>
<li><a href="#">Contact</a></li>
</ul>
<div class="profile">
<a class="store-quick-link" href="customer/wishlist.php" aria-label="Saved products">
    <i class="fa-regular fa-heart" aria-hidden="true"></i><span class="quick-link-label">Saved</span><b data-wishlist-count>0</b>
</a>
<a class="store-quick-link" href="customer/cart.php" aria-label="Shopping cart">
    <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i><span class="quick-link-label">Cart</span><b data-cart-count>0</b>
</a>
<?php if (isset($_SESSION["username"])): ?>
<a href="logout.php" aria-label="Log out">
<i class="fa-solid fa-right-from-bracket"></i>
<span>Logout</span>
</a>
<?php else: ?>
<a href="login.php">
<i class="fa-solid fa-user"></i>
<span>Login</span>
</a>
<a href="register.php">
<i class="fa-solid fa-user-plus"></i>
<span>Register</span>
</a>
<?php endif; ?>
</div>
</nav>
  

<div class="search-section">
    <h2><?= $searchQuery !== "" ? "Search results" : "Find Your Perfect Product" ?></h2>
    <p><?= $searchQuery !== "" ? "Products matching \"" . htmlspecialchars($searchQuery, ENT_QUOTES, "UTF-8") . "\"" : "Search your favourite products at Techva" ?></p>

    <form class="search-box" method="get" action="index.php" id="product-search-form">
        <i class="fa-solid fa-magnifying-glass"></i>

        <input type="search" id="search" name="search" value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, "UTF-8") ?>"
        placeholder="What are you looking for?" autocomplete="off">

        <button type="submit">
            Search <i class="fa-solid fa-arrow-right"></i>
        </button>
    </form>
</div>



  
<section class="category-section">

    <div class="category-heading">
        <h2><?= $searchQuery !== "" ? "Matching products" : "Fresh finds at Techva" ?></h2>
        <p><?= $searchQuery !== "" ? "Products that match your search" : "Products added to our store appear here automatically" ?></p>
    </div>

    <div class="marquee-container">

        <div class="category-track">

            <?php if ($productLoadError !== ""): ?>
                <div class="category-group"><p class="product-load-message"><?= htmlspecialchars($productLoadError, ENT_QUOTES, "UTF-8") ?></p></div>
            <?php elseif ($products === []): ?>
                <div class="category-group"><p class="product-load-message"><?= $searchQuery !== "" ? "No products matched your search." : "Products added by the store will appear here." ?></p></div>
            <?php else: ?>
                <div class="category-group">
                    <?php foreach ($products as $product) { renderHomeProduct($product); } ?>
                </div>
                <div class="category-group" aria-hidden="true">
                    <?php foreach ($products as $product) { renderHomeProduct($product, false); } ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>



  
<section class="static-products">
    <h2><?= $searchQuery !== "" ? "Search results" : "All Products" ?></h2>

    <?php if ($productLoadError !== ""): ?>
        <p class="product-load-message"><?= htmlspecialchars($productLoadError, ENT_QUOTES, "UTF-8") ?></p>
    <?php elseif ($products === []): ?>
        <p class="product-load-message"><?= $searchQuery !== "" ? "No products matched your search. Try a different product name or description." : "No products have been added yet. New products will appear here automatically." ?></p>
    <?php else: ?>
        <div class="static-product-grid" id="all-products-grid">
            <?php foreach ($products as $product) { renderHomeProduct($product); } ?>
        </div>
    <?php endif; ?>
</section>

<footer class="techva-footer">

    <div class="footer-container">

        <div class="footer-about">
            <h2>Techva<span>.</span></h2>
            <p>
                Technology makes life better.
                Discover quality products and explore
                the world of technology with Techva.
            </p>

            <div class="footer-social">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
                <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
            </div>
        </div>

        <div class="footer-links">
            <h3>Quick Links</h3>
            <a href="#">Home</a>
            <a href="#">Services</a>
            <a href="#">Products</a>
            <a href="#">About Us</a>
            <a href="#">Contact</a>
        </div>

        <div class="footer-links">
            <h3>Customer Support</h3>
            <a href="#">Help Center</a>
            <a href="#">FAQs</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">Support</a>
        </div>

        <div class="footer-contact">
            <h3>Contact Us</h3>
            <p><i class="fa-solid fa-envelope"></i>
                support@techva.com</p>
            <p><i class="fa-solid fa-phone"></i>
                +977 9800000000</p>
            <p><i class="fa-solid fa-location-dot"></i>
                Nepal</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 Techva. All Rights Reserved.</p>
        <p>Designed with <span>♥️</span> by Techva</p>
    </div>

</footer>

</body>
</html>
