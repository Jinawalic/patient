<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Detect current page
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="icon" href="../img/logo.png" type="image/png">
  <title>Patient Dashboard – HealthConnect</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />
  <!-- SweetAlert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    :root {
      --main-green: #1c3711;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }

    .sidebar {
      background-color: var(--main-green);
      color: white;
    }

    .sidebar a {
      color: white;
      display: block;
      padding: 10px 20px;
      text-decoration: none;
      transition: background 0.3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #5ea045;
      font-weight: bold;
    }

    .card-icon {
      font-size: 2rem;
      color: var(--main-green);
    }

    .navbar-brand {
      font-weight: bold;
    }

    .modal-body {
      max-height: 70vh;
      overflow-y: auto;
    }

    @media (min-width: 992px) {
      .sidebar {
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        width: 220px;
        padding-top: 1rem;
      }

      .main-content {
        margin-left: 220px;
      }
    }
  </style>
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: var(--main-green);">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">HealthConnect</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="ms-auto d-flex align-items-center gap-3 text-white">
      <?php if (isset($_SESSION['patient'])): ?>
        <span class="fw-semibold d-none d-md-inline">
          Welcome, <?= htmlspecialchars($_SESSION['patient']['fullname']) ?>
        </span>
        <img src="../img/<?= htmlspecialchars($_SESSION['patient']['profile_image'] ?? 'default.jpg') ?>"
             alt="Patient"
             class="rounded-circle"
             width="40"
             height="40">
      <?php else: ?>
        <span class="fw-semibold d-none d-md-inline">Welcome, Guest</span>
        <img src="uploads/default.jpg" alt="Guest" class="rounded-circle" width="40" height="40">
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<div class="collapse d-lg-block" id="sidebarMenu">
  <div class="sidebar p-3">
    <div class="text-center mb-4">
      <img src="../img/logo.png" alt="Logo" width="70" height="70" style="border-radius: 50%;">
      <h5 class="mt-2">HealthConnect</h5>
      <small>Patient Panel</small>
    </div>

    <a href="dashboard.php" class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
      <i class="fas fa-home me-2"></i> Dashboard
    </a>

    <a href="bookAppointments.php" class="<?= $currentPage == 'bookAppointments.php' ? 'active' : '' ?>">
      <i class="fas fa-calendar-plus me-2"></i> Book Appointments
    </a>

    <a href="viewAppointments.php" class="<?= $currentPage == 'viewAppointments.php' ? 'active' : '' ?>">
      <i class="fas fa-calendar-check me-2"></i> View Appointments
    </a>

    <a href="patientRecord.php" class="<?= $currentPage == 'patientRecord.php' ? 'active' : '' ?>">
      <i class="fas fa-file-medical-alt me-2"></i> Records
    </a>

    <a href="settings.php" class="<?= $currentPage == 'settings.php' ? 'active' : '' ?>">
      <i class="fas fa-user-cog me-2"></i> Profile
    </a>

    <a href="logout.php">
      <i class="fas fa-sign-out-alt me-2"></i> Logout
    </a>
  </div>
</div>

<!-- You can place your main content here -->
<div class="main-content p-4">
  <!-- Page-specific content -->
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
