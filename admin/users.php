<?php
require_once __DIR__ . "/../connect.php";

$users = [];
$loadError = "";
try {
    $result = $conn->query("SELECT username, email, address FROM `login` ORDER BY username ASC");
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
} catch (Throwable $error) {
    $loadError = "The user list is unavailable. Check that the login table exists in the site database.";
}
$activeNav = "users";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users · Techva</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="admin-layout">
    <?php require __DIR__ . "/sidebar.php"; ?>
    <main class="content-panel">
        <div class="page-content">
            <div class="page-heading-row">
                <div><p class="eyebrow">STORE MANAGEMENT</p><h1>Users</h1><p class="page-subtitle">A clear view of the people who have joined Techva.</p></div>
                <span class="count-pill"><?= count($users) ?> total</span>
            </div>
            <?php if ($loadError !== ""): ?>
                <p class="form-message form-message-error" role="alert"><?= htmlspecialchars($loadError, ENT_QUOTES, "UTF-8") ?></p>
            <?php else: ?>
                <section class="product-list users-list">
                    <div class="product-table-wrap">
                        <table class="product-table users-table">
                            <thead><tr><th>Member</th><th>Email</th><th>Address</th><th>Account</th></tr></thead>
                            <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><div class="member-cell"><span class="member-avatar"><?= htmlspecialchars(strtoupper(substr($user["username"], 0, 1)), ENT_QUOTES, "UTF-8") ?></span><strong><?= htmlspecialchars($user["username"], ENT_QUOTES, "UTF-8") ?></strong></div></td>
                                    <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td>
                                    <td><?= htmlspecialchars($user["address"], ENT_QUOTES, "UTF-8") ?></td>
                                    <td><span class="account-status"><span class="status-dot"></span>Active</span></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if ($users === []): ?><tr><td colspan="4" class="empty-table">No registered users yet.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
