<?php
$pageTitle = "Manage Staff"; $pageIcon = "chalkboard-teacher";
require_once 'header.php';

$msg = '';
// Add Staff
if (isset($_POST['add_staff'])) {
    $name = sanitize($conn, $_POST['name']);
    $email = sanitize($conn, $_POST['email']);
    $dept = (int)$_POST['department_id'];
    $desig = sanitize($conn, $_POST['designation']);
    $stmt = $conn->prepare("INSERT INTO staff (name, email, department_id, designation) VALUES (?,?,?,?)");
    $stmt->bind_param("ssis", $name, $email, $dept, $desig);
    $msg = $stmt->execute() ? '<div class="alert alert-success">Staff added!</div>' : '<div class="alert alert-danger">Error: '.$conn->error.'</div>';
}
// Delete Staff
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM staff WHERE id=$id");
    header("Location: staff.php?msg=deleted"); exit();
}
// Toggle Status
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $conn->query("UPDATE staff SET status = IF(status='active','inactive','active') WHERE id=$id");
    header("Location: staff.php"); exit();
}

$search = isset($_GET['search']) ? sanitize($conn, $_GET['search']) : '';
$dept_filter = isset($_GET['dept']) ? (int)$_GET['dept'] : 0;
$where = "WHERE 1=1";
if ($search) $where .= " AND (s.name LIKE '%$search%' OR s.email LIKE '%$search%' OR s.designation LIKE '%$search%')";
if ($dept_filter) $where .= " AND s.department_id=$dept_filter";

$staff_list = $conn->query("SELECT s.*, d.name as dept_name FROM staff s LEFT JOIN departments d ON s.department_id=d.id $where ORDER BY s.id DESC");
$depts = $conn->query("SELECT * FROM departments ORDER BY name");
?>

<?= $msg ?>
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
<div class="alert alert-warning">Staff record deleted.</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div></div>
  <button class="btn btn-primary rounded-3" data-bs-toggle="modal" data-bs-target="#addModal">
    <i class="fas fa-plus me-2"></i>Add Staff
  </button>
</div>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
  <div class="card-body">
    <form method="GET" class="row g-3 align-items-end">
      <div class="col-md-5">
        <label class="form-label small text-muted">Search</label>
        <input type="text" name="search" class="form-control rounded-3" placeholder="Name, email, designation..." value="<?= htmlspecialchars($search) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label small text-muted">Department</label>
        <select name="dept" class="form-select rounded-3">
          <option value="0">All Departments</option>
          <?php $depts->data_seek(0); while ($d = $depts->fetch_assoc()): ?>
          <option value="<?= $d['id'] ?>" <?= $dept_filter==$d['id']?'selected':'' ?>><?= htmlspecialchars($d['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-primary rounded-3 w-100"><i class="fas fa-search me-2"></i>Filter</button>
      </div>
    </form>
  </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>#</th><th>Name</th><th>Email</th><th>Department</th><th>Designation</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php $i=1; while ($row = $staff_list->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td class="fw-semibold"><?= htmlspecialchars($row['name']) ?></td>
            <td><small><?= htmlspecialchars($row['email']) ?></small></td>
            <td><?= htmlspecialchars($row['dept_name'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['designation']) ?></td>
            <td>
              <a href="?toggle=<?= $row['id'] ?>" class="badge bg-<?= $row['status']=='active'?'success':'secondary' ?> text-decoration-none">
                <?= ucfirst($row['status']) ?>
              </a>
            </td>
            <td>
              <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-3" onclick="return confirm('Delete this staff?')"><i class="fas fa-trash"></i></a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add Staff Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold">Add New Staff</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST">
          <div class="mb-3"><label class="form-label small">Full Name</label><input type="text" name="name" class="form-control rounded-3" required></div>
          <div class="mb-3"><label class="form-label small">Email</label><input type="email" name="email" class="form-control rounded-3" required></div>
          <div class="mb-3"><label class="form-label small">Department</label>
            <select name="department_id" class="form-select rounded-3">
              <?php $depts->data_seek(0); while ($d = $depts->fetch_assoc()): ?>
              <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="mb-3"><label class="form-label small">Designation</label><input type="text" name="designation" class="form-control rounded-3" placeholder="e.g., Professor"></div>
          <button type="submit" name="add_staff" class="btn btn-primary rounded-3 w-100">Add Staff</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once 'footer.php'; ?>
