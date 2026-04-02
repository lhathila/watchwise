<?php
require_once __DIR__ . '/admin_auth.php';
require_once __DIR__ . '/upload_helper.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);
$stmt = $con->prepare('SELECT * FROM movies WHERE id=? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$movie = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$movie) { die('Media not found'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = trim($_POST['category'] ?? 'movies');
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $poster_url = trim($_POST['poster_url'] ?? '');
    $banner_url = trim($_POST['banner_url'] ?? '');
    $video_path = trim($_POST['video_path'] ?? '');
    $release_year = (int)($_POST['release_year'] ?? 0);
    $age_rating = trim($_POST['age_rating'] ?? '');
    $match_rating = (int)($_POST['match_rating'] ?? 0);
    $trailer_url = trim($_POST['trailer_url'] ?? '');
    $moods = trim($_POST['moods'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $cast_names = trim($_POST['cast_names'] ?? '');
    $status = trim($_POST['status'] ?? 'Active');

    $posterUpload = ww_upload_file('poster_file', 'media/images/' . $category, ['jpg','jpeg','png','webp','gif']);
    $bannerUpload = ww_upload_file('banner_file', 'media/banners/' . $category, ['jpg','jpeg','png','webp','gif']);
    $videoUpload = ww_upload_file('video_file', 'media/videos/' . $category, ['mp4','webm']);
    if ($posterUpload) { $poster_url = $posterUpload; }
    if ($bannerUpload) { $banner_url = $bannerUpload; }
    if ($videoUpload) { $video_path = $videoUpload; }

    $stmt = $con->prepare('UPDATE movies SET category=?, title=?, description=?, poster_url=?, banner_url=?, release_year=?, age_rating=?, match_rating=?, trailer_url=?, moods=?, genre=?, duration=?, cast_names=?, status=?, video_path=? WHERE id=?');
    $stmt->bind_param('sssssisssssssssi', $category, $title, $description, $poster_url, $banner_url, $release_year, $age_rating, $match_rating, $trailer_url, $moods, $genre, $duration, $cast_names, $status, $video_path, $id);
    $stmt->execute();
    $stmt->close();
    header('Location: admin_movies.php');
    exit;
}
admin_header('Edit Media', 'movies');
?>
<h1 class="mb-4">Edit Movie / Drama / Cartoon</h1>
<div class="box">
<form method="post" enctype="multipart/form-data" class="row g-3">
<div class="col-md-6"><label class="form-label">Title</label><input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($movie['title']); ?>" required></div>
<div class="col-md-6"><label class="form-label">Category</label><select name="category" class="form-select"><option value="movies" <?php echo $movie['category']==='movies'?'selected':''; ?>>Movies</option><option value="dramas" <?php echo $movie['category']==='dramas'?'selected':''; ?>>Dramas / TV Shows</option><option value="cartoons" <?php echo $movie['category']==='cartoons'?'selected':''; ?>>Cartoons / Anime</option></select></div>
<div class="col-md-6"><label class="form-label">Poster Path</label><input type="text" name="poster_url" class="form-control" value="<?php echo htmlspecialchars($movie['poster_url']); ?>"></div>
<div class="col-md-6"><label class="form-label">Poster Upload</label><input type="file" name="poster_file" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Banner Path</label><input type="text" name="banner_url" class="form-control" value="<?php echo htmlspecialchars($movie['banner_url']); ?>"></div>
<div class="col-md-6"><label class="form-label">Banner Upload</label><input type="file" name="banner_file" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Video Path</label><input type="text" name="video_path" class="form-control" value="<?php echo htmlspecialchars($movie['video_path']); ?>"></div>
<div class="col-md-6"><label class="form-label">Video Upload</label><input type="file" name="video_file" class="form-control"></div>
<div class="col-md-3"><label class="form-label">Release Year</label><input type="number" name="release_year" class="form-control" value="<?php echo htmlspecialchars((string)$movie['release_year']); ?>"></div>
<div class="col-md-3"><label class="form-label">Age Rating</label><input type="text" name="age_rating" class="form-control" value="<?php echo htmlspecialchars($movie['age_rating']); ?>"></div>
<div class="col-md-3"><label class="form-label">Match Rating</label><input type="number" name="match_rating" class="form-control" value="<?php echo htmlspecialchars((string)$movie['match_rating']); ?>"></div>
<div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="Active" <?php echo ($movie['status'] ?? 'Active')==='Active'?'selected':''; ?>>Active</option><option value="Inactive" <?php echo ($movie['status'] ?? '')==='Inactive'?'selected':''; ?>>Inactive</option></select></div>
<div class="col-md-6"><label class="form-label">Trailer URL</label><input type="text" name="trailer_url" class="form-control" value="<?php echo htmlspecialchars($movie['trailer_url']); ?>"></div>
<div class="col-md-6"><label class="form-label">Moods</label><input type="text" name="moods" class="form-control" value="<?php echo htmlspecialchars($movie['moods']); ?>"></div>
<div class="col-md-6"><label class="form-label">Genre</label><input type="text" name="genre" class="form-control" value="<?php echo htmlspecialchars($movie['genre']); ?>"></div>
<div class="col-md-6"><label class="form-label">Duration</label><input type="text" name="duration" class="form-control" value="<?php echo htmlspecialchars($movie['duration']); ?>"></div>
<div class="col-12"><label class="form-label">Cast Names</label><input type="text" name="cast_names" class="form-control" value="<?php echo htmlspecialchars($movie['cast_names']); ?>"></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control"><?php echo htmlspecialchars($movie['description']); ?></textarea></div>
<div class="col-12"><button class="btn btn-info">Update</button> <a href="admin_movies.php" class="btn btn-secondary">Back</a></div>
</form>
</div>
<?php admin_footer(); ?>