<?php
// ============================================================
// EDIT FACULTY — pre-fills form with existing data
// ============================================================
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

// Get faculty ID from URL
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect('faculty.php', 'Invalid faculty ID.', 'error');
}

// Fetch existing faculty record
$stmt = $conn->prepare("SELECT * FROM faculty WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$data   = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    redirect('faculty.php', 'Faculty member not found.', 'error');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect inputs
    $data['name']           = trim($_POST['name'] ?? '');
    $data['designation']    = trim($_POST['designation'] ?? '');
    $data['department']     = trim($_POST['department'] ?? '');
    $data['email']          = trim($_POST['email'] ?? '');
    $data['phone']          = trim($_POST['phone'] ?? '');
    $data['qualification']  = trim($_POST['qualification'] ?? '');
    $data['specialization'] = trim($_POST['specialization'] ?? '');
    $data['experience']     = intval($_POST['experience'] ?? 0);
    $data['bio']            = trim($_POST['bio'] ?? '');
    $data['status']         = isset($_POST['status']) ? 1 : 0;

    // Validation
    if (empty($data['name']))        $errors[] = 'Name is required.';
    if (empty($data['designation'])) $errors[] = 'Designation is required.';
    if (empty($data['email']))       $errors[] = 'Email is required.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';

    // Check email unique (exclude current record)
    $stmtChk = $conn->prepare("SELECT id FROM faculty WHERE email = ? AND id != ?");
    $stmtChk->bind_param('si', $data['email'], $id);
    $stmtChk->execute();
    if ($stmtChk->get_result()->num_rows > 0) {
        $errors[] = 'Another faculty member already uses this email.';
    }
    $stmtChk->close();

    // Handle new photo upload
    $photoFilename = $data['photo']; // keep old photo by default
    if (!empty($_FILES['photo']['name'])) {
        $file    = $_FILES['photo'];
        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        $maxSize = 2 * 1024 * 1024;

        if (!in_array($ext, $allowed)) {
            $errors[] = 'Photo must be JPG, PNG, or WEBP.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'Photo must be under 2MB.';
        } elseif ($file['error'] === UPLOAD_ERR_OK) {
            $newFilename = 'fac_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], '../uploads/faculty/' . $newFilename)) {
                // Delete old photo file
                if ($data['photo'] && file_exists('../uploads/faculty/' . $data['photo'])) {
                    unlink('../uploads/faculty/' . $data['photo']);
                }
                $photoFilename = $newFilename;
            } else {
                $errors[] = 'Photo upload failed.';
            }
        }
    }

    // Update database
    if (empty($errors)) {
        $stmt = $conn->prepare("
            UPDATE faculty SET
                name=?, designation=?, department=?, email=?, phone=?,
                qualification=?, specialization=?, experience=?, photo=?, bio=?, status=?
            WHERE id=?
        ");
        $stmt->bind_param(
            'sssssssissii',
            $data['name'], $data['designation'], $data['department'],
            $data['email'], $data['phone'], $data['qualification'],
            $data['specialization'], $data['experience'],
            $photoFilename, $data['bio'], $data['status'], $id
        );

        if ($stmt->execute()) {
            redirect('faculty.php', 'Faculty member updated successfully!');
        } else {
            $errors[] = 'Database error: ' . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Faculty — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>

<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Edit Faculty</h1>
                <p class="page-sub"><a href="faculty.php" class="back-link">← Back to Faculty</a></p>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
        <div class="error-box">
            <strong>Please fix:</strong>
            <ul style="margin-top:8px;padding-left:18px;">
                <?php foreach ($errors as $e): ?>
                <li><?= clean($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="admin-card">
            <!-- Show current photo -->
            <?php if ($data['photo'] && file_exists('../uploads/faculty/' . $data['photo'])): ?>
            <div style="margin-bottom:24px;display:flex;align-items:center;gap:16px;">
                <img src="../uploads/faculty/<?= clean($data['photo']) ?>"
                     alt="" style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:2px solid rgba(212,168,83,0.4);">
                <div>
                    <div style="color:#fff;font-weight:600;"><?= clean($data['name']) ?></div>
                    <div style="color:rgba(255,255,255,0.4);font-size:0.8rem;">Current photo — upload new to replace</div>
                </div>
            </div>
            <?php endif; ?>

            <form method="POST" action="faculty_edit.php?id=<?= $id ?>" enctype="multipart/form-data">

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" value="<?= clean($data['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Designation *</label>
                        <input type="text" name="designation" value="<?= clean($data['designation']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Department *</label>
                        <select name="department" required>
                            <option value="SCA" <?= $data['department']==='SCA'?'selected':'' ?>>SCA</option>
                            <option value="SCS" <?= $data['department']==='SCS'?'selected':'' ?>>SCS</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?= clean($data['email']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" value="<?= clean($data['phone']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Experience (Years)</label>
                        <input type="number" name="experience" value="<?= intval($data['experience']) ?>" min="0" max="60">
                    </div>
                    <div class="form-group">
                        <label>Qualification</label>
                        <input type="text" name="qualification" value="<?= clean($data['qualification']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Specialization</label>
                        <input type="text" name="specialization" value="<?= clean($data['specialization']) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Bio</label>
                    <textarea name="bio" rows="4"><?= clean($data['bio']) ?></textarea>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Replace Photo (optional)</label>
                        <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" class="file-input">
                    </div>
                    <div class="form-group" style="align-self:center;">
                        <label class="toggle-label">
                            <input type="checkbox" name="status" value="1"
                                   <?= $data['status'] ? 'checked' : '' ?>>
                            <span class="toggle-text">Active (visible on website)</span>
                        </label>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-gold-sm">Update Faculty Member</button>
                    <a href="faculty.php" class="btn-outline-sm">Cancel</a>
                </div>

            </form>
        </div>
    </main>
</div>

</body>
</html>