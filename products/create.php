<?php
session_start();
require_once '../includes/auth_guard.php';
requireAdmin();
require_once '../config/db.php';

$error   = '';
$cats    = ['shirt','hoodie','pants','jacket','shorts','accessories'];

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
        $db   = getDB();
        $stmt = $db->prepare('INSERT INTO products (name, price, description, category) VALUES (:n,:p,:d,:c)');
        $stmt->execute([':n' => $name, ':p' => round((float)$price, 2), ':d' => $desc, ':c' => $cat]);
        $_SESSION['flash'] = '"' . htmlspecialchars($name) . '" added.';
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Add Product';
include '../includes/header.php';
?>

<div class="container">
    <div class="page-top">
        <h1>Add Product</h1>
        <a href="index.php" class="btn btn-white">← Back</a>
    </div>

    <div class="form-wrap" style="margin:0;max-width:520px;">
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="e.g. Vireon Classic Tee" maxlength="150" required>
            </div>
            <div class="form-row">
                <div class="form-group" style="flex:1;">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">Select...</option>
                        <?php foreach ($cats as $c): ?>
                            <option value="<?= $c ?>" <?= (($_POST['category'] ?? '') === $c) ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Price (USD) *</label>
                    <input type="number" name="price" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" placeholder="0.00" min="0" step="0.01" required>
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" placeholder="Short product description..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            </div>
            <div class="form-row">
                <button type="submit" class="btn btn-black">Save Product</button>
                <a href="index.php" class="btn btn-white">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
