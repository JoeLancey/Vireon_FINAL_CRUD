<?php
$_docRoot  = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/');
$_projRoot = rtrim(str_replace('\\', '/', dirname(__DIR__)), '/');
$root      = substr($_projRoot, strlen($_docRoot)) . '/';

$currentPage = basename($_SERVER['PHP_SELF']);
$currentDir  = basename(dirname($_SERVER['PHP_SELF']));
$username    = $_SESSION['username'] ?? '';
$role        = $_SESSION['role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vireon<?= isset($pageTitle) ? ' — ' . htmlspecialchars($pageTitle) : '' ?></title>
    <link rel="stylesheet" href="<?= $root ?>style.css">
</head>
<body>

<nav class="nav">
    <a href="<?= $root ?>index.php" class="nav-brand">VIREON</a>
    <ul class="nav-links">
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="<?= $root ?>dashboard.php" <?= $currentPage === 'dashboard.php' ? 'class="active"' : '' ?>>Dashboard</a></li>
            <li><a href="<?= $root ?>products/index.php" <?= $currentDir === 'products' ? 'class="active"' : '' ?>>Products</a></li>
            <li><a href="<?= $root ?>orders/index.php" <?= $currentDir === 'orders' && $currentPage === 'index.php' ? 'class="active"' : '' ?>>Orders</a></li>
            <li><a href="<?= $root ?>users/index.php" <?= $currentDir === 'users' ? 'class="active"' : '' ?>>Users</a></li>
            <li><span class="nav-user"><?= htmlspecialchars($username) ?></span></li>
            <li><a href="<?= $root ?>auth/profile.php" <?= $currentPage === 'profile.php' ? 'class="active"' : '' ?>>Profile</a></li>
            <li><a href="<?= $root ?>auth/logout.php" class="nav-logout">Logout</a></li>
        <?php else: ?>
            <li><a href="<?= $root ?>auth/login.php" <?= $currentPage === 'login.php' ? 'class="active"' : '' ?>>Login</a></li>
        <?php endif; ?>
    </ul>
</nav>
