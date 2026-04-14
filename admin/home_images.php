<?php
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

// Fetch current site settings
$settings = [];
$res = $conn->query("SELECT skey, svalue FROM site_settings");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $settings[$row['skey']] = $row['svalue'];
    }
}

$upload_dir = '../uploads/hero/';
if (!is_dir($upload_dir)) {
    @mkdir($upload_dir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['hero_bg']) && $_FILES['hero_bg']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['hero_bg']['tmp_name'];
        $name = basename($_FILES['hero_bg']['name']);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp'])) {
            $new_name = 'hero_bg_' . time() . '.' . $ext;
            if (move_uploaded_file($tmp, $upload_dir . $new_name)) {
                $path = 'uploads/hero/' . $new_name;
                $conn->query("INSERT INTO site_settings (skey, svalue) VALUES ('hero_bg_image', '$path') ON DUPLICATE KEY UPDATE svalue='$path'");
                redirect('home_images.php', 'Homepage background image updated!');
            }
        } else {
            $_SESSION['flash'] = "Only JPG, PNG, or WEBP images allowed.";
        }
    } else {
        $_SESSION['flash'] = "No image selected or upload error.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Home Images — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>

<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Homepage Images</h1>
                <p class="page-sub">Manage the visual assets for the site homepage</p>
            </div>
        </div>

        <?php flashMessage(); ?>

        <div class="admin-card">
            <div class="admin-card-header">
                <h2>🖼️ Hero Background Image</h2>
            </div>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group" style="background: rgba(255,255,255,0.02); padding: 20px; border-radius: 8px; border: 1px dashed rgba(255,255,255,0.1);">
                    <label>Upload New Hero Background</label>
                    <?php if (isset($settings['hero_bg_image']) && !empty($settings['hero_bg_image'])): ?>
                        <div style="margin: 10px 0;">
                            <p style="font-size:0.8rem; margin-bottom:8px; color:var(--gold);">Current Image:</p>
                            <img src="../<?= htmlspecialchars($settings['hero_bg_image']) ?>" style="max-width: 300px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.1);">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="hero_bg" accept="image/jpeg,image/png,image/webp" style="padding: 10px; background: rgba(0,0,0,0.2); width: 100%; margin-top: 10px;">
                    <small class="form-hint" style="margin-top:8px; display:block;">Recommended size: 1920x1080px (Dark themes work best).</small>
                </div>

                <div class="form-actions" style="margin-top: 24px;">
                    <button type="submit" class="btn-gold-sm">💾 Upload Image</button>
                    <a href="dashboard.php" class="btn-outline-sm">Cancel</a>
                </div>
            </form>
            
            <p style="margin-top: 20px; font-size:0.85rem; color:var(--muted);">
                <em>Note: To activate this background, ensure your theme.php or index.php accesses the 'hero_bg_image' setting key. Currently the home page uses a static CSS gradient.</em>
            </p>
        </div>

    </main>
</div>

</body>
</html>
