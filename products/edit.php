<?php
session_start();
require_once '../includes/auth_guard.php';
requireAdmin();
require_once '../config/db.php';

$db   = getDB();
$id   = (int)($_GET['id'] ?? 0);
$cats = ['shirt','hoodie','pants','jacket','shorts','accessories'];

if ($id <= 0) { header('Location: index.php'); exit; }

$stmt = $db->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) { header('Location: index.php'); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $desc  = trim($_POST['description'] ?? '');
    $cat   = trim($_POST['category'] ?? '');

    if (empty($name) || empty($price) || empty($cat)) {
        $error = 'Name, price, and category are required.';
    } elseif (!is_numeric($price) || (float)$price < 0) {
        $error = 'Price must be a valid non-negative number.';
    } elseif (!in_array($cat, $cats, true)) {
        $error = 'Invalid category.';
    } else {
        $stmt = $db->prepare('UPDATE products SET name=:n, price=:p, description=:d, category=:c WHERE id=:id');
        $stmt->execute([':n' => $name, ':p' => round((float)$price, 2), ':d' => $desc, ':c' => $cat, ':id' => $id]);
        $_SESSION['flash'] = '"' . htmlspecialchars($name) . '" updated.';
        header('Location: index.php');
        exit;
    }
}

$vals = ($_SERVER['REQUEST_METHOD'] === 'POST') ? $_POST : $product;

$pageTitle = 'Edit Product';
include '../includes/header.php';
?>

<div class="container">
    <div class="page-top">
        <h1>Edit Product</h1>
        <a href="index.php" class="btn btn-white">← Back</a>
    </div>

    <div class="form-wrap" style="margin:0;max-width:520px;">
        <p style="color:var(--gray);font-size:13px;margin-bottom:20px;">ID #<?= $id ?> — <?= htmlspecialchars($product['name']) ?></p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($vals['name'] ?? '') ?>" maxlength="150" required>
            </div>
            <div class="form-row">
                <div class="form-group" style="flex:1;">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">Select...</option>
                        <?php foreach ($cats as $c): ?>
                            <option value="<?= $c ?>" <?= (($vals['category'] ?? '') === $c) ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Price (USD) *</label>
                    <input type="number" name="price" value="<?= htmlspecialchars($vals['price'] ?? '') ?>" min="0" step="0.01" required>
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description"><?= htmlspecialchars($vals['description'] ?? '') ?></textarea>
            </div>
            <div class="form-row">
                <button type="submit" class="btn btn-black">Update Product</button>
                <a href="index.php" class="btn btn-white">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
