<?php
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username   = mysqli_real_escape_string($conn, $_POST['doctor_username']);
    $fullname   = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone_no']);
    $specialty  = mysqli_real_escape_string($conn, $_POST['specialty']);

    $defaultPassword = password_hash("123456", PASSWORD_DEFAULT);

    $sql = "INSERT INTO doctors (username, fullname, email, phone_number, specialty, password)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $username, $fullname, $email, $phone, $specialty, $defaultPassword);

    if ($stmt->execute()) {
        header("Location: viewDoctor.php?success=1");
        exit();
    } else {
        header("Location: addDoctor.php?error=1");
        exit();
    }
}
?>

<?php include("includes/header.php"); ?>

<!-- Main Content -->
<div class="main-content p-4">

  <!-- Add Doctor Form -->
  <div class="card shadow-sm mt-5 border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0 text-success">Add New Doctor</h5>
      <a href="ViewDoctor.php" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to List
      </a>
    </div>

    <div class="card-body">
      <form action="addDoctor.php" method="POST">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="doctor_username" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="full_name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Phone Number</label>
          <input type="number" name="phone_no" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Specialty</label>
          <input type="text" name="specialty" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">
          <i class="fas fa-plus me-1"></i> Add Doctor
        </button>
      </form>
    </div>
  </div>

</div>

<?php include("includes/footer.php"); ?>

<!-- SweetAlert & JS Libraries -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
<?php if (isset($_GET['success'])): ?>
  Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: 'Doctor added successfully!',
    showConfirmButton: false,
    timer: 5000,
    timerProgressBar: true,
    customClass: {
      popup: 'rounded'
    }
  });
<?php elseif (isset($_GET['error'])): ?>
  Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'error',
    title: 'Failed to add doctor.',
    showConfirmButton: false,
    timer: 5000,
    timerProgressBar: true,
    customClass: {
      popup: 'rounded'
    }
  });
<?php endif; ?>

// Remove ?success=1 or ?error=1 from URL without reloading
if (window.history.replaceState) {
  window.history.replaceState(null, null, window.location.pathname);
}
</script>
