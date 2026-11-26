<?php
require "connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product_name = trim($_POST["product_name"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $date = trim($_POST["date"] ?? "");
    $qty = trim($_POST["qty"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($product_name === "" || $price === "" || $date === ""  ) {
        $message = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO `product` (product_name, price, date, qty, email) VALUES (?, ?, ?, ?, ?)");

        if ($stmt) {
            $stmt->bind_param("siiis", $product_name, $price, $date, $qty, $email);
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
</head>
<body>
    <?php if ($message !== ""): ?>
       <p><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
   <?php endif; ?>
    <form method="post" action="admin.php">
   <label>Product Name:</label><br>
   <input type="text" name="product name" placeholder="Enter product name" required><br><br>
   <label>Price:</label><br>
   <input type="number" name="price" placeholder="Enter price" required><br><br>
   <label>Date:</label><br>
   <input type="date" name="date" placeholder="Enter date" required><br><br>
 <label>Quantity:</label><br>
   <input type="number" name="qty" placeholder="Enter quantity" required><br><br>
    <label>Email:</label><br>
   <input type="email" name="email" placeholder="Enter email" required><br><br>
   <button>Add Product</button>
</form>
</body>
</html>