<?php
// ============================================================
// ACHIEVEMENTS MANAGEMENT — Full CRUD Admin Panel
// ============================================================
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

// Handle all operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $upload_dir = '../uploads/achievements/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        
        $title = $_POST['title'];
        $person_name = $_POST['person_name'];
        $role = $_POST['role'];
        $description = $_POST['description'];
        $category = $_POST['category'];
        $achievement_date = $_POST['achievement_date'];
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        
        $image_path = '';
        
        if ($action === 'edit') {
            $id = $_POST['id'];
            $existing = $conn->query("SELECT image_path FROM achievements WHERE id = $id")->fetch_assoc();
            $image_path = $existing['image_path'];
        }
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $filename = 'achievement_' . time() . '.' . $ext;
                $filepath = $upload_dir . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
                    if (!empty($image_path) && file_exists('../' . $image_path)) {
                        unlink('../' . $image_path);
                    }
                    $image_path = 'uploads/achievements/' . $filename;
                }
            }
        }
        
        if ($action === 'add') {
            $stmt = $conn->prepare("INSERT INTO achievements (title, person_name, role, description, category, image_path, achievement_date, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('sssssssi', $title, $person_name, $role, $description, $category, $image_path, $achievement_date, $is_featured);
            $stmt->execute();
            redirect('achievements.php', 'Achievement added successfully!');
        } else {
            $stmt = $conn->prepare("UPDATE achievements SET title=?, person_name=?, role=?, description=?, category=?, image_path=?, achievement_date=?, is_featured=? WHERE id=?");
            $stmt->bind_param('sssssssii', $title, $person_name, $role, $description, $category, $image_path, $achievement_date, $is_featured, $id);
            $stmt->execute();
            redirect('achievements.php', 'Achievement updated successfully!');
        }
    }
    
    if ($action === 'delete') {
        $id = $_POST['id'];
        $achievement = $conn->query("SELECT image_path FROM achievements WHERE id = $id")->fetch_assoc();
        if (!empty($achievement['image_path']) && file_exists('../' . $achievement['image_path'])) {
            unlink('../' . $achievement['image_path']);
        }
        $conn->query("DELETE FROM achievements WHERE id = $id");
        redirect('achievements.php', 'Achievement deleted successfully!');
    }
}

// Fetch all achievements
$achievements = [];
$result = $conn->query("SELECT * FROM achievements ORDER BY achievement_date DESC, created_at DESC");
while ($row = $result->fetch_assoc()) {
    $achievements[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Achievements Management — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>

<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Achievements Management</h1>
                <p class="page-sub">Manage student and faculty achievements</p>
            </div>
            <button class="btn-gold-sm" onclick="showAddModal()">+ Add Achievement</button>
        </div>

        <?php flashMessage(); ?>

        <div class="admin-card">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Person</th>
                        <th>Role</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($achievements) > 0): ?>
                        <?php foreach($achievements as $ach): ?>
                        <tr>
                            <td>
                                <?php if(!empty($ach['image_path'])): ?>
                                    <img src="../<?= $ach['image_path'] ?>" style="width:60px;height:60px;object-fit:cover;border-radius:6px;">
                                <?php else: ?>
                                    <span style="color:#888;">No image</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($ach['title']) ?></strong></td>
                            <td><?= htmlspecialchars($ach['person_name']) ?></td>
                            <td><span class="badge"><?= ucfirst($ach['role']) ?></span></td>
                            <td><?= htmlspecialchars($ach['category']) ?></td>
                            <td><?= $ach['achievement_date'] ? date('M Y', strtotime($ach['achievement_date'])) : '—' ?></td>
                            <td><?= $ach['is_featured'] ? '⭐' : '—' ?></td>
                            <td>
                                <button class="btn-icon" onclick='editAchievement(<?= json_encode($ach) ?>)' title="Edit">✏️</button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this achievement?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $ach['id'] ?>">
                                    <button type="submit" class="btn-icon" title="Delete">🗑️</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align:center;padding:40px;color:#888;">
                                No achievements yet. Click "Add Achievement" to create your first entry.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- Add/Edit Modal -->
<div id="achievementModal" class="modal">
    <div class="modal-content" style="max-width:700px;">
        <div class="modal-header">
            <h2 id="modalTitle">Add Achievement</h2>
            <span class="modal-close" onclick="closeModal()">&times;</span>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="achievementId">
            
            <div class="form-group">
                <label>Achievement Title *</label>
                <input type="text" name="title" id="title" required placeholder="e.g., Won Smart India Hackathon 2025">
            </div>
            
            <div class="form-grid-2">
                <div class="form-group">
                    <label>Person Name *</label>
                    <input type="text" name="person_name" id="person_name" required placeholder="e.g., Aman Kumar">
                </div>
                <div class="form-group">
                    <label>Role *</label>
                    <select name="role" id="role" required>
                        <option value="student">Student</option>
                        <option value="faculty">Faculty</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" id="description" rows="3" required placeholder="Brief description of the achievement"></textarea>
            </div>
            
            <div class="form-grid-2">
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" id="category" placeholder="e.g., Hackathon, Award, Research">
                </div>
                <div class="form-group">
                    <label>Achievement Date</label>
                    <input type="date" name="achievement_date" id="achievement_date">
                </div>
            </div>
            
            <div class="form-group">
                <label>Image *</label>
                <input type="file" name="image" id="image" accept="image/*">
                <small class="form-hint">Upload image of the achievement (Required for new entries)</small>
                <div id="currentImage" style="margin-top:10px;display:none;">
                    <img id="currentImagePreview" src="" style="max-width:200px;border-radius:8px;">
                    <p style="font-size:0.85rem;color:#888;">Current image</p>
                </div>
            </div>
            
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                    <input type="checkbox" name="is_featured" id="is_featured" style="width:auto;">
                    <span>Mark as Featured Achievement</span>
                </label>
                <small class="form-hint">Featured achievements will be highlighted on the page</small>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-gold-sm">💾 Save Achievement</button>
                <button type="button" class="btn-outline-sm" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<style>
.modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:9999; align-items:center; justify-content:center; }
.modal.active { display:flex; }
.modal-content { background:var(--deep); border-radius:16px; padding:0; max-height:90vh; overflow-y:auto; width:90%; }
.modal-header { display:flex; justify-content:space-between; align-items:center; padding:24px 32px; border-bottom:1px solid rgba(255,255,255,0.1); }
.modal-header h2 { font-size:1.5rem; color:var(--white); }
.modal-close { font-size:2rem; color:var(--muted); cursor:pointer; transition:color 0.3s; }
.modal-close:hover { color:var(--white); }
.modal-content form { padding:32px; }
.btn-icon { background:none; border:none; font-size:1.2rem; cursor:pointer; padding:4px 8px; transition:transform 0.2s; }
.btn-icon:hover { transform:scale(1.2); }
</style>

<script>
function showAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Achievement';
    document.getElementById('formAction').value = 'add';
    document.getElementById('achievementId').value = '';
    document.querySelector('#achievementModal form').reset();
    document.getElementById('currentImage').style.display = 'none';
    document.getElementById('achievementModal').classList.add('active');
}

function editAchievement(ach) {
    document.getElementById('modalTitle').textContent = 'Edit Achievement';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('achievementId').value = ach.id;
    document.getElementById('title').value = ach.title;
    document.getElementById('person_name').value = ach.person_name;
    document.getElementById('role').value = ach.role;
    document.getElementById('description').value = ach.description;
    document.getElementById('category').value = ach.category;
    document.getElementById('achievement_date').value = ach.achievement_date;
    document.getElementById('is_featured').checked = ach.is_featured == 1;
    
    if (ach.image_path) {
        document.getElementById('currentImage').style.display = 'block';
        document.getElementById('currentImagePreview').src = '../' + ach.image_path;
    }
    
    document.getElementById('achievementModal').classList.add('active');
}

function closeModal() {
    document.getElementById('achievementModal').classList.remove('active');
}

// Close modal on outside click
window.onclick = function(event) {
    const modal = document.getElementById('achievementModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>

</body>
</html>
