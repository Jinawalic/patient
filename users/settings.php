<?php
session_start();
include("../config.php");

// Redirect if not logged in
if (!isset($_SESSION['patient']['id'])) {
    header("Location: ../index.php");
    exit();
}

$patientId = $_SESSION['patient']['id'];
$patientName = $_SESSION['patient']['fullname'];
$patientEmail = $_SESSION['patient']['email'];
?>
<?php include("includes/header.php"); ?>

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
                <label for="fullname" class="form-label">Full Name</label>
                <input type="text" class="form-control" name="fullname" id="fullname"
                       value="<?= htmlspecialchars($patientName) ?>" required>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email" id="email"
                       value="<?= htmlspecialchars($patientEmail) ?>" required>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $newPassword = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $profileImage = '';

    // Validate password match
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

    // Handle image upload
    if (!empty($_FILES['pr_upload']['name'])) {
        $uploadDir = "../img/";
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
                    title: 'Failed to upload image!',
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000
                });
            </script>";
            exit();
        }
    }

    // Build SQL dynamically
    $fields = "fullname = ?, email = ?";
    $params = [$fullname, $email];
    $types = "ss";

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

    $params[] = $patientId;
    $types .= "i";

    $sql = "UPDATE patient_registration SET $fields WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        // Update session
        $_SESSION['patient']['fullname'] = $fullname;
        $_SESSION['patient']['email'] = $email;
        if (!empty($profileImage)) {
            $_SESSION['patient']['profile_image'] = $profileImage;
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
                title: 'Error updating profile!',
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
