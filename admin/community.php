<?php
// ============================================================
// COMMUNITY POSTS MANAGEMENT — Full CRUD Admin Panel
// ============================================================
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

// Handle operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $upload_dir = '../uploads/community/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        
        $title = $_POST['title'];
        $description = $_POST['description'];
        $category = $_POST['category'];
        $event_date = $_POST['event_date'];
        
        $image_path = '';
        
        if ($action === 'edit') {
            $id = $_POST['id'];
            $existing = $conn->query("SELECT image_path FROM community_posts WHERE id = $id")->fetch_assoc();
            $image_path = $existing['image_path'];
        }
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $filename = 'community_' . time() . '.' . $ext;
                $filepath = $upload_dir . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
                    if (!empty($image_path) && file_exists('../' . $image_path)) {
                        unlink('../' . $image_path);
                    }
                    $image_path = 'uploads/community/' . $filename;
                }
            }
        }
        
        if ($action === 'add') {
            $stmt = $conn->prepare("INSERT INTO community_posts (title, description, image_path, category, event_date) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('sssss', $title, $description, $image_path, $category, $event_date);
            $stmt->execute();
            redirect('community.php', 'Community post added successfully!');
        } else {
            $stmt = $conn->prepare("UPDATE community_posts SET title=?, description=?, image_path=?, category=?, event_date=? WHERE id=?");
            $stmt->bind_param('sssssi', $title, $description, $image_path, $category, $event_date, $id);
            $stmt->execute();
            redirect('community.php', 'Community post updated successfully!');
        }
    }
    
    if ($action === 'delete') {
        $id = $_POST['id'];
        $post = $conn->query("SELECT image_path FROM community_posts WHERE id = $id")->fetch_assoc();
        if (!empty($post['image_path']) && file_exists('../' . $post['image_path'])) {
            unlink('../' . $post['image_path']);
        }
        $conn->query("DELETE FROM community_posts WHERE id = $id");
        redirect('community.php', 'Community post deleted successfully!');
    }
}

// Fetch all community posts
$posts = [];
$result = $conn->query("SELECT * FROM community_posts ORDER BY event_date DESC, created_at DESC");
while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Community Management — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>

<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Community Posts Management</h1>
                <p class="page-sub">Manage campus events, activities, and community highlights</p>
            </div>
            <button class="btn-gold-sm" onclick="showAddModal()">+ Add Community Post</button>
        </div>

        <?php flashMessage(); ?>

        <div class="admin-card">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Category</th>
                        <th>Event Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($posts) > 0): ?>
                        <?php foreach($posts as $post): ?>
                        <tr>
                            <td>
                                <?php if(!empty($post['image_path'])): ?>
                                    <img src="../<?= $post['image_path'] ?>" style="width:80px;height:60px;object-fit:cover;border-radius:6px;">
                                <?php else: ?>
                                    <span style="color:#888;">No image</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($post['title']) ?></strong></td>
                            <td style="max-width:300px;"><?= substr(htmlspecialchars($post['description']), 0, 80) ?>...</td>
                            <td><span class="badge"><?= htmlspecialchars($post['category']) ?></span></td>
                            <td><?= $post['event_date'] ? date('M d, Y', strtotime($post['event_date'])) : '—' ?></td>
                            <td>
                                <button class="btn-icon" onclick='editPost(<?= json_encode($post) ?>)' title="Edit">✏️</button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this post?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $post['id'] ?>">
                                    <button type="submit" class="btn-icon" title="Delete">🗑️</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center;padding:40px;color:#888;">
                                No community posts yet. Click "Add Community Post" to create your first entry.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- Add/Edit Modal -->
<div id="postModal" class="modal">
    <div class="modal-content" style="max-width:700px;">
        <div class="modal-header">
            <h2 id="modalTitle">Add Community Post</h2>
            <span class="modal-close" onclick="closeModal()">&times;</span>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="postId">
            
            <div class="form-group">
                <label>Post Title *</label>
                <input type="text" name="title" id="title" required placeholder="e.g., Annual Tech Fest 2025">
            </div>
            
            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" id="description" rows="4" required placeholder="Brief description of the event or activity"></textarea>
            </div>
            
            <div class="form-grid-2">
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" id="category" placeholder="e.g., Event, Club, Activity">
                </div>
                <div class="form-group">
                    <label>Event Date</label>
                    <input type="date" name="event_date" id="event_date">
                </div>
            </div>
            
            <div class="form-group">
                <label>Image *</label>
                <input type="file" name="image" id="image" accept="image/*">
                <small class="form-hint">Upload an image for the community post (Required for new entries)</small>
                <div id="currentImage" style="margin-top:10px;display:none;">
                    <img id="currentImagePreview" src="" style="max-width:200px;border-radius:8px;">
                    <p style="font-size:0.85rem;color:#888;">Current image</p>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-gold-sm">💾 Save Post</button>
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
    document.getElementById('modalTitle').textContent = 'Add Community Post';
    document.getElementById('formAction').value = 'add';
    document.getElementById('postId').value = '';
    document.querySelector('#postModal form').reset();
    document.getElementById('currentImage').style.display = 'none';
    document.getElementById('postModal').classList.add('active');
}

function editPost(post) {
    document.getElementById('modalTitle').textContent = 'Edit Community Post';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('postId').value = post.id;
    document.getElementById('title').value = post.title;
    document.getElementById('description').value = post.description;
    document.getElementById('category').value = post.category;
    document.getElementById('event_date').value = post.event_date;
    
    if (post.image_path) {
        document.getElementById('currentImage').style.display = 'block';
        document.getElementById('currentImagePreview').src = '../' + post.image_path;
    }
    
    document.getElementById('postModal').classList.add('active');
}

function closeModal() {
    document.getElementById('postModal').classList.remove('active');
}

window.onclick = function(event) {
    const modal = document.getElementById('postModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>

</body>
</html>
