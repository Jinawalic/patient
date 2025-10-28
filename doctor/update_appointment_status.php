<?php
session_start();
include("../config.php");

// Ensure doctor is logged in
if (!isset($_SESSION['doctor']['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_id'], $_POST['comment'])) {
    $id = intval($_POST['appointment_id']);
    $comment = trim($_POST['comment']);

    $sql = "UPDATE appointments SET status = 'approved', comment = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("si", $comment, $id);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update appointment']);
        }
        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid SQL']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
