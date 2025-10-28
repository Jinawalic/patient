<?php
session_start();
include("../config.php");
include("includes/header.php");

// Check if patient is logged in
if (!isset($_SESSION['patient']['id'])) {
    header("Location: index.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $patientId = $_SESSION['patient']['id'];
    $doctorId = $_POST['doctor'];
    $appointmentDate = $_POST['appointment_date'];
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    $attachment = "";

    // Handle file upload (if any)
    if (!empty($_FILES['ev_upload']['name'])) {
        $uploadDir = "../uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $filename = time() . '_' . basename($_FILES["ev_upload"]["name"]);
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($_FILES["ev_upload"]["tmp_name"], $targetPath)) {
            $attachment = $filename;
        } else {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'File upload failed!',
                    toast: true,
                    position: 'top-end',
                    timer: 4000,
                    showConfirmButton: false
                });
            </script>";
            exit();
        }
    }

    // Get doctor name for reference (optional)
    $doctorName = '';
    $query = $conn->query("SELECT fullname FROM doctors WHERE id = '$doctorId' LIMIT 1");
    if ($query && $query->num_rows > 0) {
        $doctorRow = $query->fetch_assoc();
        $doctorName = $doctorRow['fullname'];
    }

    // Insert appointment
    $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, doctor_name, appointment_date, reason, attachment) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissss", $patientId, $doctorId, $doctorName, $appointmentDate, $reason, $attachment);

    if ($stmt->execute()) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Appointment scheduled!',
                toast: true,
                position: 'top-end',
                timer: 4000,
                showConfirmButton: false
            });
            setTimeout(() => {
                window.location.href = 'dashboard.php';
            }, 4000);
        </script>";
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Failed to schedule appointment!',
                toast: true,
                position: 'top-end',
                timer: 4000,
                showConfirmButton: false
            });
        </script>";
    }

    $stmt->close();
}
?>

<!-- Main Content -->
<div class="main-content p-4">
  <div class="card shadow-sm mt-3 border-0">
    <div class="card-header bg-white">
      <h5 class="mb-0 text-success">Schedule New Appointment</h5>
    </div>
    <div class="card-body">
      <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label for="doctor" class="form-label">Select Doctor</label>
          <select class="form-select" name="doctor" id="doctor" required>
            <option value="" selected disabled>-- Choose Doctor --</option>
            <?php
            $result = $conn->query("SELECT id, fullname, specialty FROM doctors");
            while ($row = $result->fetch_assoc()) {
                echo '<option value="' . $row['id'] . '">Dr. ' . htmlspecialchars($row['fullname']) . ' – ' . htmlspecialchars($row['specialty']) . '</option>';
            }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="date" class="form-label">Select Date & Time</label>
          <input type="datetime-local" class="form-control" name="appointment_date" id="date" required>
        </div>

        <div class="mb-3">
          <label for="reason" class="form-label">Reason for Appointment</label>
          <textarea class="form-control" name="reason" id="reason" rows="4" placeholder="Describe symptoms or reason for visit..." required></textarea>
        </div>

        <div class="mb-3">
          <label for="ev_upload" class="form-label">Upload Attachment (if any)</label>
          <input type="file" id="ev_upload" name="ev_upload" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
        </div>

        <div class="d-grid">
          <button type="submit" class="btn btn-success"><i class="fas fa-calendar-plus me-1"></i> Schedule Appointment</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include("includes/footer.php"); ?>

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
