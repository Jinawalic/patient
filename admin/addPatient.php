<?php
session_start();
include("../config.php");
include("includes/header.php");
?>

<!-- HTML START -->
<div class="main-content p-4">
  <div class="card shadow-sm mt-5 border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0 text-success">Add New Patient</h5>
      <a href="viewPatients.php" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to List
      </a>
    </div>

    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-lg-8 p-3" style="border: 1px solid #ccc; border-radius: 2%;">
          <h3 class="mb-4"><i class="bi bi-person-plus"></i> Patient Registration Form</h3>

          <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-section-title">Patients Information</div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="fullname" class="form-control" required>
              </div>
              <div class="col-md-3">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="dob" class="form-control" required>
              </div>
              <div class="col-md-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select" required>
                  <option value="" disabled selected>Select</option>
                  <option>Male</option>
                  <option>Female</option>
                  <option>Other</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control">
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control">
              </div>
              <div class="col-md-6">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="cpsd" class="form-control" required>
              </div>
            </div>

            <hr class="my-4">

            <div class="form-section-title">Contact & Address</div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2" required></textarea>
              </div>
              <div class="col-md-3">
                <label class="form-label">State</label>
                <input type="text" name="state" class="form-control" required>
              </div>
              <div class="col-md-3">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" required>
              </div>
            </div>

            <hr class="my-4">

            <div class="form-section-title">Medical & Identity</div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Genotype</label>
                <select name="genotype" class="form-select" required>
                  <option value="" disabled selected>Select</option>
                  <option>AA</option>
                  <option>AS</option>
                  <option>SS</option>
                  <option>AC</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label">Blood Group</label>
                <select name="blood_group" class="form-select" required>
                  <option value="" disabled selected>Select</option>
                  <option>A+</option><option>A-</option>
                  <option>B+</option><option>B-</option>
                  <option>AB+</option><option>AB-</option>
                  <option>O+</option><option>O-</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label">Emergency Contact</label>
                <input type="text" name="emergency_contact" class="form-control" required>
              </div>

              <div class="col-md-6">
                <label class="form-label">Upload Profile Image</label>
                <input type="file" name="pr_upload" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
              </div>
            </div>

            <hr class="my-4">

            <div class="d-grid gap-2">
              <button type="submit" name="submit" class="btn btn-success btn-lg"><i class="bi bi-save2"></i> Register Patient</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- HTML END -->

<?php include("includes/footer.php"); ?>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];
    $confirmPwd = $_POST['cpsd'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $genotype = $_POST['genotype'];
    $bloodGroup = $_POST['blood_group'];
    $emergency = mysqli_real_escape_string($conn, $_POST['emergency_contact']);
    $doctor_id = 1001; // For now, static ID

    // Validate password
    if ($password !== $confirmPwd) {
        echo "<script>Swal.fire({ icon: 'error', title: 'Passwords do not match!' });</script>";
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $patient_id = rand(1000, 9999);

    $profileImage = "";
    if (!empty($_FILES['pr_upload']['name'])) {
        $targetDir = "img/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $filename = time() . '_' . basename($_FILES["pr_upload"]["name"]);
        $targetPath = $targetDir . $filename;

        if (move_uploaded_file($_FILES["pr_upload"]["tmp_name"], $targetPath)) {
            $profileImage = $filename;
        } else {
            echo "<script>Swal.fire({ icon: 'error', title: 'Failed to upload image!' });</script>";
            exit;
        }
    }

    $stmt = $conn->prepare("INSERT INTO patient_registration 
        (patient_id, doctor_id, fullname, dob, gender, email, phone, password,
         address, state, city, genotype, blood_group, emergency_contact, profile_image) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("iisssssssssssss",
        $patient_id, $doctor_id, $fullname, $dob, $gender, $email, $phone, $hashedPassword,
        $address, $state, $city, $genotype, $bloodGroup, $emergency, $profileImage);

    if ($stmt->execute()) {
        echo "<script>
            Swal.fire({
              icon: 'success',
              title: 'Patient Registered Successfully!',
              timer: 3000,
              showConfirmButton: false
            }).then(() => {
              window.location.href = 'viewPatients.php';
            });
        </script>";
    } else {
        echo "<script>Swal.fire({ icon: 'error', title: 'Database Error: " . addslashes($stmt->error) . "' });</script>";
    }
    $stmt->close();
    $conn->close();
}
?>
