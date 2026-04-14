<?php 
require_once 'config/db.php';
require_once 'theme.php'; 

// Handle project submission
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_project'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $student_names = $conn->real_escape_string($_POST['student_names']);
    $mentor_name = $conn->real_escape_string($_POST['mentor_name']);
    $github_link = $conn->real_escape_string($_POST['github_link']);
    $drive_link = $conn->real_escape_string($_POST['drive_link']);
    
    // Uploads
    $upload_dir = 'uploads/projects/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $filename = 'proj_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                $image_path = $upload_dir . $filename;
            }
        }
    }
    
    $doc_path = '';
    if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['document']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['pdf', 'doc', 'docx'])) {
            $filename = 'doc_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['document']['tmp_name'], $upload_dir . $filename)) {
                $doc_path = $upload_dir . $filename;
            }
        }
    }
    
    $sql = "INSERT INTO projects (title, description, image_path, student_names, mentor_name, doc_path, github_link, drive_link, project_type, is_approved) 
            VALUES ('$title', '$description', '$image_path', '$student_names', '$mentor_name', '$doc_path', '$github_link', '$drive_link', 'main', 0)";
    
    if ($conn->query($sql)) {
        $msg = '<div style="background:#2ecc71;color:#fff;padding:15px;border-radius:6px;margin-bottom:20px;">Project submitted successfully! It will be reviewed by an admin.</div>';
    } else {
        $msg = '<div style="background:#e74c3c;color:#fff;padding:15px;border-radius:6px;margin-bottom:20px;">Error submitting project.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><?php luxuryHead('Projects — FCIT'); ?>
<style>
/* MODERN ULTRA-CREATIVE UI */
:root {
    --glass-bg: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.08);
    --neon-gold: rgba(255, 215, 0, 0.8);
    --neon-glow: 0 0 20px rgba(255, 215, 0, 0.3);
}

.proj-card-modern {
    background: var(--glass-bg);
    border-radius: 16px;
    border: 1px solid var(--glass-border);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    display: flex;
    flex-direction: column;
    position: relative;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}
.proj-card-modern::before {
    content: '';
    position: absolute;
    top: 0; left: -100%; width: 50%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.05), transparent);
    transform: skewX(-20deg);
    transition: 0.5s;
    z-index: 1;
}
.proj-card-modern:hover::before {
    left: 150%;
}
.proj-card-modern:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: var(--neon-glow);
    border-color: rgba(255, 215, 0, 0.5);
}
.proj-card-img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    background: #0a0a0a;
    transition: 0.5s;
}
.proj-card-modern:hover .proj-card-img {
    filter: brightness(1.1) contrast(1.1);
}
.proj-card-body {
    padding: 28px;
    flex: 1;
    display: flex;
    flex-direction: column;
    position: relative;
    z-index: 2;
}
.proj-card-title {
    font-size: 1.35rem;
    color: var(--white);
    margin-bottom: 14px;
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(0,0,0,0.5);
    background: linear-gradient(90deg, #fff, #ddd);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.proj-card-desc {
    color: #b0b0b0;
    font-size: 0.95rem;
    line-height: 1.7;
    margin-bottom: 20px;
    flex: 1;
}
.proj-meta-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 24px;
    background: rgba(0,0,0,0.3);
    padding: 16px;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.03);
}
.proj-meta-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.proj-meta-label {
    font-size: 0.75rem;
    text-transform: uppercase;
    color: var(--gold);
    letter-spacing: 1px;
    font-weight: 700;
}
.proj-meta-value {
    font-size: 0.9rem;
    color: #e0e0e0;
    font-weight: 500;
}
.proj-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: auto;
}
.btn-sm-action {
    flex: 1;
    text-align: center;
    padding: 10px 14px;
    font-size: 0.85rem;
    font-weight: 600;
    border-radius: 6px;
    text-decoration: none;
    background: linear-gradient(135deg, rgba(255,255,255,0.05), rgba(255,255,255,0.01));
    color: var(--white);
    border: 1px solid rgba(255,255,255,0.1);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
.btn-sm-action:hover {
    background: var(--gold);
    color: #000;
    border-color: var(--gold);
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(255,215,0,0.2);
}

/* Gallery Update */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
}
.award-card {
    background: var(--glass-bg);
    border-radius: 16px;
    overflow: hidden;
    position: relative;
    border: 1px solid var(--glass-border);
    transition: 0.4s;
    backdrop-filter: blur(10px);
}
.award-card:hover {
    transform: translateY(-8px);
    border-color: var(--gold);
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
}
.award-img {
    width: 100%;
    height: 240px;
    object-fit: cover;
}
.award-body {
    padding: 24px;
}
.award-prize {
    display: inline-block;
    padding: 6px 12px;
    background: rgba(255,215,0,0.1);
    color: var(--gold);
    border-radius: 30px;
    font-weight: 700;
    font-size: 0.8rem;
    margin-bottom: 12px;
    border: 1px solid rgba(255,215,0,0.3);
}
.award-title {
    color: #fff;
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 10px;
}
.award-desc {
    color: #a0a0a0;
    font-size: 0.95rem;
    line-height: 1.6;
}

.submit-form-wrapper {
    background: var(--glass-bg);
    padding: 50px;
    border-radius: 20px;
    border: 1px solid var(--glass-border);
    max-width: 850px;
    margin: 0 auto;
    backdrop-filter: blur(15px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
}
.form-group {
    margin-bottom: 24px;
    text-align: left;
}
.form-group label {
    display: block;
    margin-bottom: 10px;
    color: #e0e0e0;
    font-size: 0.95rem;
    font-weight: 500;
    letter-spacing: 0.5px;
}
.form-group input[type="text"], 
.form-group input[type="url"],
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 15px 20px;
    background: rgba(0,0,0,0.4);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    color: #fff;
    font-family: inherit;
    font-size: 1rem;
    transition: 0.3s;
}
.form-group input:focus, .form-group textarea:focus {
    outline: none;
    border-color: var(--gold);
    background: rgba(0,0,0,0.6);
    box-shadow: 0 0 15px rgba(255,215,0,0.1);
}
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}
@media (max-width: 768px) {
    .form-row { grid-template-columns: 1fr; }
}
</style>
</head>
<body>
<?php luxuryNav('projects'); ?>

<div class="page-hero">
    <div class="page-hero-bg"></div>
    <div class="orb orb1"></div><div class="orb orb3"></div>
    <div class="page-hero-content">
        <div class="breadcrumb"><a href="index.php">FCIT Home</a><span>›</span><span style="color:var(--gold);">Projects</span></div>
        <div class="hero-chip"><div class="chip-dot"></div>Innovation at FCIT</div>
        <h1><em>Student</em><strong>Projects &amp; Innovation</strong></h1>
        <p class="page-hero-sub">From AI-powered applications to blockchain platforms — our students build production-grade solutions that solve real problems and launch careers at the world's best companies.</p>
        <div class="page-hero-actions">
            <a href="#submit" class="btn-gold">Submit Your Project →</a>
            <a href="research.php" class="btn-ghost">Research Labs</a>
        </div>
    </div>
</div>

<!-- STATS BAR -->
<div class="stats-bar">
    <div class="stat-cell"><div class="stat-cell-icon">🛠️</div><div class="stat-cell-val">150+</div><div class="stat-cell-lbl">Projects This Year</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🏆</div><div class="stat-cell-val">24</div><div class="stat-cell-lbl">Awards Won</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🚀</div><div class="stat-cell-val">8</div><div class="stat-cell-lbl">Startups Launched</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🤝</div><div class="stat-cell-val">18</div><div class="stat-cell-lbl">Industry Sponsors</div></div>
</div>

<!-- MAIN PROJECTS GRID -->
<section style="background:var(--ink);" id="main-projects">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:48px;">
        <div>
            <div class="eyebrow">Featured Work</div>
            <h2 class="sec-title">Completed <em>Projects</em></h2>
        </div>
    </div>
    
    <div class="projects-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:24px;">
        <?php
        $main_projects = $conn->query("SELECT * FROM projects WHERE project_type='main' AND is_approved=1 ORDER BY created_at DESC");
        if ($main_projects && $main_projects->num_rows > 0):
            while($p = $main_projects->fetch_assoc()): ?>
            <div class="proj-card-modern sr">
                <?php if(!empty($p['image_path'])): ?>
                    <img src="<?= htmlspecialchars($p['image_path']) ?>" class="proj-card-img" alt="Project Image">
                <?php else: ?>
                    <div class="proj-card-img" style="display:flex;align-items:center;justify-content:center;font-size:3rem;color:#333;">💡</div>
                <?php endif; ?>
                <div class="proj-card-body">
                    <div class="proj-card-title"><?= htmlspecialchars($p['title']) ?></div>
                    <div class="proj-card-desc"><?= nl2br(htmlspecialchars($p['description'])) ?></div>
                    
                    <div class="proj-meta-grid">
                        <?php if($p['student_names']): ?>
                            <div class="proj-meta-item">
                                <span class="proj-meta-label">Team Members</span>
                                <span class="proj-meta-value"><?= htmlspecialchars($p['student_names']) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if($p['mentor_name']): ?>
                            <div class="proj-meta-item">
                                <span class="proj-meta-label">Guided By</span>
                                <span class="proj-meta-value"><?= htmlspecialchars($p['mentor_name']) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if($p['department']): ?>
                            <div class="proj-meta-item">
                                <span class="proj-meta-label">Department</span>
                                <span class="proj-meta-value"><?= htmlspecialchars($p['department']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="proj-actions">
                        <?php if(!empty($p['doc_path'])): ?>
                            <a href="<?= htmlspecialchars($p['doc_path']) ?>" class="btn-sm-action" target="_blank" download>📄 Download Doc</a>
                        <?php endif; ?>
                        <?php if(!empty($p['github_link'])): ?>
                            <a href="<?= htmlspecialchars($p['github_link']) ?>" class="btn-sm-action" target="_blank">💻 GitHub</a>
                        <?php endif; ?>
                        <?php if(!empty($p['drive_link'])): ?>
                            <a href="<?= htmlspecialchars($p['drive_link']) ?>" class="btn-sm-action" target="_blank">📁 Drive</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endwhile;
        else: ?>
            <p style="color:var(--muted);grid-column:1/-1;">No completed projects available yet.</p>
        <?php endif; ?>
    </div>
</section>

<!-- ONGOING PROJECTS -->
<section style="background:var(--deep);" id="ongoing-projects">
    <div style="margin-bottom:48px;">
        <div class="eyebrow">In Progress</div>
        <h2 class="sec-title">Ongoing <em>Projects</em></h2>
    </div>
    <div class="projects-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:24px;">
        <?php
        $ongoing_projects = $conn->query("SELECT * FROM projects WHERE project_type='ongoing' AND is_approved=1 ORDER BY created_at DESC");
        if ($ongoing_projects && $ongoing_projects->num_rows > 0):
            while($p = $ongoing_projects->fetch_assoc()): ?>
            <div class="proj-card-modern sr" style="border-top: 3px solid var(--gold);">
                <div class="proj-card-body" style="background: rgba(0,0,0,0.2);">
                    <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                        <span style="font-size:0.8rem;background:#332900;color:var(--gold);padding:3px 8px;border-radius:4px;font-weight:bold;">
                            <?= htmlspecialchars(strtoupper($p['status'] ?: 'ONGOING')) ?>
                        </span>
                    </div>
                    <div class="proj-card-title" style="margin-bottom:10px;"><?= htmlspecialchars($p['title']) ?></div>
                    <div class="proj-card-desc"><?= nl2br(htmlspecialchars($p['description'])) ?></div>
                    <?php if(!empty($p['image_path'])): ?>
                        <div style="margin-top:15px;text-align:center;">
                            <img src="<?= htmlspecialchars($p['image_path']) ?>" style="max-height:150px;border-radius:8px;max-width:100%;object-fit:contain;">
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile;
        else: ?>
            <p style="color:var(--muted);grid-column:1/-1;">No ongoing projects displayed currently.</p>
        <?php endif; ?>
    </div>
</section>

<!-- ACHIEVEMENTS / AWARDED PROJECTS -->
<section style="background:var(--ink);" id="achievements">
    <div style="margin-bottom:48px;">
        <div class="eyebrow">Excellence</div>
        <h2 class="sec-title">Project <em>Achievements & Awards</em></h2>
    </div>
    
    <div class="gallery-grid">
        <?php
        $achievements = $conn->query("SELECT * FROM project_achievements ORDER BY created_at DESC");
        if ($achievements && $achievements->num_rows > 0):
            while($a = $achievements->fetch_assoc()): ?>
            <div class="award-card sr">
                <?php if(!empty($a['image_path'])): ?>
                    <img src="<?= htmlspecialchars($a['image_path']) ?>" class="award-img" alt="Award Image">
                <?php else: ?>
                    <div class="award-img" style="background:#111;display:flex;align-items:center;justify-content:center;font-size:3rem;">🏆</div>
                <?php endif; ?>
                <div class="award-body">
                    <div class="award-prize"><?= htmlspecialchars($a['award_details']) ?></div>
                    <div class="award-title"><?= htmlspecialchars($a['title']) ?></div>
                    <div class="award-desc"><?= nl2br(htmlspecialchars($a['description'])) ?></div>
                </div>
            </div>
            <?php endwhile;
        else: ?>
            <p style="color:var(--muted);grid-column:1/-1;">No awards to display currently.</p>
        <?php endif; ?>
    </div>
</section>

<!-- SUBMISSION SECTION -->
<section style="background:var(--deep);text-align:center;" id="submit">
    <div class="hero-chip" style="margin:0 auto 24px;"><div class="chip-dot"></div>Open for Submissions</div>
    <h2 class="sec-title" style="text-align:center;">Have a Project?<br><em>Submit It Here</em></h2>
    <p style="color:var(--muted);max-width:600px;margin:16px auto 32px;font-size:0.95rem;line-height:1.8;">
        Students and Faculty can submit their projects to be showcased on the university website. Submissions will be reviewed by administrators before being published.
    </p>
    
    <?= $msg ?>
    
    <div class="submit-form-wrapper sr">
        <form action="#submit" method="POST" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label>Project Title *</label>
                    <input type="text" name="title" required placeholder="Enter project title">
                </div>
                <div class="form-group">
                    <label>Student Name(s) *</label>
                    <input type="text" name="student_names" required placeholder="Comma separated names">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Mentor / Guide Name *</label>
                    <input type="text" name="mentor_name" required placeholder="Mentor's name">
                </div>
                <div class="form-group">
                    <label>Upload Project Image (optional)</label>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" style="background:transparent;padding:8px 0;width:100%;">
                </div>
            </div>
            
            <div class="form-group">
                <label>Project Description *</label>
                <textarea name="description" rows="4" required placeholder="Briefly describe what your project does"></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>GitHub Link (optional)</label>
                    <input type="url" name="github_link" placeholder="https://github.com/...">
                </div>
                <div class="form-group">
                    <label>Google Drive Link (optional)</label>
                    <input type="url" name="drive_link" placeholder="https://drive.google.com/...">
                </div>
            </div>
            
            <div class="form-group">
                <label>Upload Document (PDF/DOC, optional)</label>
                <input type="file" name="document" accept=".pdf,.doc,.docx" style="background:transparent;padding:8px 0;width:100%;">
            </div>
            
            <div style="text-align:center;margin-top:30px;">
                <button type="submit" name="submit_project" class="btn-gold" style="border:none;cursor:pointer;font-size:1.1rem;padding:14px 40px;">Submit Project</button>
            </div>
        </form>
    </div>
</section>

<?php luxuryFooter(); ?>
</body>
</html>
