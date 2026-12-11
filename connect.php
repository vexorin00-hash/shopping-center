<?php
$isDirectAccess = isset($_SERVER["SCRIPT_NAME"]) && basename($_SERVER["SCRIPT_NAME"]) === "connect.php";
$connectionError = false;

try {
    $conn = new mysqli("localhost", "root", "", "site");
    if ($conn->connect_errno) {
        $conn = null;
        $connectionError = true;
    } else {
        $conn->set_charset("utf8mb4");
    }
} catch (mysqli_sql_exception $error) {
    $conn = null;
    $connectionError = true;
}

if ($connectionError) {
    if (!$isDirectAccess) {
        http_response_code(503);
        exit("Database connection failed. Check that MySQL is running and the site database is available.");
    }
    http_response_code(503);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Connection status · Techva</title>
        <link rel="stylesheet" href="store-pages.css">
    </head>
    <body class="welcome-body">
        <main class="welcome-page">
            <a class="store-logo" href="index.php"><span class="store-logo-mark">T</span>techva<span class="logo-dot">.</span></a>
            <section class="welcome-card connection-card">
                <span class="connection-icon connection-error-icon">!</span>
                <p class="eyebrow">SYSTEM STATUS</p>
                <h1>Database is<br><em>unavailable.</em></h1>
                <p>Start MySQL in XAMPP and confirm the <strong>site</strong> database is available, then reload this page.</p>
                <a class="button button-dark" href="index.php">Back to Techva <span>→</span></a>
            </section>
            <p class="welcome-footnote">Techva connection status</p>
        </main>
    </body>
    </html>
    <?php
    exit;
}

if ($isDirectAccess):
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Connection status · Techva</title>
        <link rel="stylesheet" href="store-pages.css">
    </head>
    <body class="welcome-body">
        <main class="welcome-page">
            <a class="store-logo" href="index.php"><span class="store-logo-mark">T</span>techva<span class="logo-dot">.</span></a>
            <section class="welcome-card connection-card">
                <span class="connection-icon">✓</span>
                <p class="eyebrow">SYSTEM STATUS</p>
                <h1>You're all<br><em>connected.</em></h1>
                <p>Techva can now reach the store database and its catalogue.</p>
                <a class="button button-dark" href="index.php">Go to storefront <span>→</span></a>
            </section>
            <p class="welcome-footnote">Techva connection status</p>
        </main>
    </body>
    </html>
    <?php
endif;
?>
