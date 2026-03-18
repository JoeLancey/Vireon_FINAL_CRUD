<?php
session_start();
require_once '../includes/auth_guard.php';
requireAdmin();
require_once '../config/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

$db   = getDB();
$stmt = $db->prepare('SELECT name FROM products WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    $_SESSION['flash'] = 'Product not found.';
    header('Location: index.php');
    exit;
}

$stmt = $db->prepare('DELETE FROM products WHERE id = :id');
$stmt->execute([':id' => $id]);
$_SESSION['flash'] = '"' . $product['name'] . '" deleted.';
header('Location: index.php');
exit;
