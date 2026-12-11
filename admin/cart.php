<?php
require_once __DIR__ . "/../connect.php";
require_once __DIR__ . "/../store-schema.php";

$items = [];
$loadError = "";
try {
    ensureStoreTables($conn);
    $columnsResult = $conn->query("SHOW COLUMNS FROM `product`");
    $columns = [];
    while ($column = $columnsResult->fetch_assoc()) $columns[] = $column["Field"];
    $stockColumn = in_array("stock", $columns, true) ? "p.`stock`" : (in_array("qty", $columns, true) ? "p.`qty`" : "0");
    $result = $conn->query("SELECT c.username, c.product_id, c.quantity, c.updated_at,
        p.product_name, p.rate, {$stockColumn} AS stock
        FROM `store_cart` c LEFT JOIN `product` p ON p.id = c.product_id
        ORDER BY c.updated_at DESC");
    while ($row = $result->fetch_assoc()) $items[] = $row;
} catch (Throwable $error) {
    $loadError = "Cart records are unavailable. Check the database connection and product table.";
}
$activeNav = "cart";
$totalUnits = array_sum(array_map(static fn($item) => (int) $item["quantity"], $items));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer carts · Techva Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="admin-layout">
    <?php require __DIR__ . "/sidebar.php"; ?>
    <main class="content-panel"><div class="page-content">
        <div class="page-heading-row"><div><p class="eyebrow">STORE MANAGEMENT</p><h1>Customer carts</h1><p class="page-subtitle">See products customers have added to their carts.</p></div><span class="count-pill"><?= $totalUnits ?> items</span></div>
        <?php if ($loadError !== ""): ?><p class="form-message form-message-error" role="alert"><?= htmlspecialchars($loadError, ENT_QUOTES, "UTF-8") ?></p><?php else: ?>
            <section class="product-list users-list"><div class="product-table-wrap"><table class="product-table users-table">
                <thead><tr><th>Customer</th><th>Product</th><th>Price</th><th>Quantity</th><th>Line total</th><th>Stock</th><th>Last updated</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><div class="member-cell"><span class="member-avatar"><?= htmlspecialchars(strtoupper(substr($item["username"], 0, 1)), ENT_QUOTES, "UTF-8") ?></span><strong><?= htmlspecialchars($item["username"], ENT_QUOTES, "UTF-8") ?></strong></div></td>
                        <td><?= htmlspecialchars($item["product_name"] ?? "Product #" . $item["product_id"] . " (removed)", ENT_QUOTES, "UTF-8") ?></td>
                        <td>Rs. <?= number_format((float) ($item["rate"] ?? 0), 2) ?></td>
                        <td><?= (int) $item["quantity"] ?></td>
                        <td>Rs. <?= number_format((float) ($item["rate"] ?? 0) * (int) $item["quantity"], 2) ?></td>
                        <td><?= (int) ($item["stock"] ?? 0) ?></td>
                        <td><?= htmlspecialchars((string) $item["updated_at"], ENT_QUOTES, "UTF-8") ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($items === []): ?><tr><td colspan="7" class="empty-table">No customer cart items yet.</td></tr><?php endif; ?>
                </tbody>
            </table></div></section>
        <?php endif; ?>
    </div></main>
</body>
</html>
