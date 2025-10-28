<?php
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $patient_id = $_POST['patient_id'];
  $fullname = $_POST['fullname'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $address = $_POST['address'];
  $emergency = $_POST['emergency_contact'];

  $stmt = $conn->prepare("UPDATE patient_registration SET fullname=?, email=?, phone=?, address=?, emergency_contact=? WHERE patient_id=?");
  $stmt->bind_param("sssssi", $fullname, $email, $phone, $address, $emergency, $patient_id);

  if ($stmt->execute()) {
    header("Location: viewPatients.php?updated=true");
    exit();
  } else {
    echo "Error updating patient.";
  }
}
?>
