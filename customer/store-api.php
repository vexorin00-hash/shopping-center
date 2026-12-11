<?php
session_start();
header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

require_once __DIR__ . "/../connect.php";
require_once __DIR__ . "/../store-schema.php";

function storeApiRespond(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if (empty($_SESSION["username"])) {
    storeApiRespond(["success" => false, "login_required" => true, "message" => "Sign in to save products and use your cart."], 401);
}

$username = (string) $_SESSION["username"];

function storeApiProductColumns(mysqli $conn): array
{
    $result = $conn->query("SHOW COLUMNS FROM `product`");
    $columns = [];
    while ($column = $result->fetch_assoc()) {
        $columns[] = $column["Field"];
    }
    return $columns;
}

function storeApiItems(mysqli $conn, string $table, string $username, bool $withQuantity, array $columns): array
{
    $imageColumn = in_array("image", $columns, true) ? "p.`image`" : "''";
    $stockColumn = in_array("stock", $columns, true) ? "p.`stock`" : (in_array("qty", $columns, true) ? "p.`qty`" : "0");
    $quantityColumn = $withQuantity ? ", s.`quantity`" : "";
    $sortColumn = $table === "store_cart" ? "s.`updated_at`" : "s.`created_at`";
    $query = "SELECT p.`id`, p.`product_name`, p.`rate`, {$imageColumn} AS `image`, {$stockColumn} AS `stock`{$quantityColumn}
              FROM `{$table}` s INNER JOIN `product` p ON p.`id` = s.`product_id`
              WHERE s.`username` = ? ORDER BY {$sortColumn} DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $items;
}

try {
    ensureStoreTables($conn);
    $columns = storeApiProductColumns($conn);
    $state = static function () use ($conn, $username, $columns): array {
        return [
            "cart" => storeApiItems($conn, "store_cart", $username, true, $columns),
            "favorites" => storeApiItems($conn, "store_favorites", $username, false, $columns),
            "saved" => storeApiItems($conn, "store_saved_items", $username, false, $columns)
        ];
    };

    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        storeApiRespond(["success" => true, "state" => $state()]);
    }
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        storeApiRespond(["success" => false, "message" => "Unsupported request."], 405);
    }

    $input = json_decode(file_get_contents("php://input"), true);
    if (!is_array($input)) {
        storeApiRespond(["success" => false, "message" => "Invalid request data."], 400);
    }

    $action = (string) ($input["action"] ?? "");
    $productId = filter_var($input["product_id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if (!$productId) {
        storeApiRespond(["success" => false, "message" => "Choose a valid product."], 400);
    }

    $productStmt = $conn->prepare("SELECT id FROM `product` WHERE id = ?");
    $productStmt->bind_param("i", $productId);
    $productStmt->execute();
    $productExists = (bool) $productStmt->get_result()->fetch_assoc();
    $productStmt->close();
    if (!$productExists) {
        storeApiRespond(["success" => false, "message" => "That product is no longer available."], 404);
    }

    if ($action === "favorite_toggle" || $action === "save_toggle") {
        $table = $action === "favorite_toggle" ? "store_favorites" : "store_saved_items";
        $check = $conn->prepare("SELECT 1 FROM `{$table}` WHERE username = ? AND product_id = ?");
        $check->bind_param("si", $username, $productId);
        $check->execute();
        $isSaved = (bool) $check->get_result()->fetch_row();
        $check->close();

        if ($isSaved) {
            $stmt = $conn->prepare("DELETE FROM `{$table}` WHERE username = ? AND product_id = ?");
            $stmt->bind_param("si", $username, $productId);
        } else {
            $stmt = $conn->prepare("INSERT INTO `{$table}` (username, product_id) VALUES (?, ?)");
            $stmt->bind_param("si", $username, $productId);
        }
        $stmt->execute();
        $stmt->close();
    } elseif ($action === "cart_add" || $action === "cart_quantity") {
        $stockColumn = in_array("stock", $columns, true) ? "`stock`" : (in_array("qty", $columns, true) ? "`qty`" : "0");
        $stockStmt = $conn->prepare("SELECT {$stockColumn} AS stock FROM `product` WHERE id = ?");
        $stockStmt->bind_param("i", $productId);
        $stockStmt->execute();
        $product = $stockStmt->get_result()->fetch_assoc();
        $stockStmt->close();
        $stock = max(0, (int) ($product["stock"] ?? 0));

        if ($action === "cart_add") {
            if ($stock < 1) {
                storeApiRespond(["success" => false, "message" => "This product is out of stock."], 409);
            }
            $stmt = $conn->prepare("INSERT INTO `store_cart` (username, product_id, quantity) VALUES (?, ?, 1)
                ON DUPLICATE KEY UPDATE quantity = LEAST(quantity + 1, ?)");
            $stmt->bind_param("sii", $username, $productId, $stock);
        } else {
            $quantity = filter_var($input["quantity"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]);
            if ($quantity === false) {
                storeApiRespond(["success" => false, "message" => "Enter a valid quantity."], 400);
            }
            $quantity = min($quantity, $stock);
            if ($quantity === 0) {
                $stmt = $conn->prepare("DELETE FROM `store_cart` WHERE username = ? AND product_id = ?");
                $stmt->bind_param("si", $username, $productId);
            } else {
                $stmt = $conn->prepare("INSERT INTO `store_cart` (username, product_id, quantity) VALUES (?, ?, ?)
                    ON DUPLICATE KEY UPDATE quantity = VALUES(quantity)");
                $stmt->bind_param("sii", $username, $productId, $quantity);
            }
        }
        $stmt->execute();
        $stmt->close();
    } elseif ($action === "cart_remove") {
        $stmt = $conn->prepare("DELETE FROM `store_cart` WHERE username = ? AND product_id = ?");
        $stmt->bind_param("si", $username, $productId);
        $stmt->execute();
        $stmt->close();
    } else {
        storeApiRespond(["success" => false, "message" => "Unknown action."], 400);
    }

    storeApiRespond(["success" => true, "state" => $state()]);
} catch (Throwable $error) {
    storeApiRespond(["success" => false, "message" => "Could not update your saved items. Please try again."], 500);
}
