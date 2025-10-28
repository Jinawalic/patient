<?php
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $patient_id = $_POST['patient_id'];

  $stmt = $conn->prepare("DELETE FROM patient_registration WHERE patient_id = ?");
  $stmt->bind_param("i", $patient_id);

  if ($stmt->execute()) {
    header("Location: viewPatients.php?deleted=true");
    exit();
  } else {
    echo "Error deleting patient.";
  }
}
?>
