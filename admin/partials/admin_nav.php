<?php
// ============================================================
// TOP NAV BAR — shared across all admin pages
// ============================================================
?>
<nav class="admin-topnav">
    <div class="topnav-logo">FC<span>IT</span> <span style="font-size:0.65rem;font-weight:400;color:rgba(255,255,255,0.3);letter-spacing:1px;">ADMIN</span></div>
    <div class="topnav-right">
        <span>👤 <span class="topnav-user"><?= adminName() ?></span></span>
        <a href="../index.php" target="_blank" style="color:var(--muted);text-decoration:none;font-size:0.8rem;">🌐 View Site</a>
        <a href="logout.php" class="topnav-logout">Logout</a>
    </div>
</nav>