<?php
session_start();
$fullname = $_SESSION['patient']['fullname'];
$patientId = $_SESSION['patient']['id'];

include("includes/header.php"); 
include("../config.php");
?>

<!-- Main Content -->
<div class="main-content p-4">
  <div class="card shadow-sm mt-3 border-0">
    <div class="card-header bg-white">
      <h5 class="mb-0 text-success">My Medical Records</h5>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="recordsTable" class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>S/N</th>
              <th>Date</th>
              <th>Doctor</th>
              <th>Summary</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $query = "SELECT e.id, e.follow_up_date, e.diagnosis, d.fullname AS doctor_name
                        FROM examinations e
                        JOIN doctors d ON e.doctor_id = d.id
                        WHERE e.patient_name = ?
                        ORDER BY e.follow_up_date DESC";

              $stmt = $conn->prepare($query);
              $stmt->bind_param("s", $fullname);
              $stmt->execute();
              $result = $stmt->get_result();

              $sn = 1;
              if ($result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                      echo "<tr>
                              <td>{$sn}</td>
                              <td>" . date("Y-m-d", strtotime($row['follow_up_date'])) . "</td>
                              <td>Dr. " . htmlspecialchars($row['doctor_name']) . "</td>
                              <td>" . htmlspecialchars($row['diagnosis']) . "</td>
                              <td>
                                <button class='btn btn-sm btn-outline-success previous-btn'
                                        data-bs-toggle='modal'
                                        data-bs-target='#previousReportModal'
                                        data-patient=\"" . htmlspecialchars($fullname) . "\">
                                  View Report
                                </button>
                              </td>
                            </tr>";
                      $sn++;
                  }
              } else {
                  echo "<tr><td colspan='5' class='text-muted text-center'>No examination records found.</td></tr>";
              }

              $stmt->close();
              $conn->close();
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include("includes/footer.php"); ?>

<!-- Previous Report Modal -->
<div class="modal fade" id="previousReportModal" tabindex="-1" aria-labelledby="previousReportModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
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
              <tr><td colspan="7" class="text-muted text-center">Select a record to view details.</td></tr>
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

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- JS Script -->
<script>
  $(document).ready(function () {
    $('#recordsTable').DataTable({
      lengthMenu: [5, 10, 25],
      pageLength: 5
    });

    $('.previous-btn').on('click', function () {
      const patientName = $(this).data('patient');
      $('#prevPatientName').text(patientName);

      $.ajax({
        url: 'fetch_previous_reports.php',
        method: 'POST',
        data: { patient_name: patientName },
        success: function (response) {
          $('#previousReportsBody').html(response);
        },
        error: function () {
          $('#previousReportsBody').html('<tr><td colspan="7" class="text-danger text-center">Failed to load records.</td></tr>');
        }
      });
    });
  });
</script>

</body>
</html>
