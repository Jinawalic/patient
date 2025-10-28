<?php 
  include("../config.php"); 
  include("includes/header.php"); 
?>

<!-- Main Content -->
<div class="main-content p-4">

  <!-- Doctor List Table -->
  <div class="card shadow-sm mt-5 border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0 text-success">Registered Doctors</h5>
      <a href="addDoctor.php" class="btn btn-success btn-sm">
        <i class="fas fa-user-plus me-1"></i> Add Doctor
      </a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="appointmentTable" class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>S/N</th>
              <th>Username</th>
              <th>Full Name</th>
              <th>Email</th>
              <th>Phone Number</th>
              <th>Specialty</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $sql = "SELECT * FROM doctors ORDER BY id DESC";
              $result = $conn->query($sql);
              $sn = 1;

              if ($result && $result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                      echo "<tr>
                          <td>{$sn}</td>
                          <td>{$row['username']}</td>
                          <td>{$row['fullname']}</td>
                          <td>{$row['email']}</td>
                          <td>{$row['phone_number']}</td>
                          <td>{$row['specialty']}</td>
                          <td>
                            <button class='btn btn-sm btn-outline-success edit-btn'
                                    data-bs-toggle='modal'
                                    data-bs-target='#editModal'
                                    data-id='{$row['id']}'
                                    data-username='{$row['username']}'
                                    data-fullname=\"{$row['fullname']}\"
                                    data-email='{$row['email']}'
                                    data-phone='{$row['phone_number']}'
                                    data-specialty=\"{$row['specialty']}\">
                              Edit
                            </button>
                            <button class='btn btn-sm btn-outline-danger delete-btn'
                                    data-bs-toggle='modal'
                                    data-bs-target='#deleteModal'
                                    data-id='{$row['id']}'
                                    data-name=\"{$row['fullname']}\">
                              Delete
                            </button>
                          </td>
                      </tr>";
                      $sn++;
                  }
              } else {
                  echo "<tr><td colspan='7' class='text-center text-muted'>No doctors found.</td></tr>";
              }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<!-- Edit Doctor Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="updateDoctor.php">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Edit Doctor - <span id="doctorNameLabel"></span></h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="doctor_id" id="doctorIdInput">
          <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" id="usernameInput" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="full_name" id="fullNameInput" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" id="emailInput" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Phone Number</label><input type="text" name="phone" id="phoneInput" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Specialty</label><input type="text" name="specialty" id="specialtyInput" class="form-control" required></div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Update Doctor</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="deleteDoctor.php">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title">Confirm Deletion</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to delete <strong><span id="deleteDoctorName"></span></strong>?
          <input type="hidden" name="doctor_id" id="deleteDoctorId">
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

<!-- SweetAlert for Feedback -->
<?php if (isset($_GET['success']) || isset($_GET['error'])): ?>
<script>
  Swal.fire({
    toast: true,
    position: 'top-end',
    icon: '<?= isset($_GET['success']) ? 'success' : 'error' ?>',
    title: "<?= 
      $_GET['success'] === '1' ? 'Doctor added successfully!' :
      ($_GET['success'] === 'updated' ? 'Doctor updated successfully!' :
      ($_GET['success'] === 'deleted' ? 'Doctor deleted successfully!' :
      ($_GET['error'] === '1' ? 'Failed to add doctor.' :
      ($_GET['error'] === 'update_failed' ? 'Update failed.' :
      ($_GET['error'] === 'delete_failed' ? 'Deletion failed.' : 'Unknown error'))))) 
    ?>",
    showConfirmButton: false,
    timer: 5000,
    timerProgressBar: true
  });
</script>
<?php endif; ?>

<!-- Modal Logic -->
<script>
  $(function () {
    $('#appointmentTable').DataTable({
      lengthMenu: [5, 10, 25, 50],
      pageLength: 5
    });

    $('.edit-btn').on('click', function () {
      $('#doctorIdInput').val($(this).data('id'));
      $('#usernameInput').val($(this).data('username'));
      $('#fullNameInput').val($(this).data('fullname'));
      $('#emailInput').val($(this).data('email'));
      $('#phoneInput').val($(this).data('phone'));
      $('#specialtyInput').val($(this).data('specialty'));
      $('#doctorNameLabel').text($(this).data('fullname'));
    });

    $('.delete-btn').on('click', function () {
      $('#deleteDoctorId').val($(this).data('id'));
      $('#deleteDoctorName').text($(this).data('name'));
    });
  });
</script>

</body>
</html>
