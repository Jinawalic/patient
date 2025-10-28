<?php
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id         = intval($_POST['doctor_id']);
    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $fullname   = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone']);
    $specialty  = mysqli_real_escape_string($conn, $_POST['specialty']);

    $sql = "UPDATE doctors SET username = ?, fullname = ?, email = ?, phone_number = ?, specialty = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $username, $fullname, $email, $phone, $specialty, $id);

    if ($stmt->execute()) {
        header("Location: ViewDoctor.php?success=updated");
    } else {
        header("Location: ViewDoctor.php?error=update_failed");
    }

    $stmt->close();
}
?>
