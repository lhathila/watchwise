<?php
require_once __DIR__ . '/admin_auth.php';
require_admin();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$success = '';
$error = '';

$adminId    = (int)($_SESSION['admin_id'] ?? 0);
$adminName  = $_SESSION['admin_name'] ?? 'Admin';
$adminEmail = $_SESSION['admin_email'] ?? 'admin@example.com';
$adminPhone = $_SESSION['admin_phone'] ?? '';
$adminImage = $_SESSION['admin_image'] ?? 'img/admin-avatar.png';

/*
    Jo admin_id hoy to database mathi data fetch karisu.
    Nahi hoy to session data thi page chalase.
*/
if ($adminId > 0) {
    $stmt = $con->prepare("SELECT id, name, email, phone, profile_image FROM admins WHERE id = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("i", $adminId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            $adminName  = $admin['name'] ?? $adminName;
            $adminEmail = $admin['email'] ?? $adminEmail;
            $adminPhone = $admin['phone'] ?? $adminPhone;
            $adminImage = !empty($admin['profile_image']) ? $admin['profile_image'] : $adminImage;
        }
        $stmt->close();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $newImagePath = $adminImage;

    if ($name === '' || $email === '') {
        $error = 'Name and Email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {

        // image upload
        if (isset($_FILES['profile_image']) && !empty($_FILES['profile_image']['name'])) {
            $uploadDir = __DIR__ . '/img/admin/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = $_FILES['profile_image']['name'];
            $tmpName  = $_FILES['profile_image']['tmp_name'];
            $fileSize = $_FILES['profile_image']['size'];
            $fileErr  = $_FILES['profile_image']['error'];

            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if ($fileErr !== 0) {
                $error = 'Image upload failed.';
            } elseif (!in_array($ext, $allowed, true)) {
                $error = 'Only JPG, JPEG, PNG, WEBP files are allowed.';
            } elseif ($fileSize > 2 * 1024 * 1024) {
                $error = 'Image size must be less than 2MB.';
            } else {
                $newFileName = 'admin_' . time() . '.' . $ext;
                $destination = $uploadDir . $newFileName;

                if (move_uploaded_file($tmpName, $destination)) {
                    $newImagePath = 'img/admin/' . $newFileName;
                } else {
                    $error = 'Failed to save uploaded image.';
                }
            }
        }

        if ($error === '') {
            /*
                Pehla session update
            */
            $_SESSION['admin_name']  = $name;
            $_SESSION['admin_email'] = $email;
            $_SESSION['admin_phone'] = $phone;
            $_SESSION['admin_image'] = $newImagePath;

            $adminName  = $name;
            $adminEmail = $email;
            $adminPhone = $phone;
            $adminImage = $newImagePath;

            /*
                Jo admin_id hoy to DB pan update karo
            */
            if ($adminId > 0) {
                $stmt = $con->prepare("UPDATE admins SET name = ?, email = ?, phone = ?, profile_image = ? WHERE id = ?");
                if ($stmt) {
                    $stmt->bind_param("ssssi", $name, $email, $phone, $newImagePath, $adminId);

                    if ($stmt->execute()) {
                        $success = 'Admin profile updated successfully.';
                    } else {
                        $error = 'Database update failed, but session updated.';
                    }
                    $stmt->close();
                } else {
                    $error = 'Update query prepare failed.';
                }
            } else {
                $success = 'Profile updated in session successfully.';
            }
        }
    }
}

admin_header('Edit Admin Profile', 'profile');
?>

<style>
.profile-edit-card {
    max-width: 900px;
    margin: auto;
}

.profile-preview {
    text-align: center;
}

.profile-preview img {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #0dcaf0;
}

.profile-preview h4 {
    margin-top: 15px;
    margin-bottom: 5px;
}

.profile-preview p {
    color: #9ca3af;
    margin-bottom: 0;
}

.form-label {
    font-weight: 600;
}
</style>

<div class="container-fluid">
    <h1 class="mb-4">Edit Admin Profile</h1>

    <div class="card-box p-4 profile-edit-card">
        <?php if ($success !== ''): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="profile-preview">
                    <img src="<?php echo htmlspecialchars($adminImage); ?>" alt="Admin Image">
                    <h4><?php echo htmlspecialchars($adminName); ?></h4>
                    <p><?php echo htmlspecialchars($adminEmail); ?></p>
                </div>
            </div>

            <div class="col-md-8">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Admin Name</label>
                        <input type="text" name="name" class="form-control"
                            value="<?php echo htmlspecialchars($adminName); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Admin Email</label>
                        <input type="email" name="email" class="form-control"
                            value="<?php echo htmlspecialchars($adminEmail); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control"
                            value="<?php echo htmlspecialchars($adminPhone); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Profile Image</label>
                        <input type="file" name="profile_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <small class="text-secondary">Allowed: jpg, jpeg, png, webp | Max: 2MB</small>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-info">Update Profile</button>
                        <a href="admin_profile.php" class="btn btn-outline-light">Back to Profile</a>
                        <a href="dashboard.php" class="btn btn-outline-light">Dashboard</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php admin_footer(); ?>