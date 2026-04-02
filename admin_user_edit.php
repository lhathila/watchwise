<?php
require_once __DIR__ . '/admin_auth.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);
$stmt = $con->prepare('SELECT * FROM users WHERE id=? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$user) { die('User not found'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $profile_image = trim($_POST['profile_image'] ?? '');
    $is_active = (int)($_POST['is_active'] ?? 0);
    $stmt = $con->prepare('UPDATE users SET name=?, email=?, profile_image=?, is_active=? WHERE id=?');
    $stmt->bind_param('sssii', $name, $email, $profile_image, $is_active, $id);
    $stmt->execute();
    $stmt->close();
    header('Location: admin_users.php');
    exit;
}
admin_header('Edit User', 'users');
?>
<h1 class="mb-4">Edit User</h1>
<div class="box">
<form method="post" class="row g-3">
<div class="col-md-6"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required></div>
<div class="col-12"><label class="form-label">Profile Image</label><input type="text" name="profile_image" class="form-control" value="<?php echo htmlspecialchars($user['profile_image']); ?>"></div>
<div class="col-md-4"><label class="form-label">Status</label><select name="is_active" class="form-select"><option value="1" <?php echo (int)$user['is_active']===1?'selected':''; ?>>Active</option><option value="0" <?php echo (int)$user['is_active']===0?'selected':''; ?>>Inactive</option></select></div>
<div class="col-12"><button class="btn btn-info">Update</button> <a href="admin_users.php" class="btn btn-secondary">Back</a></div>
</form>
</div>
<?php admin_footer(); ?>