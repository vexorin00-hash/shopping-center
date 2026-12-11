<?php
require_once __DIR__ . "/../connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product_name = trim($_POST["product_name"] ?? "");
    $rate = trim($_POST["rate"] ?? "");
    $date = trim($_POST["date"] ?? "");
    $qty = trim($_POST["qty"] ?? "");
    $email = trim($_POST["email"] ?? "");
    if ($product_name === "" || $rate === "" || $date === "" || $qty === "" || $email === "") {
        $message = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO `product` (product_name, rate, date, qty, email) VALUES (?, ?, ?, ?, ?)");

        if ($stmt) {
            $stmt->bind_param("sdsis", $product_name, $rate, $date, $qty, $email);
            $message = $stmt->execute() ? "Product added successfully." : "Could not add product.";
            $stmt->close();
        } else {
            $message = "Could not prepare the database query.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <main class="auth-page">
        <section class="auth-card">
            <h1>Add Product</h1>
            <?php if ($message !== ""): ?>
                <p class="auth-message" role="status"><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>
            <form method="post" action="admin.php">
                <label for="product_name">Product Name</label>
                <input id="product_name" type="text" name="product_name" placeholder="Enter product name" required>
                <label for="rate">Rate</label>
                <input id="rate" type="number" name="rate" min="0" step="0.01" placeholder="Enter rate" required>
                <label for="date">Date</label>
                <input id="date" type="date" name="date" required>
                <label for="qty">Quantity</label>
                <input id="qty" type="number" name="qty" min="0" step="1" placeholder="Enter quantity" required>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" placeholder="Enter email" required>
                <button type="submit">Add Product</button>
            </form>
        </section>
    </main>
    <script src="script.js"></script>
</body>
</html>
