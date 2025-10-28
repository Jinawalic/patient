<?php
session_start();
include("../config.php");
include("includes/header.php");

// Redirect if doctor not logged in
if (!isset($_SESSION['doctor']['id'])) {
    header("Location: ../index.php");
    exit();
}

$doctorId = $_SESSION['doctor']['id'];

// Fetch appointments for the logged-in doctor
$sql = "SELECT a.*, p.fullname AS patient_name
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
  <div class="card shadow-sm mt-5 border-0">
    <div class="card-header bg-white">
      <h5 class="mb-0 text-success">My Appointments</h5>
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
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sn = 1;
            while ($row = $result->fetch_assoc()) {
                $date = date("Y-m-d", strtotime($row['appointment_date']));
                $time = date("h:i A", strtotime($row['appointment_date']));
                $statusClass = $row['status'] === 'approved' ? 'bg-success' : ($row['status'] === 'pending' ? 'bg-warning text-dark' : 'bg-danger');
                $attachment = !empty($row['attachment']) ? "../uploads/" . $row['attachment'] : '';
                ?>
                <tr>
                  <td><?= $sn++ ?></td>
                  <td><?= htmlspecialchars($row['patient_name']) ?></td>
                  <td><?= $date ?></td>
                  <td><?= $time ?></td>
                  <td><span class="badge <?= $statusClass ?>"><?= ucfirst($row['status']) ?></span></td>
                  <td>
                    <?php
                        if ($row['status'] === 'approved') {
                          echo '<button class="btn btn-sm btn-secondary" disabled>Approved</button>';
                        } elseif ($row['status'] === 'cancelled') {
                          echo '<button class="btn btn-sm btn-secondary" disabled>Cancelled</button>';
                        } else {
                      ?>
                          <button class="btn btn-sm btn-outline-success view-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#viewModal"
                            data-id="<?= $row['id'] ?>"
                            data-notes="<?= htmlspecialchars($row['reason']) ?>"
                            data-attachment="<?= $attachment ?>"
                            data-comment="<?= htmlspecialchars($row['comment']) ?>">
                            View
                          </button>
                      <?php } ?>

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
        <h5 class="modal-title" id="viewModalLabel">Appointment Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" id="appointmentId">
        <label class="form-label fw-semibold">Reason for Appointment:</label>
        <textarea class="form-control" id="appointmentNotes" rows="5" readonly></textarea>

        <!-- Attachment -->
        <div class="mt-3" id="documentPreview" style="display: none;">
          <label class="form-label fw-semibold">Attachment:</label><br>
          <a href="#" target="_blank" id="docLink" class="btn btn-outline-success btn-sm" download>
            <i class="fas fa-file-alt me-1"></i> View Attachment
          </a>
        </div>

        <div class="mt-3">
          <label class="form-label fw-semibold">Doctor's Note:</label>
          <textarea class="form-control" id="adminReply" rows="3" placeholder="Write your comment..."></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" id="approveBtn" class="btn btn-success">Approve</button>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  $(document).ready(function () {
    $('#appointmentTable').DataTable({
      lengthMenu: [5, 10, 25, 50],
      pageLength: 5
    });

    // View Button Click
    $('.view-btn').on('click', function () {
      const id = $(this).data('id');
      const notes = $(this).data('notes');
      const comment = $(this).data('comment');
      const attachment = $(this).data('attachment');

      $('#appointmentId').val(id);
      $('#appointmentNotes').val(notes);
      $('#adminReply').val(comment);

      if (attachment) {
        $('#documentPreview').show();
        $('#docLink').attr('href', attachment);
      } else {
        $('#documentPreview').hide();
        $('#docLink').attr('href', '#');
      }
    });

    // Approve Button Click
    $('#approveBtn').on('click', function () {
      const id = $('#appointmentId').val();
      const comment = $('#adminReply').val();

      $.ajax({
        url: 'update_appointment_status.php',
        method: 'POST',
        data: { appointment_id: id, comment: comment },
        success: function (res) {
          try {
            const response = JSON.parse(res);
            if (response.status === 'success') {
              Swal.fire({
                icon: 'success',
                title: 'Appointment Approved!',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
              });

              // Disable and replace View button
              const btn = $('.view-btn[data-id="' + id + '"]');
              btn.replaceWith('<button class="btn btn-sm btn-secondary" disabled>Approved</button>');

              $('#viewModal').modal('hide');
            } else {
              throw new Error(response.message);
            }
          } catch (e) {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: e.message,
              toast: true,
              position: 'top-end',
              timer: 3000
            });
          }
        },
        error: function () {
          Swal.fire({
            icon: 'error',
            title: 'Something went wrong!',
            toast: true,
            position: 'top-end',
            timer: 3000
          });
        }
      });
    });
  });
</script>
</body>
</html>
