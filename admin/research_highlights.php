<?php
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $year = $conn->real_escape_string(trim($_POST['year']));
            $conference = $conn->real_escape_string(trim($_POST['conference']));
            $title = $conn->real_escape_string(trim($_POST['title']));
            $authors = $conn->real_escape_string(trim($_POST['authors']));
            $conn->query("INSERT INTO research_highlights (year, conference, title, authors) VALUES ('$year', '$conference', '$title', '$authors')");
            redirect('research_highlights.php', 'Highlight added successfully!');
        } elseif ($_POST['action'] === 'edit') {
            $id = (int)$_POST['id'];
            $year = $conn->real_escape_string(trim($_POST['year']));
            $conference = $conn->real_escape_string(trim($_POST['conference']));
            $title = $conn->real_escape_string(trim($_POST['title']));
            $authors = $conn->real_escape_string(trim($_POST['authors']));
            $conn->query("UPDATE research_highlights SET year='$year', conference='$conference', title='$title', authors='$authors' WHERE id=$id");
            redirect('research_highlights.php', 'Highlight updated successfully!');
        } elseif ($_POST['action'] === 'delete') {
            $id = (int)$_POST['id'];
            $conn->query("DELETE FROM research_highlights WHERE id=$id");
            redirect('research_highlights.php', 'Highlight deleted successfully!');
        }
    }
}

$highlights = [];
$res = $conn->query("SELECT * FROM research_highlights ORDER BY id ASC");
while ($row = $res->fetch_assoc()) $highlights[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Research Highlights — FCIT Admin</title>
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
                <h1 class="page-title">Research Highlights</h1>
                <p class="page-sub">Manage publications and milestones</p>
            </div>
            <a href="?add=1" class="btn-gold-sm">+ Add Highlight</a>
        </div>

        <?php flashMessage(); ?>

        <?php if (isset($_GET['add']) || isset($_GET['edit_id'])): 
            $is_edit = isset($_GET['edit_id']);
            $edit_item = null;
            if ($is_edit) {
                $id = (int)$_GET['edit_id'];
                $res_edit = $conn->query("SELECT * FROM research_highlights WHERE id=$id");
                $edit_item = $res_edit->fetch_assoc();
            }
        ?>
        <div class="admin-card" style="margin-bottom: 30px;">
            <div class="admin-card-header" style="display:flex; justify-content:space-between; align-items:center;">
                <h2><?= $is_edit ? '✏️ Edit Highlight' : '➕ Add Highlight' ?></h2>
                <a href="research_highlights.php" class="btn-outline-sm">Cancel</a>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="<?= $is_edit ? 'edit' : 'add' ?>">
                <?php if($is_edit): ?><input type="hidden" name="id" value="<?= $edit_item['id'] ?>"><?php endif; ?>
                
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Year *</label>
                        <input type="text" name="year" value="<?= $is_edit ? htmlspecialchars($edit_item['year']) : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Conference / Journal *</label>
                        <input type="text" name="conference" value="<?= $is_edit ? htmlspecialchars($edit_item['conference']) : '' ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Paper Title *</label>
                    <input type="text" name="title" value="<?= $is_edit ? htmlspecialchars($edit_item['title']) : '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Authors *</label>
                    <input type="text" name="authors" value="<?= $is_edit ? htmlspecialchars($edit_item['authors']) : '' ?>" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-gold-sm">💾 <?= $is_edit ? 'Save Changes' : 'Add Highlight' ?></button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div class="admin-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="80">Year</th>
                        <th width="150">Conf/Journal</th>
                        <th>Title & Authors</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($highlights as $p): ?>
                    <tr>
                        <td style="color:var(--gold); font-weight:bold;"><?= htmlspecialchars($p['year']) ?></td>
                        <td><?= htmlspecialchars($p['conference']) ?></td>
                        <td>
                            <strong style="color:var(--white);"><?= htmlspecialchars($p['title']) ?></strong><br>
                            <span style="font-size:0.8rem; color:var(--muted);"><?= htmlspecialchars($p['authors']) ?></span>
                        </td>
                        <td>
                            <div style="display:flex; gap:8px;">
                                <a href="?edit_id=<?= $p['id'] ?>" class="btn-outline-sm" style="padding:4px 10px; font-size:0.75rem;">Edit</a>
                                <form method="POST" onsubmit="return confirm('Delete this highlight?');" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn-outline-sm" style="padding:4px 10px; font-size:0.75rem; color:#f87171; border-color:rgba(248,113,113,0.3);">Del</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($highlights)): ?>
                    <tr><td colspan="4" style="text-align:center; padding:20px;">No highlights found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
