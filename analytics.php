<?php
$pageTitle = "Analytics"; $pageIcon = "chart-bar";
require_once 'header.php';

// Department-wise feedback count
$dept_data = $conn->query("SELECT d.name, COUNT(f.id) as cnt FROM departments d 
    LEFT JOIN staff st ON d.id=st.department_id 
    LEFT JOIN feedback f ON st.id=f.staff_id GROUP BY d.id ORDER BY cnt DESC");
$dept_labels = []; $dept_counts = [];
while ($r = $dept_data->fetch_assoc()) { $dept_labels[] = $r['name']; $dept_counts[] = (int)$r['cnt']; }

// Monthly trend
$monthly = $conn->query("SELECT MONTH(submitted_at) as m, COUNT(*) as c FROM feedback WHERE YEAR(submitted_at)=YEAR(CURDATE()) GROUP BY m ORDER BY m");
$monthly_data = array_fill(0, 12, 0);
while ($row = $monthly->fetch_assoc()) $monthly_data[$row['m']-1] = (int)$row['c'];

// Staff rating bar
$staff_ratings = $conn->query("SELECT st.name, AVG(f.overall_rating) as avg_r FROM staff st JOIN feedback f ON st.id=f.staff_id GROUP BY st.id ORDER BY avg_r DESC LIMIT 8");
$staff_names = []; $staff_avgs = [];
while ($r = $staff_ratings->fetch_assoc()) { $staff_names[] = $r['name']; $staff_avgs[] = round($r['avg_r'], 2); }
?>

<div class="row g-4">
  <div class="col-md-6">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Department-wise Feedback Distribution</h6>
        <canvas id="deptPie" height="220"></canvas>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Monthly Feedback Trend</h6>
        <canvas id="monthlyLine" height="220"></canvas>
      </div>
    </div>
  </div>
  <div class="col-12">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Faculty Rating Comparison</h6>
        <canvas id="staffBar" height="100"></canvas>
      </div>
    </div>
  </div>
</div>

<script>
new Chart(document.getElementById('deptPie'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($dept_labels) ?>,
    datasets: [{ data: <?= json_encode($dept_counts) ?>, backgroundColor: ['#2563eb','#16a34a','#f59e0b','#ef4444','#8b5cf6'], borderWidth: 0 }]
  },
  options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('monthlyLine'), {
  type: 'line',
  data: {
    labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
    datasets: [{ label: 'Feedbacks', data: <?= json_encode(array_values($monthly_data)) ?>, borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,0.1)', fill: true, tension: 0.4, borderWidth: 2 }]
  },
  options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('staffBar'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($staff_names) ?>,
    datasets: [{ label: 'Avg Rating', data: <?= json_encode($staff_avgs) ?>, backgroundColor: 'rgba(37,99,235,0.7)', borderRadius: 8, borderWidth: 0 }]
  },
  options: { responsive: true, scales: { y: { beginAtZero: true, max: 5 } }, plugins: { legend: { display: false } } }
});
</script>
<?php require_once 'footer.php'; ?>
