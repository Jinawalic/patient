<?php
session_start();
include("../config.php");

// Redirect to login if admin not authenticated
if (!isset($_SESSION['admin']['id'])) {
    header("Location: ../index.php");
    exit();
}

$adminId = $_SESSION['admin']['id'];
?>
<?php include("includes/header.php"); ?>

<!-- Main Content -->
<div class="main-content p-4">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm mt-5 border-0">
          <div class="card-header bg-white">
            <h5 class="mb-0 text-success">Profile Settings</h5>
          </div>
          <div class="card-body">
            <form action="" method="POST" enctype="multipart/form-data">
              <div class="mb-3">
                <label for="adminUsername" class="form-label">Admin Username</label>
                <input type="text" class="form-control" name="adminUsername" id="adminUsername"
                       value="<?= htmlspecialchars($_SESSION['admin']['username']) ?>" required>
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">New Password</label>
                <input type="password" class="form-control" name="password" id="password" placeholder="Enter new password">
              </div>
              <div class="mb-3">
                <label for="confirmPassword" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" name="confirmPassword" id="confirmPassword" placeholder="Re-enter new password">
              </div>
              <div class="mb-3">
                <label for="pr_upload" class="form-label">Upload Profile Image</label>
                <input type="file" id="pr_upload" name="pr_upload" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
              </div>
              <button type="submit" class="btn btn-success w-100">
                <i class="fas fa-save me-1"></i> Update Settings
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- JS Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['adminUsername']);
    $newPassword = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $profileImage = '';

    // Password match check
    if (!empty($newPassword) && $newPassword !== $confirmPassword) {
        echo "<script>
            Swal.fire({
                toast: true,
                icon: 'error',
                title: 'Passwords do not match!',
                position: 'top-end',
                showConfirmButton: false,
                timer: 5000
            });
        </script>";
        exit();
    }

    // Handle profile image upload
    if (!empty($_FILES['pr_upload']['name'])) {
        $uploadDir = "../uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $imageName = time() . '_' . basename($_FILES["pr_upload"]["name"]);
        $targetPath = $uploadDir . $imageName;

        if (move_uploaded_file($_FILES["pr_upload"]["tmp_name"], $targetPath)) {
            $profileImage = $imageName;
        } else {
            echo "<script>
                Swal.fire({
                    toast: true,
                    icon: 'error',
                    title: 'Image upload failed!',
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000
                });
            </script>";
            exit();
        }
    }

    // Build dynamic update query
    $fields = "username = ?";
    $params = [$username];
    $types = "s";

    if (!empty($newPassword)) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $fields .= ", password = ?";
        $params[] = $hashedPassword;
        $types .= "s";
    }

    if (!empty($profileImage)) {
        $fields .= ", profile_image = ?";
        $params[] = $profileImage;
        $types .= "s";
    }

    $params[] = $adminId;
    $types .= "i";

    $sql = "UPDATE admins SET $fields WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        // Update session values
        $_SESSION['admin']['username'] = $username;
        if (!empty($profileImage)) {
            $_SESSION['admin']['profile_image'] = $profileImage;
        }

        echo "<script>
            Swal.fire({
                toast: true,
                icon: 'success',
                title: 'Profile updated successfully!',
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000
            });
            setTimeout(() => {
                window.location.href = 'dashboard.php';
            }, 4000);
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                toast: true,
                icon: 'error',
                title: 'Failed to update profile',
                position: 'top-end',
                showConfirmButton: false,
                timer: 5000
            });
        </script>";
    }

    $stmt->close();
    $conn->close();
}
?>
</body>
</html>
