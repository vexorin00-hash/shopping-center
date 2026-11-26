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
</head>
<body>
   <h1>Register</h1>
   <?php if ($message !== ""): ?>
       <p><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
   <?php endif; ?>
   <form method="post" action="register.php">
       <label>Username:</label><br>
       <input type="text" name="username" maxlength="15" placeholder="Enter your username" required><br><br>
       <label>Email:</label><br>
       <input type="email" name="email" maxlength="20" placeholder="Enter your email" required><br><br>
       <label>Address:</label><br>
       <input type="text" name="address" maxlength="20" placeholder="Enter your address" required><br><br>
       <label>Password:</label><br>
       <input type="password" name="password" placeholder="Enter your password" required><br><br>
       <button type="submit">Submit</button>
   </form>
</body>
</html>
