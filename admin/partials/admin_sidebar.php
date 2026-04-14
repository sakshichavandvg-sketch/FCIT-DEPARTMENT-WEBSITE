<?php
// ============================================================
// SIDEBAR — shared navigation for all admin pages
// UPDATED with new management sections
// ============================================================
$currentPage = basename($_SERVER['PHP_SELF']);
function isActive($page, $current) {
    return $page === $current ? 'active' : '';
}
?>
<aside class="admin-sidebar">
    <div class="sidebar-section-label">Main</div>
    <a href="dashboard.php"  class="sidebar-link <?= isActive('dashboard.php', $currentPage) ?>">
        <span class="sidebar-icon">🏠</span> Dashboard
    </a>

    <div class="sidebar-section-label">Site Content</div>
    <a href="settings.php"   class="sidebar-link <?= isActive('settings.php', $currentPage) ?>">
        <span class="sidebar-icon">⚙️</span> Site Settings
    </a>
    <a href="home_images.php"   class="sidebar-link <?= isActive('home_images.php', $currentPage) ?>">
        <span class="sidebar-icon">🖼️</span> Home Images
    </a>
    <a href="banners.php"   class="sidebar-link <?= isActive('banners.php', $currentPage) ?>">
        <span class="sidebar-icon">📣</span> Manage Banners
    </a>
    <a href="gallery.php"   class="sidebar-link <?= isActive('gallery.php', $currentPage) ?>">
        <span class="sidebar-icon">📸</span> College Gallery
    </a>

    <div class="sidebar-section-label">Schools & Programs</div>
    <a href="sca_settings.php"   class="sidebar-link <?= isActive('sca_settings.php', $currentPage) ?>">
        <span class="sidebar-icon">💻</span> SCA Settings
    </a>
    <a href="scs_settings.php"   class="sidebar-link <?= isActive('scs_settings.php', $currentPage) ?>">
        <span class="sidebar-icon">🔬</span> SCS Settings
    </a>
    <a href="degrees.php"   class="sidebar-link <?= isActive('degrees.php', $currentPage) ?>">
        <span class="sidebar-icon">🎓</span> Degree Programs
    </a>

    <div class="sidebar-section-label">Research</div>
    <a href="research_domains.php" class="sidebar-link <?= isActive('research_domains.php', $currentPage) ?>">
        <span class="sidebar-icon">🔬</span> Research Domains
    </a>
    <a href="research_highlights.php" class="sidebar-link <?= isActive('research_highlights.php', $currentPage) ?>">
        <span class="sidebar-icon">⭐</span> Research Highlights
    </a>
    <a href="research_projects.php" class="sidebar-link <?= isActive('research_projects.php', $currentPage) ?>">
        <span class="sidebar-icon">📑</span> Research Projects
    </a>

    <div class="sidebar-section-label">Projects</div>
    <a href="projects.php" class="sidebar-link <?= isActive('projects.php', $currentPage) ?>">
        <span class="sidebar-icon">💡</span> Manage Projects
    </a>
    <a href="project_submissions.php" class="sidebar-link <?= isActive('project_submissions.php', $currentPage) ?>">
        <span class="sidebar-icon">📥</span> Submissions
    </a>

    <div class="sidebar-section-label">Achievements</div>
    <a href="achievements.php" class="sidebar-link <?= isActive('achievements.php', $currentPage) ?>">
        <span class="sidebar-icon">🏆</span> Manage Achievements
    </a>
    <a href="achievement_gallery.php" class="sidebar-link <?= isActive('achievement_gallery.php', $currentPage) ?>">
        <span class="sidebar-icon">📸</span> Gallery
    </a>

    <div class="sidebar-section-label">Community</div>
    <a href="community.php" class="sidebar-link <?= isActive('community.php', $currentPage) ?>">
        <span class="sidebar-icon">👥</span> Community Posts
    </a>
    <a href="community_gallery.php" class="sidebar-link <?= isActive('community_gallery.php', $currentPage) ?>">
        <span class="sidebar-icon">🖼️</span> Community Gallery
    </a>

    <div class="sidebar-section-label">Faculty</div>
    <a href="faculty.php"    class="sidebar-link <?= isActive('faculty.php', $currentPage) ?>">
        <span class="sidebar-icon">👨‍🏫</span> Faculty List
    </a>
    <a href="faculty_add.php" class="sidebar-link <?= isActive('faculty_add.php', $currentPage) ?>">
        <span class="sidebar-icon">➕</span> Add Faculty
    </a>

    <div class="sidebar-section-label">Account</div>
    <a href="../index.php" target="_blank" class="sidebar-link">
        <span class="sidebar-icon">🌐</span> View Website
    </a>
    <a href="logout.php" class="sidebar-link" style="color:rgba(255,95,87,0.7);">
        <span class="sidebar-icon">🚪</span> Logout
    </a>
</aside>
