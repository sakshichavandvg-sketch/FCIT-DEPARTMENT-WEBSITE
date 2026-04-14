<?php
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

// Ensure upload directory exists
$upload_dir = '../uploads/gallery/';
if (!is_dir($upload_dir)) {
    @mkdir($upload_dir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $title = $conn->real_escape_string(trim($_POST['title']));
            $desc = $conn->real_escape_string(trim($_POST['description']));
            $cat = $conn->real_escape_string(trim($_POST['category']));
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['image']['tmp_name'];
                $name = basename($_FILES['image']['name']);
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                    $new_name = 'gal_' . time() . '_' . uniqid() . '.' . $ext;
                    if (move_uploaded_file($tmp, $upload_dir . $new_name)) {
                        $path = 'uploads/gallery/' . $new_name;
                        $conn->query("INSERT INTO college_gallery (image_path, title, description, category) VALUES ('$path', '$title', '$desc', '$cat')");
                        redirect('gallery.php', 'Image added to gallery!');
                    }
                } else {
                    $_SESSION['flash'] = "Only JPG, PNG, or WEBP allowed.";
                }
            } else {
                $_SESSION['flash'] = "Image upload is required.";
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = (int)$_POST['id'];
            $res = $conn->query("SELECT image_path FROM college_gallery WHERE id=$id");
            if ($row = $res->fetch_assoc()) {
                if (file_exists('../' . $row['image_path'])) {
                    unlink('../' . $row['image_path']);
                }
                $conn->query("DELETE FROM college_gallery WHERE id=$id");
                redirect('gallery.php', 'Image deleted from gallery!');
            }
        }
    }
}

$gallery = [];
$res = $conn->query("SELECT * FROM college_gallery ORDER BY created_at DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) $gallery[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>College Gallery — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
<style>
    .gallery-preview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    .gal-card {
        background: rgba(255,255,255,0.02);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 12px;
        overflow: hidden;
    }
    .gal-img {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }
    .gal-body {
        padding: 16px;
    }
</style>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>

<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">College Gallery</h1>
                <p class="page-sub">Manage images of events, achievements, and facilities</p>
            </div>
            <a href="?add=1" class="btn-gold-sm">+ Upload New Image</a>
        </div>

        <?php flashMessage(); ?>

        <?php if (isset($_GET['add'])): ?>
        <div class="admin-card" style="margin-bottom: 30px;">
            <div class="admin-card-header" style="display:flex; justify-content:space-between; align-items:center;">
                <h2>➕ Upload Gallery Image</h2>
                <a href="gallery.php" class="btn-outline-sm">Cancel</a>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                
                <div class="form-group" style="background: rgba(255,255,255,0.02); padding: 16px; border-radius: 8px; border: 1px dashed rgba(255,255,255,0.1);">
                    <label>Image File *</label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required style="padding: 10px; background: rgba(0,0,0,0.2); width: 100%;">
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Title / Function Name *</label>
                        <input type="text" name="title" required placeholder="e.g. Hackathon 2025 Winners">
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category" required style="width:100%; padding: 12px; background:rgba(255,255,255,0.05); color:white; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px;">
                            <option value="Events" style="color:black;">Events & Functions</option>
                            <option value="Achievements" style="color:black;">Achievements</option>
                            <option value="Campus" style="color:black;">Campus & Labs</option>
                            <option value="Students" style="color:black;">Student Life</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Description (Optional)</label>
                    <textarea name="description" rows="2" placeholder="Brief details about the image..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-gold-sm">💾 Upload & Add to Gallery</button>
                    <a href="gallery.php" class="btn-outline-sm">Cancel</a>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div class="gallery-preview">
            <?php foreach ($gallery as $g): ?>
            <div class="gal-card">
                <img src="../<?= htmlspecialchars($g['image_path']) ?>" alt="" class="gal-img">
                <div class="gal-body">
                    <div style="font-size:0.65rem; color:var(--gold); font-weight:bold; letter-spacing:1px; text-transform:uppercase; margin-bottom:4px;"><?= htmlspecialchars($g['category']) ?></div>
                    <strong style="display:block; color:white; margin-bottom: 4px; font-size:1.1rem;"><?= htmlspecialchars($g['title']) ?></strong>
                    <p style="font-size:0.8rem; color:var(--muted); margin-bottom: 16px;"><?= htmlspecialchars($g['description']) ?></p>
                    <form method="POST" onsubmit="return confirm('Delete this image permanently?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $g['id'] ?>">
                        <button type="submit" class="btn-outline-sm" style="width:100%; color:#f87171; border-color:rgba(248,113,113,0.3);">🗑️ Delete Image</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($gallery)): ?>
        <div class="admin-card" style="text-align:center; padding: 40px; color:var(--muted);">
            No images in the gallery yet. Click "Upload New Image" to get started.
        </div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
