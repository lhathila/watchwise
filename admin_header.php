<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">WatchWise Admin</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($activePage === 'dashboard') ? 'active' : ''; ?>"
                        href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($activePage === 'movies') ? 'active' : ''; ?>"
                        href="admin_movies.php">Media</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($activePage === 'users') ? 'active' : ''; ?>"
                        href="admin_users.php">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($activePage === 'plans') ? 'active' : ''; ?>"
                        href="admin_plans.php">Plans</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($activePage === 'offers') ? 'active' : ''; ?>"
                        href="admin_offers.php">Offers</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <img src="<?php echo htmlspecialchars($_SESSION['admin_image'] ?? 'img/admin-avatar.png'); ?>"
                    alt="Admin"
                    style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid #0dcaf0;">

                <a class="btn btn-outline-light btn-sm <?php echo ($activePage === 'profile') ? 'active' : ''; ?>"
                    href="admin_profile.php">
                    <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>
                </a>
            </div>
        </div>
    </div>
</nav>