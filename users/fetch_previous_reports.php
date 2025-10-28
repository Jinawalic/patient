<?php
include("../config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['patient_name'])) {
    $patientName = trim($_POST['patient_name']);

    if (!empty($patientName)) {
        $sql = "SELECT diagnosis, blood_pressure, temperature, prescription, follow_up_date, notes
                FROM examinations
                WHERE patient_name = ?
                ORDER BY follow_up_date DESC";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $patientName);
        $stmt->execute();
        $result = $stmt->get_result();

        $sn = 1;
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$sn}</td>
                        <td>" . htmlspecialchars($row['diagnosis']) . "</td>
                        <td>" . htmlspecialchars($row['blood_pressure']) . "</td>
                        <td>" . htmlspecialchars($row['temperature']) . "</td>
                        <td>" . htmlspecialchars($row['prescription']) . "</td>
                        <td>" . date("Y-m-d", strtotime($row['follow_up_date'])) . "</td>
                        <td>" . htmlspecialchars($row['notes']) . "</td>
                      </tr>";
                $sn++;
            }
        } else {
            echo "<tr><td colspan='7' class='text-muted text-center'>No previous records found.</td></tr>";
        }

        $stmt->close();
    } else {
        echo "<tr><td colspan='7' class='text-danger text-center'>Patient name is empty.</td></tr>";
    }
} else {
    echo "<tr><td colspan='7' class='text-danger text-center'>Invalid request.</td></tr>";
}

$conn->close();
?>
