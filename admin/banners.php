<?php
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

// 1. Add Banner
if (isset($_POST['add_banner'])) {
    $text = trim($_POST['banner_text']);
    $order = (int)$_POST['sort_order'];
    if ($text) {
        $stmt = $conn->prepare("INSERT INTO site_banners (banner_text, sort_order) VALUES (?, ?)");
        $stmt->bind_param('si', $text, $order);
        $stmt->execute();
        $stmt->close();
        redirect('banners.php', 'Banner added successfully!');
    }
}

// 2. Delete Banner
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM site_banners WHERE id = $id");
    redirect('banners.php', 'Banner deleted.');
}

// 3. Update Order/Status
if (isset($_POST['update_banners'])) {
    foreach ($_POST['order'] as $id => $order) {
        $id = (int)$id;
        $order = (int)$order;
        $status = isset($_POST['status'][$id]) ? 1 : 0;
        $conn->query("UPDATE site_banners SET sort_order = $order, status = $status WHERE id = $id");
    }
    redirect('banners.php', 'Banners updated.');
}

$banners = $conn->query("SELECT * FROM site_banners ORDER BY sort_order ASC, id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Banners — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>

<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Dynamic Running Banners</h1>
                <p class="page-sub">Manage the scrolling announcements on the website top bar.</p>
            </div>
        </div>

        <?php flashMessage(); ?>

        <!-- ADD NEW BANNER -->
        <div class="admin-card">
            <div class="admin-card-header"><h2>➕ Add New Banner</h2></div>
            <form method="POST" action="banners.php" class="form-grid-2">
                <div class="form-group">
                    <label>Banner Text</label>
                    <input type="text" name="banner_text" placeholder="e.g. MCA Admissions Open 2025" required>
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="0">
                </div>
                <div class="form-actions" style="grid-column: span 2;">
                    <button type="submit" name="add_banner" class="btn-gold-sm">Add Banner</button>
                </div>
            </form>
        </div>

        <!-- LIST BANNERS -->
        <form method="POST" action="banners.php">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2>📋 Existing Banners</h2>
                    <button type="submit" name="update_banners" class="btn-gold-sm">Update All Changes</button>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th width="60">Order</th>
                                <th>Banner Text</th>
                                <th width="100">Status</th>
                                <th width="100">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($banners->num_rows > 0): ?>
                                <?php while($b = $banners->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <input type="number" name="order[<?= $b['id'] ?>]" value="<?= $b['sort_order'] ?>" style="width:60px; padding:5px;">
                                        </td>
                                        <td><?= htmlspecialchars($b['banner_text']) ?></td>
                                        <td>
                                            <label class="switch">
                                                <input type="checkbox" name="status[<?= $b['id'] ?>]" <?= $b['status'] ? 'checked' : '' ?>>
                                                <span class="slider round"></span>
                                            </label>
                                        </td>
                                        <td>
                                            <a href="banners.php?delete=<?= $b['id'] ?>" class="btn-outline-sm" style="color:red; border-color:rgba(255,0,0,0.2);" onclick="return confirm('Delete this banner?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" style="text-align:center; padding:40px;">No banners found. Add one above!</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    </main>
</div>

</body>
</html>
