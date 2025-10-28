<?php include("includes/header.php"); ?>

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
    </div>
  </div>

  <!-- Lab Report Result Section (example data) -->
  <div class="card shadow-sm mt-4 border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0 text-success">Report for Patient ID: <span class="text-dark fw-normal">1001</span></h5>
      <span class="badge bg-success">Completed</span>
    </div>
    <div class="card-body">

      <div class="row g-3">
        <div class="col-md-6">
          <label class="fw-semibold">Full Name</label>
          <p class="form-control-plaintext">Terna Samuel</p>
        </div>
        <div class="col-md-6">
          <label class="fw-semibold">Date Conducted</label>
          <p class="form-control-plaintext">2025-07-29</p>
        </div>

        <div class="col-md-6">
          <label class="fw-semibold">Lab Test Type</label>
          <p class="form-control-plaintext">Blood Test</p>
        </div>
        <div class="col-md-6">
          <label class="fw-semibold">Technician Name</label>
          <p class="form-control-plaintext">Dr. Michael Adams</p>
        </div>
      </div>

      <div class="mt-3">
        <label class="fw-semibold">Test Findings</label>
        <div class="border rounded p-3 bg-light">
          <p>Hemoglobin: 13.5 g/dL (Normal)</p>
          <p>WBC: 6.2 x10⁹/L (Normal)</p>
          <p>Platelets: 210 x10⁹/L (Normal)</p>
        </div>
      </div>

      <div class="mt-3">
        <label class="fw-semibold">Lab Conclusion</label>
        <textarea class="form-control" rows="4" readonly>All readings within normal range. No abnormalities detected.</textarea>
      </div>

      <div class="mt-3">
        <label class="fw-semibold">Attachment</label><br>
        <a href="uploads/labresult_1001.pdf" target="_blank" class="btn btn-outline-primary btn-sm">
          <i class="fas fa-file-pdf me-1"></i> View Full Lab Report
        </a>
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

</body>
</html>
