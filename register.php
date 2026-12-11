<?php
require "connect.php";

$message = "";
$allowedReturns = ["index.php", "customer/cart.php", "customer/wishlist.php"];
$returnTo = (string) ($_POST["return_to"] ?? $_GET["return"] ?? "index.php");
if (!in_array($returnTo, $allowedReturns, true)) {
    $returnTo = "index.php";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $email === "" || $address === "" || $password === "") {
        $message = "Please fill in all fields.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO `login` (username, email, address, `password`) VALUES (?, ?, ?, ?)");

        if ($stmt) {
            $stmt->bind_param("ssss", $username, $email, $address, $hashedPassword);
            $message = $stmt->execute() ? "Registration saved. You can now log in." : "Could not save registration.";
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
    <title>Create an account · Techva</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <main class="auth-page">
        <section class="auth-card">
            <a class="auth-brand" href="index.php"><span class="auth-brand-mark">T</span> techva<span>.</span></a>
            <p class="auth-eyebrow">JOIN THE COMMUNITY</p>
            <h1>Create account</h1>
            <p>Join Techva to get started.</p>
            <?php if ($message !== ""): ?>
                <p class="auth-message" role="status"><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>
            <form method="post" action="register.php">
                <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo, ENT_QUOTES, "UTF-8") ?>">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" maxlength="15" placeholder="Choose a username" autocomplete="username" required>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" maxlength="20" placeholder="you@example.com" autocomplete="email" required>
                <label for="address">Address</label>
                <input id="address" type="text" name="address" maxlength="20" placeholder="Enter your address" autocomplete="street-address" required>
                <label for="password">Password</label>
                <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" placeholder="At least 8 characters" required>
                <button type="submit">Create account</button>
            </form>
            <p class="auth-switch">Already have an account? <a href="login.php?return=<?= rawurlencode($returnTo) ?>">Sign in</a></p>
            <a class="auth-home-link" href="index.php">← Back to storefront</a>
        </section>
    </main>
</body>
</html>
