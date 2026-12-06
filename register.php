<?php
require "connect.php";

$message = "";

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
    <title>Register</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <main class="auth-page">
        <section class="auth-card">
            <h1>Create account</h1>
            <p>Join Techva to get started.</p>
            <?php if ($message !== ""): ?>
                <p class="auth-message" role="status"><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>
            <form method="post" action="register.php">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" maxlength="15" placeholder="Enter your username" autocomplete="username" required>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" maxlength="20" placeholder="Enter your email" autocomplete="email" required>
                <label for="address">Address</label>
                <input id="address" type="text" name="address" maxlength="20" placeholder="Enter your address" autocomplete="street-address" required>
                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Create a password" autocomplete="new-password" required>
                <button type="submit">Create account</button>
            </form>
            <a href="login.php">Already have an account? Sign in</a>
        </section>
    </main>
</body>
</html>
