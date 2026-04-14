<?php 
require_once 'theme.php'; 
require_once 'config/db.php';

// Fetch SCA settings
$sca = [];
$res_sca = $conn->query("SELECT skey, svalue FROM sca_settings");
if ($res_sca) {
    while ($row = $res_sca->fetch_assoc()) $sca[$row['skey']] = $row['svalue'];
}
$sca_defaults = [
    'hod_name' => 'Dr. H. Prakash',
    'hod_title' => 'Professor & HOD, School of Computer Applications',
    'hod_quote' => 'We don\'t just teach code — we build engineers who ship products, lead teams, and change industries.',
    'hod_initials' => 'HP',
    'hod_image' => '',
    'about_heading' => 'Bridging Ideas & Real-World Code',
    'about_para1' => 'The School of Computer Applications is FCIT\'s flagship school for application-layer computing.',
    'about_para2' => 'Our MCA programme is the cornerstone of SCA.',
    'about_para3' => 'We work directly with Google, Microsoft, Amazon, and TCS.',
];
foreach($sca_defaults as $k=>$v) if(!isset($sca[$k])) $sca[$k] = $v;

$sca_degrees = [];
$res_deg = $conn->query("SELECT * FROM degree_programs WHERE school='SCA' ORDER BY id ASC");
while ($row = $res_deg->fetch_assoc()) $sca_degrees[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head><?php luxuryHead('SCA — School of Computer Applications | FCIT'); ?></head>
<body>
<?php luxuryNav(''); ?>

<!-- HERO -->
<div class="page-hero">
    <div class="page-hero-bg"></div>
    <div class="orb orb1"></div><div class="orb orb3"></div>
    <div class="page-hero-content">
        <div class="breadcrumb">
            <a href="index.php">FCIT Home</a><span>›</span>
            <a href="about.php">About</a><span>›</span>
            <span style="color:var(--gold);">School of Computer Applications</span>
        </div>
        <div class="hero-chip"><div class="chip-dot"></div>MCA · BCA · Ph.D — AICTE &amp; NAAC Approved</div>
        <h1><em>School of</em><strong>Computer Applications</strong></h1>
        <p class="page-hero-sub">School of Computing Applications (SCA) will have a transformative impact on society through continual innovation in computer Application education, research, skill development, creativity, and entrepreneurship.</p>
        <div class="page-hero-actions">
            <a href="contact.php" class="btn-gold">Apply to SCA →</a>
            <a href="uploads/courses/curriculum.pdf" class="btn-ghost">View Curriculum</a>
        </div>
    </div>
    <div class="hod-float">
        <div class="hod-avatar">
            <?php if(!empty($sca['hod_image'])): ?>
                <img src="<?= htmlspecialchars($sca['hod_image']) ?>" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
            <?php else: ?>
                <?= htmlspecialchars($sca['hod_initials']) ?>
            <?php endif; ?>
        </div>
        <div class="hod-tag">Head of Department</div>
        <div class="hod-name"><?= htmlspecialchars($sca['hod_name']) ?></div>
        <div class="hod-role"><?= htmlspecialchars($sca['hod_title']) ?></div>
        <div class="hod-quote-wrap">
            <p>"<?= htmlspecialchars($sca['hod_quote']) ?>"</p>
        </div>
    </div>
</div>

<!-- STATS BAR -->
<div class="stats-bar" style="grid-template-columns:repeat(6,1fr);">
    <div class="stat-cell"><div class="stat-cell-icon">👨‍💻</div><div class="stat-cell-val">700+</div><div class="stat-cell-lbl">Students</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🚀</div><div class="stat-cell-val">35%</div><div class="stat-cell-lbl">Placement Rate</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🎓</div><div class="stat-cell-val">20</div><div class="stat-cell-lbl">Faculty</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">💼</div><div class="stat-cell-val">₹7L</div><div class="stat-cell-lbl">Highest CTC</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🤝</div><div class="stat-cell-val">nil</div><div class="stat-cell-lbl">Industry Partners</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🏆</div><div class="stat-cell-val">20+</div><div class="stat-cell-lbl">Years of Excellence</div></div>
</div>

<!-- ABOUT STRIP -->
<div class="about-strip">
    <div class="about-left">
        <div class="eyebrow">About SCA</div>
        <h2 class="sec-title"><?= str_replace('&amp;', '&', htmlspecialchars($sca['about_heading'])) ?></h2>
        <div class="gold-line"></div>
        <p><?= htmlspecialchars($sca['about_para1']) ?></p>
        <p><?= htmlspecialchars($sca['about_para2']) ?></p>
        <p><?= htmlspecialchars($sca['about_para3']) ?></p>
        <a href="contact.php" class="btn-gold" style="margin-top:12px;">Apply for Admission →</a>
    </div>
    <div class="about-right">
        <div style="background: linear-gradient(rgba(17,24,39,0.8), rgba(17,24,39,0.9)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=400&fit=crop') center/cover;"><div class="big-num"><?= htmlspecialchars($sca['students_count']) ?></div><div class="num-label">Students Enrolled</div></div>
        <div style="background: linear-gradient(rgba(17,24,39,0.8), rgba(17,24,39,0.9)), url('https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?q=80&w=400&fit=crop') center/cover;"><div class="big-num"><?= htmlspecialchars($sca['est_year']) ?></div><div class="num-label">Est. Year</div></div>
        <div style="background: linear-gradient(rgba(17,24,39,0.8), rgba(17,24,39,0.9)), url('https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=400&fit=crop') center/cover;"><div class="big-num"><?= htmlspecialchars($sca['faculty_count']) ?></div><div class="num-label">Faculty Members</div></div>
        <div style="background: linear-gradient(rgba(17,24,39,0.8), rgba(17,24,39,0.9)), url('https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&w=400&fit=crop') center/cover;"><div class="big-num"><?= htmlspecialchars($sca['alumni_count']) ?></div><div class="num-label">Alumni Network</div></div>
    </div>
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
        <?php foreach($sca_degrees as $degree): ?>
        <div class="prog-card sr">
            <div class="prog-arrow">→</div>
            <span class="prog-level"><?= htmlspecialchars($degree['level']) ?></span>
            <h3><?= htmlspecialchars($degree['title']) ?></h3>
            <p><?= htmlspecialchars($degree['description']) ?></p>
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px;">
                <?php 
                $tags = explode('|', $degree['tags']);
                foreach($tags as $i => $tag): 
                    $cls = ($i % 3 === 0) ? 'badge-core' : (($i % 3 === 1) ? 'badge-elec' : 'badge-lab');
                ?>
                <span class="course-badge <?= $cls ?>"><?= htmlspecialchars(trim($tag)) ?></span>
                <?php endforeach; ?>
            </div>
            <div class="prog-meta" style="margin-bottom:16px;">⏱ <strong><?= htmlspecialchars($degree['duration']) ?></strong> &nbsp;|&nbsp; 👥 <strong><?= htmlspecialchars($degree['seats']) ?></strong> &nbsp;|&nbsp; 📅 <strong><?= htmlspecialchars($degree['intake']) ?></strong></div>
            <?php if(!empty($degree['doc_path'])): ?>
                <a href="<?= htmlspecialchars($degree['doc_path']) ?>" download class="btn-outline-dark" style="font-size:0.75rem; padding:8px 16px; border-color:rgba(212,168,83,0.3); color:var(--gold); border-radius:6px; background:rgba(212,168,83,0.05); text-decoration:none;"><i class="fas fa-download"></i> Download Course Doc</a>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- CURRICULUM TABS -->
<section id="curriculum" style="background:var(--deep);">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:40px;">
        <div>
            <div class="eyebrow">MCA Curriculum</div>
            <h2 class="sec-title">Semester-wise <em>Course Structure</em></h2>
            <div class="gold-line"></div>
        </div>
        <button class="btn-ghost" onclick="window.print()" style="margin-bottom:32px;">📥 Download PDF</button>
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
                <tr><td>MCA101</td><td>Problem Solving &amp; Python Programming</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA102</td><td>Data Structures &amp; Algorithms</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA103</td><td>Database Management Systems</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA104</td><td>Computer Organisation &amp; Operating Systems</td><td><span class="course-badge badge-core">Core</span></td><td>3</td></tr>
                <tr><td>MCA105</td><td>Mathematics for Computing</td><td><span class="course-badge badge-core">Core</span></td><td>3</td></tr>
                <tr><td>MCA106</td><td>Programming Lab (Python &amp; DSA)</td><td><span class="course-badge badge-lab">Lab</span></td><td>2</td></tr>
            </tbody>
        </table>
    </div>
    <div id="s2" class="tab-panel">
        <table class="course-table">
            <thead><tr><th>Code</th><th>Course Name</th><th>Type</th><th>Credits</th></tr></thead>
            <tbody>
                <tr><td>MCA201</td><td>Web Technologies &amp; Full-Stack Development</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA202</td><td>Advanced Java &amp; Spring Framework</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA203</td><td>Software Engineering &amp; Agile Practices</td><td><span class="course-badge badge-core">Core</span></td><td>3</td></tr>
                <tr><td>MCA204</td><td>Cloud Computing Fundamentals (AWS/Azure)</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>MCA205</td><td>Mobile Application Development</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>MCA206</td><td>Full-Stack Development Lab</td><td><span class="course-badge badge-lab">Lab</span></td><td>2</td></tr>
            </tbody>
        </table>
    </div>
    <div id="s3" class="tab-panel">
        <table class="course-table">
            <thead><tr><th>Code</th><th>Course Name</th><th>Type</th><th>Credits</th></tr></thead>
            <tbody>
                <tr><td>MCA301</td><td>Machine Learning &amp; Artificial Intelligence</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA302</td><td>Cybersecurity &amp; Ethical Hacking</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCA303</td><td>DevOps, Docker &amp; Kubernetes</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>MCA304</td><td>Big Data Analytics &amp; Spark</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>MCA305</td><td>Mini Project (Team Capstone)</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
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
                <tr><td>MCA403</td><td>Entrepreneurship &amp; Innovation Management</td><td><span class="course-badge badge-elec">Elective</span></td><td>2</td></tr>
                <tr><td>MCA404</td><td>Professional Ethics, Law &amp; IPR</td><td><span class="course-badge badge-core">Core</span></td><td>2</td></tr>
            </tbody>
        </table>
    </div>
</section>

<!-- SPECIALISATIONS -->
<section class="spec-sec" style="padding:100px 80px;">
    <div style="text-align:center;margin-bottom:48px;">
        <div class="eyebrow">What SCA Specialises In</div>
        <h2 class="sec-title">Our <em>Tech Superpowers</em></h2>
        <div class="gold-line" style="margin:12px auto;"></div>
    </div>
    <div class="spec-grid">
        <div class="spec-card sr"><div class="spec-icon">🤖</div><div class="spec-name">AI &amp; Machine Learning</div><div class="spec-desc">Neural networks, NLP, computer vision, and production ML deployments with TensorFlow and PyTorch.</div></div>
        <div class="spec-card sr"><div class="spec-icon">🔐</div><div class="spec-name">Cybersecurity &amp; Ethical Hacking</div><div class="spec-desc">Kali Linux, Metasploit, Wireshark, penetration testing, and CEH/OSCP certification pathways.</div></div>
        <div class="spec-card sr"><div class="spec-icon">☁️</div><div class="spec-name">Cloud &amp; DevOps Engineering</div><div class="spec-desc">AWS, Azure, GCP, Docker, Kubernetes, Terraform, and enterprise CI/CD pipeline design.</div></div>
        <div class="spec-card sr"><div class="spec-icon">🌐</div><div class="spec-name">Full-Stack Web Development</div><div class="spec-desc">MERN/MEAN, Next.js, GraphQL, PostgreSQL — students ship production apps, not just tutorials.</div></div>
        <div class="spec-card sr"><div class="spec-icon">📱</div><div class="spec-name">Mobile App Development</div><div class="spec-desc">Flutter, React Native, iOS &amp; Android native engineering with App Store and Play Store deployments.</div></div>
        <div class="spec-card sr"><div class="spec-icon">📊</div><div class="spec-name">Data Science &amp; Analytics</div><div class="spec-desc">Statistical modelling, Tableau, Power BI, Apache Spark, and real business datasets from partners.</div></div>
        <div class="spec-card sr"><div class="spec-icon">🎮</div><div class="spec-name">Game Dev &amp; AR/VR</div><div class="spec-desc">Unity, Unreal Engine, Meta Quest 3, HoloLens 2, and immersive product design.</div></div>
        <div class="spec-card sr"><div class="spec-icon">⛓️</div><div class="spec-name">Blockchain &amp; Web3</div><div class="spec-desc">Solidity, smart contracts, DeFi protocols, NFT platforms, and decentralised app architecture.</div></div>
    </div>
</section>

<!-- INDUSTRY INTEGRATION -->


<!-- LABS -->
<section class="labs-sec" style="padding:100px 80px;">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:44px;">
        <div>
            <div class="eyebrow">SCA Infrastructure</div>
            <h2 class="sec-title">World-Class <em>Labs</em><br>&amp; Facilities</h2>
        </div>
        <a href="contact.php" class="btn-ghost">Book a Lab Tour →</a>
    </div>
    <div class="labs-grid">
        <div class="lab-card sr"><div class="lab-icon">🖥️</div><div class="lab-name">AI &amp; Deep Learning Lab</div><div class="lab-spec">64 GPU-enabled workstations · NVIDIA A100 cluster · TensorFlow &amp; PyTorch pre-configured</div></div>
        <div class="lab-card sr"><div class="lab-icon">🔐</div><div class="lab-name">Cybersecurity Lab</div><div class="lab-spec">Live pentesting rigs · Kali Linux cluster · Wireshark &amp; Metasploit environments</div></div>
        <div class="lab-card sr"><div class="lab-icon">☁️</div><div class="lab-name">Cloud &amp; DevOps Studio</div><div class="lab-spec">AWS · Azure · GCP sandbox accounts · Kubernetes &amp; Terraform training environment</div></div>
        <div class="lab-card sr"><div class="lab-icon">📱</div><div class="lab-name">Mobile Development Lab</div><div class="lab-spec">30+ iOS &amp; Android test devices · Flutter &amp; React Native · Xcode &amp; Android Studio</div></div>
        <div class="lab-card sr"><div class="lab-icon">🎮</div><div class="lab-name">AR/VR Innovation Hub</div><div class="lab-spec">Meta Quest 3 headsets · HoloLens 2 · Unity &amp; Unreal Engine · Spatial computing rigs</div></div>
        <div class="lab-card sr"><div class="lab-icon">💻</div><div class="lab-name">Software Engineering Lab</div><div class="lab-spec">120 high-performance nodes · Git CI/CD pipelines · Agile project management suites</div></div>
    </div>
</section>

<!-- PLACEMENT OUTCOMES -->


<!-- TESTIMONIALS -->


<!-- CTA -->

<script>
function showTab(id, btn) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    btn.classList.add('active');
}
</script>

<?php luxuryFooter(); ?>
</body>
</html>