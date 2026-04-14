<?php
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

$upload_dir = '../uploads/research/';
if (!is_dir($upload_dir)) {
    @mkdir($upload_dir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $title = $conn->real_escape_string(trim($_POST['title']));
            $researcher = $conn->real_escape_string(trim($_POST['lead_researcher']));
            $desc = $conn->real_escape_string(trim($_POST['description']));
            $status = $conn->real_escape_string($_POST['status']);
            
            $doc_path = '';
            if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['document']['tmp_name'];
                $name = basename($_FILES['document']['name']);
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if (in_array($ext, ['pdf', 'doc', 'docx'])) {
                    $new_name = 'research_' . time() . '.' . $ext;
                    if (move_uploaded_file($tmp, $upload_dir . $new_name)) {
                        $doc_path = 'uploads/research/' . $new_name;
                    }
                }
            }

            $conn->query("INSERT INTO research_projects (title, lead_researcher, description, status, doc_path) VALUES ('$title', '$researcher', '$desc', '$status', '$doc_path')");
            redirect('research_projects.php', 'Research Project added successfully!');
        } elseif ($_POST['action'] === 'edit') {
            $id = (int)$_POST['id'];
            $title = $conn->real_escape_string(trim($_POST['title']));
            $researcher = $conn->real_escape_string(trim($_POST['lead_researcher']));
            $desc = $conn->real_escape_string(trim($_POST['description']));
            $status = $conn->real_escape_string($_POST['status']);

            $doc_sql = "";
            if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['document']['tmp_name'];
                $name = basename($_FILES['document']['name']);
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if (in_array($ext, ['pdf', 'doc', 'docx'])) {
                    $new_name = 'research_' . time() . '.' . $ext;
                    if (move_uploaded_file($tmp, $upload_dir . $new_name)) {
                        $doc_path = 'uploads/research/' . $new_name;
                        $doc_sql = ", doc_path='$doc_path'";
                    }
                }
            }

            $conn->query("UPDATE research_projects SET title='$title', lead_researcher='$researcher', description='$desc', status='$status' $doc_sql WHERE id=$id");
            redirect('research_projects.php', 'Research Project updated successfully!');
        } elseif ($_POST['action'] === 'delete') {
            $id = (int)$_POST['id'];
            $conn->query("DELETE FROM research_projects WHERE id=$id");
            redirect('research_projects.php', 'Research Project deleted successfully!');
        }
    }
}

$projects = [];
$res = $conn->query("SELECT * FROM research_projects ORDER BY created_at DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) $projects[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Research Projects — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
<style>
    .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .data-table th, .data-table td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.05); color: rgba(255,255,255,0.8); }
    .data-table th { color: var(--gold); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; }
    .status-ongoing { background: rgba(241, 196, 15, 0.2); color: #f1c40f; padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; }
    .status-completed { background: rgba(46, 204, 113, 0.2); color: #2ecc71; padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; }
</style>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>
<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>
    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Research Projects</h1>
                <p class="page-sub">Manage ongoing and completed institutional research projects</p>
            </div>
            <a href="?add=1" class="btn-gold-sm">+ Add Project</a>
        </div>

        <?php flashMessage(); ?>

        <?php if (isset($_GET['add']) || isset($_GET['edit_id'])): 
            $is_edit = isset($_GET['edit_id']);
            $edit_item = null;
            if ($is_edit) {
                $id = (int)$_GET['edit_id'];
                $res_edit = $conn->query("SELECT * FROM research_projects WHERE id=$id");
                $edit_item = $res_edit->fetch_assoc();
            }
        ?>
        <div class="admin-card" style="margin-bottom: 30px;">
            <div class="admin-card-header" style="display:flex; justify-content:space-between; align-items:center;">
                <h2><?= $is_edit ? '✏️ Edit Project' : '➕ Add Project' ?></h2>
                <a href="research_projects.php" class="btn-outline-sm">Cancel</a>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?= $is_edit ? 'edit' : 'add' ?>">
                <?php if($is_edit): ?><input type="hidden" name="id" value="<?= $edit_item['id'] ?>"><?php endif; ?>
                
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Project Title *</label>
                        <input type="text" name="title" value="<?= $is_edit ? htmlspecialchars($edit_item['title']) : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Lead Researcher / Faculty *</label>
                        <input type="text" name="lead_researcher" value="<?= $is_edit ? htmlspecialchars($edit_item['lead_researcher']) : '' ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" rows="4" required><?= $is_edit ? htmlspecialchars($edit_item['description']) : '' ?></textarea>
                </div>
                
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Project Status *</label>
                        <select name="status" required style="width:100%; padding:12px; background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.1); color:white; border-radius:8px;">
                            <option value="ongoing" <?= ($is_edit && $edit_item['status'] === 'ongoing') ? 'selected' : '' ?> style="color:black;">Ongoing</option>
                            <option value="completed" <?= ($is_edit && $edit_item['status'] === 'completed') ? 'selected' : '' ?> style="color:black;">Completed</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Upload Document (PDF/DOC) <?= $is_edit && !empty($edit_item['doc_path']) ? '<span style="color:#2ecc71;">(Currently Uploaded)</span>' : '' ?></label>
                        <input type="file" name="document" accept=".pdf,.doc,.docx" style="padding:10px; background:rgba(0,0,0,0.2); width:100%;">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-gold-sm">💾 <?= $is_edit ? 'Save Changes' : 'Add Project' ?></button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div class="admin-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="120">Status</th>
                        <th>Project & Researcher</th>
                        <th width="120">Document</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $p): ?>
                    <tr>
                        <td>
                            <span class="<?= $p['status'] === 'ongoing' ? 'status-ongoing' : 'status-completed' ?>">
                                <?= strtoupper($p['status']) ?>
                            </span>
                        </td>
                        <td>
                            <strong style="color:var(--white); font-size:1.1rem; display:block;"><?= htmlspecialchars($p['title']) ?></strong>
                            <span style="font-size:0.8rem; color:var(--gold);">Lead: <?= htmlspecialchars($p['lead_researcher']) ?></span>
                        </td>
                        <td>
                            <?php if(!empty($p['doc_path'])): ?>
                                <a href="../<?= htmlspecialchars($p['doc_path']) ?>" target="_blank" style="color:#60a5fa; text-decoration:none; font-size:0.85rem;">📁 Download</a>
                            <?php else: ?>
                                <span style="color:var(--muted); font-size:0.8rem;">No file</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display:flex; gap:8px;">
                                <a href="?edit_id=<?= $p['id'] ?>" class="btn-outline-sm" style="padding:4px 10px; font-size:0.75rem;">Edit</a>
                                <form method="POST" onsubmit="return confirm('Delete this project?');" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn-outline-sm" style="padding:4px 10px; font-size:0.75rem; color:#f87171; border-color:rgba(248,113,113,0.3);">Del</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($projects)): ?>
                    <tr><td colspan="4" style="text-align:center; padding:20px;">No research projects found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
