<?php
require_once __DIR__ . '/admin_auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $discount = trim($_POST['discount'] ?? '');
    $status = trim($_POST['status'] ?? 'Active');
    if ($action === 'add' && $title !== '') {
        $stmt = $con->prepare('INSERT INTO special_offers (title, description, discount, status) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $title, $description, $discount, $status);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'edit' && $id > 0) {
        $stmt = $con->prepare('UPDATE special_offers SET title=?, description=?, discount=?, status=? WHERE id=?');
        $stmt->bind_param('ssssi', $title, $description, $discount, $status, $id);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'delete' && $id > 0) {
        $stmt = $con->prepare('DELETE FROM special_offers WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: admin_offers.php');
    exit;
}
$editId = (int)($_GET['edit'] ?? 0);
$editOffer = null;
if ($editId > 0) {
    $stmt = $con->prepare('SELECT * FROM special_offers WHERE id=?');
    $stmt->bind_param('i', $editId);
    $stmt->execute();
    $editOffer = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
$offers = $con->query('SELECT * FROM special_offers ORDER BY id DESC');
admin_header('Manage Offers', 'offers');
?>
<div class="row g-4">
<div class="col-lg-4"><div class="box"><h4 class="mb-3"><?php echo $editOffer ? 'Edit Offer' : 'Add Offer'; ?></h4>
<form method="post">
<input type="hidden" name="action" value="<?php echo $editOffer ? 'edit' : 'add'; ?>">
<input type="hidden" name="id" value="<?php echo (int)($editOffer['id'] ?? 0); ?>">
<div class="mb-3"><label class="form-label">Title</label><input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($editOffer['title'] ?? ''); ?>" required></div>
<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control"><?php echo htmlspecialchars($editOffer['description'] ?? ''); ?></textarea></div>
<div class="mb-3"><label class="form-label">Discount</label><input type="text" name="discount" class="form-control" value="<?php echo htmlspecialchars($editOffer['discount'] ?? ''); ?>" placeholder="20% OFF"></div>
<div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="Active" <?php echo (($editOffer['status'] ?? '')==='Active')?'selected':''; ?>>Active</option><option value="Inactive" <?php echo (($editOffer['status'] ?? '')==='Inactive')?'selected':''; ?>>Inactive</option></select></div>
<button class="btn btn-info"><?php echo $editOffer ? 'Update' : 'Save'; ?></button>
<?php if ($editOffer): ?><a class="btn btn-secondary" href="admin_offers.php">Cancel</a><?php endif; ?>
</form></div></div>
<div class="col-lg-8"><div class="box table-responsive">
<table class="table table-bordered align-middle"><thead><tr><th>ID</th><th>Title</th><th>Description</th><th>Discount</th><th>Status</th><th width="180">Action</th></tr></thead><tbody>
<?php while($o = $offers->fetch_assoc()): ?><tr>
<td><?php echo (int)$o['id']; ?></td><td><?php echo htmlspecialchars($o['title']); ?></td><td><?php echo htmlspecialchars($o['description']); ?></td><td><?php echo htmlspecialchars($o['discount']); ?></td>
<td><span class="badge <?php echo $o['status']==='Active'?'text-bg-success':'text-bg-secondary'; ?>"><?php echo htmlspecialchars($o['status']); ?></span></td>
<td><a class="btn btn-warning btn-sm" href="admin_offers.php?edit=<?php echo (int)$o['id']; ?>">Edit</a>
<form method="post" class="d-inline" onsubmit="return confirm('Delete this offer?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo (int)$o['id']; ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td>
</tr><?php endwhile; ?></tbody></table></div></div>
</div>
<?php admin_footer(); ?>