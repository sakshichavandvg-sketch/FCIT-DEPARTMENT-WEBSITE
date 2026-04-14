<?php
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

// Handle Operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $id = $_POST['id'] ?? null;
        $title = $conn->real_escape_string($_POST['title']);
        $description = $conn->real_escape_string($_POST['description']);
        $student_names = $conn->real_escape_string($_POST['student_names']);
        $mentor_name = $conn->real_escape_string($_POST['mentor_name']);
        $department = $conn->real_escape_string($_POST['department']);
        $github_link = $conn->real_escape_string($_POST['github_link']);
        $drive_link = $conn->real_escape_string($_POST['drive_link']);
        $project_type = $conn->real_escape_string($_POST['project_type']);
        $status = $conn->real_escape_string($_POST['status']);
        
        $upload_dir = '../uploads/projects/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        
        $image_path = $action === 'edit' ? $conn->query("SELECT image_path FROM projects WHERE id = $id")->fetch_assoc()['image_path'] : '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $filename = 'proj_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                    $image_path = 'uploads/projects/' . $filename;
                }
            }
        }
        
        $doc_path = $action === 'edit' ? $conn->query("SELECT doc_path FROM projects WHERE id = $id")->fetch_assoc()['doc_path'] : '';
        if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['document']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['pdf', 'doc', 'docx'])) {
                $filename = 'doc_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['document']['tmp_name'], $upload_dir . $filename)) {
                    $doc_path = 'uploads/projects/' . $filename;
                }
            }
        }
        
        if ($action === 'add') {
            $sql = "INSERT INTO projects (title, description, image_path, student_names, mentor_name, department, doc_path, github_link, drive_link, project_type, status, is_approved) 
                    VALUES ('$title', '$description', '$image_path', '$student_names', '$mentor_name', '$department', '$doc_path', '$github_link', '$drive_link', '$project_type', '$status', 1)";
            $conn->query($sql);
            redirect('projects.php', 'Project added successfully!');
        } else {
            $sql = "UPDATE projects SET title='$title', description='$description', image_path='$image_path', student_names='$student_names', mentor_name='$mentor_name', department='$department', doc_path='$doc_path', github_link='$github_link', drive_link='$drive_link', project_type='$project_type', status='$status' WHERE id=$id";
            $conn->query($sql);
            redirect('projects.php', 'Project updated successfully!');
        }
    }
    
    if ($action === 'delete') {
        $id = $_POST['id'];
        $conn->query("DELETE FROM projects WHERE id = $id");
        redirect('projects.php', 'Project deleted successfully!');
    }
}

$projects = $conn->query("SELECT * FROM projects WHERE is_approved = 1 ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Projects Management — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
<style>
.modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:9999; align-items:center; justify-content:center; }
.modal.active { display:flex; }
.modal-content { background:var(--deep); border-radius:16px; padding:0; max-height:90vh; overflow-y:auto; width:90%; max-width:800px; }
.modal-header { display:flex; justify-content:space-between; align-items:center; padding:24px 32px; border-bottom:1px solid rgba(255,255,255,0.1); }
.modal-close { font-size:2rem; cursor:pointer; }
.modal-content form { padding:32px; }
.btn-icon { background:none; border:none; font-size:1.2rem; cursor:pointer; }
</style>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>
<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>
    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Manage Projects</h1>
                <p class="page-sub">Add, edit, or delete approved project showcase items</p>
            </div>
            <button class="btn-gold-sm" onclick="showAddModal()">+ Add Project</button>
        </div>
        
        <div class="admin-card">
            <table class="admin-table">
                <thead>
                    <tr><th>Type</th><th>Title</th><th>Students</th><th>Mentor</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach($projects as $p): ?>
                    <tr>
                        <td>
                            <?php if($p['project_type'] === 'main'): ?>
                                <span class="badge" style="background:#0984e3;color:white;">Main</span>
                            <?php else: ?>
                                <span class="badge" style="background:#e1b12c;color:black;">Ongoing</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= htmlspecialchars($p['title']) ?></strong></td>
                        <td><?= htmlspecialchars($p['student_names']) ?></td>
                        <td><?= htmlspecialchars($p['mentor_name']) ?></td>
                        <td><?= htmlspecialchars(ucfirst($p['status'])) ?></td>
                        <td>
                            <button class="btn-icon" onclick='editProject(<?= json_encode($p) ?>)' title="Edit">✏️</button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn-icon">🗑️</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- Modal -->
<div id="projModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Add Project</h2>
            <span class="modal-close" onclick="document.getElementById('projModal').classList.remove('active')">&times;</span>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="projId">
            
            <div class="form-grid-2">
                <div class="form-group"><label>Title *</label><input type="text" name="title" id="title" required></div>
                <div class="form-group"><label>Status</label><input type="text" name="status" id="status" placeholder="e.g. completed, in-progress"></div>
            </div>
            <div class="form-group"><label>Description *</label><textarea name="description" id="description" rows="3" required></textarea></div>
            <div class="form-grid-2">
                <div class="form-group"><label>Student Names</label><input type="text" name="student_names" id="student_names"></div>
                <div class="form-group"><label>Mentor Name</label><input type="text" name="mentor_name" id="mentor_name"></div>
                <div class="form-group"><label>Department</label><input type="text" name="department" id="department"></div>
                <div class="form-group">
                    <label>Project Type *</label>
                    <select name="project_type" id="project_type" required>
                        <option value="main">Main / Completed Project</option>
                        <option value="ongoing">Ongoing Project</option>
                    </select>
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group"><label>GitHub Link</label><input type="url" name="github_link" id="github_link"></div>
                <div class="form-group"><label>Drive Link</label><input type="url" name="drive_link" id="drive_link"></div>
            </div>
            <div class="form-grid-2">
                <div class="form-group"><label>Upload New Image (Replaces old)</label><input type="file" name="image" accept="image/*"></div>
                <div class="form-group"><label>Upload New Document (Replaces old)</label><input type="file" name="document" accept=".pdf,.doc,.docx"></div>
            </div>
            <div class="form-actions" style="margin-top:20px;">
                <button type="submit" class="btn-gold-sm">💾 Save</button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Project';
    document.getElementById('formAction').value = 'add';
    document.getElementById('projId').value = '';
    document.querySelector('#projModal form').reset();
    document.getElementById('projModal').classList.add('active');
}
function editProject(p) {
    document.getElementById('modalTitle').textContent = 'Edit Project';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('projId').value = p.id;
    document.getElementById('title').value = p.title;
    document.getElementById('description').value = p.description;
    document.getElementById('student_names').value = p.student_names || '';
    document.getElementById('mentor_name').value = p.mentor_name || '';
    document.getElementById('department').value = p.department || '';
    document.getElementById('github_link').value = p.github_link || '';
    document.getElementById('drive_link').value = p.drive_link || '';
    document.getElementById('project_type').value = p.project_type;
    document.getElementById('status').value = p.status || '';
    document.getElementById('projModal').classList.add('active');
}
</script>
</body>
</html>
