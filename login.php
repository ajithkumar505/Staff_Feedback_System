<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../includes/config.php';
require_once '../includes/auth.php';
if (isStudentLoggedIn()) { header("Location: dashboard.php"); exit(); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($conn, $_POST['email']);
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM students WHERE email = ? AND status = 'active'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    if ($result && password_verify($password, $result['password'])) {
        $_SESSION['student_id'] = $result['id'];
        $_SESSION['student_name'] = $result['name'];
        header("Location: dashboard.php"); exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login | Staff Feedback System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg, #064e3b 0%, #065f46 100%); min-height: 100vh; display: flex; align-items: center; font-family: 'Segoe UI', sans-serif; }
.login-card { background: rgba(255,255,255,0.06); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.12); border-radius: 20px; padding: 2.5rem; width: 100%; max-width: 400px; margin: auto; color: #fff; }
.form-control { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); color: #fff; border-radius: 10px; padding: 12px 16px; }
.form-control:focus { background: rgba(255,255,255,0.12); border-color: #10b981; color: #fff; box-shadow: none; }
.form-control::placeholder { color: rgba(255,255,255,0.4); }
.input-group-text { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); color: rgba(255,255,255,0.5); }
.btn-login { background: #10b981; border: none; border-radius: 10px; padding: 12px; font-weight: 600; width: 100%; }
.btn-login:hover { background: #059669; }
</style>
</head>
<body>
<div class="container">
  <div class="login-card">
    <div class="text-center mb-4">
      <div style="width:55px;height:55px;background:#10b981;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.6rem;">
        <i class="fas fa-graduation-cap text-white"></i>
      </div>
      <h4 class="fw-bold">Student Login</h4>
      <p class="text-white-50 small">Access your feedback portal</p>
    </div>
    <?php
if (session_status() === PHP_SESSION_NONE) { session_start(); } if (isset($_GET['registered'])): ?>
    <div class="alert alert-success border-0 rounded-3"><i class="fas fa-check me-2"></i>Registered successfully! Please login.</div>
    <?php
if (session_status() === PHP_SESSION_NONE) { session_start(); } endif; ?>
    <?php
if (session_status() === PHP_SESSION_NONE) { session_start(); } if ($error): ?>
    <div class="alert alert-danger border-0 rounded-3"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div>
    <?php
if (session_status() === PHP_SESSION_NONE) { session_start(); } endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label text-white-50 small">Email Address</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-envelope"></i></span>
          <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label text-white-50 small">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-lock"></i></span>
          <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
        </div>
      </div>
      <button type="submit" class="btn btn-login text-white"><i class="fas fa-sign-in-alt me-2"></i>Login</button>
    </form>
    <p class="text-center text-white-50 small mt-3">No account? <a href="register.php" class="text-success">Register here</a></p>
    <hr class="border-secondary">
    <p class="text-center text-white-50 small"><a href="../admin/login.php" class="text-white-50"><i class="fas fa-shield-alt me-1"></i>Admin Login</a></p>
  </div>
</div>
</body>
</html>
