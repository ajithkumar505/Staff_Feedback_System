<?php
$pageTitle = "Manage Students"; $pageIcon = "user-graduate";
require_once 'header.php';

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM students WHERE id=".(int)$_GET['delete']);
    header("Location: students.php"); exit();
}
if (isset($_GET['toggle'])) {
    $conn->query("UPDATE students SET status=IF(status='active','inactive','active') WHERE id=".(int)$_GET['toggle']);
    header("Location: students.php"); exit();
}

$search = isset($_GET['search']) ? sanitize($conn, $_GET['search']) : '';
$where = $search ? "WHERE s.name LIKE '%$search%' OR s.email LIKE '%$search%' OR s.roll_number LIKE '%$search%'" : '';
$students = $conn->query("SELECT s.*, d.name as dept_name FROM students s LEFT JOIN departments d ON s.department_id=d.id $where ORDER BY s.id DESC");
?>
<div class="card border-0 shadow-sm rounded-4 mb-4">
  <div class="card-body">
    <form method="GET" class="d-flex gap-2">
      <input type="text" name="search" class="form-control rounded-3" placeholder="Search name, email, roll number..." value="<?= htmlspecialchars($search) ?>">
      <button class="btn btn-primary rounded-3 px-4"><i class="fas fa-search"></i></button>
    </form>
  </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>#</th><th>Name</th><th>Roll No</th><th>Email</th><th>Department</th><th>Year</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php $i=1; while ($row = $students->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td class="fw-semibold"><?= htmlspecialchars($row['name']) ?></td>
            <td><code><?= htmlspecialchars($row['roll_number']) ?></code></td>
            <td><small><?= htmlspecialchars($row['email']) ?></small></td>
            <td><?= htmlspecialchars($row['dept_name'] ?? '-') ?></td>
            <td>Year <?= $row['year'] ?></td>
            <td><a href="?toggle=<?= $row['id'] ?>" class="badge bg-<?= $row['status']=='active'?'success':'secondary' ?> text-decoration-none"><?= ucfirst($row['status']) ?></a></td>
            <td><a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-3" onclick="return confirm('Delete student?')"><i class="fas fa-trash"></i></a></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once 'footer.php'; ?>
