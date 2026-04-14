<?php
// ============================================================
// FACULTY LIST PAGE — shows all faculty with edit/delete buttons
// ============================================================
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

// Handle search
$search = trim($_GET['search'] ?? '');
$dept   = trim($_GET['dept'] ?? '');

$sql    = "SELECT * FROM faculty WHERE 1=1";
$params = [];
$types  = '';

if ($search !== '') {
    $sql    .= " AND (name LIKE ? OR designation LIKE ? OR email LIKE ?)";
    $like    = "%$search%";
    $params  = array_merge($params, [$like, $like, $like]);
    $types  .= 'sss';
}
if ($dept !== '') {
    $sql    .= " AND department = ?";
    $params[] = $dept;
    $types   .= 's';
}

$sql .= " ORDER BY name ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$faculty = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Faculty — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>

<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Faculty</h1>
                <p class="page-sub">Manage all faculty members across departments.</p>
            </div>
            <a href="faculty_add.php" class="btn-gold-sm">+ Add Faculty</a>
        </div>

        <?php flashMessage(); ?>

        <!-- Search / Filter Bar -->
        <form method="GET" action="faculty.php" class="filter-bar">
            <input type="text" name="search" placeholder="Search by name, email…"
                   value="<?= clean($search) ?>" class="filter-input">
            <select name="dept" class="filter-select">
                <option value="">All Departments</option>
                <option value="SCA" <?= $dept==='SCA'?'selected':'' ?>>SCA</option>
                <option value="SCS" <?= $dept==='SCS'?'selected':'' ?>>SCS</option>
            </select>
            <button type="submit" class="btn-gold-sm">Filter</button>
            <?php if ($search || $dept): ?>
            <a href="faculty.php" class="btn-outline-sm">Clear</a>
            <?php endif; ?>
        </form>

        <div class="admin-card">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Dept</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($faculty->num_rows > 0): ?>
                    <?php while ($f = $faculty->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php if ($f['photo'] && file_exists('../uploads/faculty/' . $f['photo'])): ?>
                                <img src="../uploads/faculty/<?= clean($f['photo']) ?>"
                                     alt="" class="table-avatar">
                            <?php else: ?>
                                <div class="table-avatar-placeholder">
                                    <?= strtoupper(substr($f['name'], 0, 2)) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= clean($f['name']) ?></strong>
                            <?php if ($f['qualification']): ?>
                            <br><small style="color:rgba(255,255,255,0.35);"><?= clean($f['qualification']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= clean($f['designation']) ?></td>
                        <td><span class="dept-badge"><?= clean($f['department']) ?></span></td>
                        <td style="font-size:0.82rem;"><?= clean($f['email']) ?></td>
                        <td>
                            <span class="status-badge <?= $f['status'] ? 'status-active' : 'status-inactive' ?>">
                                <?= $f['status'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="faculty_edit.php?id=<?= $f['id'] ?>" class="btn-edit" title="Edit">✏️</a>
                                <a href="faculty_delete.php?id=<?= $f['id'] ?>"
                                   class="btn-delete"
                                   title="Delete"
                                   onclick="return confirm('Delete <?= clean($f['name']) ?>? This cannot be undone.')">
                                   🗑️
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center;color:rgba(255,255,255,0.3);padding:40px;">
                        No faculty found. <a href="faculty_add.php" style="color:var(--gold);">Add one →</a>
                    </td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>