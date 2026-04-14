<?php require_once 'theme.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head><?php luxuryHead('Academics — FCIT'); ?></head>
<body>
<?php luxuryNav('academics'); ?>

<div class="page-hero">
    <div class="page-hero-bg"></div>
    <div class="orb orb1"></div><div class="orb orb3"></div>
    <div class="page-hero-content">
        <div class="breadcrumb"><a href="index.php">FCIT Home</a><span>›</span><span style="color:var(--gold);">Academics</span></div>
        <div class="hero-chip"><div class="chip-dot"></div>MCA Programme — AICTE &amp; NAAC Approved</div>
        <h1><em>Academic</em><strong>Programs &amp; Curriculum</strong></h1>
        <p class="page-hero-sub">A rigorous, industry-aligned curriculum that evolves with technology — crafted alongside Google, Microsoft, and Amazon to ensure every graduate is future-ready.</p>
        <div class="page-hero-actions">
            <a href="contact.php" class="btn-gold">Apply Now →</a>
            <a href="#curriculum" class="btn-ghost">View Curriculum</a>
        </div>
    </div>
</div>

<!-- STATS BAR -->
<div class="stats-bar">
    <div class="stat-cell"><div class="stat-cell-icon">📚</div><div class="stat-cell-val">4</div><div class="stat-cell-lbl">Semesters</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🧑‍🏫</div><div class="stat-cell-val">48</div><div class="stat-cell-lbl">Faculty</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🏭</div><div class="stat-cell-val">80+</div><div class="stat-cell-lbl">Industry Partners</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🎯</div><div class="stat-cell-val">95%</div><div class="stat-cell-lbl">Placement Rate</div></div>
</div>

<!-- PROGRAMS -->
<section style="background:var(--ink);">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:48px;">
        <div>
            <div class="eyebrow">Degrees Offered</div>
            <h2 class="sec-title">Programs <em>Built</em><br>for the Future</h2>
        </div>
        <a href="contact.php" class="btn-ghost">Apply Now →</a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1px;background:rgba(255,255,255,0.06);border-radius:16px;overflow:hidden;">
        <div class="prog-card sr">
            <div class="prog-arrow">→</div>
            <span class="prog-level">Postgraduate</span>
            <h3>Master of Computer Applications (MCA)</h3>
            <p>An advanced 2-year programme covering enterprise software, AI/ML, cybersecurity, and cloud-native development with mandatory industry internship in Semester IV.</p>
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px;">
                <span class="course-badge badge-core">Advanced AI/ML</span>
                <span class="course-badge badge-elec">Cybersecurity</span>
                <span class="course-badge badge-lab">Enterprise Systems</span>
                <span class="course-badge badge-core">Internship</span>
            </div>
            <div class="prog-meta">⏱ <strong>2 Years</strong> &nbsp;|&nbsp; 👥 <strong>60 Seats</strong> &nbsp;|&nbsp; 📅 <strong>July Intake</strong></div>
        </div>
        <div class="prog-card sr">
            <div class="prog-arrow">→</div>
            <span class="prog-level">Research</span>
            <h3>Ph.D. in Computer Science &amp; Applications</h3>
            <p>A rigorous doctoral programme with full research fellowship support, international conference funding, and collaboration with leading global universities and R&D labs.</p>
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px;">
                <span class="course-badge badge-core">Research Fellowship</span>
                <span class="course-badge badge-elec">Publication Support</span>
                <span class="course-badge badge-lab">Industry Collab</span>
            </div>
            <div class="prog-meta">⏱ <strong>3–5 Years</strong> &nbsp;|&nbsp; 👥 <strong>10 Seats</strong> &nbsp;|&nbsp; 📅 <strong>Rolling Admission</strong></div>
        </div>
    </div>
</section>

<!-- CURRICULUM TABS -->
<section id="curriculum" style="background:var(--deep);">
    <div style="margin-bottom:40px;">
        <div class="eyebrow">MCA Curriculum</div>
        <h2 class="sec-title">Semester-wise <em>Course Structure</em></h2>
        <div class="gold-line"></div>
    </div>

    <div class="tab-row">
        <button class="tab-btn active" onclick="showTab('s1',this)">Semester I</button>
        <button class="tab-btn" onclick="showTab('s2',this)">Semester II</button>
        <button class="tab-btn" onclick="showTab('s3',this)">Semester III</button>
        <button class="tab-btn" onclick="showTab('s4',this)">Semester IV</button>
    </div>

    <div id="s1" class="tab-panel active">
        <table class="course-table">
            <thead><tr><th>Code</th><th>Course Name</th><th>Type</th><th>Credits</th></tr></thead>
            <tbody>
                <tr><td>MCA101</td><td>Advanced Programming with Python</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA102</td><td>Data Structures &amp; Algorithms</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA103</td><td>Database Management Systems</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA104</td><td>Operating Systems &amp; Architecture</td><td><span class="course-badge badge-core">Core</span></td><td>3</td></tr>
                <tr><td>MCA105</td><td>Mathematics for Computing</td><td><span class="course-badge badge-core">Core</span></td><td>3</td></tr>
                <tr><td>MCA106</td><td>Programming Lab (Python &amp; DSA)</td><td><span class="course-badge badge-lab">Lab</span></td><td>2</td></tr>
            </tbody>
        </table>
    </div>
    <div id="s2" class="tab-panel">
        <table class="course-table">
            <thead><tr><th>Code</th><th>Course Name</th><th>Type</th><th>Credits</th></tr></thead>
            <tbody>
                <tr><td>MCA201</td><td>Computer Networks &amp; Protocols</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA202</td><td>Web Technologies &amp; Full-Stack Dev</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA203</td><td>Software Engineering &amp; Agile</td><td><span class="course-badge badge-core">Core</span></td><td>3</td></tr>
                <tr><td>MCA204</td><td>Machine Learning Fundamentals</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>MCA205</td><td>Cybersecurity Essentials</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>MCA206</td><td>Full-Stack Dev Lab</td><td><span class="course-badge badge-lab">Lab</span></td><td>2</td></tr>
            </tbody>
        </table>
    </div>
    <div id="s3" class="tab-panel">
        <table class="course-table">
            <thead><tr><th>Code</th><th>Course Name</th><th>Type</th><th>Credits</th></tr></thead>
            <tbody>
                <tr><td>MCA301</td><td>Advanced AI &amp; Deep Learning</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA302</td><td>Cloud Computing &amp; DevOps</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA303</td><td>Big Data Analytics</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>MCA304</td><td>Mobile App Development</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>MCA305</td><td>Research Methodology</td><td><span class="course-badge badge-core">Core</span></td><td>2</td></tr>
                <tr><td>MCA306</td><td>Cloud &amp; AI Lab</td><td><span class="course-badge badge-lab">Lab</span></td><td>2</td></tr>
            </tbody>
        </table>
    </div>
    <div id="s4" class="tab-panel">
        <table class="course-table">
            <thead><tr><th>Code</th><th>Course Name</th><th>Type</th><th>Credits</th></tr></thead>
            <tbody>
                <tr><td>MCA401</td><td>Industry Internship (6 Months)</td><td><span class="course-badge badge-lab">Mandatory</span></td><td>12</td></tr>
                <tr><td>MCA402</td><td>Major Project &amp; Dissertation</td><td><span class="course-badge badge-core">Core</span></td><td>8</td></tr>
                <tr><td>MCA403</td><td>Entrepreneurship &amp; Innovation</td><td><span class="course-badge badge-elec">Elective</span></td><td>2</td></tr>
                <tr><td>MCA404</td><td>Professional Ethics &amp; IPR</td><td><span class="course-badge badge-core">Core</span></td><td>2</td></tr>
            </tbody>
        </table>
    </div>
</section>

<!-- SPECIALIZATIONS -->
<section class="spec-sec" style="padding:100px 80px;">
    <div style="text-align:center;margin-bottom:48px;">
        <div class="eyebrow">Areas of Expertise</div>
        <h2 class="sec-title">Choose Your <em>Tech Superpower</em></h2>
        <div class="gold-line" style="margin:12px auto;"></div>
    </div>
    <div class="spec-grid">
        <div class="spec-card sr"><div class="spec-icon">🤖</div><div class="spec-name">AI &amp; Machine Learning</div><div class="spec-desc">Neural networks, NLP, computer vision, and applied ML systems for real-world deployments.</div></div>
        <div class="spec-card sr"><div class="spec-icon">🔐</div><div class="spec-name">Cybersecurity</div><div class="spec-desc">Penetration testing, cryptography, and enterprise security architecture across domains.</div></div>
        <div class="spec-card sr"><div class="spec-icon">☁️</div><div class="spec-name">Cloud &amp; DevOps</div><div class="spec-desc">AWS, Azure, GCP, Docker, Kubernetes, and CI/CD pipeline mastery at enterprise scale.</div></div>
        <div class="spec-card sr"><div class="spec-icon">🌐</div><div class="spec-name">Full-Stack Development</div><div class="spec-desc">MERN/MEAN, Next.js, GraphQL, PostgreSQL, and modern microservices architecture.</div></div>
        <div class="spec-card sr"><div class="spec-icon">📊</div><div class="spec-name">Data Science</div><div class="spec-desc">Statistical modelling, BI dashboards, big data engineering, and data visualisation.</div></div>
        <div class="spec-card sr"><div class="spec-icon">📱</div><div class="spec-name">Mobile Development</div><div class="spec-desc">Flutter, React Native, iOS &amp; Android native development and cross-platform apps.</div></div>
        <div class="spec-card sr"><div class="spec-icon">🎮</div><div class="spec-name">Game Dev &amp; AR/VR</div><div class="spec-desc">Unity, Unreal Engine, Meta Quest, HoloLens, and immersive experience design.</div></div>
        <div class="spec-card sr"><div class="spec-icon">⛓️</div><div class="spec-name">Blockchain &amp; Web3</div><div class="spec-desc">Smart contracts, Solidity, DeFi platforms, and decentralised application development.</div></div>
    </div>
</section>

<script>
function showTab(id, btn) {
    document.querySelectorAll('.tab-panel').forEach(p=>p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    btn.classList.add('active');
}
</script>

<?php luxuryFooter(); ?>
</body>
</html>
