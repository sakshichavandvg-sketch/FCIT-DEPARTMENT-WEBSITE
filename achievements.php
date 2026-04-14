<?php 
require_once 'config/db.php';
require_once 'theme.php';

// Fetch all achievements
$achievements = [];
$result = $conn->query("SELECT * FROM achievements ORDER BY is_featured DESC, achievement_date DESC, created_at DESC");
while ($row = $result->fetch_assoc()) {
    $achievements[] = $row;
}

// Separate featured achievements
$featured = array_filter($achievements, function($a) { return $a['is_featured'] == 1; });
$regular = array_filter($achievements, function($a) { return $a['is_featured'] == 0; });
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php luxuryHead('Achievements — FCIT'); ?>
<style>
/* Achievement Gallery Grid */
.achievement-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 24px;
    margin-top: 40px;
}

.achievement-card {
    background: var(--deep);
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.achievement-card:hover {
    border-color: rgba(212,168,83,0.3);
    transform: translateY(-4px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.4);
}

.achievement-card.featured {
    border-color: rgba(212,168,83,0.4);
    background: linear-gradient(135deg, rgba(212,168,83,0.08), rgba(17,24,39,0.95));
}

.achievement-image {
    width: 100%;
    height: 250px;
    overflow: hidden;
    background: rgba(212,168,83,0.1);
    position: relative;
}

.achievement-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.achievement-card:hover .achievement-image img {
    transform: scale(1.05);
}

.achievement-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(212,168,83,0.9);
    color: var(--ink);
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.achievement-content {
    padding: 24px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.achievement-role {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--gold);
    margin-bottom: 8px;
}

.achievement-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--white);
    margin-bottom: 10px;
    line-height: 1.3;
}

.achievement-person {
    font-size: 1rem;
    color: var(--gold);
    font-weight: 600;
    margin-bottom: 12px;
}

.achievement-desc {
    font-size: 0.9rem;
    line-height: 1.6;
    color: var(--muted);
    margin-bottom: 16px;
    flex-grow: 1;
}

.achievement-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 16px;
    border-top: 1px solid rgba(255,255,255,0.06);
    font-size: 0.85rem;
    color: var(--muted);
}

/* Filter Buttons */
.filter-buttons {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 32px;
}

.filter-btn {
    background: rgba(212,168,83,0.1);
    border: 1px solid rgba(212,168,83,0.3);
    color: var(--gold);
    padding: 10px 24px;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.filter-btn:hover, .filter-btn.active {
    background: var(--gold);
    color: var(--ink);
}

/* Featured Section */
.featured-section {
    background: linear-gradient(135deg, rgba(212,168,83,0.1), transparent);
    border: 1px solid rgba(212,168,83,0.2);
    border-radius: 16px;
    padding: 40px;
    margin-bottom: 60px;
}

.featured-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
    gap: 28px;
    margin-top: 32px;
}

@media(max-width: 768px) {
    .achievement-grid {
        grid-template-columns: 1fr;
    }
    .featured-grid {
        grid-template-columns: 1fr;
    }
    .filter-buttons {
        justify-content: center;
    }
}
</style>
</head>
<body>
<?php luxuryNav('achievements'); ?>

<!-- HERO -->
<div class="page-hero">
    <div class="page-hero-bg"></div>
    <div class="orb orb1"></div><div class="orb orb3"></div>
    <div class="page-hero-content">
        <div class="breadcrumb"><a href="index.php">FCIT Home</a><span>›</span><span style="color:var(--gold);">Achievements</span></div>
        <div class="hero-chip"><div class="chip-dot"></div>A Decade of Excellence &amp; Recognition</div>
        <h1><em>Awards &amp;</em><strong>Achievements</strong></h1>
        <p class="page-hero-sub">A record of excellence that speaks for itself — from national hackathon victories and research awards to landmark placements and student entrepreneurship milestones.</p>
        <div class="page-hero-actions">
            <a href="academics.php" class="btn-gold">Join FCIT →</a>
            <a href="research.php" class="btn-ghost">Research Hub</a>
        </div>
    </div>
</div>

<!-- STATS BAR -->
<div class="stats-bar">
    <div class="stat-cell"><div class="stat-cell-icon">🏆</div><div class="stat-cell-val"><?= count($achievements) ?></div><div class="stat-cell-lbl">Total Achievements</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">👨‍🎓</div><div class="stat-cell-val"><?= count(array_filter($achievements, fn($a) => $a['role'] == 'student')) ?></div><div class="stat-cell-lbl">Student Achievements</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">👨‍🏫</div><div class="stat-cell-val"><?= count(array_filter($achievements, fn($a) => $a['role'] == 'faculty')) ?></div><div class="stat-cell-lbl">Faculty Achievements</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">⭐</div><div class="stat-cell-val"><?= count($featured) ?></div><div class="stat-cell-lbl">Featured</div></div>
</div>

<!-- MAIN CONTENT -->
<section style="background:var(--ink);">
    <?php if(count($achievements) > 0): ?>
    
    <!-- FEATURED ACHIEVEMENTS -->
    <?php if(count($featured) > 0): ?>
    <div class="featured-section">
        <div class="eyebrow">Hall of Fame</div>
        <h2 class="sec-title">Featured <em>Achievements</em></h2>
        <div class="gold-line"></div>
        
        <div class="featured-grid">
            <?php foreach($featured as $ach): ?>
            <div class="achievement-card featured sr">
                <div class="achievement-image">
                    <img src="<?= htmlspecialchars($ach['image_path']) ?>" alt="<?= htmlspecialchars($ach['title']) ?>">
                    <div class="achievement-badge">⭐ Featured</div>
                </div>
                <div class="achievement-content">
                    <div class="achievement-role"><?= ucfirst($ach['role']) ?></div>
                    <h3 class="achievement-title"><?= htmlspecialchars($ach['title']) ?></h3>
                    <div class="achievement-person"><?= htmlspecialchars($ach['person_name']) ?></div>
                    <p class="achievement-desc"><?= htmlspecialchars($ach['description']) ?></p>
                    <div class="achievement-meta">
                        <?php if($ach['category']): ?>
                            <span>🏷️ <?= htmlspecialchars($ach['category']) ?></span>
                        <?php endif; ?>
                        <?php if($ach['achievement_date']): ?>
                            <span>📅 <?= date('M Y', strtotime($ach['achievement_date'])) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- FILTER BUTTONS -->
    <div style="margin-bottom:48px;">
        <div class="eyebrow">All Achievements</div>
        <h2 class="sec-title">Excellence <em>Gallery</em></h2>
        <div class="gold-line"></div>
    </div>
    
    <div class="filter-buttons">
        <button class="filter-btn active" onclick="filterAchievements('all')">All</button>
        <button class="filter-btn" onclick="filterAchievements('student')">Student Achievements</button>
        <button class="filter-btn" onclick="filterAchievements('faculty')">Faculty Achievements</button>
        <button class="filter-btn" onclick="filterAchievements('award')">Awards</button>
        <button class="filter-btn" onclick="filterAchievements('competition')">Competitions</button>
    </div>
    
    <!-- ACHIEVEMENT GRID -->
    <div class="achievement-grid" id="achievementGrid">
        <?php foreach($regular as $ach): ?>
        <div class="achievement-card sr" data-role="<?= strtolower($ach['role']) ?>" data-category="<?= strtolower($ach['category']) ?>">
            <div class="achievement-image">
                <img src="<?= htmlspecialchars($ach['image_path']) ?>" alt="<?= htmlspecialchars($ach['title']) ?>">
            </div>
            <div class="achievement-content">
                <div class="achievement-role"><?= ucfirst($ach['role']) ?></div>
                <h3 class="achievement-title"><?= htmlspecialchars($ach['title']) ?></h3>
                <div class="achievement-person"><?= htmlspecialchars($ach['person_name']) ?></div>
                <p class="achievement-desc"><?= htmlspecialchars($ach['description']) ?></p>
                <div class="achievement-meta">
                    <?php if($ach['category']): ?>
                        <span>🏷️ <?= htmlspecialchars($ach['category']) ?></span>
                    <?php endif; ?>
                    <?php if($ach['achievement_date']): ?>
                        <span>📅 <?= date('M Y', strtotime($ach['achievement_date'])) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php else: ?>
    <!-- Empty State -->
    <div style="text-align:center;padding:100px 40px;">
        <div style="font-size:4rem;margin-bottom:20px;">🏆</div>
        <h2 class="sec-title">No Achievements Yet</h2>
        <p style="color:var(--muted);max-width:500px;margin:20px auto;">
            Achievements will be displayed here once added by the admin.
        </p>
    </div>
    <?php endif; ?>
</section>

<?php luxuryFooter(); ?>

<script>
function filterAchievements(filter) {
    const cards = document.querySelectorAll('.achievement-card:not(.featured)');
    const buttons = document.querySelectorAll('.filter-btn');
    
    // Update active button
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Filter cards
    cards.forEach(card => {
        const role = card.dataset.role;
        const category = card.dataset.category;
        
        if (filter === 'all') {
            card.style.display = 'flex';
        } else if (filter === 'student' || filter === 'faculty') {
            card.style.display = role === filter ? 'flex' : 'none';
        } else {
            card.style.display = category.includes(filter) ? 'flex' : 'none';
        }
    });
}
</script>

</body>
</html>
