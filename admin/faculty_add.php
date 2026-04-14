<?php
// ============================================================
// ADD NEW FACULTY — handles form + image upload
// ============================================================
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

$errors = [];
$data   = [
    'name'=>'','designation'=>'','department'=>'SCA',
    'email'=>'','phone'=>'','qualification'=>'',
    'specialization'=>'','experience'=>0,'bio'=>'','status'=>1
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect and sanitize inputs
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
    if (empty($data['department']))  $errors[] = 'Department is required.';
    if (empty($data['email']))       $errors[] = 'Email is required.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format.';

    // Check if email already exists
    $stmtChk = $conn->prepare("SELECT id FROM faculty WHERE email = ?");
    $stmtChk->bind_param('s', $data['email']);
    $stmtChk->execute();
    if ($stmtChk->get_result()->num_rows > 0) {
        $errors[] = 'A faculty member with this email already exists.';
    }
    $stmtChk->close();

    // Handle photo upload
    $photoFilename = '';
    if (!empty($_FILES['photo']['name'])) {
        $file      = $_FILES['photo'];
        $ext       = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed   = ['jpg', 'jpeg', 'png', 'webp'];
        $maxSize   = 2 * 1024 * 1024; // 2MB

        if (!in_array($ext, $allowed)) {
            $errors[] = 'Photo must be JPG, PNG, or WEBP.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'Photo must be under 2MB.';
        } elseif ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Photo upload failed. Try again.';
        } else {
            $photoFilename = 'fac_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $uploadPath    = '../uploads/faculty/' . $photoFilename;
            if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $errors[] = 'Could not save photo. Check folder permissions.';
                $photoFilename = '';
            }
        }
    }

    // Insert into database if no errors
    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO faculty
            (name, designation, department, email, phone, qualification, specialization, experience, photo, bio, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            'sssssssisis',
            $data['name'], $data['designation'], $data['department'],
            $data['email'], $data['phone'], $data['qualification'],
            $data['specialization'], $data['experience'],
            $photoFilename, $data['bio'], $data['status']
        );

        if ($stmt->execute()) {
            redirect('faculty.php', 'Faculty member added successfully!');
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
<title>Add Faculty — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>

<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Add Faculty</h1>
                <p class="page-sub"><a href="faculty.php" class="back-link">← Back to Faculty</a></p>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
        <div class="error-box">
            <strong>Please fix the following:</strong>
            <ul style="margin-top:8px;padding-left:18px;">
                <?php foreach ($errors as $e): ?>
                <li><?= clean($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="admin-card">
            <form method="POST" action="faculty_add.php" enctype="multipart/form-data">

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" value="<?= clean($data['name']) ?>"
                               placeholder="Dr. John Smith" required>
                    </div>
                    <div class="form-group">
                        <label>Designation *</label>
                        <input type="text" name="designation" value="<?= clean($data['designation']) ?>"
                               placeholder="Professor & HOD" required>
                    </div>
                    <div class="form-group">
                        <label>Department *</label>
                        <select name="department" required>
                            <option value="SCA" <?= $data['department']==='SCA'?'selected':'' ?>>SCA — School of Computer Applications</option>
                            <option value="SCS" <?= $data['department']==='SCS'?'selected':'' ?>>SCS — School of Computer Science</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?= clean($data['email']) ?>"
                               placeholder="faculty@fcit.edu" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" value="<?= clean($data['phone']) ?>"
                               placeholder="9876543210">
                    </div>
                    <div class="form-group">
                        <label>Experience (Years)</label>
                        <input type="number" name="experience" value="<?= intval($data['experience']) ?>"
                               min="0" max="60" placeholder="10">
                    </div>
                    <div class="form-group">
                        <label>Qualification</label>
                        <input type="text" name="qualification" value="<?= clean($data['qualification']) ?>"
                               placeholder="Ph.D Computer Science">
                    </div>
                    <div class="form-group">
                        <label>Specialization</label>
                        <input type="text" name="specialization" value="<?= clean($data['specialization']) ?>"
                               placeholder="AI/ML, Cybersecurity">
                    </div>
                </div>

                <div class="form-group">
                    <label>Bio / About</label>
                    <textarea name="bio" rows="4" placeholder="Brief description about the faculty member..."><?= clean($data['bio']) ?></textarea>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Profile Photo (JPG/PNG/WEBP · max 2MB)</label>
                        <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" class="file-input">
                        <small class="form-hint">Leave empty to use initials avatar</small>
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
                    <button type="submit" class="btn-gold-sm">Save Faculty Member</button>
                    <a href="faculty.php" class="btn-outline-sm">Cancel</a>
                </div>

            </form>
        </div>
    </main>
</div>

</body>
</html>