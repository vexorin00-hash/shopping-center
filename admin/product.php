<?php
require_once __DIR__ . "/../connect.php";
require_once __DIR__ . "/../store-schema.php";

$message = "";
$messageIsError = false;
$schemaError = "";
$editingProduct = null;
$uploadDirectory = realpath(__DIR__ . "/../uploads/products");

// Add the optional product details columns if this database still has the older table layout.
try {
    ensureStoreTables($conn);
    $columnResult = $conn->query("SHOW COLUMNS FROM `product`");
    $existingColumns = [];
    while ($column = $columnResult->fetch_assoc()) {
        $existingColumns[] = $column["Field"];
    }

    $missingColumns = [];
    if (!in_array("description", $existingColumns, true)) {
        $missingColumns[] = "ADD COLUMN `description` TEXT NULL";
    }
    if (!in_array("image", $existingColumns, true)) {
        $missingColumns[] = "ADD COLUMN `image` VARCHAR(255) NULL";
    }
    if (!in_array("stock", $existingColumns, true)) {
        $missingColumns[] = "ADD COLUMN `stock` INT UNSIGNED NOT NULL DEFAULT 0";
    }
    if ($missingColumns !== []) {
        $conn->query("ALTER TABLE `product` " . implode(", ", $missingColumns));
    }
} catch (mysqli_sql_exception $error) {
    $schemaError = "Could not update the product table. Check that the database user can alter the product table.";
}

function removeProductImage(?string $relativePath): void
{
    if (!$relativePath || strpos($relativePath, "uploads/products/") !== 0) {
        return;
    }
    $path = __DIR__ . "/../" . $relativePath;
    $base = realpath(__DIR__ . "/../uploads/products");
    $realPath = realpath($path);
    if ($base !== false && $realPath !== false && strpos($realPath, $base . DIRECTORY_SEPARATOR) === 0 && is_file($realPath)) {
        unlink($realPath);
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $schemaError === "") {
    $action = $_POST["action"] ?? "save";
    $productId = filter_var($_POST["product_id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

    if ($action === "delete") {
        if (!$productId) {
            $message = "Invalid product selected.";
            $messageIsError = true;
        } else {
            $stmt = $conn->prepare("SELECT image FROM `product` WHERE id = ?");
            $stmt->bind_param("i", $productId);
            $stmt->execute();
            $existing = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$existing) {
                $message = "Product not found.";
                $messageIsError = true;
            } else {
                $stmt = $conn->prepare("DELETE FROM `product` WHERE id = ?");
                $stmt->bind_param("i", $productId);
                if ($stmt->execute() && $stmt->affected_rows === 1) {
                    $stmt->close();
                    foreach (["store_cart", "store_favorites", "store_saved_items"] as $storeTable) {
                        $cleanup = $conn->prepare("DELETE FROM `{$storeTable}` WHERE product_id = ?");
                        $cleanup->bind_param("i", $productId);
                        $cleanup->execute();
                        $cleanup->close();
                    }
                    removeProductImage($existing["image"] ?? null);
                    $message = "Product deleted successfully.";
                } else {
                    $message = "Could not delete product: " . $stmt->error;
                    $messageIsError = true;
                    $stmt->close();
                }
            }
        }
    } elseif ($action === "save") {
        $productName = trim($_POST["product_name"] ?? "");
        $stockInput = trim($_POST["stock"] ?? "");
        $rateInput = trim($_POST["rate"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $stock = filter_var($stockInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]);
        $rate = filter_var($rateInput, FILTER_VALIDATE_FLOAT);
        $isEdit = (($_POST["mode"] ?? "add") === "edit");
        $oldImage = null;

        if ($isEdit && !$productId) {
            $message = "Invalid product selected.";
            $messageIsError = true;
        } elseif ($productName === "" || $description === "" || $rateInput === "" || $stockInput === "") {
            $message = "Please fill in all fields.";
            $messageIsError = true;
        } elseif ($stock === false) {
            $message = "Enter a valid non-negative whole number for stock.";
            $messageIsError = true;
        } elseif ($rate === false || $rate < 0) {
            $message = "Enter a valid non-negative rate.";
            $messageIsError = true;
        } else {
            if ($isEdit) {
                $stmt = $conn->prepare("SELECT image FROM `product` WHERE id = ?");
                $stmt->bind_param("i", $productId);
                $stmt->execute();
                $existing = $stmt->get_result()->fetch_assoc();
                $stmt->close();
                if (!$existing) {
                    $message = "Product not found.";
                    $messageIsError = true;
                } else {
                    $oldImage = $existing["image"] ?? null;
                }
            }

            $hasNewImage = isset($_FILES["image"]) && $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE;
            if (!$messageIsError && !$isEdit && (!$hasNewImage || $_FILES["image"]["error"] !== UPLOAD_ERR_OK)) {
                $message = "Choose an image to upload.";
                $messageIsError = true;
            } elseif (!$messageIsError && $hasNewImage && $_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
                $message = "The image upload failed.";
                $messageIsError = true;
            } elseif (!$messageIsError && $hasNewImage && $_FILES["image"]["size"] > 5 * 1024 * 1024) {
                $message = "The image must be 5 MB or smaller.";
                $messageIsError = true;
            }

            $newImagePath = null;
            $newImageDiskPath = null;
            if (!$messageIsError && $hasNewImage) {
                $imageTypes = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp", "image/gif" => "gif"];
                $fileInfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeType = $fileInfo->file($_FILES["image"]["tmp_name"]);
                if (!isset($imageTypes[$mimeType])) {
                    $message = "Upload a JPG, PNG, WEBP, or GIF image.";
                    $messageIsError = true;
                } else {
                    $uploadDirectoryPath = __DIR__ . "/../uploads/products";
                    if (!is_dir($uploadDirectoryPath) && !mkdir($uploadDirectoryPath, 0755, true) && !is_dir($uploadDirectoryPath)) {
                        $message = "The product image folder could not be created.";
                        $messageIsError = true;
                    } else {
                        $imageFileName = bin2hex(random_bytes(16)) . "." . $imageTypes[$mimeType];
                        $newImageDiskPath = $uploadDirectoryPath . DIRECTORY_SEPARATOR . $imageFileName;
                        $newImagePath = "uploads/products/" . $imageFileName;
                        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $newImageDiskPath)) {
                            $message = "The image could not be saved.";
                            $messageIsError = true;
                            $newImagePath = null;
                        }
                    }
                }
            }

            if (!$messageIsError) {
                if ($isEdit && $newImagePath === null) {
                    $stmt = $conn->prepare("UPDATE `product` SET product_name = ?, stock = ?, rate = ?, description = ? WHERE id = ?");
                    $stmt->bind_param("sidsi", $productName, $stock, $rate, $description, $productId);
                } elseif ($isEdit) {
                    $stmt = $conn->prepare("UPDATE `product` SET product_name = ?, stock = ?, rate = ?, description = ?, image = ? WHERE id = ?");
                    $stmt->bind_param("sidssi", $productName, $stock, $rate, $description, $newImagePath, $productId);
                } else {
                    $stmt = $conn->prepare("INSERT INTO `product` (product_name, stock, rate, description, image) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("sidss", $productName, $stock, $rate, $description, $newImagePath);
                }

                if ($stmt && $stmt->execute()) {
                    if ($isEdit && $newImagePath !== null) {
                        removeProductImage($oldImage);
                    }
                    $message = $isEdit ? "Product updated successfully." : "Product added successfully.";
                    $editingProduct = null;
                } else {
                    $message = "Could not save product: " . ($stmt ? $stmt->error : $conn->error);
                    $messageIsError = true;
                    if ($newImageDiskPath && is_file($newImageDiskPath)) {
                        unlink($newImageDiskPath);
                    }
                }
                if ($stmt) {
                    $stmt->close();
                }
            }
        }
    }
}

if ($schemaError === "" && $_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["edit"])) {
    $editId = filter_var($_GET["edit"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($editId) {
        $stmt = $conn->prepare("SELECT * FROM `product` WHERE id = ?");
        $stmt->bind_param("i", $editId);
        $stmt->execute();
        $editingProduct = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$editingProduct) {
            $message = "Product not found.";
            $messageIsError = true;
        }
    }
}

$productsResult = $conn->query("SELECT * FROM `product` ORDER BY id DESC");
$activeNav = "products";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="admin-layout">
    <?php require __DIR__ . "/sidebar.php"; ?>
    <main class="content-panel">
    <div class="page-content">
        <div class="page-heading-row">
            <div><p class="eyebrow">STORE MANAGEMENT</p><h1><?= $editingProduct ? "Edit product" : "Products" ?></h1><p class="page-subtitle">Manage your catalogue, pricing and inventory in one place.</p></div>
            <a class="heading-action" href="product.php#product-form">＋ <span>Add product</span></a>
        </div>
        <?php if ($schemaError !== ""): ?>
            <p class="form-message form-message-error" role="alert"><?= htmlspecialchars($schemaError, ENT_QUOTES, "UTF-8") ?></p>
        <?php endif; ?>
        <?php if ($message !== ""): ?>
            <p class="form-message<?= $messageIsError ? " form-message-error" : "" ?>" role="status"><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
        <?php endif; ?>

        <form class="product-form" id="product-form" method="post" action="product.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="mode" value="<?= $editingProduct ? "edit" : "add" ?>">
            <?php if ($editingProduct): ?>
                <input type="hidden" name="product_id" value="<?= (int) $editingProduct["id"] ?>">
            <?php endif; ?>
            <label for="product_name">Product Name:</label>
            <input id="product_name" type="text" name="product_name" placeholder="Enter product name" value="<?= htmlspecialchars($editingProduct["product_name"] ?? "", ENT_QUOTES, "UTF-8") ?>" required>

            <label for="rate">Rate:</label>
            <input id="rate" type="number" name="rate" min="0" step="0.01" placeholder="Enter rate" value="<?= htmlspecialchars((string) ($editingProduct["rate"] ?? ""), ENT_QUOTES, "UTF-8") ?>" required>

            <label for="stock">Stock:</label>
            <input id="stock" type="number" name="stock" min="0" step="1" placeholder="Enter stock quantity" value="<?= htmlspecialchars((string) ($editingProduct["stock"] ?? "0"), ENT_QUOTES, "UTF-8") ?>" required>

            <label for="description">Description:</label>
            <textarea id="description" name="description" placeholder="Enter product description" rows="4" required><?= htmlspecialchars($editingProduct["description"] ?? "", ENT_QUOTES, "UTF-8") ?></textarea>

            <label for="image">Product Image<?= $editingProduct ? " (optional)" : "" ?>:</label>
            <?php if ($editingProduct && !empty($editingProduct["image"])): ?>
                <img class="uploaded-product-image" src="../<?= htmlspecialchars($editingProduct["image"], ENT_QUOTES, "UTF-8") ?>" alt="Current product image">
            <?php endif; ?>
            <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" <?= $editingProduct ? "" : "required" ?>>
            <button type="submit"><?= $editingProduct ? "Save Changes" : "Add Product" ?></button>
            <?php if ($editingProduct): ?>
                <a class="cancel-edit" href="product.php">Cancel edit</a>
            <?php endif; ?>
        </form>

        <section class="product-list">
            <h2>Saved Products</h2>
            <div class="product-table-wrap">
                <table class="product-table">
                    <thead><tr><th>Image</th><th>Product Name</th><th>Description</th><th>Category ID</th><th>Rate</th><th>Stock</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php while ($product = $productsResult->fetch_assoc()): ?>
                        <tr>
                            <td><?php if (!empty($product["image"])): ?><img class="product-table-image" src="../<?= htmlspecialchars($product["image"], ENT_QUOTES, "UTF-8") ?>" alt="Product image"><?php endif; ?></td>
                            <td><?= htmlspecialchars($product["product_name"], ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($product["description"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars((string) ($product["category_id"] ?? ""), ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars(number_format((float) ($product["rate"] ?? 0), 2, ".", ","), ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars((string) ($product["stock"] ?? 0), ENT_QUOTES, "UTF-8") ?></td>
                            <td class="product-actions">
                                <a class="edit-button" href="product.php?edit=<?= (int) $product["id"] ?>">Edit</a>
                                <form method="post" action="product.php" onsubmit="return confirm('Delete this product?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="product_id" value="<?= (int) $product["id"] ?>">
                                    <button class="delete-button" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    </main>
</body>
</html>
