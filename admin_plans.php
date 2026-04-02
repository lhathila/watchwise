<?php
require_once __DIR__ . '/admin_auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';
    $id = (int)($_POST['id'] ?? 0);
    $plan_name = trim($_POST['plan_name'] ?? '');
    $price = trim($_POST['price'] ?? '0');
    $duration = trim($_POST['duration'] ?? '');
    $status = trim($_POST['status'] ?? 'Active');
    if ($action === 'add' && $plan_name !== '' && $duration !== '') {
        $stmt = $con->prepare('INSERT INTO subscription_plans (plan_name, price, duration, status) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('sdss', $plan_name, $price, $duration, $status);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'edit' && $id > 0) {
        $stmt = $con->prepare('UPDATE subscription_plans SET plan_name=?, price=?, duration=?, status=? WHERE id=?');
        $stmt->bind_param('sdssi', $plan_name, $price, $duration, $status, $id);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'delete' && $id > 0) {
        $stmt = $con->prepare('DELETE FROM subscription_plans WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: admin_plans.php');
    exit;
}
$editId = (int)($_GET['edit'] ?? 0);
$editPlan = null;
if ($editId > 0) {
    $stmt = $con->prepare('SELECT * FROM subscription_plans WHERE id=?');
    $stmt->bind_param('i', $editId);
    $stmt->execute();
    $editPlan = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
$plans = $con->query('SELECT * FROM subscription_plans ORDER BY id DESC');
admin_header('Manage Plans', 'plans');
?>
<div class="row g-4">
<div class="col-lg-4"><div class="box"><h4 class="mb-3"><?php echo $editPlan ? 'Edit' : 'Add'; ?> Plan</h4>
<form method="post">
<input type="hidden" name="action" value="<?php echo $editPlan ? 'edit' : 'add'; ?>">
<input type="hidden" name="id" value="<?php echo (int)($editPlan['id'] ?? 0); ?>">
<div class="mb-3"><label class="form-label">Plan Name</label><input type="text" name="plan_name" class="form-control" value="<?php echo htmlspecialchars($editPlan['plan_name'] ?? ''); ?>" required></div>
<div class="mb-3"><label class="form-label">Price</label><input type="number" step="0.01" name="price" class="form-control" value="<?php echo htmlspecialchars((string)($editPlan['price'] ?? '')); ?>" required></div>
<div class="mb-3"><label class="form-label">Duration</label><input type="text" name="duration" class="form-control" value="<?php echo htmlspecialchars($editPlan['duration'] ?? ''); ?>" required></div>
<div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="Active" <?php echo (($editPlan['status'] ?? '')==='Active')?'selected':''; ?>>Active</option><option value="Inactive" <?php echo (($editPlan['status'] ?? '')==='Inactive')?'selected':''; ?>>Inactive</option></select></div>
<button class="btn btn-info"><?php echo $editPlan ? 'Update' : 'Save'; ?></button>
<?php if ($editPlan): ?><a class="btn btn-secondary" href="admin_plans.php">Cancel</a><?php endif; ?>
</form></div></div>
<div class="col-lg-8"><div class="box table-responsive">
<table class="table table-bordered align-middle"><thead><tr><th>ID</th><th>Plan</th><th>Price</th><th>Duration</th><th>Status</th><th width="180">Action</th></tr></thead><tbody>
<?php while($p = $plans->fetch_assoc()): ?><tr>
<td><?php echo (int)$p['id']; ?></td><td><?php echo htmlspecialchars($p['plan_name']); ?></td><td>₹<?php echo htmlspecialchars((string)$p['price']); ?></td><td><?php echo htmlspecialchars($p['duration']); ?></td>
<td><span class="badge <?php echo $p['status']==='Active'?'text-bg-success':'text-bg-secondary'; ?>"><?php echo htmlspecialchars($p['status']); ?></span></td>
<td><a class="btn btn-warning btn-sm" href="admin_plans.php?edit=<?php echo (int)$p['id']; ?>">Edit</a>
<form method="post" class="d-inline" onsubmit="return confirm('Delete this plan?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td>
</tr><?php endwhile; ?></tbody></table></div></div>
</div>
<?php admin_footer(); ?>