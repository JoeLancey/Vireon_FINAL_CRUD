<?php
session_start();
require_once '../includes/auth_guard.php';
requireAdmin();
require_once '../config/db.php';

$db      = getDB();
$perPage = 10;
$page    = max(1, (int)($_GET['page'] ?? 1));
$search  = trim($_GET['search'] ?? '');
$cat     = trim($_GET['category'] ?? '');

$conditions = [];
$params     = [];

if ($search !== '') {
    $conditions[] = '(name LIKE :s OR description LIKE :s2)';
    $params[':s']  = '%' . $search . '%';
    $params[':s2'] = '%' . $search . '%';
}
if ($cat !== '') {
    $conditions[] = 'category = :cat';
    $params[':cat'] = $cat;
}

$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

$total      = (int)$db->prepare("SELECT COUNT(*) FROM products $where")->execute($params) ? $db->prepare("SELECT COUNT(*) FROM products $where") : null;
$countStmt  = $db->prepare("SELECT COUNT(*) FROM products $where");
$countStmt->execute($params);
$totalRows  = (int)$countStmt->fetchColumn();
$totalPages = max(1, ceil($totalRows / $perPage));
$page       = min($page, $totalPages);
$offset     = ($page - 1) * $perPage;

$stmt = $db->prepare("SELECT * FROM products $where ORDER BY created_at DESC LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) $stmt->bindValue($k, $v);
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset,  PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

$categories = $db->query("SELECT DISTINCT category FROM products ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$pageTitle = 'Products';
include '../includes/header.php';
?>

<div class="container">
    <div class="page-top">
        <div>
            <h1>Products</h1>
            <p><?= $totalRows ?> item<?= $totalRows !== 1 ? 's' : '' ?></p>
        </div>
        <a href="create.php" class="btn btn-black">+ Add Product</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="toolbar">
            <form method="GET" class="search-form">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search...">
                <select name="category">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c ?>" <?= $cat === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-black btn-sm">Search</button>
                <?php if ($search || $cat): ?>
                    <a href="index.php" class="btn btn-white btn-sm">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (empty($products)): ?>
            <div class="empty">
                <div class="empty-icon">📦</div>
                <h3>No products found</h3>
                <p><?= $search || $cat ? 'Try a different search.' : 'Add your first product.' ?></p>
            </div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td data-label="#"><?= $p['id'] ?></td>
                        <td data-label="Name"><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                        <td data-label="Category"><span class="badge badge-<?= $p['category'] ?>"><?= ucfirst($p['category']) ?></span></td>
                        <td data-label="Price">$<?= number_format($p['price'], 2) ?></td>
                        <td data-label="Added"><?= date('M d, Y', strtotime($p['created_at'])) ?></td>
                        <td data-label="Actions">
                            <div class="actions">
                                <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-white btn-sm">Edit</a>
                                <button class="btn btn-red btn-sm" onclick="confirmDelete(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['name'])) ?>')">Delete</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?><a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($cat) ?>">‹</a><?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i === $page): ?><span class="current"><?= $i ?></span>
                <?php else: ?><a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($cat) ?>"><?= $i ?></a><?php endif; ?>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?><a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($cat) ?>">›</a><?php endif; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<div class="modal-overlay" id="delModal">
    <div class="modal">
        <h3>Delete Product</h3>
        <p id="delMsg"></p>
        <div class="modal-actions">
            <button class="btn btn-white" onclick="closeModal()">Cancel</button>
            <a id="delBtn" href="#" class="btn btn-red">Delete</a>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, name) {
    document.getElementById('delMsg').textContent = 'Delete "' + name + '"? This cannot be undone.';
    document.getElementById('delBtn').href = 'delete.php?id=' + id;
    document.getElementById('delModal').classList.add('show');
}
function closeModal() { document.getElementById('delModal').classList.remove('show'); }
document.getElementById('delModal').addEventListener('click', function(e) { if (e.target===this) closeModal(); });
</script>

<?php include '../includes/footer.php'; ?>
