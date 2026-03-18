<?php
require_once 'config/db.php';

$db   = getDB();
$hash = password_hash('admin123', PASSWORD_DEFAULT);

$check = $db->prepare('SELECT id FROM users WHERE username = :u LIMIT 1');
$check->execute([':u' => 'admin']);

if ($check->fetch()) {
    $db->prepare('UPDATE users SET password = :p, role = :r WHERE username = :u')
       ->execute([':p' => $hash, ':r' => 'admin', ':u' => 'admin']);
} else {
    $db->prepare('INSERT INTO users (username, password, role) VALUES (:u, :p, :r)')
       ->execute([':u' => 'admin', ':p' => $hash, ':r' => 'admin']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Admin — Vireon</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:420px;">
    <div class="form-wrap" style="margin-top:60px;text-align:center;">
        <h2>✅ Admin Ready</h2>
        <p>Admin account has been set up.</p>
        <br>
        <div class="alert alert-success" style="text-align:left;">
            <strong>Username:</strong> admin<br>
            <strong>Password:</strong> admin123
        </div>
        <br>
        <a href="auth/login.php" class="btn btn-black" style="width:100%;justify-content:center;">Go to Login →</a>
        <br><br>
        <div class="alert alert-error">⚠️ Delete this file after logging in!</div>
    </div>
</div>
</body>
</html>
