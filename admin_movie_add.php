<?php
require_once __DIR__ . '/admin_auth.php';
require_once __DIR__ . '/upload_helper.php';
require_admin();

$error = '';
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

    if ($title === '') {
        $error = 'Title is required.';
    } else {
        $stmt = $con->prepare('INSERT INTO movies (category, title, description, poster_url, banner_url, release_year, age_rating, match_rating, trailer_url, moods, genre, duration, cast_names, status, video_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('sssssisssssssss', $category, $title, $description, $poster_url, $banner_url, $release_year, $age_rating, $match_rating, $trailer_url, $moods, $genre, $duration, $cast_names, $status, $video_path);
        $stmt->execute();
        $stmt->close();
        header('Location: admin_movies.php');
        exit;
    }
}
admin_header('Add Media', 'movies');
?>
<h1 class="mb-4">Add Movie / Drama / Cartoon</h1>
<?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<div class="box">
<form method="post" enctype="multipart/form-data" class="row g-3">
<div class="col-md-6"><label class="form-label">Title</label><input type="text" name="title" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Category</label><select name="category" class="form-select"><option value="movies">Movies</option><option value="dramas">Dramas / TV Shows</option><option value="cartoons">Cartoons / Anime</option></select></div>
<div class="col-md-6"><label class="form-label">Poster Path</label><input type="text" name="poster_url" class="form-control" placeholder="media/images/movies/file.jpg"></div>
<div class="col-md-6"><label class="form-label">Poster Upload</label><input type="file" name="poster_file" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Banner Path</label><input type="text" name="banner_url" class="form-control" placeholder="media/banners/movies/file.jpg"></div>
<div class="col-md-6"><label class="form-label">Banner Upload</label><input type="file" name="banner_file" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Video Path</label><input type="text" name="video_path" class="form-control" placeholder="media/videos/movies/file.mp4"></div>
<div class="col-md-6"><label class="form-label">Video Upload</label><input type="file" name="video_file" class="form-control" accept="video/mp4,video/webm"></div>
<div class="col-md-3"><label class="form-label">Release Year</label><input type="number" name="release_year" class="form-control"></div>
<div class="col-md-3"><label class="form-label">Age Rating</label><input type="text" name="age_rating" class="form-control" placeholder="U/A 13+"></div>
<div class="col-md-3"><label class="form-label">Match Rating</label><input type="number" name="match_rating" class="form-control" placeholder="95"></div>
<div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="Active">Active</option><option value="Inactive">Inactive</option></select></div>
<div class="col-md-6"><label class="form-label">Trailer URL</label><input type="text" name="trailer_url" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Moods</label><input type="text" name="moods" class="form-control" placeholder="action sci-fi space"></div>
<div class="col-md-6"><label class="form-label">Genre</label><input type="text" name="genre" class="form-control" placeholder="Sci-Fi, Adventure"></div>
<div class="col-md-6"><label class="form-label">Duration</label><input type="text" name="duration" class="form-control" placeholder="2h 28m"></div>
<div class="col-12"><label class="form-label">Cast Names</label><input type="text" name="cast_names" class="form-control" placeholder="Actor 1, Actor 2"></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control"></textarea></div>
<div class="col-12"><button class="btn btn-info">Save</button> <a href="admin_movies.php" class="btn btn-secondary">Back</a></div>
</form>
</div>
<?php admin_footer(); ?>