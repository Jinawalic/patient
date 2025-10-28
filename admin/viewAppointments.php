<?php
include("includes/header.php");
include("../config.php");

// Fetch all appointments with doctor and patient info
$sql = "SELECT a.id, a.status, a.comment, a.attachment, 
               d.fullname AS doctor_name,
               p.fullname AS patient_name, 
               p.email AS patient_email
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.id
        JOIN patient_registration p ON a.patient_id = p.id
        ORDER BY a.id DESC";

$result = $conn->query($sql);
?>

<!-- Main Content -->
<div class="main-content p-4">
  <div class="card shadow-sm mt-5 border-0">
    <div class="card-header bg-white">
      <h5 class="mb-0 text-success">Scheduled Appointments</h5>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="appointmentTable" class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>S/N</th>
              <th>Doctor Name</th>
              <th>Patient Name</th>
              <th>Patient Email</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $sn = 1;
              if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  $statusText = htmlspecialchars($row['status']);
                  $comment = htmlspecialchars($row['comment']);
                  $attachment = $row['attachment'] ?? '';

                  // Define badge and button based on status
                  switch (strtolower($statusText)) {
                    case 'approved':
                      $badge = "<span class='badge bg-success'>Approved</span>";
                      $action = "<button class='btn btn-sm btn-outline-success view-btn' 
                                      data-bs-toggle='modal' 
                                      data-bs-target='#viewModal' 
                                      data-comment='{$comment}' 
                                      data-attachment='{$attachment}'>
                                  View
                                </button>";
                      break;

                    case 'pending':
                      $badge = "<span class='badge bg-warning text-dark'>Pending</span>";
                      $action = "<button class='btn btn-sm btn-secondary' disabled>Pending</button>";
                      break;

                    case 'cancel':
                    case 'cancelled':
                      $badge = "<span class='badge bg-danger'>Cancelled</span>";
                      $action = "<button class='btn btn-sm btn-secondary' disabled>Cancelled</button>";
                      break;

                    default:
                      $badge = "<span class='badge bg-secondary'>{$statusText}</span>";
                      $action = "<button class='btn btn-sm btn-secondary' disabled>{$statusText}</button>";
                      break;
                  }

                  echo "<tr>
                          <td>{$sn}</td>
                          <td>Dr. " . htmlspecialchars($row['doctor_name']) . "</td>
                          <td>" . htmlspecialchars($row['patient_name']) . "</td>
                          <td>" . htmlspecialchars($row['patient_email']) . "</td>
                          <td>{$badge}</td>
                          <td>{$action}</td>
                        </tr>";
                  $sn++;
                }
              } else {
                echo "<tr><td colspan='6' class='text-muted text-center'>No appointments found.</td></tr>";
              }
            ?>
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
        <h5 class="modal-title" id="viewModalLabel">Appointment Comment</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <textarea class="form-control" id="appointmentcomment" rows="6" readonly></textarea>
      </div>
      <div class="modal-body">
        <div class="mt-2" id="documentPreview" style="display: none;">
          <label class="form-label fw-semibold">Attached Document:</label><br>
          <a href="#" target="_blank" id="docLink" class="btn btn-outline-success btn-sm">
            <i class="fas fa-file-alt me-1"></i> View Attachment
          </a>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<?php include("includes/footer.php"); ?>

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
  $(document).ready(function () {
    $('#appointmentTable').DataTable({
      lengthMenu: [5, 10, 25, 50],
      pageLength: 5
    });

    $('.view-btn').on('click', function () {
      const comment = $(this).data('comment');
      const attachment = $(this).data('attachment');

      $('#appointmentcomment').val(comment);

      if (attachment && attachment !== "") {
        $('#docLink').attr('href', '../uploads/' + attachment);
        $('#documentPreview').show();
      } else {
        $('#documentPreview').hide();
      }
    });
  });
</script>

</body>
</html>
