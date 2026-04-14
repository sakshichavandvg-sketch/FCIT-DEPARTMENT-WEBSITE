<?php
// Project Achievements management
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $id = $_POST['id'] ?? null;
        $title = $conn->real_escape_string($_POST['title']);
        $description = $conn->real_escape_string($_POST['description']);
        $award_details = $conn->real_escape_string($_POST['award_details']);
        
        $upload_dir = '../uploads/achievements/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        
        $image_path = $action === 'edit' ? $conn->query("SELECT image_path FROM project_achievements WHERE id = $id")->fetch_assoc()['image_path'] : '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $filename = 'proj_awd_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                    $image_path = 'uploads/achievements/' . $filename;
                }
            }
        }
        
        if ($action === 'add') {
            $sql = "INSERT INTO project_achievements (title, description, award_details, image_path) VALUES ('$title', '$description', '$award_details', '$image_path')";
            $conn->query($sql);
            redirect('achievement_gallery.php', 'Achievement added!');
        } else {
            $sql = "UPDATE project_achievements SET title='$title', description='$description', award_details='$award_details', image_path='$image_path' WHERE id=$id";
            $conn->query($sql);
            redirect('achievement_gallery.php', 'Achievement updated!');
        }
    }
    
    if ($action === 'delete') {
        $id = $_POST['id'];
        $conn->query("DELETE FROM project_achievements WHERE id = $id");
        redirect('achievement_gallery.php', 'Achievement deleted!');
    }
}

$awards = $conn->query("SELECT * FROM project_achievements ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Project Achievements — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
<style>
.modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:9999; align-items:center; justify-content:center; }
.modal.active { display:flex; }
.modal-content { background:var(--deep); border-radius:16px; padding:0; max-height:90vh; overflow-y:auto; width:90%; max-width:600px; }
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
                <h1 class="page-title">Project Achievements</h1>
                <p class="page-sub">Manage awards and showcase highlights on the Projects page</p>
            </div>
            <button class="btn-gold-sm" onclick="showAddModal()">+ Add Achievement</button>
        </div>
        
        <div class="admin-card">
            <table class="admin-table">
                <thead>
                    <tr><th>Image</th><th>Project Title</th><th>Award Details</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach($awards as $a): ?>
                    <tr>
                        <td>
                            <?php if(!empty($a['image_path'])): ?>
                                <img src="../<?= htmlspecialchars($a['image_path']) ?>" style="width:50px;height:50px;object-fit:cover;border-radius:4px;">
                            <?php else: ?>—<?php endif; ?>
                        </td>
                        <td><strong><?= htmlspecialchars($a['title']) ?></strong></td>
                        <td><span style="color:var(--gold);"><?= htmlspecialchars($a['award_details']) ?></span></td>
                        <td>
                            <button class="btn-icon" onclick='editAward(<?= json_encode($a) ?>)' title="Edit">✏️</button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $a['id'] ?>">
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
<div id="awdModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Add Achievement</h2>
            <span class="modal-close" onclick="document.getElementById('awdModal').classList.remove('active')">&times;</span>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="awdId">
            
            <div class="form-group"><label>Project Title *</label><input type="text" name="title" id="title" required></div>
            <div class="form-group"><label>Award/Prize Details *</label><input type="text" name="award_details" id="award_details" required placeholder="e.g. 1st Place National Hackathon"></div>
            <div class="form-group"><label>Short Description</label><textarea name="description" id="description" rows="3"></textarea></div>
            <div class="form-group"><label>Project/Award Image (Replaces old)</label><input type="file" name="image" accept="image/*"></div>
            
            <div class="form-actions" style="margin-top:20px;">
                <button type="submit" class="btn-gold-sm">💾 Save Achievement</button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Achievement';
    document.getElementById('formAction').value = 'add';
    document.getElementById('awdId').value = '';
    document.querySelector('#awdModal form').reset();
    document.getElementById('awdModal').classList.add('active');
}
function editAward(a) {
    document.getElementById('modalTitle').textContent = 'Edit Achievement';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('awdId').value = a.id;
    document.getElementById('title').value = a.title;
    document.getElementById('award_details').value = a.award_details;
    document.getElementById('description').value = a.description;
    document.getElementById('awdModal').classList.add('active');
}
</script>
</body>
</html>
