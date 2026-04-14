<?php 
require_once 'config/db.php';
require_once 'theme.php';

// Fetch all community posts
$posts = [];
$result = $conn->query("SELECT * FROM community_posts ORDER BY event_date DESC, created_at DESC");
while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php luxuryHead('Community — FCIT'); ?>
<style>
/* IMPROVED COMMUNITY CARD DESIGN */
.community-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 32px;
}

.community-card {
    background: var(--deep);
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.community-card:hover {
    border-color: rgba(212,168,83,0.3);
    transform: translateY(-4px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.4);
}

.community-card-image {
    width: 100%;
    height: 280px;
    overflow: hidden;
    background: rgba(212,168,83,0.1);
    position: relative;
}

.community-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.community-card:hover .community-card-image img {
    transform: scale(1.08);
}

.community-card-badge {
    position: absolute;
    top: 16px;
    left: 16px;
    background: rgba(212,168,83,0.95);
    color: var(--ink);
    padding: 8px 18px;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    backdrop-filter: blur(10px);
}

.community-card-content {
    padding: 28px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.community-card-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--white);
    margin-bottom: 14px;
    line-height: 1.3;
}

.community-card-desc {
    font-size: 0.95rem;
    line-height: 1.7;
    color: var(--muted);
    margin-bottom: 20px;
    flex-grow: 1;
}

.community-card-meta {
    display: flex;
    align-items: center;
    gap: 16px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.06);
    font-size: 0.9rem;
    color: var(--muted);
}

.community-card-meta span {
    display: flex;
    align-items: center;
    gap: 6px;
}

@media(max-width: 768px) {
    .community-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>
<?php luxuryNav('community'); ?>

<!-- HERO -->
<div class="page-hero">
    <div class="page-hero-bg"></div>
    <div class="orb orb1"></div><div class="orb orb3"></div>
    <div class="page-hero-content">
        <div class="breadcrumb"><a href="index.php">FCIT Home</a><span>›</span><span style="color:var(--gold);">Community</span></div>
        <div class="hero-chip"><div class="chip-dot"></div>Life Beyond the Classroom</div>
        <h1><em>Campus</em><strong>Community</strong></h1>
        <p class="page-hero-sub">From tech fests and hackathons to cultural celebrations and social clubs — FCIT is where brilliant minds connect, collaborate, and create memories that last a lifetime.</p>
        <div class="page-hero-actions">
            <a href="academics.php" class="btn-gold">Join FCIT →</a>
            <a href="contact.php" class="btn-ghost">Get In Touch</a>
        </div>
    </div>
</div>

<!-- STATS BAR -->
<div class="stats-bar">
    <div class="stat-cell"><div class="stat-cell-icon">🎉</div><div class="stat-cell-val"><?= count($posts) ?></div><div class="stat-cell-lbl">Events &amp; Activities</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🏢</div><div class="stat-cell-val">15+</div><div class="stat-cell-lbl">Active Clubs</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🎭</div><div class="stat-cell-val">50+</div><div class="stat-cell-lbl">Annual Events</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">👥</div><div class="stat-cell-val">800+</div><div class="stat-cell-lbl">Active Participants</div></div>
</div>

<!-- COMMUNITY POSTS -->
<section style="background:var(--ink);">
    <?php if(count($posts) > 0): ?>
    <div style="margin-bottom:48px;">
        <div class="eyebrow">Campus Life</div>
        <h2 class="sec-title">Events &amp; <em>Activities</em></h2>
        <div class="gold-line"></div>
    </div>
    
    <div class="community-grid">
        <?php foreach($posts as $post): ?>
        <div class="community-card sr">
            <div class="community-card-image">
                <img src="<?= htmlspecialchars($post['image_path']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
                <?php if(!empty($post['category'])): ?>
                    <div class="community-card-badge"><?= htmlspecialchars($post['category']) ?></div>
                <?php endif; ?>
            </div>
            <div class="community-card-content">
                <h3 class="community-card-title"><?= htmlspecialchars($post['title']) ?></h3>
                <p class="community-card-desc"><?= htmlspecialchars($post['description']) ?></p>
                <?php if($post['event_date']): ?>
                <div class="community-card-meta">
                    <span>📅 <?= date('F j, Y', strtotime($post['event_date'])) ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php else: ?>
    <!-- Empty State -->
    <div style="text-align:center;padding:100px 40px;">
        <div style="font-size:4rem;margin-bottom:20px;">👥</div>
        <h2 class="sec-title">Community Events Coming Soon</h2>
        <p style="color:var(--muted);max-width:500px;margin:20px auto;">
            Campus events and activities will be displayed here. Stay tuned!
        </p>
    </div>
    <?php endif; ?>
</section>

<!-- CTA SECTION -->
<div class="cta-banner">
    <div class="cta-text">
        <h2>Be Part of<br>Something Bigger.</h2>
        <p>Join clubs, lead initiatives, and shape the FCIT community. Your college experience starts with you.</p>
    </div>
    <div class="cta-actions">
        <a href="contact.php" class="btn-dark">Get Involved →</a>
        <a href="about.php" class="btn-outline-dark">Learn More</a>
    </div>
</div>

<?php luxuryFooter(); ?>
</body>
</html>
