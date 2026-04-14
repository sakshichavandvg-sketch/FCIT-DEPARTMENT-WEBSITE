<?php 
require_once 'theme.php'; 
require_once 'config/db.php';

// Fetch SCS settings
$scs = [];
$res_scs = $conn->query("SELECT skey, svalue FROM scs_settings");
if ($res_scs) {
    while ($row = $res_scs->fetch_assoc()) $scs[$row['skey']] = $row['svalue'];
}
$scs_defaults = [
    'hod_name' => 'Dr. Anil Mehta',
    'hod_title' => 'Professor & HOD, School of Computer Science',
    'hod_quote' => 'Science is not about answers — it is about asking better questions. That is what SCS is built for.',
    'hod_initials' => 'AM',
    'hod_image' => '',
    'about_heading' => 'From Algorithms to Breakthroughs',
    'about_para1' => 'The School of Computer Science is dedicated to the theoretical and scientific foundations of computing.',
    'about_para2' => 'SCS is the home of FCIT\'s research culture.',
    'about_para3' => 'With direct PhD pathways and research fellowships.',
];
foreach($scs_defaults as $k=>$v) if(!isset($scs[$k])) $scs[$k] = $v;

$scs_degrees = [];
$res_deg = $conn->query("SELECT * FROM degree_programs WHERE school='SCS' ORDER BY id ASC");
while ($row = $res_deg->fetch_assoc()) $scs_degrees[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head><?php luxuryHead('SCS — School of Computer Science | FCIT'); ?></head>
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
            <span style="color:var(--gold);">School of Computer Science</span>
        </div>
        <div class="hero-chip"><div class="chip-dot"></div>B.Sc · M.Sc · Ph.D — Research-First Education</div>
        <h1><em>School of</em><strong>Computer Science</strong></h1>
        <p class="page-hero-sub">School of Computer Science (SCS) will have a transformative impact on society through continual innovation in computer Science education, research, skill development, creativity, and entrepreneurship</p>
        <div class="page-hero-actions">
            <a href="contact.php" class="btn-gold">Apply to SCS →</a>
            <a href="research.php" class="btn-ghost">Our Research →</a>
        </div>
    </div>
    <div class="hod-float">
        <div class="hod-avatar">
            <?php if(!empty($scs['hod_image'])): ?>
                <img src="<?= htmlspecialchars($scs['hod_image']) ?>" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
            <?php else: ?>
                <?= htmlspecialchars($scs['hod_initials']) ?>
            <?php endif; ?>
        </div>
        <div class="hod-tag">Head of Department</div>
        <div class="hod-name"><?= htmlspecialchars($scs['hod_name']) ?></div>
        <div class="hod-role"><?= htmlspecialchars($scs['hod_title']) ?></div>
        <div class="hod-quote-wrap">
            <p>"<?= htmlspecialchars($scs['hod_quote']) ?>"</p>
        </div>
    </div>
</div>

<!-- STATS BAR -->
<div class="stats-bar" style="grid-template-columns:repeat(6,1fr);">
    <div class="stat-cell"><div class="stat-cell-icon">👨‍🔬</div><div class="stat-cell-val">200+</div><div class="stat-cell-lbl">Students</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">📄</div><div class="stat-cell-val">340+</div><div class="stat-cell-lbl">Papers Published</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🎓</div><div class="stat-cell-val">20</div><div class="stat-cell-lbl">Research Faculty</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🔬</div><div class="stat-cell-val">2</div><div class="stat-cell-lbl">Active Research Labs</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🏆</div><div class="stat-cell-val">15+</div><div class="stat-cell-lbl">Funded Projects</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🌍</div><div class="stat-cell-val">12</div><div class="stat-cell-lbl">Global Collaborations</div></div>
</div>

<!-- ABOUT STRIP -->
<div class="about-strip">
    <div class="about-left">
        <div class="eyebrow">About SCS</div>
        <h2 class="sec-title"><?= str_replace('&amp;', '&', htmlspecialchars($scs['about_heading'])) ?></h2>
        <div class="gold-line"></div>
        <p><?= htmlspecialchars($scs['about_para1']) ?></p>
        <p><?= htmlspecialchars($scs['about_para2']) ?></p>
        <p><?= htmlspecialchars($scs['about_para3']) ?></p>
        <a href="research.php" class="btn-gold" style="margin-top:12px;">Our Research →</a>
    </div>
    <div class="about-right">
        <div style="background: linear-gradient(rgba(17,24,39,0.8), rgba(17,24,39,0.9)), url('https://images.unsplash.com/photo-1456324504439-367cee3b3c32?q=80&w=400&fit=crop') center/cover;"><div class="big-num"><?= htmlspecialchars($scs['students_count']) ?></div><div class="num-label">Papers Published</div></div>
        <div style="background: linear-gradient(rgba(17,24,39,0.8), rgba(17,24,39,0.9)), url('https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?q=80&w=400&fit=crop') center/cover;"><div class="big-num"><?= htmlspecialchars($scs['est_year']) ?></div><div class="num-label">Est. Year</div></div>
        <div style="background: linear-gradient(rgba(17,24,39,0.8), rgba(17,24,39,0.9)), url('https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=400&fit=crop') center/cover;"><div class="big-num"><?= htmlspecialchars($scs['faculty_count']) ?></div><div class="num-label">Research Faculty</div></div>
        <div style="background: linear-gradient(rgba(17,24,39,0.8), rgba(17,24,39,0.9)), url('https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&w=400&fit=crop') center/cover;"><div class="big-num"><?= htmlspecialchars($scs['alumni_count']) ?></div><div class="num-label">Global Partners</div></div>
    </div>
</div>

<!-- PROGRAMS -->
<section style="background:var(--ink);">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:48px;">
        <div>
            <div class="eyebrow">Degrees Offered</div>
            <h2 class="sec-title">Programs <em>Built</em><br>for Researchers</h2>
        </div>
        <a href="contact.php" class="btn-ghost">Apply Now →</a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1px;background:rgba(255,255,255,0.06);border-radius:16px;overflow:hidden;">
        <?php foreach($scs_degrees as $degree): ?>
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
            <div class="eyebrow">B.Sc / M.Sc Curriculum</div>
            <h2 class="sec-title">Year-wise <em>Course Structure</em></h2>
            <div class="gold-line"></div>
        </div>
        <button class="btn-ghost" onclick="window.print()" style="margin-bottom:32px;">📥 Download PDF</button>
    </div>
    <div class="tab-row">
        <button class="tab-btn active" onclick="showTab('y1',this)">Year I</button>
        <button class="tab-btn" onclick="showTab('y2',this)">Year II</button>
        <button class="tab-btn" onclick="showTab('y3',this)">Year III</button>
        <button class="tab-btn" onclick="showTab('y4',this)">M.Sc / PhD Track</button>
    </div>

    <div id="y1" class="tab-panel active">
        <table class="course-table">
            <thead><tr><th>Code</th><th>Course Name</th><th>Type</th><th>Credits</th></tr></thead>
            <tbody>
                <tr><td>BCS101</td><td>Discrete Mathematics &amp; Logic</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>BCS102</td><td>Programming in C &amp; C++</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>BCS103</td><td>Theory of Computation &amp; Automata</td><td><span class="course-badge badge-core">Core</span></td><td>3</td></tr>
                <tr><td>BCS104</td><td>Computer Architecture &amp; Digital Logic</td><td><span class="course-badge badge-core">Core</span></td><td>3</td></tr>
                <tr><td>BCS105</td><td>Linear Algebra, Calculus &amp; Probability</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>BCS106</td><td>Programming Fundamentals Lab</td><td><span class="course-badge badge-lab">Lab</span></td><td>2</td></tr>
            </tbody>
        </table>
    </div>
    <div id="y2" class="tab-panel">
        <table class="course-table">
            <thead><tr><th>Code</th><th>Course Name</th><th>Type</th><th>Credits</th></tr></thead>
            <tbody>
                <tr><td>BCS201</td><td>Design &amp; Analysis of Algorithms</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>BCS202</td><td>Operating Systems &amp; Process Management</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>BCS203</td><td>Computer Networks &amp; Protocols</td><td><span class="course-badge badge-core">Core</span></td><td>3</td></tr>
                <tr><td>BCS204</td><td>Statistics &amp; Probability Theory</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>BCS205</td><td>Compilers &amp; Language Design</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>BCS206</td><td>Systems Programming Lab</td><td><span class="course-badge badge-lab">Lab</span></td><td>2</td></tr>
            </tbody>
        </table>
    </div>
    <div id="y3" class="tab-panel">
        <table class="course-table">
            <thead><tr><th>Code</th><th>Course Name</th><th>Type</th><th>Credits</th></tr></thead>
            <tbody>
                <tr><td>BCS301</td><td>Machine Learning Foundations</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>BCS302</td><td>Cryptography &amp; Network Security</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>BCS303</td><td>Distributed Systems &amp; Consensus</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>BCS304</td><td>Graph Theory &amp; Combinatorics</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>BCS305</td><td>Research Methodology &amp; Academic Writing</td><td><span class="course-badge badge-core">Core</span></td><td>3</td></tr>
                <tr><td>BCS306</td><td>AI &amp; Algorithms Research Lab</td><td><span class="course-badge badge-lab">Lab</span></td><td>2</td></tr>
            </tbody>
        </table>
    </div>
    <div id="y4" class="tab-panel">
        <table class="course-table">
            <thead><tr><th>Code</th><th>Course Name</th><th>Type</th><th>Credits</th></tr></thead>
            <tbody>
                <tr><td>MCS401</td><td>Advanced Topics — Machine Learning Theory</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCS402</td><td>Post-Quantum Cryptography</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
                <tr><td>MCS403</td><td>High-Performance &amp; Parallel Computing</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>MCS404</td><td>Formal Verification &amp; Program Analysis</td><td><span class="course-badge badge-elec">Elective</span></td><td>3</td></tr>
                <tr><td>PHD501</td><td>Doctoral Dissertation / M.Sc Thesis</td><td><span class="course-badge badge-lab">Mandatory</span></td><td>16</td></tr>
                <tr><td>PHD502</td><td>Conference Publication Track</td><td><span class="course-badge badge-core">Core</span></td><td>4</td></tr>
            </tbody>
        </table>
    </div>
</section>

<!-- SPECIALISATIONS -->


<!-- RESEARCH HIGHLIGHTS -->


<!-- LABS -->
<section class="labs-sec" style="padding:100px 80px;">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:44px;">
        <div>
            <div class="eyebrow">SCS Infrastructure</div>
            <h2 class="sec-title">Research <em>Labs</em><br>&amp; Facilities</h2>
        </div>
        <a href="contact.php" class="btn-ghost">Book a Lab Visit →</a>
    </div>
    <div class="labs-grid">
        <div class="lab-card sr"><div class="lab-icon">🧠</div><div class="lab-name">AI Theory &amp; Research Lab</div><div class="lab-spec">High-memory GPU cluster · Jupyter environments · Research-grade datasets · NVIDIA DGX workstations</div></div>
        <div class="lab-card sr"><div class="lab-icon">🔒</div><div class="lab-name">Cryptography &amp; Security Lab</div><div class="lab-spec">HSM hardware · Post-quantum testbeds · Formal verification tools · Secure computation sandboxes</div></div>
        <div class="lab-card sr"><div class="lab-icon">📡</div><div class="lab-name">Networks &amp; Systems Lab</div><div class="lab-spec">Cisco routers &amp; switches · Software-defined networking · Linux kernel dev environments</div></div>
        <div class="lab-card sr"><div class="lab-icon">👁️</div><div class="lab-name">Computer Vision Lab</div><div class="lab-spec">4K camera arrays · NVIDIA Jetson edge devices · OpenCV &amp; PyTorch Vision · Drone imaging rigs</div></div>
        <div class="lab-card sr"><div class="lab-icon">🧬</div><div class="lab-name">Bioinformatics Lab</div><div class="lab-spec">BioPython · NCBI database access · Genomic sequence processing cluster · Protein folding tools</div></div>
        <div class="lab-card sr"><div class="lab-icon">💡</div><div class="lab-name">Theory &amp; Algorithms Lab</div><div class="lab-spec">Dedicated research workstations · LaTeX environments · Formal proof assistants (Coq, Lean)</div></div>
    </div>
</section>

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