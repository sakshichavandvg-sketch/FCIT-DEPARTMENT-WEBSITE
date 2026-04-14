<?php
// ============================================================
// ADMIN DASHBOARD — overview page with stats
// ============================================================
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();  // redirect to login if not authenticated

// Fetch counts for dashboard cards
$totalFaculty  = $conn->query("SELECT COUNT(*) AS c FROM faculty")->fetch_assoc()['c'];
$activeFaculty = $conn->query("SELECT COUNT(*) AS c FROM faculty WHERE status = 1")->fetch_assoc()['c'];
$totalSettings = $conn->query("SELECT COUNT(*) AS c FROM site_settings")->fetch_assoc()['c'];

// Fetch 5 most recently added faculty
$recentFaculty = $conn->query(
    "SELECT name, designation, department, created_at FROM faculty ORDER BY created_at DESC LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — FCIT Admin</title>
<?php require_once 'partials/admin_head.php'; ?>
</head>
<body>
<?php require_once 'partials/admin_nav.php'; ?>

<div class="admin-wrapper">
    <?php require_once 'partials/admin_sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="page-title">Dashboard</h1>
                <p class="page-sub">Welcome back, <?= adminName() ?> — here's what's happening.</p>
            </div>
            <div class="topbar-actions">
                <a href="faculty_add.php" class="btn-gold-sm">+ Add Faculty</a>
            </div>
        </div>

        <?php flashMessage(); ?>

        <!-- Stat Cards -->
        <div class="stat-cards">
            <div class="stat-card">
                <div class="stat-card-icon">👨‍🏫</div>
                <div class="stat-card-val"><?= $totalFaculty ?></div>
                <div class="stat-card-lbl">Total Faculty</div>
                <a href="faculty.php" class="stat-card-link">Manage →</a>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">✅</div>
                <div class="stat-card-val"><?= $activeFaculty ?></div>
                <div class="stat-card-lbl">Active Faculty</div>
                <a href="faculty.php" class="stat-card-link">View →</a>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">⚙️</div>
                <div class="stat-card-val"><?= $totalSettings ?></div>
                <div class="stat-card-lbl">Site Settings</div>
                <a href="settings.php" class="stat-card-link">Edit →</a>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">🌐</div>
                <div class="stat-card-val">Live</div>
                <div class="stat-card-lbl">Website Status</div>
                <a href="../index.php" target="_blank" class="stat-card-link">View Site →</a>
            </div>
        </div>

        <!-- Recent Faculty Table -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h2>Recently Added Faculty</h2>
                <a href="faculty.php" class="btn-outline-sm">View All</a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Added On</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($recentFaculty->num_rows > 0): ?>
                    <?php while ($row = $recentFaculty->fetch_assoc()): ?>
                    <tr>
                        <td><?= clean($row['name']) ?></td>
                        <td><?= clean($row['designation']) ?></td>
                        <td><span class="dept-badge"><?= clean($row['department']) ?></span></td>
                        <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;color:rgba(255,255,255,0.3);padding:30px;">No faculty added yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Quick Links -->
        <div class="quick-links">
            <a href="faculty.php"    class="quick-link">👨‍🏫 Manage Faculty</a>
            <a href="faculty_add.php" class="quick-link">➕ Add New Faculty</a>
            <a href="settings.php"   class="quick-link">⚙️ Edit Site Content</a>
            <a href="../index.php" target="_blank" class="quick-link">🌐 View Live Site</a>
        </div>
    </main>
</div>

</body>
</html>