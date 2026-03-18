<?php
session_start();
require_once '../includes/auth_guard.php';
requireAdmin();
require_once '../config/db.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $valid = ['pending','completed','cancelled'];
    $oid   = (int)$_POST['order_id'];
    $stat  = $_POST['status'];

    if (in_array($stat, $valid, true) && $oid > 0) {
        $stmt = $db->prepare('UPDATE orders SET status = :s WHERE id = :id');
        $stmt->execute([':s' => $stat, ':id' => $oid]);
        $_SESSION['flash'] = 'Order #' . $oid . ' updated to ' . ucfirst($stat) . '.';
    }
    header('Location: index.php');
    exit;
}

$orders   = $db->query('SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC')->fetchAll();
$itemStmt = $db->prepare('SELECT * FROM order_items WHERE order_id = :oid');

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$pageTitle = 'Orders';
include '../includes/header.php';
?>

<div class="container">
    <div class="page-top">
        <div>
            <h1>Orders</h1>
            <p><?= count($orders) ?> order<?= count($orders) !== 1 ? 's' : '' ?></p>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div class="card"><div class="empty"><div class="empty-icon">📦</div><h3>No orders yet</h3></div></div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <?php $itemStmt->execute([':oid' => $order['id']]); $items = $itemStmt->fetchAll(); ?>
            <div class="card" style="margin-bottom:16px;">
                <div class="toolbar" style="flex-wrap:wrap;gap:10px;">
                    <div>
                        <strong>Order #<?= $order['id'] ?></strong>
                        <span style="color:var(--gray);font-size:12px;margin-left:10px;">
                            by <?= htmlspecialchars($order['username']) ?> · <?= date('M d, Y g:i A', strtotime($order['created_at'])) ?>
                        </span>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        <strong>$<?= number_format($order['total'], 2) ?></strong>
                        <span class="badge badge-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
                        <form method="POST" style="display:flex;gap:6px;align-items:center;">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <select name="status" style="padding:5px 8px;border:1px solid var(--border);border-radius:var(--radius);font-family:inherit;font-size:12px;outline:none;">
                                <option value="pending"   <?= $order['status']==='pending'   ? 'selected':'' ?>>Pending</option>
                                <option value="completed" <?= $order['status']==='completed' ? 'selected':'' ?>>Completed</option>
                                <option value="cancelled" <?= $order['status']==='cancelled' ? 'selected':'' ?>>Cancelled</option>
                            </select>
                            <button type="submit" class="btn btn-white btn-sm">Update</button>
                        </form>
                    </div>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td data-label="Product"><?= htmlspecialchars($item['product_name']) ?></td>
                                <td data-label="Price">$<?= number_format($item['price'], 2) ?></td>
                                <td data-label="Qty"><?= $item['quantity'] ?></td>
                                <td data-label="Subtotal">$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
