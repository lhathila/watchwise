<?php
include 'config.php';

$result = mysqli_query($con, "SELECT * FROM movies ORDER BY id DESC");

if (!$result) {
    die("Query Failed: " . mysqli_error($con));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Movies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background: #0b0f19;
        color: white;
    }

    .table img {
        width: 50px;
        height: 70px;
        object-fit: cover;
        border-radius: 6px;
        background: #111;
    }

    .badge-active {
        background-color: #198754;
        color: white;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
    }

    .badge-inactive {
        background-color: #dc3545;
        color: white;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
    }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Movies</h2>
            <a href="add_movie.php" class="btn btn-info">+ Add Movie</a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Poster</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Genre</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { 
                        $id = $row['id'] ?? '';
                        $poster = !empty($row['poster_url']) ? $row['poster_url'] : 'img/default.jpg';
                        $title = htmlspecialchars($row['title'] ?? '');
                        $category = htmlspecialchars($row['category'] ?? '');
                        $genre = htmlspecialchars($row['genre'] ?? '');
                        $year = htmlspecialchars($row['release_year'] ?? '');
                        $status = $row['status'] ?? 'Active';
                    ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td>
                            <img src="<?php echo $poster; ?>" alt="<?php echo $title; ?>">
                        </td>
                        <td><?php echo $title; ?></td>
                        <td><?php echo $category; ?></td>
                        <td><?php echo $genre; ?></td>
                        <td><?php echo $year; ?></td>
                        <td>
                            <?php if ($status === 'Active') { ?>
                            <span class="badge-active">Active</span>
                            <?php } else { ?>
                            <span class="badge-inactive">Inactive</span>
                            <?php } ?>
                        </td>
                        <td>
                            <a href="edit_movie.php?id=<?php echo $id; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete_movie.php?id=<?php echo $id; ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this movie?')">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>

                    <?php if (mysqli_num_rows($result) == 0) { ?>
                    <tr>
                        <td colspan="8" class="text-center">No movies found</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>