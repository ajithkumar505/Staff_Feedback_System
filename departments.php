<?php
$pageTitle = "Departments"; $pageIcon = "building";
require_once 'header.php';

$msg = '';
if (isset($_POST['add_dept'])) {
    $name = sanitize($conn, $_POST['name']);
    $stmt = $conn->prepare("INSERT INTO departments (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $msg = $stmt->execute() ? '<div class="alert alert-success">Department added!</div>' : '<div class="alert alert-danger">Already exists or error.</div>';
}
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM departments WHERE id=".(int)$_GET['delete']);
    header("Location: departments.php"); exit();
}

$depts = $conn->query("SELECT d.*, COUNT(DISTINCT s.id) as staff_count FROM departments d LEFT JOIN staff s ON d.id=s.department_id GROUP BY d.id ORDER BY d.name");
?>
<?= $msg ?>
<div class="row g-4">
  <div class="col-md-4">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Add Department</h6>
        <form method="POST">
          <div class="mb-3"><input type="text" name="name" class="form-control rounded-3" placeholder="Department name" required></div>
          <button type="submit" name="add_dept" class="btn btn-primary rounded-3 w-100">Add</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light"><tr><th>#</th><th>Department</th><th>Staff Count</th><th>Action</th></tr></thead>
          <tbody>
            <?php $i=1; while ($row = $depts->fetch_assoc()): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td class="fw-semibold"><?= htmlspecialchars($row['name']) ?></td>
              <td><span class="badge bg-primary"><?= $row['staff_count'] ?> staff</span></td>
              <td><a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-3" onclick="return confirm('Delete department?')"><i class="fas fa-trash"></i></a></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once 'footer.php'; ?>
