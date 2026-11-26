<?php
// XAMPP's default MySQL settings are usually user "root" with no password.
$conn = mysqli_connect("localhost", "root", "", "site");

if (!$conn) {
    // Show a simple result when connect.php is opened directly.
    if (basename($_SERVER["SCRIPT_NAME"]) === "connect.php") {
        echo "not connect";
    }
    die();
}

mysqli_set_charset($conn, "utf8mb4");

if (basename($_SERVER["SCRIPT_NAME"]) === "connect.php") {
    echo "connect";
}
?>
