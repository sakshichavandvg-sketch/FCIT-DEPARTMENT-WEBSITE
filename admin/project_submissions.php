<?php
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

// Handle Operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    
    if ($action === 'approve') {
        $type = $conn->real_escape_string($_POST['project_type'] ?? 'main');
        $conn->query("UPDATE projects SET is_approved = 1, project_type = '$type' WHERE id = $id");
        redirect('project_submissions.php', 'Project approved and published!');
    }
    
    if ($action === 'reject') {
        $conn->query("DELETE FROM projects WHERE id = $id");
        redirect('project_submissions.php', 'Project submission rejected and deleted.');
    }
}

// Fetch all unapproved projects
$submissions = $conn->query("SELECT * FROM projects WHERE is_approved = 0 ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Project Submissions — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>
<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>
    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Project Submissions</h1>
                <p class="page-sub">Review and approve projects submitted by students and faculty</p>
            </div>
        </div>
        
        <div class="admin-card">
            <table class="admin-table">
                <thead>
                    <tr><th>Title</th><th>Submitter / Students</th><th>Date</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php if(count($submissions) > 0): ?>
                        <?php foreach($submissions as $s): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($s['title']) ?></strong></td>
                            <td><?= htmlspecialchars($s['student_names']) ?> (Mentor: <?= htmlspecialchars($s['mentor_name']) ?>)</td>
                            <td><?= date('M d, Y', strtotime($s['created_at'])) ?></td>
                            <td>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Approve this as a MAIN project?');">
                                    <input type="hidden" name="action" value="approve">
                                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                    <input type="hidden" name="project_type" value="main">
                                    <button type="submit" class="btn-sm" style="background:#2ecc71;color:#fff;border:none;padding:6px 12px;border-radius:4px;cursor:pointer;">Approve Main</button>
                                </form>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Approve this as an ONGOING project?');">
                                    <input type="hidden" name="action" value="approve">
                                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                    <input type="hidden" name="project_type" value="ongoing">
                                    <button type="submit" class="btn-sm" style="background:#f1c40f;color:#000;border:none;padding:6px 12px;border-radius:4px;cursor:pointer;margin-left:5px;">Approve Ongoing</button>
                                </form>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Reject and delete this submission?');">
                                    <input type="hidden" name="action" value="reject">
                                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                    <button type="submit" class="btn-sm" style="background:#e74c3c;color:#fff;border:none;padding:6px 12px;border-radius:4px;cursor:pointer;margin-left:5px;">Reject</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center;padding:30px;color:#888;">No pending submissions.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
