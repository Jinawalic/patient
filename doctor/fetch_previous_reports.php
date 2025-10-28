<?php
include("../config.php");

if (isset($_POST['patient_name'])) {
    $patientName = mysqli_real_escape_string($conn, $_POST['patient_name']);

    $sql = "SELECT * FROM examinations WHERE patient_name = ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $patientName);
    $stmt->execute();
    $result = $stmt->get_result();

    $sn = 1;
    $rows = "";
    while ($row = $result->fetch_assoc()) {
        $rows .= "<tr>
            <td>{$sn}</td>
            <td>{$row['diagnosis']}</td>
            <td>{$row['blood_pressure']}</td>
            <td>{$row['temperature']}</td>
            <td>{$row['prescription']}</td>
            <td>{$row['follow_up_date']}</td>
            <td>{$row['notes']}</td>
          </tr>";
        $sn++;
    }

    echo $rows ?: "<tr><td colspan='7' class='text-center text-muted'>No records found.</td></tr>";
} else {
    echo "<tr><td colspan='7' class='text-danger'>Patient not specified.</td></tr>";
}
?>
