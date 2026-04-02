<?php
require_once __DIR__ . '/admin_auth.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $con->prepare("DELETE FROM movies WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
header("Location: admin_movies.php");
exit;
?>