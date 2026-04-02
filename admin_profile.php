<?php
require_once __DIR__ . '/admin_auth.php';
require_admin();

$adminName  = $_SESSION['admin_name'] ?? 'Admin';
$adminEmail = $_SESSION['admin_email'] ?? 'admin@example.com';
$adminImage = $_SESSION['admin_image'] ?? 'img/admin-avatar.png';

admin_header('Admin Profile', 'profile');
?>

<style>
.profile-card {
    max-width: 900px;
    margin: auto;
}

.profile-avatar {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #0dcaf0;
}

.profile-label {
    color: #9ca3af;
    font-size: 14px;
    margin-bottom: 6px;
}

.profile-value {
    font-size: 18px;
    font-weight: 600;
}
</style>

<div class="container-fluid">
    <h1 class="mb-4">Admin Profile</h1>

    <div class="card-box p-4 profile-card">
        <div class="row align-items-center g-4">
            <div class="col-md-4 text-center">
                <img src="<?php echo htmlspecialchars($adminImage); ?>" alt="Admin" class="profile-avatar">
                <h3 class="mt-3 mb-1"><?php echo htmlspecialchars($adminName); ?></h3>
                <p class="text-secondary mb-3"><?php echo htmlspecialchars($adminEmail); ?></p>
                <a href="admin_profile_edit.php" class="btn btn-info">Edit Profile</a>
            </div>

            <div class="col-md-8">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="profile-label">Full Name</div>
                        <div class="profile-value"><?php echo htmlspecialchars($adminName); ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="profile-label">Email</div>
                        <div class="profile-value"><?php echo htmlspecialchars($adminEmail); ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="profile-label">Role</div>
                        <div class="profile-value">Administrator</div>
                    </div>

                    <div class="col-md-6">
                        <div class="profile-label">Status</div>
                        <div class="profile-value">Active</div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex flex-wrap gap-2">
                    <a href="dashboard.php" class="btn btn-outline-light">Back to Dashboard</a>
                    <a href="admin_movies.php" class="btn btn-outline-light">Manage Media</a>
                    <a href="admin_users.php" class="btn btn-outline-light">Manage Users</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php admin_footer(); ?>