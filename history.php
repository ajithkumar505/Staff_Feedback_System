<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireStudent();
$sid = $_SESSION['student_id'];

$feedbacks = $conn->query("SELECT f.*, st.name as staff_name, st.designation, d.name as dept FROM feedback f 
    JOIN staff st ON f.staff_id=st.id LEFT JOIN departments d ON st.department_id=d.id 
    WHERE f.student_id=$sid ORDER BY f.submitted_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Feedback History</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f0fdf4; }
.topnav { background: #064e3b; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; }
.topnav h5 { color: #fff; margin: 0; font-weight: 700; }
.nav-links a { color: rgba(255,255,255,0.7); text-decoration: none; margin-left: 20px; font-size: 0.88rem; }
.nav-links a:hover { color: #fff; }
.feedback-card { border: none; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); margin-bottom: 1rem; }
.rating-pill { background: #fef3c7; color: #92400e; border-radius: 20px; padding: 4px 12px; font-size: 0.85rem; font-weight: 600; }
</style>
</head>
<body>
<nav class="topnav">
  <h5><i class="fas fa-comments me-2"></i>FeedbackPro</h5>
  <div class="nav-links">
    <a href="dashboard.php">Dashboard</a>
    <a href="submit_feedback.php">Submit Feedback</a>
    <a href="history.php">My Feedback</a>
    <a href="logout.php" class="btn btn-sm btn-danger ms-2 rounded-pill">Logout</a>
  </div>
</nav>

<div class="container py-4">
  <h5 class="fw-bold mb-4"><i class="fas fa-history text-success me-2"></i>My Feedback History</h5>
  
  <?php if ($feedbacks->num_rows === 0): ?>
  <div class="text-center py-5">
    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
    <p class="text-muted">No feedback submitted yet. <a href="submit_feedback.php">Submit your first feedback!</a></p>
  </div>
  <?php else: while ($r = $feedbacks->fetch_assoc()): ?>
  <div class="card feedback-card">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <h6 class="fw-bold mb-1"><?= htmlspecialchars($r['staff_name']) ?></h6>
          <small class="text-muted"><?= htmlspecialchars($r['designation']) ?> &bull; <?= htmlspecialchars($r['dept'] ?? 'N/A') ?></small>
          <?php if ($r['subject']): ?><br><small class="text-primary"><i class="fas fa-book me-1"></i><?= htmlspecialchars($r['subject']) ?></small><?php endif; ?>
        </div>
        <div class="text-end">
          <div class="rating-pill mb-1"><i class="fas fa-star"></i> <?= $r['overall_rating'] ?>/5</div>
          <small class="text-muted"><?= date('d M Y', strtotime($r['submitted_at'])) ?></small>
        </div>
      </div>
      <div class="row g-2 mb-2">
        <?php
        $cats = ['Teaching Quality' => $r['teaching_quality'], 'Communication' => $r['communication'], 'Punctuality' => $r['punctuality'], 'Knowledge' => $r['knowledge']];
        foreach ($cats as $cat => $val): ?>
        <div class="col-6 col-md-3">
          <small class="text-muted d-block"><?= $cat ?></small>
          <div class="progress mt-1" style="height:6px;">
            <div class="progress-bar bg-warning" style="width:<?= ($val/5)*100 ?>%"></div>
          </div>
          <small class="fw-semibold"><?= $val ?>/5</small>
        </div>
        <?php endforeach; ?>
      </div>
      <?php if ($r['comments']): ?>
      <div class="bg-light rounded-3 p-2 mt-2"><small class="text-muted"><i class="fas fa-quote-left me-1"></i><?= htmlspecialchars($r['comments']) ?></small></div>
      <?php endif; ?>
    </div>
  </div>
  <?php endwhile; endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
