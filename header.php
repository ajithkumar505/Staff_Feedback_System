<?php require_once '../includes/config.php'; require_once '../includes/auth.php'; requireAdmin(); ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'Admin' ?> | Staff Feedback System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js" rel="stylesheet">
<style>
:root { --sidebar-bg: #0f172a; --sidebar-width: 260px; --primary: #2563eb; --accent: #38bdf8; }
body { font-family: 'Segoe UI', sans-serif; background: #f1f5f9; }
.sidebar { width: var(--sidebar-width); height: 100vh; background: var(--sidebar-bg); position: fixed; top: 0; left: 0; overflow-y: auto; z-index: 1000; transition: all 0.3s; }
.sidebar-brand { padding: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.08); }
.sidebar-brand h5 { color: #fff; font-weight: 700; margin: 0; font-size: 1rem; }
.sidebar-brand small { color: rgba(255,255,255,0.4); font-size: 0.72rem; }
.nav-item-custom { padding: 4px 12px; }
.nav-link-custom { display: flex; align-items: center; gap: 12px; padding: 10px 14px; border-radius: 10px; color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.88rem; transition: all 0.2s; }
.nav-link-custom:hover, .nav-link-custom.active { background: rgba(37,99,235,0.25); color: #fff; }
.nav-link-custom i { width: 18px; text-align: center; }
.nav-section { color: rgba(255,255,255,0.25); font-size: 0.68rem; font-weight: 700; letter-spacing: 1px; padding: 12px 26px 4px; text-transform: uppercase; }
.main-content { margin-left: var(--sidebar-width); padding: 0; min-height: 100vh; }
.topbar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 100; }
.topbar h4 { margin: 0; font-weight: 700; color: #0f172a; font-size: 1.1rem; }
.content-area { padding: 24px; }
.dark-mode .sidebar { background: #020617; }
[data-bs-theme="dark"] body { background: #0f172a; }
[data-bs-theme="dark"] .topbar { background: #1e293b; border-color: #334155; }
[data-bs-theme="dark"] .topbar h4 { color: #f1f5f9; }
[data-bs-theme="dark"] .main-content { background: #0f172a; }
</style>
</head>
<body>
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="d-flex align-items-center gap-2">
      <div style="width:36px;height:36px;background:#2563eb;border-radius:10px;display:flex;align-items:center;justify-content:center;">
        <i class="fas fa-comments text-white" style="font-size:14px;"></i>
      </div>
      <div>
        <h5>FeedbackPro</h5>
        <small>Admin Dashboard</small>
      </div>
    </div>
  </div>
  <nav class="mt-3">
    <div class="nav-section">Main</div>
    <div class="nav-item-custom"><a href="dashboard.php" class="nav-link-custom <?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>"><i class="fas fa-th-large"></i> Dashboard</a></div>
    <div class="nav-section">Management</div>
    <div class="nav-item-custom"><a href="staff.php" class="nav-link-custom <?= basename($_SERVER['PHP_SELF'])=='staff.php'?'active':'' ?>"><i class="fas fa-chalkboard-teacher"></i> Manage Staff</a></div>
    <div class="nav-item-custom"><a href="students.php" class="nav-link-custom <?= basename($_SERVER['PHP_SELF'])=='students.php'?'active':'' ?>"><i class="fas fa-user-graduate"></i> Manage Students</a></div>
    <div class="nav-item-custom"><a href="departments.php" class="nav-link-custom <?= basename($_SERVER['PHP_SELF'])=='departments.php'?'active':'' ?>"><i class="fas fa-building"></i> Departments</a></div>
    <div class="nav-section">Feedback</div>
    <div class="nav-item-custom"><a href="feedbacks.php" class="nav-link-custom <?= basename($_SERVER['PHP_SELF'])=='feedbacks.php'?'active':'' ?>"><i class="fas fa-star"></i> View Feedback</a></div>
    <div class="nav-item-custom"><a href="analytics.php" class="nav-link-custom <?= basename($_SERVER['PHP_SELF'])=='analytics.php'?'active':'' ?>"><i class="fas fa-chart-bar"></i> Analytics</a></div>
    <div class="nav-section">Account</div>
    <div class="nav-item-custom"><a href="logout.php" class="nav-link-custom text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a></div>
  </nav>
</div>
<div class="main-content">
  <div class="topbar">
    <h4><i class="fas fa-<?= $pageIcon ?? 'home' ?> me-2 text-primary"></i><?= $pageTitle ?? 'Dashboard' ?></h4>
    <div class="d-flex align-items-center gap-3">
      <button onclick="toggleDark()" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="fas fa-moon"></i></button>
      <span class="badge bg-primary rounded-pill px-3">Admin: <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
    </div>
  </div>
  <div class="content-area">
