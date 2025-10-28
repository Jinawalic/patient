<?php

// Start session if needed
session_start();

// Include DB connection
include("config.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patient Registration - HealthConnect</title>
  <link rel="icon" href="img/logo.png" type="image/png">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #e3f2fd, #e3f2fd);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      
    }
    .registration-card {
      background-color: #fff;
      border-radius: 16px;
      padding: 2rem;
      box-shadow: 0 0 10px rgba(0,0,0,0.08);
    }
    .form-section-title {
      font-size: 1.2rem;
      font-weight: 600;
      margin-bottom: 1rem;
      color: #0d6efd;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="registration-card">
        <h3 class="mb-4"><i class="bi bi-person-plus"></i> Patient Registration Form</h3>

        <form action="#" method="POST" enctype="multipart/form-data">

          <!-- Personal Information -->
          <div class="form-section-title">Personal Information</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label for="fullname" class="form-label">Full Name</label>
              <input type="text" id="fullname" name="fullname" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label for="dob" class="form-label">Date of Birth</label>
              <input type="date" id="dob" name="dob" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label for="gender" class="form-label">Gender</label>
              <select id="gender" name="gender" class="form-select" required>
                <option value="" disabled selected>Select</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" id="email" name="email" class="form-control">
            </div>
            <div class="col-md-6">
              <label for="phone" class="form-label">Phone Number</label>
              <input type="tel" id="phone" name="phone" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="password" class="form-label">Password</label>
              <input type="password" id="password" name="password" class="form-control">
            </div>
            <div class="col-md-6">
              <label for="cpsd" class="form-label">Confirm Password</label>
              <input type="password" id="cpsd" name="cpsd" class="form-control" required>
            </div>
          </div>

          <hr class="my-4">

          <!-- Address Information -->
          <div class="form-section-title">Contact & Address</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label for="address" class="form-label">Address</label>
              <textarea id="address" name="address" class="form-control" rows="2" required></textarea>
            </div>
            <div class="col-md-3">
              <label for="state" class="form-label">State</label>
              <input type="text" id="state" name="state" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label for="city" class="form-label">City</label>
              <input type="text" id="city" name="city" class="form-control" required>
            </div>
          </div>

          <hr class="my-4">

          <!-- Medical & Identity -->
          <div class="form-section-title">Medical & Identity</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label for="id_type" class="form-label">Genotype</label>
              <select id="genotype" name="genotype" class="form-select">
                <option value="" disabled selected>Select</option>
                <option>AA</option>
                <option>AS</option>
                <option>SS</option>
                <option>AC</option>
              </select>
            </div>
            
            <div class="col-md-6">
              <label for="blood_group" class="form-label">Blood Group</label>
              <select id="blood_group" name="blood_group" class="form-select">
                <option value="" disabled selected>Select</option>
                <option>A+</option><option>A-</option>
                <option>B+</option><option>B-</option>
                <option>AB+</option><option>AB-</option>
                <option>O+</option><option>O-</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="emergency_contact" class="form-label">Emergency Contact</label>
              <input type="text" id="emergency_contact" name="emergency_contact" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="pr_upload" class="form-label">Upload Profile Image</label>
              <input type="file" id="pr_upload" name="pr_upload" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
            </div>
          </div>

          <hr class="my-4">

          <!-- Submit -->
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save2"></i> Register Patient</button>
          </div>
          <div class="text-center mt-3">
            <small>Already have an account? <a href="index.php" class="text-decoration-none">Login here</a></small>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include("config.php");

// Include SweetAlert script
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

// Assign a 4-digit doctor ID (you can later replace with session doctor_id)
$doctor_id = 1001;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize inputs
    $fullname   = mysqli_real_escape_string($conn, $_POST['fullname']);
    $dob        = $_POST['dob'];
    $gender     = $_POST['gender'];
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone']);
    $password   = $_POST['password'];
    $confirmPwd = $_POST['cpsd'];
    $address    = mysqli_real_escape_string($conn, $_POST['address']);
    $state      = mysqli_real_escape_string($conn, $_POST['state']);
    $city       = mysqli_real_escape_string($conn, $_POST['city']);
    $genotype   = $_POST['genotype'];
    $bloodGroup = $_POST['blood_group'];
    $emergency  = mysqli_real_escape_string($conn, $_POST['emergency_contact']);

    // Check password match
    if ($password !== $confirmPwd) {
        echo "<script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: 'Passwords do not match!',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true
            });
        </script>";
        exit();
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Generate a 4-digit patient ID
    $patient_id = rand(1000, 9999);

    // Handle profile image (store filename only)
    $profileImage = '';
    if (!empty($_FILES['pr_upload']['name'])) {
        $targetDir = "img/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $originalName = basename($_FILES["pr_upload"]["name"]);
        $uniqueName = time() . '_' . $originalName;
        $targetFilePath = $targetDir . $uniqueName;

        if (move_uploaded_file($_FILES["pr_upload"]["tmp_name"], $targetFilePath)) {
            $profileImage = $uniqueName;
        } else {
            echo "<script>
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Failed to upload image!',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true
                });
            </script>";
            exit();
        }
    }

    // Insert into database
    $sql = "INSERT INTO patient_registration (
        patient_id, doctor_id, fullname, dob, gender, email, phone, password,
        address, state, city, genotype, blood_group, emergency_contact, profile_image
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisssssssssssss", 
        $patient_id, $doctor_id, $fullname, $dob, $gender, $email, $phone, $hashedPassword,
        $address, $state, $city, $genotype, $bloodGroup, $emergency, $profileImage
    );

    if ($stmt->execute()) {
        echo "<script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Patient registered successfully!',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true
            });
            setTimeout(function(){
                window.location.href = 'index.php';
            }, 5000);
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: 'Database error: " . $stmt->error . "',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true
            });
        </script>";
    }

    $stmt->close();
    $conn->close();
}
?>
