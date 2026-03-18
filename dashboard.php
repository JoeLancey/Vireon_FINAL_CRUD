<?php
session_start();
require_once 'includes/auth_guard.php';
requireAdmin();
require_once 'config/db.php';

$db = getDB();

$totalProducts = $db->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalOrders   = $db->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$pending       = $db->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
$revenue       = $db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status='completed'")->fetchColumn();
$totalUsers    = $db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();

$recentOrders = $db->query(
    'SELECT o.*, u.username FROM orders o
     JOIN users u ON o.user_id = u.id
     ORDER BY o.created_at DESC LIMIT 6'
)->fetchAll();

$pageTitle = 'Dashboard';
include 'includes/header.php';
?>

<div class="container">
    <div class="page-top">
        <div>
            <h1>Dashboard</h1>
            <p>Store overview</p>
        </div>
        <a href="products/create.php" class="btn btn-black">+ Add Product</a>
    </div>

    <div class="stats">
        <div class="stat"><div class="stat-label">Products</div><div class="stat-value"><?= $totalProducts ?></div></div>
        <div class="stat"><div class="stat-label">Total Orders</div><div class="stat-value"><?= $totalOrders ?></div></div>
        <div class="stat"><div class="stat-label">Pending</div><div class="stat-value"><?= $pending ?></div></div>
        <div class="stat"><div class="stat-label">Revenue</div><div class="stat-value">$<?= number_format($revenue, 0) ?></div></div>
        <div class="stat"><div class="stat-label">Customers</div><div class="stat-value"><?= $totalUsers ?></div></div>
    </div>

    <div class="card">
        <div class="toolbar">
            <span class="toolbar-title">Recent Orders</span>
            <a href="orders/index.php" class="btn btn-white btn-sm">View All</a>
        </div>
        <?php if (empty($recentOrders)): ?>
            <div class="empty">
                <div class="empty-icon">📦</div>
                <h3>No orders yet</h3>
            </div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $o): ?>
                    <tr>
                        <td data-label="Order #">#<?= $o['id'] ?></td>
                        <td data-label="Customer"><?= htmlspecialchars($o['username']) ?></td>
                        <td data-label="Total">$<?= number_format($o['total'], 2) ?></td>
                        <td data-label="Status"><span class="badge badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                        <td data-label="Date"><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
