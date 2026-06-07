<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Feedback Management System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #0f172a 0%, #064e3b 100%); min-height: 100vh; display: flex; flex-direction: column; }
.hero { flex: 1; display: flex; align-items: center; justify-content: center; text-align: center; color: #fff; padding: 2rem; }
.hero h1 { font-size: 2.8rem; font-weight: 800; line-height: 1.2; }
.hero p { font-size: 1.1rem; opacity: 0.7; max-width: 500px; margin: 1rem auto; }
.portal-card { background: rgba(255,255,255,0.07); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.12); border-radius: 20px; padding: 2rem; text-align: center; color: #fff; text-decoration: none; transition: all 0.3s; display: block; }
.portal-card:hover { transform: translateY(-6px); background: rgba(255,255,255,0.12); color: #fff; }
.portal-icon { width: 70px; height: 70px; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1rem; }
.stats-bar { background: rgba(0,0,0,0.3); padding: 1rem; text-align: center; color: rgba(255,255,255,0.6); font-size: 0.85rem; }
.counter { color: #10b981; font-weight: 700; font-size: 1.4rem; display: block; }
</style>
</head>
<body>
<div class="hero">
  <div>
    <div class="mb-4">
      <div style="width:80px;height:80px;background:linear-gradient(135deg,#2563eb,#10b981);border-radius:22px;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;font-size:2.5rem;">
        <i class="fas fa-comments text-white"></i>
      </div>
    </div>
    <h1>Staff Feedback<br>Management System</h1>
    <p>A platform for students to submit meaningful feedback on faculty performance, helping institutions improve teaching quality.</p>
    <div class="row g-4 mt-3 justify-content-center" style="max-width:600px;margin:auto;">
      <div class="col-6">
        <a href="student/login.php" class="portal-card">
          <div class="portal-icon" style="background:rgba(16,185,129,0.2);">
            <i class="fas fa-graduation-cap text-success"></i>
          </div>
          <h5 class="fw-bold">Student Portal</h5>
          <p class="small opacity-75 mb-3">Register, login and submit feedback for your faculty</p>
          <span class="btn btn-success rounded-3 w-100">Enter as Student</span>
        </a>
      </div>
      <div class="col-6">
        <a href="admin/login.php" class="portal-card">
          <div class="portal-icon" style="background:rgba(37,99,235,0.2);">
            <i class="fas fa-shield-alt text-primary"></i>
          </div>
          <h5 class="fw-bold">Admin Portal</h5>
          <p class="small opacity-75 mb-3">Manage staff, view analytics and export reports</p>
          <span class="btn btn-primary rounded-3 w-100">Enter as Admin</span>
        </a>
      </div>
    </div>
  </div>
</div>
<div class="stats-bar">
  Built with PHP &bull; MySQL &bull; Bootstrap 5 &bull; Chart.js &nbsp;|&nbsp; Developed by Ajithkumar S
</div>
</body>
</html>
