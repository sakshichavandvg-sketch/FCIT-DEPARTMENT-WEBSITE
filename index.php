<?php
// DB and site settings are now loaded automatically via theme.php
require_once 'theme.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php luxuryHead('FCIT — Faculty of Computing & Information Technology'); ?>
<style>
/* ── HERO LAYOUT ── */
.hero {
    min-height: 100vh;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 60px;
    padding: 180px 80px 100px;
    overflow: hidden;
}
.hero-bg {
    position: absolute; inset: 0;
    background:
        radial-gradient(ellipse 80% 60% at 70% 40%, rgba(30,42,69,0.8) 0%, transparent 70%),
        linear-gradient(160deg, #0C0F1A 0%, #111827 50%, #1a1f35 100%);
}
.hero-bg::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(212,168,83,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(212,168,83,0.05) 1px, transparent 1px);
    background-size: 60px 60px;
    mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black, transparent);
    -webkit-mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black, transparent);
}
.hero-bg::after {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 50% 50% at 75% 30%, rgba(212,168,83,0.12) 0%, transparent 60%);
    animation: pulse 4s ease-in-out infinite alternate;
}
.hero-content {
    position: relative; z-index: 2;
    max-width: 520px; flex: 1;
    animation: heroReveal 1s ease both;
}
.hero-content h1 {
    font-family: var(--font-heading);
    font-size: clamp(3rem, 6vw, 5.2rem);
    font-weight: 300; line-height: 1.08;
    letter-spacing: -1px; color: var(--white);
    margin-bottom: 24px;
    animation: heroReveal 1s 0.15s ease both;
}
.hero-content h1 em  { font-style: italic; color: var(--gold); font-weight: 300; }
.hero-content h1 strong { font-weight: 700; display: block; }

/* ── HERO RIGHT ── */
.hero-right {
    position: relative;
    z-index: 2;
    width: 420px;
    flex-shrink: 0;
    animation: heroReveal 1s 0.5s ease both;
}

/* ── TERMINAL ── */
.term-wrap {
    background: #0d1117;
    border: 1px solid rgba(212,168,83,0.2);
    border-radius: 14px;
    overflow: hidden;
    position: relative;
    box-shadow:
        0 0 0 1px rgba(255,255,255,0.04),
        0 32px 80px rgba(0,0,0,0.8),
        0 0 60px rgba(212,168,83,0.07);
    font-family: 'JetBrains Mono','Fira Code','Courier New', monospace;
}
.term-wrap::after {
    content: '';
    position: absolute; inset: 0;
    background: repeating-linear-gradient(
        0deg, transparent, transparent 2px,
        rgba(255,255,255,0.013) 2px, rgba(255,255,255,0.013) 4px
    );
    pointer-events: none; z-index: 10;
    border-radius: 14px;
}
.term-titlebar {
    background: #161b22;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    padding: 10px 16px;
    display: flex; align-items: center; gap: 10px;
}
.term-dots { display: flex; gap: 6px; }
.term-dot  { width: 12px; height: 12px; border-radius: 50%; }
.term-dot-r { background: #ff5f57; box-shadow: 0 0 5px rgba(255,95,87,.5); }
.term-dot-y { background: #febc2e; box-shadow: 0 0 5px rgba(254,188,46,.5); }
.term-dot-g { background: #28c840; box-shadow: 0 0 5px rgba(40,200,64,.5); }
.term-title-center {
    flex: 1; display: flex; align-items: center;
    justify-content: center; gap: 6px;
}
.term-title-text { font-size: 0.7rem; color: rgba(255,255,255,0.35); letter-spacing: 0.5px; }
.term-live { display: flex; align-items: center; gap: 5px; }
.term-live-dot {
    width: 6px; height: 6px; background: #28c840;
    border-radius: 50%;
    box-shadow: 0 0 6px rgba(40,200,64,0.9);
    animation: livePulse 1.8s ease-in-out infinite;
}
@keyframes livePulse {
    0%,100% { opacity:1; transform:scale(1); }
    50%      { opacity:0.3; transform:scale(0.6); }
}
.term-live-label { font-size: 0.58rem; color: #28c840; font-weight: 700; letter-spacing: 1.5px; }
.term-tabs {
    background: #0d1117;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    padding: 0 14px;
    display: flex; align-items: center; gap: 2px;
}
.term-tab {
    font-size: 0.68rem; color: rgba(255,255,255,0.28);
    padding: 6px 14px; cursor: pointer;
    border-bottom: 2px solid transparent;
    transition: all 0.2s;
    font-family: inherit;
}
.term-tab.on {
    color: var(--amber);
    border-bottom-color: var(--gold);
    background: rgba(212,168,83,0.07);
    border-radius: 4px 4px 0 0;
}
.term-tab-plus { font-size: 0.78rem; color: rgba(255,255,255,0.18); padding: 4px 8px; cursor: pointer; }
.term-body {
    padding: 14px 18px 10px;
    min-height: 240px;
    max-height: 300px;
    overflow: hidden;
    position: relative; z-index: 2;
}
.tl {
    display: block;
    font-size: 0.76rem;
    line-height: 1.8;
    white-space: pre;
    opacity: 0;
    transform: translateY(3px);
    animation: tlIn 0.18s ease forwards;
}
@keyframes tlIn { to { opacity:1; transform:translateY(0); } }
.tl-blank { opacity: 1 !important; transform: none !important; line-height: 0.6; }
.t-ps1   { color: #28c840; font-weight: 700; }
.t-path  { color: #60a5fa; font-weight: 600; }
.t-sep   { color: rgba(255,255,255,0.25); }
.t-dol   { color: rgba(255,255,255,0.3); margin-right: 6px; }
.t-cmd   { color: #f8f8f2; font-weight: 600; }
.t-flag  { color: #bd93f9; }
.t-str   { color: var(--amber); }
.t-num   { color: #ff79c6; }
.t-out   { color: rgba(255,255,255,0.4); display:block; padding-left:18px; }
.t-ok    { color: #28c840; display:block; padding-left:18px; }
.t-info  { color: #60a5fa; display:block; padding-left:18px; }
.t-warn  { color: var(--amber); display:block; padding-left:18px; font-weight:600; }
.t-gold  { color: var(--gold); display:block; padding-left:18px; font-weight:600; }
.t-prog-wrap { display:block; padding-left:18px; margin: 1px 0; }
.t-prog-inner { display:inline-flex; align-items:center; gap:10px; }
.t-prog-track { width: 110px; height: 5px; background: rgba(255,255,255,0.08); border-radius: 3px; overflow:hidden; }
.t-prog-fill  { height: 100%; background: linear-gradient(90deg, var(--gold), var(--amber)); border-radius: 3px; width: 0%; transition: width 0.5s ease; }
.t-prog-lbl   { font-size: 0.66rem; color: rgba(255,255,255,0.45); min-width:30px; }
.t-cursor {
    display: inline-block;
    width: 7px; height: 14px;
    background: var(--gold);
    margin-left: 1px;
    vertical-align: middle;
    position: relative; top: -1px;
    border-radius: 1px;
    box-shadow: 0 0 8px rgba(212,168,83,0.7);
    animation: tBlink 1s step-end infinite;
}
@keyframes tBlink { 0%,100%{opacity:1} 50%{opacity:0} }
.term-statusbar {
    background: #161b22;
    border-top: 1px solid rgba(255,255,255,0.06);
    padding: 5px 16px;
    display: flex; align-items: center; gap: 8px;
    font-family: inherit; position: relative; z-index: 2;
}
.tsb      { font-size: 0.6rem; color: rgba(255,255,255,0.28); }
.tsb-gold { font-size: 0.6rem; color: var(--amber); font-weight: 700; }
.tsb-ok   { font-size: 0.6rem; color: #28c840; }
.tsb-sep  { font-size: 0.6rem; color: rgba(255,255,255,0.12); }
.tsb-r    { font-size: 0.6rem; color: rgba(255,255,255,0.18); margin-left: auto; }

@media(max-width:1200px){ .hero-right{ width:380px; } }
@media(max-width:1024px){ .hero-right{ display:none; } }
</style>
</head>
<body>
<?php luxuryNav('home'); ?>

<!-- ═══════ HERO ═══════ -->
<div class="hero">
    <div class="hero-bg"></div>
    <div class="orb orb1"></div>
    <div class="orb orb2"></div>
    <div class="orb orb3"></div>

    <!-- LEFT: text content -->
    <div class="hero-content">
        <div class="hero-chip">
            <div class="chip-dot"></div>
            <?= s('hero_chip', $s, 'Admissions Open — Batch 2025–26') ?>
        </div>
        <h1>
            <em><?= s('hero_title_em', $s, 'Where Curious Minds') ?></em>
            <strong><?= s('hero_title_bold', $s, 'Shape the Future') ?></strong>
        </h1>
        <p class="hero-sub"><?= s('hero_subtitle', $s, 'FCIT is a centre of excellence in computing education.') ?></p>
        <div class="hero-actions">
            <a href="uploads/gallery/tour.mp4" class="btn-ghost">Take a Tour</a>
        </div>
    </div>

    <!-- RIGHT: terminal -->
    <div class="hero-right">
        <div class="term-wrap">
            <div class="term-titlebar">
                <div class="term-dots">
                    <span class="term-dot term-dot-r"></span>
                    <span class="term-dot term-dot-y"></span>
                    <span class="term-dot term-dot-g"></span>
                </div>
                <div class="term-title-center">
                    <span class="term-title-text">fcit@university: ~/portal</span>
                </div>
                <div class="term-live">
                    <span class="term-live-dot"></span>
                    <span class="term-live-label">LIVE</span>
                </div>
            </div>
            <div class="term-tabs">
                <div class="term-tab on">bash</div>
                <div class="term-tab">ssh</div>
                <div class="term-tab">logs</div>
                <span class="term-tab-plus">＋</span>
            </div>
            <div class="term-body" id="termBody"></div>
            <div class="term-statusbar">
                <span class="tsb-gold">⎇ main</span>
                <span class="tsb-sep">·</span>
                <span class="tsb">node v20.11</span>
                <span class="tsb-sep">·</span>
                <span class="tsb">python 3.12</span>
                <span class="tsb-sep">·</span>
                <span class="tsb-ok">✓ env ready</span>
                <span class="tsb-r">UTF-8 · 120×30</span>
            </div>
        </div>
    </div>
</div>

<!-- ═══════ STATS BAR ═══════ -->
<div class="stats-bar">
    <div class="stat-cell"><div class="stat-cell-icon">👨‍💻</div><div class="stat-cell-val"><?= s('stat_students', $s, '800+') ?></div><div class="stat-cell-lbl">Active Students</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🚀</div><div class="stat-cell-val"><?= s('stat_placement', $s, '95%') ?></div><div class="stat-cell-lbl">Placement Rate</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🎓</div><div class="stat-cell-val"><?= s('stat_faculty', $s, '48') ?></div><div class="stat-cell-lbl">Expert Faculty</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🤝</div><div class="stat-cell-val"><?= s('stat_partners', $s, '80+') ?></div><div class="stat-cell-lbl">Industry Partners</div></div>
</div>

<!-- ═══════ ABOUT STRIP ═══════ -->
<?php 
$stats_bg = s('stats_bg', $s);
$stats_style = $stats_bg ? "background: linear-gradient(rgba(12,15,26,0.85), rgba(12,15,26,0.85)), url('$stats_bg'); background-size: cover; background-position: center;" : "";
?>
<div class="about-strip" style="<?= $stats_style ?>">
    <div class="about-left">
        <div class="eyebrow">Our Story</div>
        <h2 class="sec-title">
            <em><?= s('about_heading_em', $s, 'A Legacy of') ?></em><br>
            <?= s('about_heading_bold', $s, 'Excellence') ?>
        </h2>
        <div class="gold-line"></div>
        <p><?= s('about_para1', $s) ?></p>
        <p><?= s('about_para2', $s) ?></p>
        <p><?= s('about_para3', $s) ?></p>
        <a href="uploads/gallery/tour.mp4" class="btn-gold" style="margin-top:12px;">Our Story →</a>
    </div>
    <div class="about-right">
        <div><div class="big-num"><?= s('alumni_count', $s, '5000+') ?></div><div class="num-label">Alumni Network</div></div>
        <div><div class="big-num"><?= s('stat_faculty', $s, '48') ?></div><div class="num-label">Expert Faculty</div></div>
        <div><div class="big-num"><?= s('est_year', $s, '2001') ?></div><div class="num-label">Est. Year</div></div>
        <div><div class="big-num"><?= s('stat_placement', $s, '95%') ?></div><div class="num-label">Placement Rate</div></div>
    </div>
</div>

<!-- ═══════ PROGRAMS ═══════ -->


<!-- ═══════ FEATURED / NEWS ═══════ -->
<div class="featured">
    <div class="feat-left">
        <div class="eyebrow">Why Choose FCIT</div>
        <h2 class="sec-title">A Department That<br><em>Goes Beyond</em><br>Classrooms</h2>
        <div class="gold-line"></div>
        <ul class="feat-list">
            <li>To disseminate knowledge and conduct research in computer application with learner centric approach</li>
            <li>To teach skills such as critical thinking, creativity and innovation, collaboration, communication, technical and digital, flexibility and adaptability, cultural values, and leadership and responsibility</li>
            <li>To develop global citizens by educating students on emotional, physical, social, economic, environmental, spiritual dimensions of human growth in addition to intellectual pursuits</li>
            <li>To address real-world challenges and to establish the groundwork for entrepreneurship and lifelong learning</li>   
        </ul>
        
    </div>
    <div class="feat-right">
        <div style="margin-bottom:8px;color:rgba(255,255,255,0.3);font-size:0.72rem;letter-spacing:2px;text-transform:uppercase;font-weight:700;">Latest News &amp; Events</div>
        <div class="news-item sr"><span class="tag tag-event">Event</span><div class="news-title">National Hackathon 2025 — Registrations Now Open</div><div class="news-date">Feb 20, 2025</div></div>
        <div class="news-item sr"><span class="tag tag-placement">Placement</span><div class="news-title">Google, Microsoft &amp; Amazon to Recruit from Spring Drive 2025</div><div class="news-date">Feb 18, 2025</div></div>
        <div class="news-item sr"><span class="tag tag-research">Research</span><div class="news-title">FCIT AI Lab's Paper Accepted at NeurIPS 2025</div><div class="news-date">Feb 15, 2025</div></div>
        <div class="news-item sr"><span class="tag tag-notice">Notice</span><div class="news-title">MCA Semester IV Exam Schedule Released on Student Portal</div><div class="news-date">Feb 10, 2025</div></div>
    </div>
</div>

<!-- ═══════ SPECIALIZATIONS ═══════ -->
<section style="background:var(--ink);">
    <div style="text-align:center;margin-bottom:48px;">
        <div class="eyebrow">Areas of Expertise</div>
        <h2 class="sec-title">Explore Our <em>Specializations</em></h2>
        <div class="gold-line" style="margin:12px auto;"></div>
    </div>
    <div class="dept-grid">
        <div class="dept-card sr"><div class="dept-icon">🤖</div><h4>Artificial Intelligence &amp; ML</h4><p>Neural networks, NLP, computer vision, and production AI systems with real-world deployments.</p><span class="dept-link">Explore →</span></div>
        <div class="dept-card sr"><div class="dept-icon">🔐</div><h4>Cybersecurity</h4><p>Ethical hacking, penetration testing, cryptography, and enterprise security architecture.</p><span class="dept-link">Explore →</span></div>
        <div class="dept-card sr"><div class="dept-icon">☁️</div><h4>Cloud &amp; DevOps</h4><p>AWS, Azure, GCP, Docker, Kubernetes, and modern CI/CD engineering at scale.</p><span class="dept-link">Explore →</span></div>
        <div class="dept-card sr"><div class="dept-icon">📊</div><h4>Data Science</h4><p>Statistical modelling, big data engineering, BI dashboards, and advanced analytics.</p><span class="dept-link">Explore →</span></div>
        <div class="dept-card sr"><div class="dept-icon">🌐</div><h4>Full-Stack Development</h4><p>MERN/MEAN, Next.js, PostgreSQL, GraphQL, microservices, and modern web architecture.</p><span class="dept-link">Explore →</span></div>
        <div class="dept-card sr"><div class="dept-icon">📱</div><h4>Mobile Development</h4><p>Flutter, React Native, iOS &amp; Android native and cross-platform engineering.</p><span class="dept-link">Explore →</span></div>
        <div class="dept-card sr"><div class="dept-icon">🔬</div><h4>Research &amp; Innovation</h4><p>Cutting-edge interdisciplinary research with publication support and conference funding.</p><span class="dept-link">Explore →</span></div>
        <div class="dept-card sr"><div class="dept-icon">⛓️</div><h4>Blockchain &amp; Web3</h4><p>Smart contracts, Solidity, DeFi platforms, NFT ecosystems, and decentralised applications.</p><span class="dept-link">Explore →</span></div>
    </div>
</section>

<!-- ═══════ TESTIMONIALS ═══════ -->


<!-- ═══════ PLACEMENTS ═══════ -->
<section class="placement-sec">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:44px;">
        <div>
            <div class="eyebrow">Career Outcomes</div>
            <h2 class="sec-title">Top <em>Recruiters</em></h2>
            <div class="gold-line" style="margin-bottom:0;"></div>
        </div>
        <div style="text-align:right;">
            <div style="font-family:var(--font-heading);font-size:3.5rem;font-weight:700;color:var(--gold);line-height:1;">35%</div>
            <div style="font-size:0.8rem;color:var(--muted);">Overall Placement Rate</div>
            <div style="font-size:0.75rem;color:var(--gold);font-weight:700;margin-top:6px;">₹7 LPA  Package</div>
        </div>
    </div>
    <div class="placement-grid">
        <div class="place-card sr"><div class="place-company">BCA</div><div class="place-role">48 Students(2025 batch)</div><div class="place-pkg">₹4-6 LPA</div></div>
        <div class="place-card sr"><div class="place-company">MCA</div><div class="place-role">34 Students(2025 batch)</div><div class="place-pkg">₹4-6 LPA</div></div>
        <div class="place-card sr"><div class="place-company">BCA</div><div class="place-role">31 Students(2026 ongoing)</div><div class="place-pkg">₹7 LPA</div></div>
        <div class="place-card sr"><div class="place-company">MCA</div><div class="place-role">6 Students(2026 ongoing)</div><div class="place-pkg">₹7 LPA</div></div> 
    </div>
</section>

<!-- ═══════ TERMINAL JS ═══════ -->
<script>
(function(){
    var body = document.getElementById('termBody');
    if(!body) return;

    function makeLine(html, cls){
        var d = document.createElement('div');
        d.className = 'tl' + (cls ? ' '+cls : '');
        d.innerHTML = html;
        return d;
    }

    function makeProgress(id){
        return '<span class="t-prog-wrap"><span class="t-prog-inner">'
             + '<span class="t-prog-track"><span class="t-prog-fill" id="'+id+'"></span></span>'
             + '<span class="t-prog-lbl" id="'+id+'l">0%</span>'
             + '</span></span>';
    }

    function animProg(id, duration){
        var fill = document.getElementById(id);
        var lbl  = document.getElementById(id+'l');
        if(!fill) return;
        var pct = 0;
        var step = Math.ceil(100 / (duration / 30));
        var iv = setInterval(function(){
            pct = Math.min(100, pct + step);
            fill.style.width = pct + '%';
            lbl.textContent  = pct + '%';
            if(pct >= 100) clearInterval(iv);
        }, 30);
    }

    var P = '<span class="t-ps1">fcit</span>'
          + '<span class="t-sep">@</span>'
          + '<span class="t-ps1">university</span>'
          + '<span class="t-sep">:</span>'
          + '<span class="t-path">~/portal</span>'
          + '<span class="t-dol"> $ </span>';

    var SEQ = [
        [0,    '<span class="t-info">  FCIT Academic Shell v3.0  ·  2025-26</span>'],
        [200,  '<span class="t-out">  Type help to list commands</span>'],
        [350,  '', 'tl-blank'],
        [450,  P + '<span class="t-cmd">git</span> <span class="t-flag">status</span>'],
        [750,  '<span class="t-ok">  ✓  On branch <strong>main</strong>  ·  up to date</span>'],
        [900,  '', 'tl-blank'],
        [1000, P + '<span class="t-cmd">node</span> <span class="t-str">placements.js</span> <span class="t-flag">--batch=</span><span class="t-num">2025</span>'],
        [1280, '<span class="t-info">  ⠿  Loading placement data...</span>'],
        [1420, makeProgress('pb1')],
        [1500, '<span class="t-gold">  🏆  Highest CTC   →  ₹7 LPA  (Google)</span>'],
        [1640, '<span class="t-gold">  📊  Avg CTC       →  ₹2-4 LPA</span>'],
        [1780, '<span class="t-gold">  🚀  Placed        →  700 students</span>'],
        [1920, '<span class="t-ok">  ✓  Placement rate: <strong>35%</strong>  ·  batch 2025</span>'],
        [2080, '', 'tl-blank'],
        [2180, P + '<span class="t-cmd">python3</span> <span class="t-str">research.py</span> <span class="t-flag">--fetch</span>'],
        [2440, '<span class="t-info">  ⠿  Querying arXiv · IEEE · ACM...</span>'],
        [2620, '<span class="t-out">  [NeurIPS 2025]  Anomaly Detection in IoT Networks</span>'],
        [2760, '<span class="t-out">  [IEEE Trans.]   Federated Learning · Medical Imaging</span>'],
        [2900, '<span class="t-out">  [ACM CCS 2024]  Quantum-Resistant Key Exchange</span>'],
        [3040, '<span class="t-ok">  ✓  50+ papers  ·  20 faculty  ·  3 labs</span>'],
        [3200, '', 'tl-blank'],
        [3300, P + '<span class="t-cmd">fcit</span> <span class="t-flag">--admissions</span> <span class="t-flag">--batch=</span><span class="t-num">2025-26</span>'],
        [3540, '<span class="t-warn">  ◆  MCA   60 seats   →  OPEN</span>'],
        [3660, '<span class="t-warn">  ◆  BCA   60 seats   →  OPEN</span>'],
        [3780, '<span class="t-warn">  ◆  Ph.D  10 seats   →  Rolling</span>'],
        [3940, '', 'tl-blank'],
        [4040, P + '<span class="t-cursor" id="tc"></span>'],
    ];

    var TOTAL = 4040 + 3200;

    function runSeq(offset){
        SEQ.forEach(function(item){
            var delay = (offset || 0) + item[0];
            setTimeout(function(){
                var el = makeLine(item[1], item[2] || '');
                body.appendChild(el);
                body.scrollTop = body.scrollHeight;
                if(item[1] && item[1].indexOf('pb1') !== -1){
                    setTimeout(function(){ animProg('pb1', 700); }, 60);
                }
            }, delay);
        });
    }

    function fadeAndRestart(){
        setTimeout(function(){
            var lines = body.querySelectorAll('.tl');
            lines.forEach(function(l, i){
                setTimeout(function(){
                    l.style.transition = 'opacity 0.25s';
                    l.style.opacity = '0';
                }, i * 15);
            });
            setTimeout(function(){
                body.innerHTML = '';
                runSeq(0);
                fadeAndRestart();
            }, lines.length * 15 + 500);
        }, TOTAL);
    }

    runSeq(600);
    fadeAndRestart();
})();
</script>

<?php luxuryFooter(); ?>
</body>
</html>