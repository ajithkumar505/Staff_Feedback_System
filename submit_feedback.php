<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireStudent();

$sid = $_SESSION['student_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $staff_id = (int)$_POST['staff_id'];
    $subject = sanitize($conn, $_POST['subject']);
    $tq = (int)$_POST['teaching_quality'];
    $comm = (int)$_POST['communication'];
    $punc = (int)$_POST['punctuality'];
    $know = (int)$_POST['knowledge'];
    $overall = round(($tq + $comm + $punc + $know) / 4, 2);
    $comments = sanitize($conn, $_POST['comments']);

    // Check duplicate
    $check = $conn->prepare("SELECT id FROM feedback WHERE student_id=? AND staff_id=?");
    $check->bind_param("ii", $sid, $staff_id);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $msg = '<div class="alert alert-warning">You have already submitted feedback for this staff member.</div>';
    } else {
        $stmt = $conn->prepare("INSERT INTO feedback (student_id, staff_id, subject, teaching_quality, communication, punctuality, knowledge, overall_rating, comments) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("iisiiiiis", $sid, $staff_id, $subject, $tq, $comm, $punc, $know, $overall, $comments);
        if ($stmt->execute()) {
            $msg = '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Feedback submitted successfully! Overall rating: '.$overall.'/5</div>';
        }
    }
}

$staff_list = $conn->query("SELECT s.id, s.name, s.designation, d.name as dept FROM staff s LEFT JOIN departments d ON s.department_id=d.id WHERE s.status='active' ORDER BY d.name, s.name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Submit Feedback</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f0fdf4; }
.topnav { background: #064e3b; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; }
.topnav h5 { color: #fff; margin: 0; font-weight: 700; }
.nav-links a { color: rgba(255,255,255,0.7); text-decoration: none; margin-left: 20px; font-size: 0.88rem; }
.nav-links a:hover { color: #fff; }
.star-group { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 6px; }
.star-group input { display: none; }
.star-group label { font-size: 2rem; color: #d1d5db; cursor: pointer; transition: color 0.2s; }
.star-group input:checked ~ label, .star-group label:hover, .star-group label:hover ~ label { color: #f59e0b; }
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

<div class="container py-4" style="max-width:680px;">
  <h5 class="fw-bold mb-4"><i class="fas fa-star text-warning me-2"></i>Submit Staff Feedback</h5>
  <?= $msg ?>
  <div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Select Staff Member</label>
          <select name="staff_id" class="form-select rounded-3" required>
            <option value="">-- Choose Staff --</option>
            <?php while ($s = $staff_list->fetch_assoc()): ?>
            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?> — <?= htmlspecialchars($s['designation']) ?> (<?= htmlspecialchars($s['dept']) ?>)</option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Subject / Course (Optional)</label>
          <input type="text" name="subject" class="form-control rounded-3" placeholder="e.g., Data Structures">
        </div>

        <?php
        $criteria = ['teaching_quality' => 'Teaching Quality', 'communication' => 'Communication Skills', 'punctuality' => 'Punctuality & Discipline', 'knowledge' => 'Subject Knowledge'];
        foreach ($criteria as $key => $label): ?>
        <div class="mb-4">
          <label class="form-label fw-semibold"><?= $label ?></label>
          <div class="star-group">
            <?php for ($i=5; $i>=1; $i--): ?>
            <input type="radio" name="<?= $key ?>" id="<?= $key ?>_<?= $i ?>" value="<?= $i ?>" required>
            <label for="<?= $key ?>_<?= $i ?>"><i class="fas fa-star"></i></label>
            <?php endfor; ?>
          </div>
        </div>
        <?php endforeach; ?>

        <div class="mb-4">
          <label class="form-label fw-semibold">Additional Comments (Optional)</label>
          <textarea name="comments" class="form-control rounded-3" rows="3" placeholder="Share your experience..."></textarea>
        </div>
        <button type="submit" class="btn btn-success rounded-3 w-100 py-2 fw-semibold"><i class="fas fa-paper-plane me-2"></i>Submit Feedback</button>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
