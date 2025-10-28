<?php 
include("includes/header.php"); 
include("../config.php"); 
?>

<!-- Main Content -->
<div class="main-content p-4">

  <!-- Patient Record Table -->
  <div class="card shadow-sm mt-5 border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0 text-success">Registered Patients</h5>
      <a href="addPatient.php" class="btn btn-success btn-sm">
        <i class="fas fa-user-plus me-1"></i> Add Patient
      </a>
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table id="appointmentTable" class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>S/N</th>
              <th>Patient ID</th>
              <th>Full Name</th>
              <th>Email</th>
              <th>Phone Number</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $sql = "SELECT * FROM patient_registration ORDER BY id DESC";
              $result = $conn->query($sql);
              $sn = 1;

              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  echo "<tr>
                    <td>{$sn}</td>
                    <td>{$row['patient_id']}</td>
                    <td>{$row['fullname']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>
                      <button class='btn btn-sm btn-outline-success edit-btn'
                              data-bs-toggle='modal'
                              data-bs-target='#viewModal'
                              data-id='{$row['patient_id']}'
                              data-name=\"{$row['fullname']}\"
                              data-email='{$row['email']}'
                              data-phone='{$row['phone']}'
                              data-address=\"{$row['address']}\"
                              data-emergency='{$row['emergency_contact']}'>
                        Edit
                      </button>
                      <button class='btn btn-sm btn-outline-danger delete-btn'
                              data-bs-toggle='modal'
                              data-bs-target='#deleteModal'
                              data-id='{$row['patient_id']}'
                              data-name=\"{$row['fullname']}\">
                        Delete
                      </button>
                    </td>
                  </tr>";
                  $sn++;
                }
              } else {
                echo "<tr><td colspan='6' class='text-center text-muted'>No patients found.</td></tr>";
              }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="updatePatient.php">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="viewModalLabel">Update Patient - <span id="patientNameLabel"></span></h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="patient_id" id="patientIdInput">

          <div class="mb-3">
            <label for="fullname" class="form-label">Full Name</label>
            <input type="text" id="fullname" name="fullname" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-control">
          </div>

          <div class="mb-3">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="tel" id="phone" name="phone" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <textarea id="address" name="address" class="form-control" rows="2" required></textarea>
          </div>

          <div class="mb-3">
            <label for="emergency_contact" class="form-label">Emergency Contact</label>
            <input type="text" id="emergency_contact" name="emergency_contact" class="form-control" required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Update Patient</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="deletePatient.php">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to delete <strong><span id="deletePatientName"></span></strong>?
          <input type="hidden" name="patient_id" id="deletePatientId">
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-danger">Yes, Delete</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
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

<!-- JS Script -->
<script>
  $(document).ready(function () {
    $('#appointmentTable').DataTable({
      lengthMenu: [5, 10, 25, 50],
      pageLength: 5
    });

    $('.edit-btn').on('click', function () {
      $('#patientIdInput').val($(this).data('id'));
      $('#fullname').val($(this).data('name'));
      $('#email').val($(this).data('email'));
      $('#phone').val($(this).data('phone'));
      $('#address').val($(this).data('address'));
      $('#emergency_contact').val($(this).data('emergency'));
      $('#patientNameLabel').text($(this).data('name'));
    });

    $('.delete-btn').on('click', function () {
      $('#deletePatientId').val($(this).data('id'));
      $('#deletePatientName').text($(this).data('name'));
    });
  });
</script>

<!-- SweetAlert Feedback -->
<?php if (isset($_GET['updated']) && $_GET['updated'] === 'true'): ?>
  <script>
    Swal.fire({
      icon: 'success',
      title: 'Success!',
      text: 'Patient updated successfully.',
      timer: 3000,
      showConfirmButton: false
    });
  </script>
<?php endif; ?>

<?php if (isset($_GET['deleted']) && $_GET['deleted'] === 'true'): ?>
  <script>
    Swal.fire({
      icon: 'success',
      title: 'Deleted!',
      text: 'Patient deleted successfully.',
      timer: 3000,
      showConfirmButton: false
    });
  </script>
<?php endif; ?>

</body>
</html>
