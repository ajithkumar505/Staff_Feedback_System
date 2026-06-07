<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireStudent();
$sid = $_SESSION['student_id'];

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($conn, $_POST['name']);
    if (!empty($_POST['new_password'])) {
        $pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $conn->query("UPDATE students SET name='$name', password='$pass' WHERE id=$sid");
    } else {
        $conn->query("UPDATE students SET name='$name' WHERE id=$sid");
    }
    $_SESSION['student_name'] = $name;
    $msg = '<div class="alert alert-success">Profile updated!</div>';
}
$student = $conn->query("SELECT s.*, d.name as dept_name FROM students s LEFT JOIN departments d ON s.department_id=d.id WHERE s.id=$sid")->fetch_assoc();
$feedback_count = $conn->query("SELECT COUNT(*) as c FROM feedback WHERE student_id=$sid")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f0fdf4; }
.topnav { background: #064e3b; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; }
.topnav h5 { color: #fff; margin: 0; font-weight: 700; }
.nav-links a { color: rgba(255,255,255,0.7); text-decoration: none; margin-left: 20px; font-size: 0.88rem; }
.avatar { width: 90px; height: 90px; background: linear-gradient(135deg, #064e3b, #10b981); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.2rem; color: #fff; font-weight: 700; }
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

<div class="container py-4" style="max-width:600px;">
  <h5 class="fw-bold mb-4"><i class="fas fa-user text-success me-2"></i>My Profile</h5>
  <?= $msg ?>
  <div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body text-center py-4">
      <div class="avatar mx-auto mb-3"><?= strtoupper(substr($student['name'], 0, 1)) ?></div>
      <h5 class="fw-bold"><?= htmlspecialchars($student['name']) ?></h5>
      <p class="text-muted mb-1"><?= htmlspecialchars($student['email']) ?></p>
      <p class="text-muted small"><?= htmlspecialchars($student['dept_name'] ?? 'N/A') ?> &bull; Year <?= $student['year'] ?> &bull; <?= htmlspecialchars($student['roll_number']) ?></p>
      <span class="badge bg-success">Feedbacks Submitted: <?= $feedback_count ?></span>
    </div>
  </div>
  <div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
      <h6 class="fw-bold mb-3">Update Profile</h6>
      <form method="POST">
        <div class="mb-3"><label class="form-label small">Full Name</label><input type="text" name="name" class="form-control rounded-3" value="<?= htmlspecialchars($student['name']) ?>" required></div>
        <div class="mb-3"><label class="form-label small">Email (Read only)</label><input type="email" class="form-control rounded-3" value="<?= htmlspecialchars($student['email']) ?>" disabled></div>
        <div class="mb-4"><label class="form-label small">New Password (leave blank to keep current)</label><input type="password" name="new_password" class="form-control rounded-3" minlength="6"></div>
        <button type="submit" class="btn btn-success rounded-3 w-100">Save Changes</button>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
