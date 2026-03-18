<?php
session_start();
require_once '../includes/auth_guard.php';
requireLogin();
require_once '../config/db.php';

$db   = getDB();
$stmt = $db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

$pageTitle = 'Profile';
include '../includes/header.php';
?>

<div class="container">
    <div class="page-top">
        <h1>Profile</h1>
    </div>

    <div class="profile-grid">
        <div class="stat">
            <div class="stat-label">Username</div>
            <div style="font-size:16px;font-weight:600;margin-top:4px;"><?= htmlspecialchars($user['username']) ?></div>
        </div>
        <div class="stat">
            <div class="stat-label">Role</div>
            <div style="font-size:16px;font-weight:600;margin-top:4px;"><?= ucfirst($user['role']) ?></div>
        </div>
        <div class="stat">
            <div class="stat-label">Member Since</div>
            <div style="font-size:14px;font-weight:600;margin-top:4px;"><?= date('M d, Y', strtotime($user['created_at'])) ?></div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
