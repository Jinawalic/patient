<?php 
session_start();
include("includes/header.php");
include("../config.php");

$doctorId = $_SESSION['doctor']['id'];

// Count total patients assigned to this doctor
$patientCountQuery = "SELECT COUNT(DISTINCT patient_id) AS total_patients FROM appointments WHERE doctor_id = ?";
$stmt1 = $conn->prepare($patientCountQuery);
$stmt1->bind_param("i", $doctorId);
$stmt1->execute();
$stmt1->bind_result($totalPatients);
$stmt1->fetch();
$stmt1->close();

// Count today appointments for this doctor
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM appointments WHERE doctor_id = ? AND DATE(appointment_date) = CURDATE()");
$stmt->bind_param("i", $doctorId);
$stmt->execute();
$stmt->bind_result($todayAppointments);
$stmt->fetch();
$stmt->close();
?>

<!-- Main Content -->
<div class="main-content p-4">
  <div class="row g-4">
    <div class="col-md-6">
      <div class="card shadow-sm border-0">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-muted">Total Patients</h6>
            <h3><?= $totalPatients ?></h3>
          </div>
          <div class="text-dark p-1">
            <i class="fas fa-user-injured fs-2"></i>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm border-0">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-success">Today's Appointments</h6>
            <h3><?= $todayAppointments ?></h3>
          </div>
          <div class="text-dark p-1">
            <i class="fas fa-calendar-check fs-2"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Appointments Table -->
  <div class="card shadow-sm mt-5 border-0">
    <div class="card-header bg-white">
      <h5 class="mb-0 text-success">Recent Pending Appointments</h5>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="appointmentTable" class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>S/N</th>
              <th>Patient Name</th>
              <th>Date</th>
              <th>Time</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $pendingAppointmentsQuery = "
              SELECT a.id, p.fullname, a.appointment_date, a.reason, a.attachment
              FROM appointments a
              JOIN patient_registration p ON a.patient_id = p.id
              WHERE a.doctor_id = ? AND a.status = 'pending'
              ORDER BY a.appointment_date DESC
            ";
            $stmt3 = $conn->prepare($pendingAppointmentsQuery);
            $stmt3->bind_param("i", $doctorId);
            $stmt3->execute();
            $result = $stmt3->get_result();

            $sn = 1;
            while ($row = $result->fetch_assoc()) {
              $patientName = htmlspecialchars($row['fullname']);
              $appointmentDateTime = strtotime($row['appointment_date']);
              $appointmentDate = date("Y-m-d", $appointmentDateTime);
              $appointmentTime = date("h:i A", $appointmentDateTime);
              $reason = htmlspecialchars($row['reason']);
              $attachment = $row['attachment'];
            ?>
              <tr>
                <td><?= $sn++ ?></td>
                <td><?= $patientName ?></td>
                <td><?= $appointmentDate ?></td>
                <td><?= $appointmentTime ?></td>
                <td>
                  <button class="btn btn-sm btn-outline-success view-btn"
                          data-bs-toggle="modal"
                          data-bs-target="#viewModal"
                          data-id="<?= $row['id'] ?>"           
                          data-notes="<?= $reason ?>"
                          data-attachment="<?= $attachment ?>">
                    View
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

<!-- Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="viewModalLabel">Appointment Notes</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <textarea class="form-control" id="appointmentNotes" rows="6" readonly></textarea>
      </div>
      <div class="modal-body">
        <div class="mt-2" id="documentPreview" style="display: none;">
          <label class="form-label fw-semibold">Attached Document:</label><br>
          <a href="#" target="_blank" id="docLink" class="btn btn-outline-success btn-sm">
            <i class="fas fa-file-alt me-1"></i> View Attachment
          </a>
        </div>
        <div class="mt-2">
          <label for="adminReply" class="form-label fw-semibold">Leave a note:</label>
          <textarea class="form-control" id="adminReply" rows="3" placeholder="Write a note here... (optional)"></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-success g-2" id="approveBtn">Approve</button> <!-- updated -->
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?php include("includes/footer.php"); ?>

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Custom Script -->
<script>
$(document).ready(function () {
  $('#appointmentTable').DataTable({
    lengthMenu: [5, 10, 25, 50, 100],
    pageLength: 5
  });

  let currentAppointmentId = null;

  // Open modal and store appointment ID
  $('.view-btn').on('click', function () {
    currentAppointmentId = $(this).data('id');
    const notes = $(this).data('notes');
    const attachment = $(this).data('attachment');

    $('#appointmentNotes').val(notes);

    if (attachment) {
      $('#documentPreview').show();
      $('#docLink').attr('href', '../uploads/' + attachment);
    } else {
      $('#documentPreview').hide();
    }
  });

  // Approve button handler
  $('#approveBtn').on('click', function () {
    const comment = $('#adminReply').val();

    $.ajax({
      url: 'update_appointment_status.php',
      method: 'POST',
      data: { appointment_id: currentAppointmentId, comment: comment },
      success: function (res) {
        try {
          const response = JSON.parse(res);
          if (response.status === 'success') {

            // Replace view button with disabled button
            const btn = $('.view-btn[data-id="' + currentAppointmentId + '"]');
            btn.prop('disabled', true)
               .removeClass('view-btn btn-outline-success')
               .addClass('btn-secondary')
               .text('Approved');

            $('#viewModal').modal('hide');
          } else {
            alert(response.message);
          }
        } catch (e) {
          alert('Error parsing response');
        }
      },
      error: function () {
        alert('Something went wrong!');
      }
    });
  });
});
</script>
</body>
</html>
