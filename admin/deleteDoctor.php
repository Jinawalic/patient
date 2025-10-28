<?php
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['doctor_id']);

    $sql = "DELETE FROM doctors WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ViewDoctor.php?success=deleted");
    } else {
        header("Location: ViewDoctor.php?error=delete_failed");
    }

    $stmt->close();
}
?>
