<?php 
session_start();
include("../config.php");
include("includes/header.php"); 

// Get doctor ID
$doctorId = $_SESSION['doctor']['id'];

// Fetch unique patients assigned to this doctor through appointments
$sql = "SELECT DISTINCT p.id, p.fullname, p.patient_id, a.appointment_date 
        FROM appointments a
        JOIN patient_registration p ON a.patient_id = p.id
        WHERE a.doctor_id = ?
        ORDER BY a.appointment_date DESC";


$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $doctorId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- Main Content -->
<div class="main-content p-4">
  <!-- Patient Record Table -->
  <div class="card shadow-sm mt-5 border-0">
    <div class="card-header bg-white">
      <h5 class="mb-0 text-success">Patient Record</h5>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="appointmentTable" class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>S/N</th>
              <th>Patient ID</th>
              <th>Patient Name</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php 
              $seenPatients = [];
              $sn = 1;
              while ($row = $result->fetch_assoc()) {
                $uniqueId = htmlspecialchars($row['id']); // Internal DB ID
                $patientId = htmlspecialchars($row['patient_id']); // Official patient ID
                $fullname = htmlspecialchars($row['fullname']);

                if (in_array($uniqueId, $seenPatients)) continue;
                $seenPatients[] = $uniqueId;

                $date = date("Y-m-d", strtotime($row['appointment_date']));
            ?>
              <tr>
                <td><?= $sn++ ?></td>
                <td><?= $patientId ?></td> <!-- Official patient ID from registration table -->
                <td><?= $fullname ?></td>
                <td><?= $date ?></td>
                <td>
                  <button class="btn btn-sm btn-outline-success view-btn"
                          data-bs-toggle="modal"
                          data-bs-target="#viewModal"
                          data-patient="<?= $fullname ?>">
                    Input Report
                  </button>
                  <button class="btn btn-sm btn-outline-secondary previous-btn"
                          data-bs-toggle="modal"
                          data-bs-target="#previousReportModal"
                          data-patient="<?= $fullname ?>">
                    History
                  </button>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="submit_examination.php" enctype="multipart/form-data">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="viewModalLabel">Examination Form - <span id="patientNameLabel"></span></h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="patient_name" id="patientNameInput">
          <input type="hidden" name="doctor_id" value="<?= $_SESSION['doctor']['id'] ?>">

          <div class="mb-3">
            <label class="form-label">Diagnosis</label>
            <input type="text" name="diagnosis" class="form-control" required>
          </div>

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Blood Pressure</label>
              <input type="text" name="blood_pressure" class="form-control" placeholder="e.g., 120/80 mmHg">
            </div>
            <div class="col-md-4">
              <label class="form-label">Body Temperature (°C)</label>
              <input type="text" name="temperature" class="form-control" placeholder="e.g., 36.8">
            </div>
            <div class="col-md-4">
              <label class="form-label">Weight (Kg)</label>
              <input type="text" name="weight" class="form-control" placeholder="e.g., 60">
            </div>
          </div>

          <div class="mt-3">
            <label class="form-label">Prescription</label>
            <textarea name="prescription" class="form-control" rows="3" required></textarea>
          </div>

          <div class="mt-3">
            <label class="form-label">Follow-up Date</label>
            <input type="date" name="follow_up_date" class="form-control">
          </div>

          <div class="mt-3">
            <label class="form-label">Additional Notes</label>
            <textarea name="notes" class="form-control" rows="3"></textarea>
          </div>

          <div class="mt-3">
            <label class="form-label">Attach Lab Result (Optional)</label>
            <input type="file" name="lab_file" class="form-control">
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Submit Record</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Previous Report Modal -->
<div class="modal fade" id="previousReportModal" tabindex="-1" aria-labelledby="previousReportModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-secondary text-white">
        <h5 class="modal-title" id="previousReportModalLabel">Previous Examination Records - <span id="prevPatientName"></span></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-striped table-bordered align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Diagnosis</th>
                <th>BP</th>
                <th>Temp (°C)</th>
                <th>Prescription</th>
                <th>Follow-up</th>
                <th>Notes</th>
              </tr>
            </thead>
            <tbody id="previousReportsBody">
              <tr><td colspan="7" class="text-muted text-center">Select a patient to view previous records.</td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?php include("includes/footer.php"); ?>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {
  $('#appointmentTable').DataTable({ pageLength: 5 });

  $('.view-btn').on('click', function () {
    const patientName = $(this).data('patient');
    $('#patientNameLabel').text(patientName);
    $('#patientNameInput').val(patientName);
  });

  $('.previous-btn').on('click', function () {
    const patientName = $(this).data('patient');
    $('#prevPatientName').text(patientName);

    $.post('fetch_previous_reports.php', { patient_name: patientName }, function (data) {
      $('#previousReportsBody').html(data);
    });
  });
});
</script>

</body>
</html>
