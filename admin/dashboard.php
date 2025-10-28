<?php
include("includes/header.php");
include("../config.php");

// Fetch total patients
$patientQuery = $conn->query("SELECT COUNT(*) AS total_patients FROM patient_registration");
$totalPatients = $patientQuery->fetch_assoc()['total_patients'];

// Fetch total doctors
$doctorQuery = $conn->query("SELECT COUNT(*) AS total_doctors FROM doctors");
$totalDoctors = $doctorQuery->fetch_assoc()['total_doctors'];

// Fetch total appointments
$appointmentQuery = $conn->query("SELECT COUNT(*) AS total_appointments FROM appointments");
$totalAppointments = $appointmentQuery->fetch_assoc()['total_appointments'];

// Fetch recent appointment activity
$activityQuery = $conn->query("SELECT comment FROM appointments WHERE comment IS NOT NULL AND comment != '' ORDER BY id DESC LIMIT 3");
$activities = [];
while ($row = $activityQuery->fetch_assoc()) {
  $activities[] = htmlspecialchars($row['comment']);
}
?>

<!-- Main Content -->
<div class="main-content p-4">

  <!-- Dashboard Cards -->
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-primary">Total Patients</h6>
            <h3><?= $totalPatients ?></h3>
          </div>
          <div class="text-dark p-1">
            <i class="bi bi-people-fill fs-2"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-success">Total Doctors</h6>
            <h3><?= $totalDoctors ?></h3>
          </div>
          <div class="text-dark p-1">
            <i class="bi bi-person-badge-fill fs-2"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-warning">All Appointments</h6>
            <h3><?= $totalAppointments ?></h3>
          </div>
          <div class="text-dark p-1">
            <i class="bi bi-calendar-check-fill fs-2"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Charts and Activity -->
  <div class="row">
    <div class="col-md-6 mt-5 col-sm-12">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
          <h5 class="mb-0 text-success">Health Overview</h5>
        </div>
        <div class="card-body d-flex justify-content-center align-items-center">
          <div style="width: 60%; min-width: 200px;">
            <canvas id="healthPieChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6 mt-5 col-sm-12">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
          <h5 class="mb-0 text-success">Recent Appointments</h5>
        </div>
        <div class="card-body text-center" style="min-height: 130px;">
          <div id="activitySlider" style="font-size: 1.1rem;">
            <?php
              if (!empty($activities)) {
                foreach ($activities as $index => $activity) {
                  $activeClass = $index === 0 ? '' : 'd-none';
                  echo "<div class='slide text-primary {$activeClass}'>" . $activity . "</div>";
                }
              } else {
                echo "<div class='slide text-muted'>No recent activities</div>";
              }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<!-- Footer -->
<?php include("includes/footer.php"); ?>

<!-- JavaScript Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  // Chart.js pie chart reflecting card values
  const ctx = document.getElementById('healthPieChart').getContext('2d');
  const healthPieChart = new Chart(ctx, {
    type: 'pie',
    data: {
      labels: ['Patients', 'Doctors', 'Appointments'],
      datasets: [{
        data: [<?= $totalPatients ?>, <?= $totalDoctors ?>, <?= $totalAppointments ?>],
        backgroundColor: ['#0d6efd', '#198754', '#ffc107'],
        borderColor: ['#fff', '#fff', '#fff'],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'bottom'
        }
      }
    }
  });

  // Auto-slide recent activities
  const slides = document.querySelectorAll('#activitySlider .slide');
  let current = 0;
  if (slides.length > 1) {
    setInterval(() => {
      slides[current].classList.add('d-none');
      current = (current + 1) % slides.length;
      slides[current].classList.remove('d-none');
    }, 4000);
  }
</script>

</body>
</html>
