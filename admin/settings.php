<?php
// ============================================================
// SITE SETTINGS — edit homepage content from admin panel
// ============================================================
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

// Fetch all settings into an associative array
$settings = [];
$res = $conn->query("SELECT skey, svalue FROM site_settings");
while ($row = $res->fetch_assoc()) {
    $settings[$row['skey']] = $row['svalue'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Handle regular text field updates
    $stmt = $conn->prepare("UPDATE site_settings SET svalue = ? WHERE skey = ?");
    foreach ($_POST as $key => $value) {
        $key   = preg_replace('/[^a-z0-9_]/', '', strtolower($key));
        $value = trim($value);
        if ($key && array_key_exists($key, $settings)) {
            $stmt->bind_param('ss', $value, $key);
            $stmt->execute();
            $settings[$key] = $value;
        }
    }

    // 2. Handle File Uploads (site_logo, stats_bg)
    $upload_dir = '../uploads/';
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];

    foreach (['site_logo', 'stats_bg'] as $file_key) {
        if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
            $file_name = $_FILES[$file_key]['name'];
            $file_tmp  = $_FILES[$file_key]['tmp_name'];
            $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (in_array($file_ext, $allowed_ext)) {
                $new_name = $file_key . '_' . time() . '.' . $file_ext;
                $target   = $upload_dir . $new_name;
                
                if (move_uploaded_file($file_tmp, $target)) {
                    // Update database with relative path
                    $db_path = 'uploads/' . $new_name;
                    $stmt->bind_param('ss', $db_path, $file_key);
                    $stmt->execute();
                    $settings[$file_key] = $db_path;
                }
            }
        }
    }
    $stmt->close();

    redirect('settings.php', 'Site settings and images updated successfully!');
}

// Helper to get setting value
function setting($key, $settings) {
    return htmlspecialchars($settings[$key] ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Site Settings — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>

<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Site Content Settings</h1>
                <p class="page-sub">Edit homepage text without touching any code.</p>
            </div>
        </div>

        <?php flashMessage(); ?>

        <form method="POST" action="settings.php" enctype="multipart/form-data">

            <!-- BRANDING -->
            <div class="admin-card">
                <div class="admin-card-header"><h2>🎨 Website Branding</h2></div>
                <div class="form-group">
                    <label>Website Logo</label>
                    <div style="display:flex; align-items:center; gap:20px; margin-bottom:10px;">
                        <?php if ($settings['site_logo']): ?>
                            <img src="../<?= $settings['site_logo'] ?>" alt="Logo" style="height:50px; border-radius:8px; background:#1e2a45; padding:5px;">
                        <?php else: ?>
                            <div style="height:50px; width:50px; background:#1e2a45; border-radius:8px; display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,0.2);">F</div>
                        <?php endif; ?>
                        <input type="file" name="site_logo" accept="image/png, image/jpeg, image/webp">
                    </div>
                    <small class="form-hint">Upload a transparent PNG or high-quality WEBP for the navbar.</small>
                </div>
            </div>

            <!-- HERO SECTION -->
            <div class="admin-card">
                <div class="admin-card-header"><h2>🎯 Hero Section</h2></div>
                <div class="form-group">
                    <label>Admission Chip Text</label>
                    <input type="text" name="hero_chip" value="<?= setting('hero_chip', $settings) ?>">
                    <small class="form-hint">The small badge above the main heading</small>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Hero Title (italic part)</label>
                        <input type="text" name="hero_title_em" value="<?= setting('hero_title_em', $settings) ?>">
                    </div>
                    <div class="form-group">
                        <label>Hero Title (bold part)</label>
                        <input type="text" name="hero_title_bold" value="<?= setting('hero_title_bold', $settings) ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Hero Subtitle</label>
                    <textarea name="hero_subtitle" rows="3"><?= setting('hero_subtitle', $settings) ?></textarea>
                </div>
            </div>

            <!-- STATS BAR -->
            <div class="admin-card">
                <div class="admin-card-header"><h2>📊 Stats Bar</h2></div>
                <div class="form-grid-4">
                    <div class="form-group">
                        <label>Active Students</label>
                        <input type="text" name="stat_students" value="<?= setting('stat_students', $settings) ?>">
                    </div>
                    <div class="form-group">
                        <label>Placement Rate</label>
                        <input type="text" name="stat_placement" value="<?= setting('stat_placement', $settings) ?>">
                    </div>
                    <div class="form-group">
                        <label>Faculty Count</label>
                        <input type="text" name="stat_faculty" value="<?= setting('stat_faculty', $settings) ?>">
                    </div>
                    <div class="form-group">
                        <label>Industry Partners</label>
                        <input type="text" name="stat_partners" value="<?= setting('stat_partners', $settings) ?>">
                    </div>
                </div>
                <div class="form-group" style="margin-top:20px;">
                    <label>Stats Section Background Image</label>
                    <div style="display:flex; align-items:center; gap:20px; margin-bottom:10px;">
                        <?php if ($settings['stats_bg']): ?>
                            <img src="../<?= $settings['stats_bg'] ?>" alt="Stats BG" style="height:60px; width:120px; object-fit:cover; border-radius:8px;">
                        <?php endif; ?>
                        <input type="file" name="stats_bg" accept="image/jpeg, image/png, image/webp">
                    </div>
                    <small class="form-hint">This image will appear behind the stats/about section.</small>
                </div>
            </div>

            <!-- ABOUT SECTION -->
            <div class="admin-card">
                <div class="admin-card-header"><h2>🏛️ About Section</h2></div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Heading Line 1</label>
                        <input type="text" name="about_heading_em" value="<?= setting('about_heading_em', $settings) ?>">
                    </div>
                    <div class="form-group">
                        <label>Heading Line 2 (bold)</label>
                        <input type="text" name="about_heading_bold" value="<?= setting('about_heading_bold', $settings) ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Paragraph 1</label>
                    <textarea name="about_para1" rows="3"><?= setting('about_para1', $settings) ?></textarea>
                </div>
                <div class="form-group">
                    <label>Paragraph 2</label>
                    <textarea name="about_para2" rows="3"><?= setting('about_para2', $settings) ?></textarea>
                </div>
                <div class="form-group">
                    <label>Paragraph 3</label>
                    <textarea name="about_para3" rows="3"><?= setting('about_para3', $settings) ?></textarea>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Alumni Count</label>
                        <input type="text" name="alumni_count" value="<?= setting('alumni_count', $settings) ?>">
                    </div>
                    <div class="form-group">
                        <label>Est. Year</label>
                        <input type="text" name="est_year" value="<?= setting('est_year', $settings) ?>">
                    </div>
                </div>
            </div>

            <!-- CONTACT INFO -->
            <div class="admin-card">
                <div class="admin-card-header"><h2>📞 Contact Information</h2></div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>College Email</label>
                        <input type="email" name="college_email" value="<?= setting('college_email', $settings) ?>">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="college_phone" value="<?= setting('college_phone', $settings) ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="college_address" rows="2"><?= setting('college_address', $settings) ?></textarea>
                </div>
            </div>

            <div class="form-actions" style="padding:0 0 40px;">
                <button type="submit" class="btn-gold-sm">💾 Save All Settings</button>
                <a href="dashboard.php" class="btn-outline-sm">Cancel</a>
            </div>

        </form>
    </main>
</div>

</body>
</html>