<?php
session_start();
$pageTitle = 'Home';
include 'includes/header.php';
?>
<div class="hero">
    <h1>VIREON</h1>
    <p>Admin Panel — Manage your store</p>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="dashboard.php" class="btn btn-white">Go to Dashboard</a>
    <?php else: ?>
        <a href="auth/login.php" class="btn btn-white">Login</a>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
