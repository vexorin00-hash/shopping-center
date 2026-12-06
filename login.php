<?php
session_start();
require "connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $message = "Enter your username and password.";
    } else {
        $stmt = $conn->prepare("SELECT `password` FROM `login` WHERE username = ?");

        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->bind_result($savedPassword);
            $isCorrect = false;

            // Check every matching username in case it was registered more than once.
            while ($stmt->fetch()) {
                // password_verify checks hashed passwords; hash_equals supports older plain-text rows.
                if (password_verify($password, $savedPassword) || hash_equals($savedPassword, $password)) {
                    $isCorrect = true;
                    break;
                }
            }

            if ($isCorrect) {
                session_regenerate_id(true);
                $_SESSION["username"] = $username;
                $stmt->close();
                header("Location: index.php");
                exit;
            }
            $message = "Incorrect username or password.";
            $stmt->close();
        } else {
            $message = "Could not check the login details.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <main class="auth-page">
        <section class="auth-card">
            <h1>Welcome back</h1>
            <p>Sign in to your Techva account.</p>
            <?php if ($message !== ""): ?>
                <p class="auth-message" role="status"><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>
            <form method="post" action="login.php">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" maxlength="15" autocomplete="username" required>
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
                <button type="submit">Login</button>
            </form>
            <a href="register.php">Create an account</a>
        </section>
    </main>
</body>
</html>
