<?php
require_once __DIR__ . '/config.php';

const ADMIN_EMAIL = 'admin@watchwise.com';
const ADMIN_PASSWORD = '123456';

function require_admin(): void {
    if (empty($_SESSION['is_admin'])) {
        header('Location: adminlogin.php');
        exit;
    }
}

function admin_header(string $title, string $active = 'dashboard'): void {
    $items = [
        'dashboard' => ['label' => 'Dashboard', 'href' => 'admin_dashboard.php'],
        'movies' => ['label' => 'Movies', 'href' => 'admin_movies.php'],
        'plans' => ['label' => 'Plans', 'href' => 'admin_plans.php'],
        'offers' => ['label' => 'Offers', 'href' => 'admin_offers.php'],
        'users' => ['label' => 'Users', 'href' => 'admin_users.php'],
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($title); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#08111d;color:#fff;font-family:Arial,sans-serif}
.sidebar{position:fixed;left:0;top:0;bottom:0;width:250px;background:#0f1b2d;padding:24px;overflow:auto}
.sidebar h3{color:#00d2ff;margin-bottom:24px;text-align:center}
.sidebar a{display:block;color:#d7e3f4;text-decoration:none;padding:12px 14px;border-radius:12px;margin-bottom:10px}
.sidebar a.active,.sidebar a:hover{background:#15243a;color:#00d2ff}
.main{margin-left:270px;padding:28px}
.box,.card-box{background:#0f1b2d;border:1px solid rgba(255,255,255,.06);border-radius:18px;padding:22px}
.form-control,.form-select,.form-control:focus,.form-select:focus{background:#08111d;color:#fff;border-color:#30455f;box-shadow:none}
.table{--bs-table-bg:#0f1b2d;--bs-table-border-color:#23364d}
.thumb{width:74px;height:74px;border-radius:12px;object-fit:cover;background:#08111d}
.video-badge{font-size:12px;color:#9cc9e3}
@media(max-width:991px){.sidebar{position:static;width:100%;height:auto}.main{margin-left:0}}
</style>
</head>
<body>
<div class="sidebar">
<h3>WatchWise Admin</h3>
<?php foreach($items as $key=>$item): ?>
<a class="<?php echo $active === $key ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($item['href']); ?>"><?php echo htmlspecialchars($item['label']); ?></a>
<?php endforeach; ?>
<a href="admin_logout.php">Logout</a>
</div>
<div class="main">
<?php }

function admin_footer(): void {
    echo '</div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script></body></html>';
}
?>