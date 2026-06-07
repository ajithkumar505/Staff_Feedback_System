<?php
$pageTitle = "View Feedback"; $pageIcon = "star";
require_once 'header.php';

$search = isset($_GET['search']) ? sanitize($conn, $_GET['search']) : '';
$staff_filter = isset($_GET['staff_id']) ? (int)$_GET['staff_id'] : 0;
$where = "WHERE 1=1";
if ($search) $where .= " AND (s.name LIKE '%$search%' OR st.name LIKE '%$search%')";
if ($staff_filter) $where .= " AND f.staff_id=$staff_filter";

$feedbacks = $conn->query("SELECT f.*, s.name as student_name, st.name as staff_name, d.name as dept 
    FROM feedback f 
    JOIN students s ON f.student_id=s.id 
    JOIN staff st ON f.staff_id=st.id 
    LEFT JOIN departments d ON st.department_id=d.id
    $where ORDER BY f.submitted_at DESC");

$staff_list = $conn->query("SELECT id, name FROM staff ORDER BY name");
?>

<div class="d-flex justify-content-between mb-4">
  <form method="GET" class="d-flex gap-2">
    <input type="text" name="search" class="form-control rounded-3" placeholder="Search student or staff..." value="<?= htmlspecialchars($search) ?>" style="width:220px;">
    <select name="staff_id" class="form-select rounded-3" style="width:180px;">
      <option value="0">All Staff</option>
      <?php while ($s = $staff_list->fetch_assoc()): ?>
      <option value="<?= $s['id'] ?>" <?= $staff_filter==$s['id']?'selected':'' ?>><?= htmlspecialchars($s['name']) ?></option>
      <?php endwhile; ?>
    </select>
    <button class="btn btn-primary rounded-3"><i class="fas fa-search"></i></button>
  </form>
  <button onclick="window.print()" class="btn btn-outline-danger rounded-3"><i class="fas fa-file-pdf me-2"></i>Export PDF</button>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0" id="feedbackTable">
        <thead class="table-light">
          <tr><th>#</th><th>Student</th><th>Staff</th><th>Dept</th><th>Teaching</th><th>Comm.</th><th>Punctuality</th><th>Knowledge</th><th>Overall</th><th>Date</th></tr>
        </thead>
        <tbody>
          <?php $i=1; while ($row = $feedbacks->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td class="fw-semibold"><?= htmlspecialchars($row['student_name']) ?></td>
            <td><?= htmlspecialchars($row['staff_name']) ?></td>
            <td><small><?= htmlspecialchars($row['dept'] ?? '-') ?></small></td>
            <td><?= str_repeat('⭐', $row['teaching_quality']) ?></td>
            <td><?= str_repeat('⭐', $row['communication']) ?></td>
            <td><?= str_repeat('⭐', $row['punctuality']) ?></td>
            <td><?= str_repeat('⭐', $row['knowledge']) ?></td>
            <td><span class="badge bg-<?= $row['overall_rating']>=4?'success':($row['overall_rating']>=3?'warning':'danger') ?> text-dark"><?= $row['overall_rating'] ?>/5</span></td>
            <td><small><?= date('d M Y', strtotime($row['submitted_at'])) ?></small></td>
          </tr>
          <?php if ($row['comments']): ?>
          <tr><td colspan="10" class="text-muted small ps-4"><i class="fas fa-quote-left me-1"></i><?= htmlspecialchars($row['comments']) ?></td></tr>
          <?php endif; ?>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<style>
@media print {
  .sidebar, .topbar, form, .btn { display: none !important; }
  .main-content { margin-left: 0 !important; }
}
</style>
<?php require_once 'footer.php'; ?>
