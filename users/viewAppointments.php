<?php
session_start();
include("includes/header.php");
include("../config.php");

// Ensure patient is logged in
if (!isset($_SESSION['patient']['id'])) {
  header("Location: login.php");
  exit();
}

$patientId = $_SESSION['patient']['id'];

// Fetch appointments for this patient
$sql = "SELECT a.*, d.fullname AS doctor_name 
        FROM appointments a 
        JOIN doctors d ON a.doctor_id = d.id 
        WHERE a.patient_id = ? 
        ORDER BY a.appointment_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $patientId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- Main Content -->
<div class="main-content p-4">
  <div class="card shadow-sm mt-3 border-0">
    <div class="card-header bg-white">
      <h5 class="mb-0 text-success">My Appointments</h5>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="appointmentTable" class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>S/N</th>
              <th>Doctor</th>
              <th>Date</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $sn = 1;
            while ($row = $result->fetch_assoc()) {
              $date = date("Y-m-d h:i A", strtotime($row['appointment_date']));
              $status = strtolower($row['status']);

              // Determine status badge class
              switch ($status) {
                case 'approved':
                  $statusClass = 'bg-success';
                  break;
                case 'cancelled':
                  $statusClass = 'bg-danger';
                  break;
                case 'pending':
                default:
                  $statusClass = 'bg-warning text-dark';
              }
            ?>
              <tr>
                <td><?= $sn++ ?></td>
                <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                <td><?= $date ?></td>
                <td><span class="badge <?= $statusClass ?>"><?= ucfirst($status) ?></span></td>
                <td>
  <?php if ($status === 'cancelled'): ?>
    <button class="btn btn-sm btn-secondary" disabled>Cancelled</button>

  <?php elseif ($status === 'pending'): ?>
    <button class="btn btn-sm btn-danger cancel-btn"
            data-id="<?= $row['id'] ?>">
      Cancel
    </button>

  <?php else: ?>
    <button class="btn btn-sm btn-outline-success view-btn" 
            data-bs-toggle="modal" 
            data-bs-target="#viewModal"
            data-id="<?= $row['id'] ?>"
            data-notes="<?= htmlspecialchars($row['comment']) ?>"
            data-status="<?= $status ?>">
      View
    </button>
  <?php endif; ?>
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
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="viewModalLabel">Appointment Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="appointmentId">
        <div id="pendingNotice" class="alert alert-warning d-none">Appointment is still pending.</div>
        <textarea class="form-control" id="appointmentNotes" rows="5" readonly></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" id="cancelBtn" class="btn btn-danger d-none">Cancel Appointment</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?php include("includes/footer.php"); ?>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  $(document).ready(function () {
    $('#appointmentTable').DataTable({ pageLength: 5 });

    let selectedId = null;

    $('.view-btn').on('click', function () {
      const notes = $(this).data('notes');
      const status = $(this).data('status');
      selectedId = $(this).data('id');

      $('#appointmentId').val(selectedId);
      $('#appointmentNotes').val(notes);

      if (status === 'pending') {
        $('#pendingNotice').removeClass('d-none');
        $('#cancelBtn').removeClass('d-none');
      } else {
        $('#pendingNotice').addClass('d-none');
        $('#cancelBtn').addClass('d-none');
      }
    });

    $('#cancelBtn').on('click', function () {
      if (!selectedId) return;

      Swal.fire({
        title: 'Are you sure?',
        text: "You want to cancel this appointment?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, cancel it!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.post('cancel_appointment.php', { id: selectedId }, function (response) {
            let res = JSON.parse(response);
            if (res.status === 'success') {
              Swal.fire('Cancelled!', res.message, 'success');
              setTimeout(() => location.reload(), 2000);
            } else {
              Swal.fire('Error', res.message, 'error');
            }
          });
        }
      });
    });
    // Cancel button for pending appointment
    $('.cancel-btn').on('click', function () {
      const appointmentId = $(this).data('id');

      Swal.fire({
        title: 'Are you sure?',
        text: "Do you want to cancel this appointment?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, cancel it!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.post('cancel_appointment.php', { id: appointmentId }, function (response) {
            let res = JSON.parse(response);
            if (res.status === 'success') {
              Swal.fire('Cancelled!', res.message, 'success');
              setTimeout(() => location.reload(), 1500);
            } else {
              Swal.fire('Error', res.message, 'error');
            }
          });
        }
      });
    });
  });
</script>
</body>
</html>
