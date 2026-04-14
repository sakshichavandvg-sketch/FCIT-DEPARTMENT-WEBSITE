<?php
// Fetch from DB FIRST, before theme loads
require_once 'config/db.php';

// Fetch all active faculty from database, grouped by department
$result = $conn->query(
    "SELECT * FROM faculty WHERE status = 1 ORDER BY department ASC, name ASC"
);
$allFaculty = [];
while ($row = $result->fetch_assoc()) {
    $allFaculty[] = $row;
}

// Count totals for stats bar
$totalFaculty = count($allFaculty);
$scaFaculty   = array_filter($allFaculty, fn($f) => $f['department'] === 'SCA');
$scsFaculty   = array_filter($allFaculty, fn($f) => $f['department'] === 'SCS');

require_once 'theme.php';
?>
<!DOCTYPE html>
<html lang="en">
<head><?php luxuryHead('Faculty — FCIT'); ?></head>
<body>
<?php luxuryNav('faculty'); ?>

<!-- HERO -->
<div class="page-hero">
    <div class="page-hero-bg"></div>
    <div class="orb orb1"></div><div class="orb orb3"></div>
    <div class="page-hero-content">
        <div class="breadcrumb">
            <a href="index.php">FCIT Home</a><span>›</span>
            <span style="color:var(--gold);">Faculty</span>
        </div>
        <div class="hero-chip">
            <div class="chip-dot"></div>
            <?= $totalFaculty ?> World-Class Educators
        </div>
        <h1><em>Our</em><strong>Faculty &amp; Mentors</strong></h1>
        <p class="page-hero-sub">Scholars, researchers, and industry veterans who bring unparalleled depth and perspective to every classroom — guiding students from fundamentals to the frontiers of computing.</p>
        <div class="page-hero-actions">
            <a href="contact.php" class="btn-gold">Connect With Faculty →</a>
            <a href="research.php" class="btn-ghost">Research Labs</a>
        </div>
    </div>
</div>

<!-- STATS BAR — live from DB -->
<div class="stats-bar">
    <div class="stat-cell"><div class="stat-cell-icon">🎓</div><div class="stat-cell-val"><?= $totalFaculty ?></div><div class="stat-cell-lbl">Faculty Members</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🖥️</div><div class="stat-cell-val"><?= count($scaFaculty) ?></div><div class="stat-cell-lbl">SCA Faculty</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🔬</div><div class="stat-cell-val"><?= count($scsFaculty) ?></div><div class="stat-cell-lbl">SCS Faculty</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">📄</div><div class="stat-cell-val">200+</div><div class="stat-cell-lbl">Research Papers</div></div>
</div>

<!-- FACULTY GRID — 100% from database -->
<section style="background:var(--ink);">
    <div style="text-align:center;margin-bottom:48px;">
        <div class="eyebrow">Academic Team</div>
        <h2 class="sec-title">Meet Our <em>Professors</em></h2>
        <div class="gold-line" style="margin:12px auto;"></div>
    </div>

    <?php if (empty($allFaculty)): ?>
        <!-- No faculty in DB yet -->
        <div style="text-align:center;padding:80px 20px;color:rgba(255,255,255,0.3);">
            <div style="font-size:3rem;margin-bottom:16px;">👨‍🏫</div>
            <p>No faculty members added yet.</p>
            <a href="admin/faculty_add.php" style="color:var(--gold);font-size:0.85rem;">Add faculty from admin panel →</a>
        </div>

    <?php else: ?>

        <!-- Filter tabs -->
        <div style="display:flex;justify-content:center;gap:8px;margin-bottom:40px;" id="deptTabs">
            <button class="dept-tab-btn active" onclick="filterDept('all', this)">All (<?= $totalFaculty ?>)</button>
            <?php if (count($scaFaculty) > 0): ?>
            <button class="dept-tab-btn" onclick="filterDept('SCA', this)">SCA (<?= count($scaFaculty) ?>)</button>
            <?php endif; ?>
            <?php if (count($scsFaculty) > 0): ?>
            <button class="dept-tab-btn" onclick="filterDept('SCS', this)">SCS (<?= count($scsFaculty) ?>)</button>
            <?php endif; ?>
        </div>

        <style>
        .dept-tab-btn {
            padding: 9px 24px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            border: 1px solid rgba(255,255,255,0.12);
            background: transparent;
            color: rgba(255,255,255,0.45);
            transition: all 0.2s;
        }
        .dept-tab-btn:hover  { border-color: rgba(212,168,83,0.4); color: var(--amber); }
        .dept-tab-btn.active { background: var(--gold); color: var(--ink); border-color: var(--gold); }

        .faculty-big-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: rgba(255,255,255,0.05);
            border-radius: 16px;
            overflow: hidden;
        }
        .fac-big-card {
            background: var(--deep);
            transition: background 0.3s;
        }
        .fac-big-card:hover { background: rgba(30,42,69,0.9); }
        .fac-big-card.hidden { display: none; }

        .fac-big-header {
            padding: 32px 28px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .fac-big-av {
            width: 72px; height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold), var(--amber));
            color: var(--ink);
            font-size: 1.2rem;
            font-weight: 800;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 14px;
            overflow: hidden;
            border: 2px solid rgba(212,168,83,0.3);
            flex-shrink: 0;
        }
        .fac-big-av img {
            width: 100%; height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }
        .fac-big-name  { font-size: 1rem; font-weight: 700; color: var(--white); margin-bottom: 4px; }
        .fac-big-title { font-size: 0.78rem; color: var(--gold); font-weight: 600; }

        .fac-big-body  { padding: 20px 28px 28px; }
        .fac-spec-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px; }
        .fac-spec-tag  {
            font-size: 0.65rem; font-weight: 700; letter-spacing: 0.5px;
            padding: 3px 10px; border-radius: 20px;
            background: rgba(212,168,83,0.1);
            border: 1px solid rgba(212,168,83,0.2);
            color: rgba(212,168,83,0.8);
        }
        .fac-bio       { font-size: 0.82rem; color: rgba(255,255,255,0.5); line-height: 1.7; margin-bottom: 18px; }
        .fac-dept-badge {
            display: inline-block;
            font-size: 0.62rem; font-weight: 800; letter-spacing: 1.5px;
            padding: 3px 10px; border-radius: 4px;
            background: rgba(96,165,250,0.1);
            border: 1px solid rgba(96,165,250,0.2);
            color: #60a5fa;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .fac-stats-row {
            display: grid; grid-template-columns: repeat(3,1fr);
            gap: 1px; background: rgba(255,255,255,0.05);
            border-radius: 10px; overflow: hidden;
            margin-bottom: 16px;
        }
        .fac-stat-cell { background: var(--ink); padding: 12px 8px; text-align: center; }
        .fac-stat-val  { font-family: var(--font-heading); font-size: 1.3rem; font-weight: 700; color: var(--gold); line-height: 1; }
        .fac-stat-lbl  { font-size: 0.65rem; color: var(--muted); margin-top: 3px; }

        .fac-contact     { display: flex; gap: 8px; }
        .fac-contact-btn {
            display: inline-flex; align-items: center; justify-content: center;
            width: 32px; height: 32px; border-radius: 8px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.4);
            text-decoration: none; font-size: 0.75rem;
            transition: all 0.2s;
        }
        .fac-contact-btn:hover { background: rgba(212,168,83,0.1); border-color: rgba(212,168,83,0.3); color: var(--gold); }

        @media(max-width:1024px){ .faculty-big-grid { grid-template-columns: repeat(2,1fr); } }
        @media(max-width:640px) { .faculty-big-grid { grid-template-columns: 1fr; } }
        </style>

        <div class="faculty-big-grid" id="facultyGrid">

        <?php foreach ($allFaculty as $f):
            // Build initials from name
            $words    = explode(' ', trim($f['name']));
            $initials = '';
            foreach (array_slice($words, 0, 2) as $w) {
                $initials .= strtoupper(substr($w, 0, 1));
            }

            // Split specialization by comma into tags
            $specs = !empty($f['specialization'])
                ? array_map('trim', explode(',', $f['specialization']))
                : [];

            // Check if photo exists
            $photoPath = 'uploads/faculty/' . $f['photo'];
            $hasPhoto  = !empty($f['photo']) && file_exists($photoPath);
        ?>
        <div class="fac-big-card sr" data-dept="<?= htmlspecialchars($f['department']) ?>">

            <div class="fac-big-header">
                <div class="fac-big-av">
                    <?php if ($hasPhoto): ?>
                        <img src="<?= htmlspecialchars($photoPath) ?>" alt="<?= htmlspecialchars($f['name']) ?>">
                    <?php else: ?>
                        <?= htmlspecialchars($initials) ?>
                    <?php endif; ?>
                </div>
                <div class="fac-big-name"><?= htmlspecialchars($f['name']) ?></div>
                <div class="fac-big-title"><?= htmlspecialchars($f['designation']) ?></div>
            </div>

            <div class="fac-big-body">
                <span class="fac-dept-badge"><?= htmlspecialchars($f['department']) ?></span>

                <?php if (!empty($specs)): ?>
                <div class="fac-spec-tags">
                    <?php foreach ($specs as $spec): ?>
                    <span class="fac-spec-tag"><?= htmlspecialchars($spec) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($f['bio'])): ?>
                <div class="fac-bio"><?= htmlspecialchars($f['bio']) ?></div>
                <?php endif; ?>

                <div class="fac-stats-row">
                    <div class="fac-stat-cell">
                        <div class="fac-stat-val"><?= $f['experience'] > 0 ? $f['experience'] : '—' ?></div>
                        <div class="fac-stat-lbl">Yrs Exp</div>
                    </div>
                    <div class="fac-stat-cell">
                        <div class="fac-stat-val"><?= !empty($f['qualification']) ? explode(' ', $f['qualification'])[0] : '—' ?></div>
                        <div class="fac-stat-lbl">Degree</div>
                    </div>
                    <div class="fac-stat-cell">
                        <div class="fac-stat-val"><?= strtoupper($f['department']) ?></div>
                        <div class="fac-stat-lbl">Dept</div>
                    </div>
                </div>

                <div class="fac-contact">
                    <?php if (!empty($f['email'])): ?>
                    <a href="mailto:<?= htmlspecialchars($f['email']) ?>" class="fac-contact-btn" title="Email">✉</a>
                    <?php endif; ?>
                    <?php if (!empty($f['phone'])): ?>
                    <a href="tel:<?= htmlspecialchars($f['phone']) ?>" class="fac-contact-btn" title="Phone">📞</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        </div><!-- end #facultyGrid -->

    <?php endif; ?>
</section>

<!-- INDUSTRY ADVISORS — still static, not DB-driven -->
<section style="background:var(--deep);">
    <div style="text-align:center;margin-bottom:48px;">
        <div class="eyebrow">Advisory Board</div>
        <h2 class="sec-title">Industry <em>Advisors</em></h2>
        <div class="gold-line" style="margin:12px auto;"></div>
    </div>
    <div class="dept-grid">
        <div class="dept-card sr"><div class="dept-icon">🏢</div><h4>Rahul Bose</h4><p>VP Engineering, Google India. MCA Alumni 2005. Mentors final-year students on SWE interview prep.</p><span class="dept-link">Google →</span></div>
        <div class="dept-card sr"><div class="dept-icon">💼</div><h4>Meera Joshi</h4><p>Director, Microsoft Azure. Chairs FCIT's curriculum advisory committee for cloud computing tracks.</p><span class="dept-link">Microsoft →</span></div>
        <div class="dept-card sr"><div class="dept-icon">🔬</div><h4>Dr. Arjun Das</h4><p>Principal Researcher, Amazon AI. Co-supervises PhD students and sponsors the FCIT AI Research Fellowship.</p><span class="dept-link">Amazon →</span></div>
        <div class="dept-card sr"><div class="dept-icon">🚀</div><h4>Sana Kapoor</h4><p>Founder, SecureTech (acquired by Cisco). Mentor for FCIT's startup incubator and cybersecurity specialization.</p><span class="dept-link">SecureTech →</span></div>
    </div>
</section>

<!-- FACULTY SPOTLIGHT — also from DB -->
<div class="notices-faculty">
    <div class="notices-col">
        <div class="eyebrow">Department Updates</div>
        <h2 class="sec-title">Notices &amp;<br><em>Announcements</em></h2>
        <div class="gold-line"></div>
        <div class="notice-list">
            <div class="notice-item sr"><div class="notice-date">23 Feb 2025</div><div class="notice-body"><span class="tag tag-notice">Urgent</span><div class="news-title">MCA Semester IV Exam Schedule — Released on Student Portal</div></div></div>
            <div class="notice-item sr"><div class="notice-date">21 Feb 2025</div><div class="notice-body"><span class="tag tag-event">Event</span><div class="news-title">National Hackathon "ByteBlast 2025" — Team Registration Open</div></div></div>
            <div class="notice-item sr"><div class="notice-date">19 Feb 2025</div><div class="notice-body"><span class="tag tag-placement">Placement</span><div class="news-title">Microsoft &amp; Cognizant Campus Drive — Final Year Students</div></div></div>
            <div class="notice-item sr"><div class="notice-date">17 Feb 2025</div><div class="notice-body"><span class="tag tag-research">Research</span><div class="news-title">Call for Papers — International Journal of Applied Computing</div></div></div>
        </div>
        <a href="contact.php" class="btn-gold" style="margin-top:28px;display:inline-block;">View All Notices →</a>
    </div>

    <!-- SPOTLIGHT — live from DB (top 6) -->
    <div class="faculty-col">
        <div class="eyebrow">Quick Access</div>
        <h2 class="sec-title">Faculty<br><em>Spotlight</em></h2>
        <div class="gold-line"></div>
        <div class="faculty-list">
            <?php foreach (array_slice($allFaculty, 0, 6) as $f):
                $words    = explode(' ', trim($f['name']));
                $initials = '';
                foreach (array_slice($words, 0, 2) as $w) $initials .= strtoupper(substr($w, 0, 1));
                $specs    = !empty($f['specialization']) ? explode(',', $f['specialization']) : [];
            ?>
            <div class="faculty-card sr">
                <div class="fac-avatar"><?= htmlspecialchars($initials) ?></div>
                <div>
                    <div class="fac-name"><?= htmlspecialchars($f['name']) ?></div>
                    <div class="fac-role"><?= htmlspecialchars($f['designation']) ?></div>
                    <div class="fac-spec">✦ <?= htmlspecialchars(trim($specs[0] ?? $f['department'])) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <a href="contact.php" class="btn-ghost" style="margin-top:24px;display:inline-block;">Contact Faculty →</a>
    </div>
</div>

<!-- Department filter JS -->
<script>
function filterDept(dept, btn) {
    // Update active tab
    document.querySelectorAll('.dept-tab-btn').forEach(function(b) {
        b.classList.remove('active');
    });
    btn.classList.add('active');

    // Show/hide cards
    document.querySelectorAll('.fac-big-card').forEach(function(card) {
        if (dept === 'all' || card.dataset.dept === dept) {
            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');
        }
    });
}
</script>

<?php luxuryFooter(); ?>
</body>
</html>