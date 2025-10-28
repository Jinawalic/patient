<?php
session_start();
include("config.php");

// Alert and redirect setup
$alertScript = "";
$redirect = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role     = $_POST['role'];
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if ($role === "patient") {
        $query = "SELECT * FROM patient_registration WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $patient = $result->fetch_assoc();

        if ($patient && password_verify($password, $patient['password'])) {
            $_SESSION['patient'] = $patient;
            $alertScript = "Patient Login Successful. Redirecting...";
            $redirect = "users/dashboard.php";
        }

    } elseif ($role === "doctor") {
        $query = "SELECT * FROM doctors WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $doctor = $result->fetch_assoc();

        if ($doctor && password_verify($password, $doctor['password'])) {
            $_SESSION['doctor'] = $doctor;
            $_SESSION['doctor'] = [
              'id' => $doctor['id'],
              'fullname' => $doctor['fullname'],
              'username' => $doctor['username'],
              'profile_image' => $doctor['profile_image'] ?? 'default.jpg'
            ];
            $alertScript = "Doctor Login Successful. Redirecting...";
            $redirect = "doctor/dashboard.php";
        }

    } elseif ($role === "admin") {
        $query = "SELECT * FROM admins WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = $admin;
            $alertScript = "Login Successful. Redirecting...";
            $redirect = "admin/dashboard.php";
        }
    }

    if (empty($redirect)) {
        $alertScript = "Invalid credentials or role.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" href="img/logo.png" type="image/png">
  <title>Login - HealthConnect System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #f8f9fa, #e3f2fd);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-card {
      background-color: #fff;
      border-radius: 16px;
      padding: 2.5rem 2rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      width: 100%;
      max-width: 420px;
    }

    .form-icon {
      font-size: 2rem;
      color: #0d6efd;
    }

    .brand-title {
      font-weight: bold;
      font-size: 1.5rem;
      color: #0d6efd;
    }
  </style>
</head>
<body>

<div class="login-card">
  <div class="text-center mb-4">
    <i class="bi bi-shield-lock form-icon"></i>
    <div class="brand-title">HealthConnect Portal</div>
    <p class="text-muted small">Please login to continue</p>
  </div>

  <form action="#" method="POST">
    <div class="mb-3">
      <label for="role" class="form-label">Login As</label>
      <select name="role" id="role" class="form-select" required>
        <option value="" disabled selected>Select Role</option>
        <option value="patient">Patient</option>
        <option value="doctor">Doctor</option>
        <option value="admin">Admin</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email or Username</label>
      <input type="text" name="email" id="email" class="form-control" placeholder="email or username" required autocomplete="off">
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" id="password" class="form-control" placeholder="********" required autocomplete="off">
    </div>

    <div class="d-grid">
      <button type="submit" class="btn btn-primary"><i class="bi bi-box-arrow-in-right me-1"></i> Login</button>
    </div>
  </form>

  <div class="mt-3 text-center">
    <a href="#" class="small text-decoration-none">Forgot password?</a>
  </div>
  <div class="text-center mt-3">
    <small>Don't have an account? <a href="registration.php" class="text-decoration-none">Register here</a></small>
  </div>
</div>

<!-- JS Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (!empty($alertScript)): ?>
<script>
  Swal.fire({
    toast: true,
    position: 'top-end',
    icon: <?= json_encode(empty($redirect) ? 'error' : 'success') ?>,
    title: <?= json_encode($alertScript) ?>,
    showConfirmButton: false,
    timer: 3000
  });

  <?php if (!empty($redirect)): ?>
  setTimeout(() => {
    window.location.href = <?= json_encode($redirect) ?>;
  }, 3000);
  <?php endif; ?>
</script>
<?php endif; ?>

</body>
</html>
