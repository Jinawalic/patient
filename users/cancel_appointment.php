<?php
session_start();
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Mark appointment as cancelled (or delete)
    $sql = "UPDATE appointments SET status = 'cancelled' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Appointment cancelled successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to cancel appointment']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
