<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireStudent();

$sid = $_SESSION['student_id'];
$student = $conn->query("SELECT s.*, d.name as dept_name FROM students s LEFT JOIN departments d ON s.department_id=d.id WHERE s.id=$sid")->fetch_assoc();
$total_feedback = $conn->query("SELECT COUNT(*) as c FROM feedback WHERE student_id=$sid")->fetch_assoc()['c'];
$avg_given = $conn->query("SELECT AVG(overall_rating) as a FROM feedback WHERE student_id=$sid")->fetch_assoc()['a'];
$recent = $conn->query("SELECT f.*, st.name as staff_name FROM feedback f JOIN staff st ON f.staff_id=st.id WHERE f.student_id=$sid ORDER BY f.submitted_at DESC LIMIT 3");

// Monthly chart
$monthly = $conn->query("SELECT MONTH(submitted_at) as m, COUNT(*) as c FROM feedback WHERE student_id=$sid AND YEAR(submitted_at)=YEAR(CURDATE()) GROUP BY m ORDER BY m");
$monthly_data = array_fill(0, 12, 0);
while ($row = $monthly->fetch_assoc()) $monthly_data[$row['m']-1] = (int)$row['c'];
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard | Staff Feedback System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
:root { --green: #10b981; }
body { font-family: 'Segoe UI', sans-serif; background: #f0fdf4; }
.topnav { background: #064e3b; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; }
.topnav h5 { color: #fff; margin: 0; font-weight: 700; }
.nav-links a { color: rgba(255,255,255,0.7); text-decoration: none; margin-left: 20px; font-size: 0.88rem; transition: color 0.2s; }
.nav-links a:hover, .nav-links a.active { color: #fff; }
.hero-banner { background: linear-gradient(135deg, #064e3b, #065f46); color: #fff; padding: 2rem 2rem; }
.stat-card { border: none; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
[data-bs-theme="dark"] body { background: #022c22; }
[data-bs-theme="dark"] .topnav { background: #011912; }
</style>
</head>
<body>
<nav class="topnav">
  <h5><i class="fas fa-comments me-2"></i>FeedbackPro <span style="font-weight:300;font-size:0.8rem;">Student</span></h5>
  <div class="nav-links d-flex align-items-center">
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="submit_feedback.php">Submit Feedback</a>
    <a href="history.php">My Feedback</a>
    <a href="profile.php">Profile</a>
    <button onclick="toggleDark()" class="btn btn-sm btn-outline-light ms-3 rounded-pill"><i class="fas fa-moon"></i></button>
    <a href="logout.php" class="btn btn-sm btn-danger ms-2 rounded-pill">Logout</a>
  </div>
</nav>

<div class="hero-banner">
  <h4 class="fw-bold">Welcome back, <?= htmlspecialchars($student['name']) ?>! 👋</h4>
  <p class="mb-0 opacity-75">Year <?= $student['year'] ?> &bull; <?= htmlspecialchars($student['dept_name'] ?? 'N/A') ?> &bull; <?= htmlspecialchars($student['roll_number']) ?></p>
</div>

<div class="container-fluid p-4">
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="card stat-card p-3">
        <div class="text-success small mb-1"><i class="fas fa-comments me-1"></i>Total Feedback</div>
        <div class="fs-2 fw-bold"><?= $total_feedback ?></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stat-card p-3">
        <div class="text-warning small mb-1"><i class="fas fa-star me-1"></i>Avg Rating Given</div>
        <div class="fs-2 fw-bold"><?= round($avg_given ?? 0, 1) ?>/5</div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-7">
      <div class="card stat-card p-4">
        <h6 class="fw-bold mb-3">My Feedback Activity (<?= date('Y') ?>)</h6>
        <canvas id="myChart" height="140"></canvas>
      </div>
    </div>
    <div class="col-md-5">
      <div class="card stat-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="fw-bold mb-0">Recent Submissions</h6>
          <a href="history.php" class="btn btn-sm btn-outline-success rounded-pill">View All</a>
        </div>
        <?php while ($r = $recent->fetch_assoc()): ?>
        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 mb-2" style="background:#f0fdf4;">
          <div>
            <div class="fw-semibold small"><?= htmlspecialchars($r['staff_name']) ?></div>
            <small class="text-muted"><?= date('d M Y', strtotime($r['submitted_at'])) ?></small>
          </div>
          <span class="badge bg-warning text-dark"><i class="fas fa-star"></i> <?= $r['overall_rating'] ?></span>
        </div>
        <?php endwhile; ?>
        <a href="submit_feedback.php" class="btn btn-success rounded-3 w-100 mt-2"><i class="fas fa-plus me-2"></i>Submit New Feedback</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('myChart'), {
  type: 'bar',
  data: {
    labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
    datasets: [{ data: <?= json_encode(array_values($monthly_data)) ?>, backgroundColor: 'rgba(16,185,129,0.3)', borderColor: '#10b981', borderWidth: 2, borderRadius: 8 }]
  },
  options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
function toggleDark() {
  const html = document.documentElement;
  html.setAttribute('data-bs-theme', html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
}
</script>
</body>
</html>
