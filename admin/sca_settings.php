<?php
// ============================================================
// SCA SETTINGS — Manage School of Computer Applications Content
// ============================================================
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

// Create table if doesn't exist
$conn->query("CREATE TABLE IF NOT EXISTS sca_settings (
    skey VARCHAR(100) PRIMARY KEY,
    svalue TEXT
)");

// Fetch all SCA settings
$settings = [];
$res = $conn->query("SELECT skey, svalue FROM sca_settings");
while ($row = $res->fetch_assoc()) {
    $settings[$row['skey']] = $row['svalue'];
}

// Initialize default values if empty
$defaults = [
    'hod_name' => 'Dr. H. Prakash',
    'hod_title' => 'Professor & HOD, School of Computer Applications',
    'hod_quote' => 'We don\'t just teach code — we build engineers who ship products, lead teams, and change industries.',
    'hod_initials' => 'HP',
    'hod_image' => '',
    'about_heading' => 'Bridging Ideas & Real-World Code',
    'about_para1' => 'The School of Computer Applications is FCIT\'s flagship school for application-layer computing.',
    'about_para2' => 'Our MCA programme is the cornerstone of SCA.',
    'about_para3' => 'We work directly with Google, Microsoft, Amazon, and TCS.',
    'students_count' => '600+',
    'est_year' => '2001',
    'faculty_count' => '28',
    'alumni_count' => '4000+'
];

foreach ($defaults as $key => $value) {
    if (!isset($settings[$key])) {
        $conn->query("INSERT INTO sca_settings (skey, svalue) VALUES ('$key', '$value')");
        $settings[$key] = $value;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle file upload
    if (isset($_FILES['hod_image']) && $_FILES['hod_image']['error'] === 0) {
        $ext = pathinfo($_FILES['hod_image']['name'], PATHINFO_EXTENSION);
        $filename = 'hod_sca_' . time() . '.' . $ext;
        $target = '../uploads/faculty/' . $filename;
        
        if (move_uploaded_file($_FILES['hod_image']['tmp_name'], $target)) {
            $conn->query("UPDATE sca_settings SET svalue = 'uploads/faculty/$filename' WHERE skey = 'hod_image'");
            $settings['hod_image'] = 'uploads/faculty/' . $filename;
        }
    }

    foreach ($_POST as $key => $value) {
        $key = preg_replace('/[^a-z0-9_]/', '', strtolower($key));
        if ($key && array_key_exists($key, $settings)) {
            $safe_val = $conn->real_escape_string(trim($value));
            $conn->query("UPDATE sca_settings SET svalue = '$safe_val' WHERE skey = '$key'");
            $settings[$key] = $value;
        }
    }
    redirect('sca_settings.php', 'SCA settings updated successfully!');
}

function setting($key, $settings, $default = '') {
    return htmlspecialchars($settings[$key] ?? $default, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SCA Settings — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>

<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">SCA Settings</h1>
                <p class="page-sub">Manage School of Computer Applications content</p>
            </div>
        </div>

        <?php flashMessage(); ?>

        <form method="POST" enctype="multipart/form-data">
            <!-- HOD SECTION -->
            <div class="admin-card">
                <div class="admin-card-header"><h2>👨‍🏫 Head of Department</h2></div>
                
                <div style="display:grid; grid-template-columns:140px 1fr; gap:24px; margin-bottom:24px;">
                    <div class="form-group">
                        <label>HOD Image</label>
                        <div style="width:140px; height:140px; border-radius:12px; border:2px dashed rgba(255,255,255,0.1); display:flex; align-items:center; justify-content:center; overflow:hidden; background:rgba(255,255,255,0.02); position:relative;">
                            <?php if(!empty($settings['hod_image'])): ?>
                                <img src="../<?= $settings['hod_image'] ?>" style="width:100%; height:100%; object-fit:cover;">
                            <?php else: ?>
                                <span style="font-size:2rem; opacity:0.2;">👤</span>
                            <?php endif; ?>
                            <input type="file" name="hod_image" style="position:absolute; inset:0; opacity:0; cursor:pointer;" accept="image/*">
                        </div>
                        <small class="form-hint" style="display:block;margin-top:8px;">Click to upload</small>
                    </div>
                    
                    <div style="flex:1;">
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>HOD Name *</label>
                                <input type="text" name="hod_name" value="<?= setting('hod_name', $settings) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>HOD Initials *</label>
                                <input type="text" name="hod_initials" value="<?= setting('hod_initials', $settings) ?>" required maxlength="3">
                                <small class="form-hint">2-3 letters for fallback (e.g., HP)</small>
                            </div>
                        </div>
                        <div class="form-group" style="margin-top:16px;">
                            <label>HOD Title *</label>
                            <input type="text" name="hod_title" value="<?= setting('hod_title', $settings) ?>" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>HOD Quote *</label>
                    <textarea name="hod_quote" rows="3" required><?= setting('hod_quote', $settings) ?></textarea>
                </div>
            </div>

            <!-- ABOUT SECTION -->
            <div class="admin-card">
                <div class="admin-card-header"><h2>📖 About SCA</h2></div>
                
                <div class="form-group">
                    <label>Section Heading</label>
                    <input type="text" name="about_heading" value="<?= setting('about_heading', $settings) ?>">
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
            </div>

            <!-- STATS NUMBERS -->
            <div class="admin-card">
                <div class="admin-card-header"><h2>📊 Stats Block Numbers</h2></div>
                
                <div class="form-grid-4">
                    <div class="form-group">
                        <label>Students Count</label>
                        <input type="text" name="students_count" value="<?= setting('students_count', $settings) ?>">
                    </div>
                    <div class="form-group">
                        <label>Est. Year</label>
                        <input type="text" name="est_year" value="<?= setting('est_year', $settings) ?>">
                    </div>
                    <div class="form-group">
                        <label>Faculty Count</label>
                        <input type="text" name="faculty_count" value="<?= setting('faculty_count', $settings) ?>">
                    </div>
                    <div class="form-group">
                        <label>Alumni Count</label>
                        <input type="text" name="alumni_count" value="<?= setting('alumni_count', $settings) ?>">
                    </div>
                </div>
            </div>

            <div class="form-actions" style="padding:0 0 40px;">
                <button type="submit" class="btn-gold-sm">💾 Save SCA Settings</button>
                <a href="dashboard.php" class="btn-outline-sm">Cancel</a>
            </div>
        </form>
        
        <div class="admin-card" style="background:rgba(212,168,83,0.05);border-color:rgba(212,168,83,0.2);">
            <p style="color:var(--gold);margin-bottom:12px;"><strong>💡 Note:</strong></p>
            <p style="color:var(--muted);font-size:0.9rem;">
                To manage degree programs for SCA, use the <a href="degrees.php" style="color:var(--gold);">Degree Programs</a> page.
                To change the stats block background image, go to <a href="settings.php" style="color:var(--gold);">Site Settings</a>.
            </p>
        </div>
    </main>
</div>

</body>
</html>
