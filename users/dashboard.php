<?php
session_start();
include("includes/header.php");
include("../config.php");

// Get logged-in patient info
$patientId = $_SESSION['patient']['id'];
$fullname = $_SESSION['patient']['fullname'];
$email = $_SESSION['patient']['email'];
$phone = $_SESSION['patient']['phone'];
$emergency_contact = $_SESSION['patient']['emergency_contact'];
$address = $_SESSION['patient']['address'];

// Count pending appointments
$pendingQuery = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id = ? AND status = 'Pending'");
$pendingQuery->bind_param("i", $patientId);
$pendingQuery->execute();
$pendingQuery->bind_result($pendingCount);
$pendingQuery->fetch();
$pendingQuery->close();

// Count approved appointments
$approvedQuery = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id = ? AND status = 'Approved'");
$approvedQuery->bind_param("i", $patientId);
$approvedQuery->execute();
$approvedQuery->bind_result($approvedCount);
$approvedQuery->fetch();
$approvedQuery->close();

// Count prescriptions (where prescription field is not empty for this user)
$prescriptionQuery = $conn->prepare("SELECT COUNT(*) FROM examinations WHERE patient_name = ? AND prescription != ''");
$prescriptionQuery->bind_param("s", $fullname);
$prescriptionQuery->execute();
$prescriptionQuery->bind_result($prescriptionCount);
$prescriptionQuery->fetch();
$prescriptionQuery->close();

?>

<!-- Main Content -->
<div class="main-content p-4">
  <div class="row g-4">
    <!-- Pending Appointments -->
    <div class="col-md-4 col-sm-6">
      <div class="card shadow-sm border-0">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-muted">Upcoming Appointments</h6>
            <h3><?= $pendingCount ?></h3>
          </div>
          <i class="fas fa-calendar-check card-icon"></i>
        </div>
      </div>
    </div>

    <!-- Approved Appointments -->
    <div class="col-md-4 col-sm-6">
      <div class="card shadow-sm border-0">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-success">Medical Records</h6>
            <h3><?= $approvedCount ?></h3>
          </div>
          <i class="fas fa-folder-open card-icon"></i>
        </div>
      </div>
    </div>

    <!-- Prescriptions (placeholder, still static unless dynamic logic added) -->
    <div class="col-md-4 col-sm-6">
      <div class="card shadow-sm border-0">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-info">Prescriptions</h6>
            <h3><?= $prescriptionCount ?></h3>
          </div>
          <i class="fas fa-pills card-icon"></i>
        </div>
      </div>
    </div>
  </div>


  <!-- Chart and Recent Activity -->
  <div class="row">
    <div class="col-md-6 mt-5 col-sm-12">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
          <h5 class="mb-0 text-success">Patient Information</h5>
        </div>
        <div class="card-body">
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Full Name:</strong> <?= htmlspecialchars($fullname) ?></li>
            <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($email) ?></li>
            <li class="list-group-item"><strong>Phone Number:</strong> <?= htmlspecialchars($phone) ?></li>
            <li class="list-group-item"><strong>Emergency Contact:</strong> <?= htmlspecialchars($emergency_contact) ?></li>
            <li class="list-group-item"><strong>Address:</strong> <?= htmlspecialchars($address) ?></li>
            <!-- Add more details if needed -->
          </ul>
        </div>
      </div>
    </div>

    <div class="col-md-6 mt-5 col-sm-12">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
          <h5 class="mb-0 text-success">Recent Activity</h5>
        </div>
        <div class="card-body" style="min-height: 130px;">
          <div id="activityCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner text-center" style="font-size: 1.1rem;">
              <div class="carousel-item active text-primary">
                🩺 Viewed last diagnosis report
              </div>
              <div class="carousel-item text-success">
                📅 Booked cardiologist appointment
              </div>
              <div class="carousel-item text-info">
                💊 Refilled prescription for hypertension
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- footer -->
 <?php
include("includes/footer.php");
?>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Chart.js pie chart
  const ctx = document.getElementById('healthPieChart').getContext('2d');
  const healthPieChart = new Chart(ctx, {
    type: 'pie',
    data: {
      labels: ['Appointments', 'Records', 'Prescriptions'],
      datasets: [{
        data: [2, 5, 3],
        backgroundColor: ['#198754', '#0d6efd', '#ffc107'],
        borderColor: ['#fff', '#fff', '#fff'],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });

  // Auto slide recent activities
  const slides = document.querySelectorAll('#activitySlider .slide');
  let current = 0;
  if (slides.length > 0) {
    setInterval(() => {
      slides[current].classList.add('d-none');
      current = (current + 1) % slides.length;
      slides[current].classList.remove('d-none');
    }, 4000);
  }
</script>
</body>
</html>
