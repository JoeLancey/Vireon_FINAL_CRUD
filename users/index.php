<?php
session_start();
require_once '../includes/auth_guard.php';
requireAdmin();
require_once '../config/db.php';

$db    = getDB();
$error = '';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action   = $_POST['action'] ?? '';
    $targetId = (int)($_POST['user_id'] ?? 0);

    if ($targetId === (int)$_SESSION['user_id']) {
        $error = 'You cannot modify your own account here.';
    } elseif ($targetId > 0) {
        if ($action === 'promote') {
            $db->prepare("UPDATE users SET role='admin' WHERE id=:id")->execute([':id'=>$targetId]);
            $_SESSION['flash'] = 'User promoted to Admin.';
        } elseif ($action === 'demote') {
            $db->prepare("UPDATE users SET role='user' WHERE id=:id")->execute([':id'=>$targetId]);
            $_SESSION['flash'] = 'Admin role removed.';
        } elseif ($action === 'delete') {
            $db->prepare("DELETE FROM users WHERE id=:id")->execute([':id'=>$targetId]);
            $_SESSION['flash'] = 'User deleted.';
        }
        header('Location: index.php');
        exit;
    }
}

$users = $db->query('SELECT id, username, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();

$pageTitle = 'Users';
include '../includes/header.php';
?>

<div class="container">
    <div class="page-top">
        <div>
            <h1>Users</h1>
            <p><?= count($users) ?> account<?= count($users) !== 1 ? 's' : '' ?></p>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Username</th><th>Role</th><th>Registered</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): $isSelf = ((int)$u['id'] === (int)$_SESSION['user_id']); ?>
                    <tr>
                        <td data-label="#"><?= $u['id'] ?></td>
                        <td data-label="Username">
                            <strong><?= htmlspecialchars($u['username']) ?></strong>
                            <?php if ($isSelf): ?><span class="badge" style="background:#fef9c3;color:#854d0e;margin-left:6px;">You</span><?php endif; ?>
                        </td>
                        <td data-label="Role"><span class="badge badge-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
                        <td data-label="Registered"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                        <td data-label="Actions">
                            <?php if (!$isSelf): ?>
                            <div class="actions">
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <input type="hidden" name="action" value="<?= $u['role']==='user' ? 'promote' : 'demote' ?>">
                                    <button type="submit" class="btn btn-white btn-sm"><?= $u['role']==='user' ? 'Make Admin' : 'Revoke Admin' ?></button>
                                </form>
                                <button class="btn btn-red btn-sm" onclick="confirmDel(<?= $u['id'] ?>, '<?= htmlspecialchars(addslashes($u['username'])) ?>')">Delete</button>
                            </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal-overlay" id="delModal">
    <div class="modal">
        <h3>Delete User</h3>
        <p id="delMsg"></p>
        <form method="POST" id="delForm">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="user_id" id="delId" value="">
            <div class="modal-actions">
                <button type="button" class="btn btn-white" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn btn-red">Delete</button>
            </div>
        </form>
    </div>
</div>

<script>
function confirmDel(id, name) {
    document.getElementById('delMsg').textContent = 'Delete "' + name + '"? This cannot be undone.';
    document.getElementById('delId').value = id;
    document.getElementById('delModal').classList.add('show');
}
function closeModal() { document.getElementById('delModal').classList.remove('show'); }
document.getElementById('delModal').addEventListener('click', function(e) { if (e.target===this) closeModal(); });
</script>

<?php include '../includes/footer.php'; ?>
