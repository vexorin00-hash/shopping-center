<?php
require_once __DIR__ . "/../connect.php";
require_once __DIR__ . "/../store-schema.php";

$items = [];
$loadError = "";
try {
    ensureStoreTables($conn);
    $result = $conn->query("SELECT s.username, s.product_id, s.created_at, 'Favorite' AS list_type, p.product_name, p.rate
        FROM `store_favorites` s LEFT JOIN `product` p ON p.id = s.product_id
        UNION ALL
        SELECT s.username, s.product_id, s.created_at, 'Saved for later' AS list_type, p.product_name, p.rate
        FROM `store_saved_items` s LEFT JOIN `product` p ON p.id = s.product_id
        ORDER BY created_at DESC");
    while ($row = $result->fetch_assoc()) $items[] = $row;
} catch (Throwable $error) {
    $loadError = "Wishlist records are unavailable. Check the database connection.";
}
$activeNav = "wishlist";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorites & saved products · Techva Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="admin-layout">
    <?php require __DIR__ . "/sidebar.php"; ?>
    <main class="content-panel"><div class="page-content">
        <div class="page-heading-row"><div><p class="eyebrow">STORE MANAGEMENT</p><h1>Favorites & saved</h1><p class="page-subtitle">Products customers have favorited or bookmarked.</p></div><span class="count-pill"><?= count($items) ?> saved</span></div>
        <?php if ($loadError !== ""): ?><p class="form-message form-message-error" role="alert"><?= htmlspecialchars($loadError, ENT_QUOTES, "UTF-8") ?></p><?php else: ?>
            <section class="product-list users-list"><div class="product-table-wrap"><table class="product-table users-table">
                <thead><tr><th>Customer</th><th>Product</th><th>Price</th><th>List</th><th>Added</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><div class="member-cell"><span class="member-avatar"><?= htmlspecialchars(strtoupper(substr($item["username"], 0, 1)), ENT_QUOTES, "UTF-8") ?></span><strong><?= htmlspecialchars($item["username"], ENT_QUOTES, "UTF-8") ?></strong></div></td>
                        <td><?= htmlspecialchars($item["product_name"] ?? "Product #" . $item["product_id"] . " (removed)", ENT_QUOTES, "UTF-8") ?></td>
                        <td>Rs. <?= number_format((float) ($item["rate"] ?? 0), 2) ?></td>
                        <td><span class="list-type-pill"><?= htmlspecialchars($item["list_type"], ENT_QUOTES, "UTF-8") ?></span></td>
                        <td><?= htmlspecialchars((string) $item["created_at"], ENT_QUOTES, "UTF-8") ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($items === []): ?><tr><td colspan="5" class="empty-table">No favorites or saved products yet.</td></tr><?php endif; ?>
                </tbody>
            </table></div></section>
        <?php endif; ?>
    </div></main>
</body>
</html>
