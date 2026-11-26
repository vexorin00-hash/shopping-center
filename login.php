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
</head>
<body>
    <h1>Login</h1>
    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <form method="post" action="login.php">
        <label>Username:</label><br>
        <input type="text" name="username" maxlength="15" required><br><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
