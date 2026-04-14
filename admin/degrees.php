<?php
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

// Ensure upload directory exists
$upload_dir = '../uploads/courses/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = (int)$_POST['id'];
    $title = $conn->real_escape_string(trim($_POST['title']));
    $level = $conn->real_escape_string(trim($_POST['level']));
    $description = $conn->real_escape_string(trim($_POST['description']));
    $tags = $conn->real_escape_string(trim($_POST['tags']));
    $duration = $conn->real_escape_string(trim($_POST['duration']));
    $seats = $conn->real_escape_string(trim($_POST['seats']));
    $intake = $conn->real_escape_string(trim($_POST['intake']));
    
    // Handle File Upload
    $doc_path_sql = "";
    if (isset($_FILES['course_doc']) && $_FILES['course_doc']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['course_doc']['tmp_name'];
        $name = basename($_FILES['course_doc']['name']);
        // simple validation for pdf
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if ($ext === 'pdf' || $ext === 'doc' || $ext === 'docx') {
            $new_name = uniqid('course_') . '.' . $ext;
            if (move_uploaded_file($tmp_name, $upload_dir . $new_name)) {
                $doc_path = 'uploads/courses/' . $new_name;
                $doc_path_sql = ", doc_path = '$doc_path'";
            }
        } else {
            $_SESSION['flash'] = "Only PDF, DOC, or DOCX files are allowed.";
        }
    }

    $sql = "UPDATE degree_programs SET 
            title='$title', level='$level', description='$description', 
            tags='$tags', duration='$duration', seats='$seats', intake='$intake' 
            $doc_path_sql WHERE id=$id";
            
    if ($conn->query($sql)) {
        redirect('degrees.php', 'Degree program updated successfully!');
    } else {
        $error = "Update failed: " . $conn->error;
    }
}

// Fetch Degrees
$degrees = [];
$res = $conn->query("SELECT * FROM degree_programs ORDER BY school ASC, id ASC");
while ($row = $res->fetch_assoc()) {
    $degrees[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Degree Programs — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
<style>
    .degree-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .degree-table th, .degree-table td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.05); color: rgba(255,255,255,0.8); }
    .degree-table th { color: var(--gold); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; }
    .tag-preview { font-size: 0.7rem; background: rgba(212,168,83,0.1); padding: 2px 6px; border-radius: 4px; color: var(--gold); border: 1px solid rgba(212,168,83,0.2); display: inline-block; margin: 2px; }
</style>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>

<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Degree Programs</h1>
                <p class="page-sub">Manage programs and upload course structure documents</p>
            </div>
        </div>

        <?php flashMessage(); ?>

        <?php if (isset($_GET['edit_id'])): 
            $edit_id = (int)$_GET['edit_id'];
            $edit_res = $conn->query("SELECT * FROM degree_programs WHERE id=$edit_id");
            $edit_item = $edit_res->fetch_assoc();
            if ($edit_item):
        ?>
        <div class="admin-card" style="margin-bottom: 30px;">
            <div class="admin-card-header" style="display:flex; justify-content:space-between; align-items:center;">
                <h2>✏️ Edit Program: <?= htmlspecialchars($edit_item['title']) ?></h2>
                <a href="degrees.php" class="btn-outline-sm">Back</a>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
                
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Program Title *</label>
                        <input type="text" name="title" value="<?= htmlspecialchars($edit_item['title']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Level (e.g. Undergraduate) *</label>
                        <input type="text" name="level" value="<?= htmlspecialchars($edit_item['level']) ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" rows="3" required><?= htmlspecialchars($edit_item['description']) ?></textarea>
                </div>
                
                <div class="form-grid-3">
                    <div class="form-group">
                        <label>Duration (e.g. 2 Years)</label>
                        <input type="text" name="duration" value="<?= htmlspecialchars($edit_item['duration']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Seats (e.g. 60 Seats)</label>
                        <input type="text" name="seats" value="<?= htmlspecialchars($edit_item['seats']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Intake (e.g. July Intake)</label>
                        <input type="text" name="intake" value="<?= htmlspecialchars($edit_item['intake']) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Tags (Pipe Separated, e.g. AI/ML|Cybersecurity)</label>
                    <input type="text" name="tags" value="<?= htmlspecialchars($edit_item['tags']) ?>">
                </div>

                <div class="form-group" style="background: rgba(255,255,255,0.02); padding: 16px; border-radius: 8px; border: 1px dashed rgba(255,255,255,0.1);">
                    <label>Course Structure Document (PDF/DOC)</label>
                    <?php if (!empty($edit_item['doc_path'])): ?>
                        <p style="font-size:0.8rem; margin-bottom:10px; color:var(--gold);">Current file: <a href="../<?= htmlspecialchars($edit_item['doc_path']) ?>" target="_blank" style="color:var(--white);">View Document</a></p>
                    <?php endif; ?>
                    <input type="file" name="course_doc" accept=".pdf,.doc,.docx" style="padding: 10px; background: rgba(0,0,0,0.2);">
                    <small class="form-hint" style="margin-top:8px; display:block;">Select a new file to replace the existing one.</small>
                </div>

                <div class="form-actions" style="margin-top: 24px;">
                    <button type="submit" class="btn-gold-sm">💾 Save Changes</button>
                    <a href="degrees.php" class="btn-outline-sm">Cancel</a>
                </div>
            </form>
        </div>
        <?php endif; endif; ?>

        <!-- List Programs -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h2>📚 All Degree Programs</h2>
            </div>
            
            <table class="degree-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>School</th>
                        <th>Title</th>
                        <th>Course Doc</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($degrees as $d): ?>
                    <tr>
                        <td><?= $d['id'] ?></td>
                        <td><span style="background:rgba(255,255,255,0.1); padding:2px 8px; border-radius:4px; font-weight:bold; font-size:0.7rem;"><?= htmlspecialchars($d['school']) ?></span></td>
                        <td>
                            <strong style="color:var(--white);"><?= htmlspecialchars($d['title']) ?></strong><br>
                            <span style="font-size:0.75rem; color:var(--muted);"><?= htmlspecialchars($d['level']) ?></span>
                        </td>
                        <td>
                            <?php if (!empty($d['doc_path'])): ?>
                                <a href="../<?= htmlspecialchars($d['doc_path']) ?>" target="_blank" style="color:#4ade80; text-decoration:none; font-size:0.8rem;">✅ Uploaded</a>
                            <?php else: ?>
                                <span style="color:#f87171; font-size:0.8rem;">❌ Missing</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="degrees.php?edit_id=<?= $d['id'] ?>" class="btn-outline-sm" style="padding: 6px 12px; font-size: 0.75rem;">Edit / Upload file</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </main>
</div>

</body>
</html>
