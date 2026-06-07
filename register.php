<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../includes/config.php';
require_once '../includes/auth.php';
if (isStudentLoggedIn()) { header("Location: dashboard.php"); exit(); }

$msg = ''; $depts = $conn->query("SELECT * FROM departments ORDER BY name");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($conn, $_POST['name']);
    $email = sanitize($conn, $_POST['email']);
    $roll = sanitize($conn, $_POST['roll_number']);
    $dept = (int)$_POST['department_id'];
    $year = (int)$_POST['year'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO students (name, email, password, roll_number, department_id, year) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("ssssii", $name, $email, $pass, $roll, $dept, $year);
    if ($stmt->execute()) {
        header("Location: login.php?registered=1"); exit();
    } else {
        $msg = '<div class="alert alert-danger">Email or Roll number already exists.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration | Staff Feedback System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg, #064e3b 0%, #065f46 100%); min-height: 100vh; display: flex; align-items: center; font-family: 'Segoe UI', sans-serif; }
.reg-card { background: rgba(255,255,255,0.06); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.12); border-radius: 20px; padding: 2rem; width: 100%; max-width: 480px; margin: 2rem auto; color: #fff; }
.form-control, .form-select { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); color: #fff; border-radius: 10px; }
.form-control:focus, .form-select:focus { background: rgba(255,255,255,0.12); border-color: #10b981; color: #fff; box-shadow: none; }
.form-control::placeholder { color: rgba(255,255,255,0.4); }
.form-select option { background: #065f46; }
.btn-reg { background: #10b981; border: none; border-radius: 10px; padding: 12px; font-weight: 600; }
.btn-reg:hover { background: #059669; }
</style>
</head>
<body>
<div class="container">
  <div class="reg-card">
    <div class="text-center mb-4">
      <div style="width:55px;height:55px;background:#10b981;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.6rem;">
        <i class="fas fa-user-graduate text-white"></i>
      </div>
      <h4 class="fw-bold">Student Registration</h4>
      <p class="text-white-50 small">Create your account to submit feedback</p>
    </div>
    <?= $msg ?>
    <form method="POST">
      <div class="row g-3">
        <div class="col-12"><input type="text" name="name" class="form-control" placeholder="Full Name" required></div>
        <div class="col-12"><input type="email" name="email" class="form-control" placeholder="Email Address" required></div>
        <div class="col-md-6"><input type="text" name="roll_number" class="form-control" placeholder="Roll Number" required></div>
        <div class="col-md-6">
          <select name="year" class="form-select">
            <option value="1">Year 1</option><option value="2">Year 2</option>
            <option value="3">Year 3</option><option value="4">Year 4</option>
          </select>
        </div>
        <div class="col-12">
          <select name="department_id" class="form-select">
            <?php
if (session_status() === PHP_SESSION_NONE) { session_start(); } while ($d = $depts->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
            <?php
if (session_status() === PHP_SESSION_NONE) { session_start(); } endwhile; ?>
          </select>
        </div>
        <div class="col-12"><input type="password" name="password" class="form-control" placeholder="Create Password" required minlength="6"></div>
        <div class="col-12"><button type="submit" class="btn btn-reg text-white w-100"><i class="fas fa-user-plus me-2"></i>Register</button></div>
      </div>
    </form>
    <p class="text-center text-white-50 small mt-3">Already have an account? <a href="login.php" class="text-success">Login here</a></p>
  </div>
</div>
</body>
</html>
