<?php
require_once __DIR__ . '/admin_auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if ($action === 'delete' && $id > 0) {
        $stmt = $con->prepare('DELETE FROM users WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'toggle' && $id > 0) {
        $stmt = $con->prepare('UPDATE users SET is_active = IF(is_active=1,0,1) WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: admin_users.php');
    exit;
}
$users = $con->query('SELECT * FROM users ORDER BY id DESC');
admin_header('Manage Users', 'users');
?>
<h1 class="mb-4">Manage Users</h1>
<div class="box table-responsive">
<table class="table table-bordered align-middle">
<thead><tr><th>ID</th><th>Image</th><th>Name</th><th>Email</th><th>Status</th><th>Created</th><th width="200">Action</th></tr></thead>
<tbody>
<?php while($u = $users->fetch_assoc()): ?>
<tr>
<td><?php echo (int)$u['id']; ?></td>
<td><img class="thumb" src="<?php echo htmlspecialchars($u['profile_image'] ?: 'uploads/default-user.png'); ?>" alt=""></td>
<td><?php echo htmlspecialchars($u['name']); ?></td>
<td><?php echo htmlspecialchars($u['email']); ?></td>
<td><span class="badge <?php echo (int)$u['is_active']===1 ? 'text-bg-success' : 'text-bg-secondary'; ?>"><?php echo (int)$u['is_active']===1 ? 'Active' : 'Inactive'; ?></span></td>
<td><?php echo htmlspecialchars($u['created_at']); ?></td>
<td>
<a class="btn btn-warning btn-sm" href="admin_user_edit.php?id=<?php echo (int)$u['id']; ?>">Edit</a>
<form method="post" class="d-inline">
<input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>">
<button class="btn btn-secondary btn-sm"><?php echo (int)$u['is_active']===1 ? 'Deactivate' : 'Activate'; ?></button>
</form>
<form method="post" class="d-inline" onsubmit="return confirm('Delete this user?')">
<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>">
<button class="btn btn-danger btn-sm">Delete</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
<?php admin_footer(); ?>