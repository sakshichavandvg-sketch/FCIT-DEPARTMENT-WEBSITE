<?php
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $icon = $conn->real_escape_string(trim($_POST['icon']));
            $name = $conn->real_escape_string(trim($_POST['name']));
            $desc = $conn->real_escape_string(trim($_POST['description']));
            $tags = $conn->real_escape_string(trim($_POST['tags']));
            $conn->query("INSERT INTO research_domains (icon, name, description, tags) VALUES ('$icon', '$name', '$desc', '$tags')");
            redirect('research_domains.php', 'Domain added successfully!');
        } elseif ($_POST['action'] === 'edit') {
            $id = (int)$_POST['id'];
            $icon = $conn->real_escape_string(trim($_POST['icon']));
            $name = $conn->real_escape_string(trim($_POST['name']));
            $desc = $conn->real_escape_string(trim($_POST['description']));
            $tags = $conn->real_escape_string(trim($_POST['tags']));
            $conn->query("UPDATE research_domains SET icon='$icon', name='$name', description='$desc', tags='$tags' WHERE id=$id");
            redirect('research_domains.php', 'Domain updated successfully!');
        } elseif ($_POST['action'] === 'delete') {
            $id = (int)$_POST['id'];
            $conn->query("DELETE FROM research_domains WHERE id=$id");
            redirect('research_domains.php', 'Domain deleted successfully!');
        }
    }
}

$domains = [];
$res = $conn->query("SELECT * FROM research_domains ORDER BY id ASC");
while ($row = $res->fetch_assoc()) $domains[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Research Domains — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
<style>
    .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .data-table th, .data-table td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.05); color: rgba(255,255,255,0.8); }
    .data-table th { color: var(--gold); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; }
</style>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>
<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>
    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Research Domains</h1>
                <p class="page-sub">Manage research areas and specializations</p>
            </div>
            <a href="?add=1" class="btn-gold-sm">+ Add Domain</a>
        </div>

        <?php flashMessage(); ?>

        <?php if (isset($_GET['add']) || isset($_GET['edit_id'])): 
            $is_edit = isset($_GET['edit_id']);
            $edit_item = null;
            if ($is_edit) {
                $id = (int)$_GET['edit_id'];
                $res_edit = $conn->query("SELECT * FROM research_domains WHERE id=$id");
                $edit_item = $res_edit->fetch_assoc();
            }
        ?>
        <div class="admin-card" style="margin-bottom: 30px;">
            <div class="admin-card-header" style="display:flex; justify-content:space-between; align-items:center;">
                <h2><?= $is_edit ? '✏️ Edit Domain' : '➕ Add Domain' ?></h2>
                <a href="research_domains.php" class="btn-outline-sm">Cancel</a>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="<?= $is_edit ? 'edit' : 'add' ?>">
                <?php if($is_edit): ?><input type="hidden" name="id" value="<?= $edit_item['id'] ?>"><?php endif; ?>
                
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Icon (Emoji) *</label>
                        <input type="text" name="icon" value="<?= $is_edit ? htmlspecialchars($edit_item['icon']) : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Domain Name *</label>
                        <input type="text" name="name" value="<?= $is_edit ? htmlspecialchars($edit_item['name']) : '' ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" rows="3" required><?= $is_edit ? htmlspecialchars($edit_item['description']) : '' ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Tags (Comma Separated) *</label>
                    <input type="text" name="tags" value="<?= $is_edit ? htmlspecialchars($edit_item['tags']) : '' ?>" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-gold-sm">💾 <?= $is_edit ? 'Save Changes' : 'Add Domain' ?></button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div class="admin-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="80">Icon</th>
                        <th>Name</th>
                        <th>Tags</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($domains as $d): ?>
                    <tr>
                        <td style="font-size:1.5rem;"><?= htmlspecialchars($d['icon']) ?></td>
                        <td><strong style="color:var(--white);"><?= htmlspecialchars($d['name']) ?></strong></td>
                        <td style="font-size:0.8rem; color:var(--muted);"><?= htmlspecialchars($d['tags']) ?></td>
                        <td>
                            <div style="display:flex; gap:8px;">
                                <a href="?edit_id=<?= $d['id'] ?>" class="btn-outline-sm" style="padding:4px 10px; font-size:0.75rem;">Edit</a>
                                <form method="POST" onsubmit="return confirm('Delete this domain?');" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $d['id'] ?>">
                                    <button type="submit" class="btn-outline-sm" style="padding:4px 10px; font-size:0.75rem; color:#f87171; border-color:rgba(248,113,113,0.3);">Del</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($domains)): ?>
                    <tr><td colspan="4" style="text-align:center; padding:20px;">No domains found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
