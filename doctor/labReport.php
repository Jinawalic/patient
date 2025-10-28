<?php include("includes/header.php"); ?>

<!-- Main Content -->
<div class="main-content p-4">

  <!-- Laboratory Report Card -->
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

</body>
</html>
