<?php
session_start();
include("../config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientName     = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $diagnosis       = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $bloodPressure   = mysqli_real_escape_string($conn, $_POST['blood_pressure']);
    $temperature     = mysqli_real_escape_string($conn, $_POST['temperature']);
    $weight          = mysqli_real_escape_string($conn, $_POST['weight']);
    $prescription    = mysqli_real_escape_string($conn, $_POST['prescription']);
    $followUpDate    = !empty($_POST['follow_up_date']) ? $_POST['follow_up_date'] : null;
    $notes           = mysqli_real_escape_string($conn, $_POST['notes']);
    $doctorId        = intval($_POST['doctor_id']);  // 💡 new line

    $labFileName = null;

    // Handle optional lab file upload
    if (isset($_FILES['lab_file']) && $_FILES['lab_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmp  = $_FILES['lab_file']['tmp_name'];
        $fileName = basename($_FILES['lab_file']['name']);
        $targetDir = "../uploads/lab_results/";
        $targetFilePath = $targetDir . time() . "_" . $fileName;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        if (move_uploaded_file($fileTmp, $targetFilePath)) {
            $labFileName = basename($targetFilePath);
        }
    }

    // ✅ Modified SQL to include doctor_id
    $sql = "INSERT INTO examinations (
                doctor_id, patient_name, diagnosis, blood_pressure, temperature, weight,
                prescription, follow_up_date, notes, lab_file
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "isssssssss",
        $doctorId,
        $patientName,
        $diagnosis,
        $bloodPressure,
        $temperature,
        $weight,
        $prescription,
        $followUpDate,
        $notes,
        $labFileName
    );

    if ($stmt->execute()) {
        $message = "Examination record submitted successfully!";
        $status = "success";
    } else {
        $message = "Something went wrong. Please try again.";
        $status = "error";
    }

    $stmt->close();
    $conn->close();
} else {
    // Redirect if not POST
    header("Location: patientRecord.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submission Result</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
  Swal.fire({
    icon: '<?= $status ?>',
    title: '<?= $status === "success" ? "Success" : "Error" ?>',
    text: '<?= $message ?>',
    confirmButtonColor: '#3085d6',
    confirmButtonText: 'OK'
  }).then(() => {
    window.location.href = "patientRecord.php";
  });
</script>
</body>
</html>
