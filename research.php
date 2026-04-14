<?php 
require_once 'theme.php'; 
require_once 'config/db.php';
$domains = [];
$res_dom = $conn->query("SELECT * FROM research_domains ORDER BY id ASC");
while ($row = $res_dom->fetch_assoc()) $domains[] = $row;

$highlights = [];
$res_high = $conn->query("SELECT * FROM research_highlights ORDER BY id ASC");
while ($row = $res_high->fetch_assoc()) $highlights[] = $row;

$rprojects = [];
$res_proj = $conn->query("SELECT * FROM research_projects ORDER BY created_at DESC");
if ($res_proj) {
    while ($row = $res_proj->fetch_assoc()) $rprojects[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head><?php luxuryHead('Research — FCIT'); ?></head>
<body>
<?php luxuryNav('research'); ?>

<div class="page-hero">
    <div class="page-hero-bg"></div>
    <div class="orb orb1"></div><div class="orb orb3"></div>
    <div class="page-hero-content">
        <div class="breadcrumb"><a href="index.php">FCIT Home</a><span>›</span><span style="color:var(--gold);">Research</span></div>
        <div class="hero-chip"><div class="chip-dot"></div>200+ Research Papers Published</div>
        <h1><em>Research &amp;</em><strong>Innovation Hub</strong></h1>
        <p class="page-hero-sub">Pushing the frontiers of computing knowledge through interdisciplinary research, industry collaboration, and a culture that rewards intellectual curiosity and rigorous inquiry.</p>
        <div class="page-hero-actions">
            <a href="contact.php" class="btn-gold">Collaborate With Us →</a>
            <a href="projects.php" class="btn-ghost">View Projects</a>
        </div>
    </div>
</div>

<!-- STATS BAR -->
<div class="stats-bar">
    <div class="stat-cell"><div class="stat-cell-icon">📄</div><div class="stat-cell-val">200+</div><div class="stat-cell-lbl">Research Papers</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🔬</div><div class="stat-cell-val">8</div><div class="stat-cell-lbl">Research Labs</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🏆</div><div class="stat-cell-val">12</div><div class="stat-cell-lbl">Awards Won</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🤝</div><div class="stat-cell-val">25+</div><div class="stat-cell-lbl">Research Grants</div></div>
</div>

<!-- RESEARCH AREAS -->
<section style="background:var(--ink);">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:48px;">
        <div>
            <div class="eyebrow">Areas of Study</div>
            <h2 class="sec-title">Research <em>Domains</em></h2>
        </div>
        <a href="contact.php" class="btn-ghost">Join a Lab →</a>
    </div>
    <div class="research-grid">
        <?php foreach ($domains as $domain): ?>
        <div class="research-card sr">
            <div class="rc-icon"><?= htmlspecialchars($domain['icon']) ?></div>
            <div class="rc-name"><?= htmlspecialchars($domain['name']) ?></div>
            <div class="rc-desc"><?= htmlspecialchars($domain['description']) ?></div>
            <div class="rc-tags">
                <?php 
                $tags = explode(',', $domain['tags']);
                foreach($tags as $tag): 
                    $trim_tag = trim($tag);
                    if(!empty($trim_tag)):
                ?>
                <span class="rc-tag"><?= htmlspecialchars($trim_tag) ?></span>
                <?php endif; endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- PUBLICATIONS TIMELINE -->
<section style="background:var(--deep);">
    <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:80px;align-items:start;">
        <div>
            <div class="eyebrow">Recent Highlights</div>
            <h2 class="sec-title">Publications &amp;<br><em>Milestones</em></h2>
            <div class="gold-line"></div>
            <div class="timeline">
                <?php foreach($highlights as $p): ?>
                <div class="timeline-item sr">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date"><?= htmlspecialchars($p['year']) ?> — <?= htmlspecialchars($p['conference']) ?></div>
                    <div class="timeline-card">
                        <div class="timeline-title"><?= htmlspecialchars($p['title']) ?></div>
                        <div class="timeline-desc"><?= htmlspecialchars($p['authors']) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- INSTITUTIONAL RESEARCH PROJECTS -->
<section style="background:var(--ink); padding:100px 80px;">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:44px;">
        <div>
            <div class="eyebrow">Institutional Grants &amp; Projects</div>
            <h2 class="sec-title">Ongoing &amp; Completed <em>Research</em></h2>
        </div>
    </div>
    
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:24px;">
        <?php if(!empty($rprojects)): foreach($rprojects as $rp): ?>
        <div class="sr" style="background:var(--deep); border:1px solid rgba(255,255,255,0.06); border-radius:12px; padding:24px; transition:transform 0.3s; position:relative; overflow:hidden;">
            <?php if($rp['status'] === 'ongoing'): ?>
                <div style="position:absolute; top:20px; right:20px; background:rgba(241,196,15,0.1); color:#f1c40f; border:1px solid rgba(241,196,15,0.3); padding:4px 10px; font-size:0.65rem; border-radius:4px; font-weight:700; text-transform:uppercase;">Ongoing</div>
            <?php else: ?>
                <div style="position:absolute; top:20px; right:20px; background:rgba(46,204,113,0.1); color:#2ecc71; border:1px solid rgba(46,204,113,0.3); padding:4px 10px; font-size:0.65rem; border-radius:4px; font-weight:700; text-transform:uppercase;">Completed</div>
            <?php endif; ?>
            
            <h3 style="font-family:var(--font-heading); font-size:1.4rem; color:var(--white); margin-bottom:12px; padding-right:80px;"><?= htmlspecialchars($rp['title']) ?></h3>
            <div style="font-size:0.8rem; color:var(--gold); font-weight:700; margin-bottom:12px;">Lead Researcher: <?= htmlspecialchars($rp['lead_researcher']) ?></div>
            
            <p style="font-size:0.9rem; color:var(--muted); line-height:1.6; margin-bottom:24px;"><?= nl2br(htmlspecialchars($rp['description'])) ?></p>
            
            <?php if(!empty($rp['doc_path'])): ?>
                <a href="<?= htmlspecialchars($rp['doc_path']) ?>" target="_blank" class="btn-outline-sm" style="display:inline-block; font-size:0.8rem;">📄 Download Document</a>
            <?php endif; ?>
        </div>
        <?php endforeach; else: ?>
        <div style="grid-column: 1 / -1; text-align:center; padding: 40px; color:var(--muted);">No institutional research projects have been published yet.</div>
        <?php endif; ?>
    </div>
</section>

<!-- LABS SECTION -->
<section class="labs-sec" style="background:var(--deep); padding:100px 80px;">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:44px;">
        <div>
            <div class="eyebrow">Infrastructure</div>
            <h2 class="sec-title">World-Class <em>Labs</em><br>&amp; Facilities</h2>
        </div>
        <a href="contact.php" class="btn-ghost">Virtual Tour →</a>
    </div>
    <div class="labs-grid">
        <div class="lab-card sr"><div class="lab-icon">🖥️</div><div class="lab-name">AI &amp; Deep Learning Lab</div><div class="lab-spec">64 GPU-enabled workstations · NVIDIA A100 cluster · TensorFlow &amp; PyTorch pre-installed</div></div>
        <div class="lab-card sr"><div class="lab-icon">🔐</div><div class="lab-name">Cybersecurity Lab</div><div class="lab-spec">Live pentesting rigs · Kali Linux cluster · Wireshark &amp; Metasploit environments</div></div>
        <div class="lab-card sr"><div class="lab-icon">☁️</div><div class="lab-name">Cloud &amp; DevOps Studio</div><div class="lab-spec">AWS · Azure · GCP certified environment · Kubernetes orchestration training</div></div>
        <div class="lab-card sr"><div class="lab-icon">📱</div><div class="lab-name">Mobile Development Lab</div><div class="lab-spec">iOS &amp; Android test devices · Flutter &amp; React Native · Xcode &amp; Android Studio</div></div>
        <div class="lab-card sr"><div class="lab-icon">🎮</div><div class="lab-name">AR/VR Innovation Hub</div><div class="lab-spec">Meta Quest 3 · HoloLens 2 · Unity &amp; Unreal Engine · Spatial computing rigs</div></div>
        <div class="lab-card sr"><div class="lab-icon">💻</div><div class="lab-name">Software Engineering Lab</div><div class="lab-spec">120 nodes · High-speed LAN · Git CI/CD · Agile project management suites</div></div>
    </div>
</section>

<?php luxuryFooter(); ?>
</body>
</html>

