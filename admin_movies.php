<?php
require_once __DIR__ . '/admin_auth.php';
require_admin();
$result = $con->query("SELECT * FROM movies ORDER BY id DESC");
admin_header('Manage Movies', 'movies');
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Manage Movies / Dramas / Cartoons</h1>
    <a href="admin_movie_add.php" class="btn btn-info">+ Add Media</a>
</div>
<div class="box">
<div class="table-responsive">
<table class="table table-bordered table-striped align-middle">
<thead>
<tr><th>ID</th><th>Poster</th><th>Title</th><th>Category</th><th>Year</th><th>Rating</th><th>Status</th><th>Video</th><th width="210">Action</th></tr>
</thead>
<tbody>
<?php while($movie = $result->fetch_assoc()): ?>
<tr>
<td><?php echo (int)$movie['id']; ?></td>
<td><img class="thumb" src="<?php echo htmlspecialchars($movie['poster_url'] ?: 'img/image.png'); ?>" alt=""></td>
<td><?php echo htmlspecialchars($movie['title']); ?></td>
<td><?php echo htmlspecialchars($movie['category']); ?></td>
<td><?php echo htmlspecialchars((string)$movie['release_year']); ?></td>
<td><?php echo htmlspecialchars((string)$movie['match_rating']); ?>%</td>
<td><span class="badge <?php echo ($movie['status'] ?? 'Active') === 'Active' ? 'text-bg-success' : 'text-bg-secondary'; ?>"><?php echo htmlspecialchars($movie['status'] ?? 'Active'); ?></span></td>
<td><?php echo !empty($movie['video_path']) ? 'Yes' : 'No'; ?></td>
<td>
<a href="admin_movie_edit.php?id=<?php echo (int)$movie['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="admin_movie_delete.php?id=<?php echo (int)$movie['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this media item?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>
<?php admin_footer(); ?>