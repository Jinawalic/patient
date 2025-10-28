<?php
include("../config.php");
include("includes/header.php");

$showReport = false;
$reportData = [];

if (isset($_GET['patientid']) && !empty(trim($_GET['patientid']))) {
    $patientId = trim($_GET['patientid']);

    // Get patient record
    $stmt = $conn->prepare("SELECT * FROM patient_registration WHERE patient_id = ?");
    $stmt->bind_param("s", $patientId);
    $stmt->execute();
    $patientResult = $stmt->get_result();

    if ($patientResult->num_rows > 0) {
        $patient = $patientResult->fetch_assoc();
        $dbPatientId = $patient['id'];
        $fullname = $patient['fullname'];

        // Get latest lab/examination report
        $stmt = $conn->prepare("SELECT * FROM examinations WHERE id = ? ORDER BY follow_up_date DESC LIMIT 1");
        $stmt->bind_param("i", $dbPatientId);
        $stmt->execute();
        $examResult = $stmt->get_result();

        if ($examResult->num_rows > 0) {
            $exam = $examResult->fetch_assoc();

            $showReport = true;
            $reportData = [
                'patient_id' => $patientId,
                'fullname' => $fullname,
                'exam_date' => date("Y-m-d", strtotime($exam['follow_up_date'])),
                'lab_type' => 'General Examination', // Static or from DB
                'technician' => 'Dr. Michael Adams', // Optional: Replace with real data
                'findings' => [
                    'Blood Pressure: ' . htmlspecialchars($exam['blood_pressure']),
                    'Temperature: ' . htmlspecialchars($exam['temperature']) . ' °C',
                    'Weight: ' . htmlspecialchars($exam['weight']) . ' Kg',
                ],
                'conclusion' => $exam['notes'],
                'file' => $exam['lab_file']
            ];
        } else {
            $error = "No lab report found for this patient.";
        }
    } else {
        $error = "Patient ID not found.";
    }
}
?>

<!-- Main Content -->
<div class="main-content p-4">

  <!-- Laboratory Report Search -->
  <div class="card shadow-sm mt-2 border-0">
    <div class="card-header bg-white">
      <h5 class="mb-0 text-success">Laboratory Report</h5>
    </div>
    <div class="card-body">
      <form action="check_report.php" method="GET">
        <div class="mb-3">
          <label for="patientId" class="form-label">Enter Patient ID</label>
          <input type="text" id="patientId" name="patientid" class="form-control" placeholder="e.g., 1001" required>
        </div>
        <div class="text-end">
          <button type="submit" class="btn btn-success">Get Report</button>
        </div>
      </form>

      <?php if (isset($error)): ?>
        <div class="alert alert-danger mt-3"><?= $error ?></div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Lab Report Result Section -->
  <?php if ($showReport): ?>
  <div class="card shadow-sm mt-4 border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0 text-success">Report for Patient ID: 
        <span class="text-dark fw-normal"><?= htmlspecialchars($reportData['patient_id']) ?></span>
      </h5>
      <span class="badge bg-success">Completed</span>
    </div>
    <div class="card-body">

      <div class="row g-3">
        <div class="col-md-6">
          <label class="fw-semibold">Full Name</label>
          <p class="form-control-plaintext"><?= htmlspecialchars($reportData['fullname']) ?></p>
        </div>
        <div class="col-md-6">
          <label class="fw-semibold">Date Conducted</label>
          <p class="form-control-plaintext"><?= $reportData['exam_date'] ?></p>
        </div>

        <div class="col-md-6">
          <label class="fw-semibold">Lab Test Type</label>
          <p class="form-control-plaintext"><?= $reportData['lab_type'] ?></p>
        </div>
        <div class="col-md-6">
          <label class="fw-semibold">Technician Name</label>
          <p class="form-control-plaintext"><?= $reportData['technician'] ?></p>
        </div>
      </div>

      <div class="mt-3">
        <label class="fw-semibold">Test Findings</label>
        <div class="border rounded p-3 bg-light">
          <?php foreach ($reportData['findings'] as $finding): ?>
            <p><?= $finding ?></p>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="mt-3">
        <label class="fw-semibold">Lab Conclusion</label>
        <textarea class="form-control" rows="4" readonly><?= htmlspecialchars($reportData['conclusion']) ?></textarea>
      </div>

      <?php if (!empty($reportData['file'])): ?>
      <div class="mt-3">
        <label class="fw-semibold">Attachment</label><br>
        <a href="../uploads/<?= htmlspecialchars($reportData['file']) ?>" target="_blank" class="btn btn-outline-primary btn-sm">
          <i class="fas fa-file-pdf me-1"></i> View Full Lab Report
        </a>
      </div>
      <?php endif; ?>

    </div>
  </div>
  <?php endif; ?>

</div>

<?php include("includes/footer.php"); ?>

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
