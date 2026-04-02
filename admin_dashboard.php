<?php
require_once __DIR__ . '/admin_auth.php';
require_admin();

$adminName  = $_SESSION['admin_name'] ?? 'Admin';
$adminEmail = $_SESSION['admin_email'] ?? 'admin@example.com';
$adminImage = $_SESSION['admin_image'] ?? 'img/admin-avatar.png';

$totalMovies = (int)($con->query("SELECT COUNT(*) AS c FROM movies")->fetch_assoc()['c'] ?? 0);
$totalUsers = (int)($con->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'] ?? 0);
$activePlans = (int)($con->query("SELECT COUNT(*) AS c FROM subscription_plans WHERE status='Active'")->fetch_assoc()['c'] ?? 0);
$totalOffers = (int)($con->query("SELECT COUNT(*) AS c FROM special_offers")->fetch_assoc()['c'] ?? 0);
$totalRevenue = (float)($con->query("SELECT COALESCE(SUM(amount),0) AS c FROM payment_records WHERE payment_status='Paid'")->fetch_assoc()['c'] ?? 0);
$recentMovies = $con->query("SELECT id,title,category,release_year,status,poster_url,video_path FROM movies ORDER BY id DESC LIMIT 8");

admin_header('Dashboard', 'dashboard');
?>

<style>
.dashboard-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.dashboard-title h1 {
    margin: 0;
}

.dashboard-title p {
    margin: 6px 0 0;
    color: #9ca3af;
}

.admin-profile-mini {
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 14px;
    padding: 10px 14px;
}

.admin-profile-mini img {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #0dcaf0;
}

.admin-profile-mini .name {
    font-weight: 700;
    font-size: 15px;
    margin: 0;
}

.admin-profile-mini .email {
    margin: 0;
    font-size: 12px;
    color: #9ca3af;
}

.quick-btns {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.card-box {
    height: 100%;
}

.stat-icon {
    font-size: 26px;
    margin-bottom: 10px;
}

.dashboard-profile-card {
    display: flex;
    align-items: center;
    gap: 16px;
}

.dashboard-profile-card img {
    width: 78px;
    height: 78px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #0dcaf0;
}

.dashboard-profile-card h4 {
    margin: 0 0 4px;
}

.dashboard-profile-card p {
    margin: 0;
    color: #9ca3af;
}

.thumb {
    width: 60px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
}

.video-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    background: rgba(255, 255, 255, 0.08);
}

.section-title {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 18px;
}

@media (max-width: 768px) {
    .dashboard-topbar {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

<div class="dashboard-topbar">
    <div class="dashboard-title">

        <p>Welcome back, <?php echo htmlspecialchars($adminName); ?> </p>
    </div>

    <div class="admin-profile-mini">
        <img src="<?php echo htmlspecialchars($adminImage); ?>" alt="Admin">
        <div>
            <p class="name"><?php echo htmlspecialchars($adminName); ?></p>
            <p class="email"><?php echo htmlspecialchars($adminEmail); ?></p>
        </div>
        <a href="admin_profile.php" class="btn btn-sm btn-info">Profile</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card-box p-3">
            <div class="text-secondary">Movies / Shows</div>
            <div class="fs-2 fw-bold mt-2"><?php echo $totalMovies; ?></div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box p-3">
            <div class="text-secondary">Users</div>
            <div class="fs-2 fw-bold mt-2"><?php echo $totalUsers; ?></div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box p-3">
            <div class="text-secondary">Active Plans</div>
            <div class="fs-2 fw-bold mt-2"><?php echo $activePlans; ?></div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box p-3">
            <div class="text-secondary">Offers</div>
            <div class="fs-2 fw-bold mt-2"><?php echo $totalOffers; ?></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card-box p-4">
            <div class="text-secondary">Paid Revenue</div>
            <div class="fs-2 fw-bold mt-2">₹<?php echo number_format($totalRevenue, 2); ?></div>
            <div class="small text-secondary mt-2">Total successful payment collection</div>
        </div>
    </div>


    <div class="box p-3">
        <h3 class="mb-3">Recent Media</h3>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Poster</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th>Video</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recentMovies && $recentMovies->num_rows > 0): ?>
                    <?php while($movie = $recentMovies->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <img class="thumb"
                                src="<?php echo htmlspecialchars($movie['poster_url'] ?: 'img/image.png'); ?>" alt="">
                        </td>
                        <td><?php echo htmlspecialchars($movie['title']); ?></td>
                        <td><?php echo htmlspecialchars(ucfirst($movie['category'])); ?></td>
                        <td><?php echo htmlspecialchars((string)$movie['release_year']); ?></td>
                        <td>
                            <span
                                class="badge <?php echo ($movie['status'] ?? 'Active') === 'Active' ? 'text-bg-success' : 'text-bg-secondary'; ?>">
                                <?php echo htmlspecialchars($movie['status'] ?? 'Active'); ?>
                            </span>
                        </td>
                        <td>
                            <span class="video-badge">
                                <?php echo !empty($movie['video_path']) ? 'Available' : 'Missing'; ?>
                            </span>
                        </td>
                        <td>
                            <a class="btn btn-sm btn-warning"
                                href="admin_movie_edit.php?id=<?php echo (int)$movie['id']; ?>">
                                Edit
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No media found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php admin_footer(); ?>