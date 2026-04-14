<?php require_once 'theme.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head><?php luxuryHead('About — FCIT'); ?></head>
<body>
<?php luxuryNav('about'); ?>

<div class="page-hero">
    <div class="page-hero-bg"></div>
    <div class="orb orb1"></div><div class="orb orb3"></div>
    <div class="page-hero-content">
        <div class="breadcrumb"><a href="index.php">FCIT Home</a><span>›</span><span style="color:var(--gold);">About Us</span></div>
        <div class="hero-chip"><div class="chip-dot"></div>Est. 2001 — Two Decades of Excellence</div>
        <h1><em>About</em><strong>FCIT Department</strong></h1>
        <p class="page-hero-sub">A pioneering centre of computing education — where rigorous academics, groundbreaking research, and industry collaboration converge to shape tomorrow's digital leaders.</p>
        <div class="page-hero-actions">
            <a href="academics.php" class="btn-gold">Explore Programs →</a>
            <a href="faculty.php" class="btn-ghost">Meet Our Faculty</a>
        </div>
    </div>
    <div class="hod-float">
        <div class="hod-avatar">HP</div>
        <div class="hod-tag">Head of Department</div>
        <div class="hod-name">Dr. H. Prakash</div>
        <div class="hod-role">Professor &amp; HOD, FCIT Department</div>
        <div class="hod-quote-wrap"><p>"We don't just teach computing — we cultivate problem solvers who transform ideas into impactful digital realities."</p></div>
    </div>
</div>

<!-- STATS BAR -->
<div class="stats-bar">
    <div class="stat-cell"><div class="stat-cell-icon">👨‍💻</div><div class="stat-cell-val">800+</div><div class="stat-cell-lbl">Students</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🎓</div><div class="stat-cell-val">48</div><div class="stat-cell-lbl">Expert Faculty</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">🚀</div><div class="stat-cell-val">95%</div><div class="stat-cell-lbl">Placement Rate</div></div>
    <div class="stat-cell"><div class="stat-cell-icon">📄</div><div class="stat-cell-val">200+</div><div class="stat-cell-lbl">Research Papers</div></div>
</div>

<!-- ═══════ DEPT SWITCHER TABS ═══════ -->
<div class="dept-switch-wrap">
    <div class="dept-switch-btn active" id="tab-sca" onclick="switchDept('sca')">
        <span>🖥️</span>
        School of Computer Applications
        <span class="dept-switch-badge">SCA</span>
    </div>
    <div class="dept-switch-btn" id="tab-scs" onclick="switchDept('scs')">
        <span>🔬</span>
        School of Computer Science
        <span class="dept-switch-badge">SCS</span>
    </div>
</div>

<!-- ═══════ SCA PANEL ═══════ -->
<div class="dept-panel active" id="panel-sca">

    <!-- SCA: About Band -->
    <div class="dept-band" style="background:var(--deep);">
        <div class="dept-band-left">
            <div class="eyebrow">School of Computer Applications</div>
            <h2 class="sec-title">Bridging Ideas &amp;<br><em>Real-World Code</em></h2>
            <div class="gold-line"></div>
            <p>SCA is the flagship school for application-layer computing — where students master the full lifecycle of software products, from architecture and development to deployment and scale. Our MCA programme is the cornerstone, designed to produce industry-ready engineers.</p>
            <p>We collaborate directly with Google, Microsoft, Amazon, and TCS to co-design our curriculum, ensuring graduates can lead teams, build products, and solve enterprise challenges from day one.</p>
            <a href="academics.php" class="btn-gold" style="margin-top:12px;">Explore SCA Programs →</a>
        </div>
        <div class="dept-band-right">
            <div class="dept-band-stat"><div class="dept-band-num">600+</div><div class="dept-band-lbl">Students Enrolled</div></div>
            <div class="dept-band-stat"><div class="dept-band-num">95%</div><div class="dept-band-lbl">Placement Rate</div></div>
            <div class="dept-band-stat"><div class="dept-band-num">28</div><div class="dept-band-lbl">Faculty Members</div></div>
            <div class="dept-band-stat"><div class="dept-band-num">₹28L</div><div class="dept-band-lbl">Highest CTC</div></div>
        </div>
    </div>

    <!-- SCA: Courses -->
    <div class="courses-section">
        <div class="courses-header">
            <div>
                <div class="eyebrow">SCA Curriculum</div>
                <h2 class="sec-title">Courses <em>Offered</em></h2>
            </div>
            <a href="academics.php" class="btn-ghost">Full Curriculum →</a>
        </div>
        <div class="course-tabs">
            <div class="course-tab active" onclick="showSemester(this,'sca-sem1')">Semester I</div>
            <div class="course-tab" onclick="showSemester(this,'sca-sem2')">Semester II</div>
            <div class="course-tab" onclick="showSemester(this,'sca-sem3')">Semester III</div>
            <div class="course-tab" onclick="showSemester(this,'sca-sem4')">Semester IV</div>
        </div>

        <div id="sca-sem1" class="course-grid">
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">MCA101</div><div class="course-name">Problem Solving &amp; Python</div><div class="course-meta"><span>4 Credits</span><span>Theory + Lab</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">MCA102</div><div class="course-name">Data Structures &amp; Algorithms</div><div class="course-meta"><span>4 Credits</span><span>Theory</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">MCA103</div><div class="course-name">Database Management Systems</div><div class="course-meta"><span>4 Credits</span><span>Theory + Lab</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">MCA104</div><div class="course-name">Computer Organisation &amp; OS</div><div class="course-meta"><span>3 Credits</span><span>Theory</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">MCA105</div><div class="course-name">Mathematics for Computing</div><div class="course-meta"><span>3 Credits</span><span>Theory</span></div></div>
            <div class="course-card sr"><span class="course-type type-lab">Lab</span><div class="course-code">MCA106</div><div class="course-name">Programming Lab (Python &amp; DSA)</div><div class="course-meta"><span>2 Credits</span><span>Lab</span></div></div>
        </div>

        <div id="sca-sem2" class="course-grid" style="display:none;">
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">MCA201</div><div class="course-name">Web Technologies &amp; Full-Stack</div><div class="course-meta"><span>4 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">MCA202</div><div class="course-name">Advanced Java &amp; Frameworks</div><div class="course-meta"><span>4 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">MCA203</div><div class="course-name">Software Engineering &amp; Agile</div><div class="course-meta"><span>3 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-elective">Elective</span><div class="course-code">MCA204</div><div class="course-name">Cloud Computing Fundamentals</div><div class="course-meta"><span>3 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-elective">Elective</span><div class="course-code">MCA205</div><div class="course-name">Mobile App Development</div><div class="course-meta"><span>3 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-lab">Lab</span><div class="course-code">MCA206</div><div class="course-name">Full-Stack Dev Lab</div><div class="course-meta"><span>2 Credits</span></div></div>
        </div>

        <div id="sca-sem3" class="course-grid" style="display:none;">
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">MCA301</div><div class="course-name">Machine Learning &amp; AI</div><div class="course-meta"><span>4 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">MCA302</div><div class="course-name">Cybersecurity &amp; Ethical Hacking</div><div class="course-meta"><span>4 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-elective">Elective</span><div class="course-code">MCA303</div><div class="course-name">DevOps &amp; CI/CD Engineering</div><div class="course-meta"><span>3 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-elective">Elective</span><div class="course-code">MCA304</div><div class="course-name">Blockchain &amp; Distributed Systems</div><div class="course-meta"><span>3 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-project">Project</span><div class="course-code">MCA305</div><div class="course-name">Mini Project</div><div class="course-meta"><span>4 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-lab">Lab</span><div class="course-code">MCA306</div><div class="course-name">Cloud &amp; AI Lab</div><div class="course-meta"><span>2 Credits</span></div></div>
        </div>

        <div id="sca-sem4" class="course-grid" style="display:none;">
            <div class="course-card sr"><span class="course-type type-project">Mandatory</span><div class="course-code">MCA401</div><div class="course-name">Industry Internship (6 Months)</div><div class="course-meta"><span>12 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-project">Project</span><div class="course-code">MCA402</div><div class="course-name">Major Dissertation &amp; Research</div><div class="course-meta"><span>8 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-elective">Elective</span><div class="course-code">MCA403</div><div class="course-name">Advanced Topics in AI/ML</div><div class="course-meta"><span>4 Credits</span></div></div>
        </div>
    </div>

    <!-- SCA: Specialities -->
    <div class="spec-strips">
        <div style="text-align:center;margin-bottom:48px;">
            <div class="eyebrow">What Makes SCA Special</div>
            <h2 class="sec-title">Our <em>Specialities</em></h2>
            <div class="gold-line" style="margin:12px auto;"></div>
        </div>
        <div class="spec-strip-grid">
            <div class="spec-strip sr">
                <div class="spec-strip-icon">🤖</div>
                <div class="spec-strip-name">AI &amp; Machine Learning</div>
                <div class="spec-strip-desc">Industry-grade training in neural networks, NLP, computer vision, and production ML systems. SCA students build real deployments — not just demos.</div>
                <div class="spec-strip-tags"><span class="spec-tag-pill">TensorFlow</span><span class="spec-tag-pill">PyTorch</span><span class="spec-tag-pill">NLP</span><span class="spec-tag-pill">Computer Vision</span></div>
            </div>
            <div class="spec-strip sr">
                <div class="spec-strip-icon">🔐</div>
                <div class="spec-strip-name">Cybersecurity &amp; Ethical Hacking</div>
                <div class="spec-strip-desc">Hands-on with industry-grade labs — Kali Linux, Metasploit, Wireshark, and live CTF challenges. Certified OSCP and CEH pathways available.</div>
                <div class="spec-strip-tags"><span class="spec-tag-pill">Kali Linux</span><span class="spec-tag-pill">Penetration Testing</span><span class="spec-tag-pill">CEH</span><span class="spec-tag-pill">OSCP</span></div>
            </div>
            <div class="spec-strip sr">
                <div class="spec-strip-icon">☁️</div>
                <div class="spec-strip-name">Cloud &amp; DevOps Engineering</div>
                <div class="spec-strip-desc">AWS, Azure, and GCP with hands-on Kubernetes, Docker, and CI/CD pipeline engineering. Students graduate with cloud certifications.</div>
                <div class="spec-strip-tags"><span class="spec-tag-pill">AWS</span><span class="spec-tag-pill">Azure</span><span class="spec-tag-pill">Kubernetes</span><span class="spec-tag-pill">Docker</span></div>
            </div>
            <div class="spec-strip sr">
                <div class="spec-strip-icon">🌐</div>
                <div class="spec-strip-name">Full-Stack Web Development</div>
                <div class="spec-strip-desc">MERN/MEAN, Next.js, GraphQL, and PostgreSQL — students build complete production apps with real user testing, CI/CD, and deployment.</div>
                <div class="spec-strip-tags"><span class="spec-tag-pill">React</span><span class="spec-tag-pill">Node.js</span><span class="spec-tag-pill">Next.js</span><span class="spec-tag-pill">GraphQL</span></div>
            </div>
        </div>
    </div>

</div><!-- end #panel-sca -->


<!-- ═══════ SCS PANEL ═══════ -->
<div class="dept-panel" id="panel-scs">

    <!-- SCS: About Band -->
    <div class="dept-band" style="background:var(--deep);">
        <div class="dept-band-left">
            <div class="eyebrow">School of Computer Science</div>
            <h2 class="sec-title">From Algorithms<br><em>to Breakthroughs</em></h2>
            <div class="gold-line"></div>
            <p>SCS is dedicated to the theoretical and scientific foundations of computing — algorithms, systems, cryptography, and research. It is the home of our research culture, publishing frequently in NeurIPS, IEEE, ACM, and CVPR.</p>
            <p>Students here aren't just trained for jobs — they are prepared to push the boundaries of what computing can do. With direct PhD pathways and research fellowships, SCS is for those who want to define the future, not just participate in it.</p>
            <a href="research.php" class="btn-gold" style="margin-top:12px;">Explore SCS Research →</a>
        </div>
        <div class="dept-band-right">
            <div class="dept-band-stat"><div class="dept-band-num">200+</div><div class="dept-band-lbl">Active Students</div></div>
            <div class="dept-band-stat"><div class="dept-band-num">80%</div><div class="dept-band-lbl">Research Intake</div></div>
            <div class="dept-band-stat"><div class="dept-band-num">20</div><div class="dept-band-lbl">Research Faculty</div></div>
            <div class="dept-band-stat"><div class="dept-band-num">340+</div><div class="dept-band-lbl">Papers Published</div></div>
        </div>
    </div>

    <!-- SCS: Courses -->
    <div class="courses-section">
        <div class="courses-header">
            <div>
                <div class="eyebrow">SCS Curriculum</div>
                <h2 class="sec-title">Courses <em>Offered</em></h2>
            </div>
            <a href="research.php" class="btn-ghost">Research Programs →</a>
        </div>
        <div class="course-tabs">
            <div class="course-tab active" onclick="showSemester(this,'scs-sem1')">Year I</div>
            <div class="course-tab" onclick="showSemester(this,'scs-sem2')">Year II</div>
            <div class="course-tab" onclick="showSemester(this,'scs-sem3')">Year III</div>
            <div class="course-tab" onclick="showSemester(this,'scs-sem4')">PhD Track</div>
        </div>

        <div id="scs-sem1" class="course-grid">
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">BCS101</div><div class="course-name">Discrete Mathematics</div><div class="course-meta"><span>4 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">BCS102</div><div class="course-name">Programming in C &amp; C++</div><div class="course-meta"><span>4 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">BCS103</div><div class="course-name">Theory of Computation</div><div class="course-meta"><span>3 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">BCS104</div><div class="course-name">Computer Architecture</div><div class="course-meta"><span>3 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">BCS105</div><div class="course-name">Linear Algebra &amp; Calculus</div><div class="course-meta"><span>4 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-lab">Lab</span><div class="course-code">BCS106</div><div class="course-name">Programming Fundamentals Lab</div><div class="course-meta"><span>2 Credits</span></div></div>
        </div>

        <div id="scs-sem2" class="course-grid" style="display:none;">
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">BCS201</div><div class="course-name">Design &amp; Analysis of Algorithms</div><div class="course-meta"><span>4 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">BCS202</div><div class="course-name">Operating Systems</div><div class="course-meta"><span>4 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">BCS203</div><div class="course-name">Computer Networks</div><div class="course-meta"><span>3 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-elective">Elective</span><div class="course-code">BCS204</div><div class="course-name">Probability &amp; Statistics</div><div class="course-meta"><span>3 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-elective">Elective</span><div class="course-code">BCS205</div><div class="course-name">Compilers &amp; Language Design</div><div class="course-meta"><span>3 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-lab">Lab</span><div class="course-code">BCS206</div><div class="course-name">Systems Programming Lab</div><div class="course-meta"><span>2 Credits</span></div></div>
        </div>

        <div id="scs-sem3" class="course-grid" style="display:none;">
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">BCS301</div><div class="course-name">Machine Learning Foundations</div><div class="course-meta"><span>4 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-core">Core</span><div class="course-code">BCS302</div><div class="course-name">Cryptography &amp; Network Security</div><div class="course-meta"><span>4 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-elective">Elective</span><div class="course-code">BCS303</div><div class="course-name">Distributed Systems</div><div class="course-meta"><span>3 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-elective">Elective</span><div class="course-code">BCS304</div><div class="course-name">Graph Theory &amp; Combinatorics</div><div class="course-meta"><span>3 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-project">Research</span><div class="course-code">BCS305</div><div class="course-name">Research Methodology &amp; Ethics</div><div class="course-meta"><span>3 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-lab">Lab</span><div class="course-code">BCS306</div><div class="course-name">AI Research Lab</div><div class="course-meta"><span>2 Credits</span></div></div>
        </div>

        <div id="scs-sem4" class="course-grid" style="display:none;">
            <div class="course-card sr"><span class="course-type type-project">Research</span><div class="course-code">PHD501</div><div class="course-name">Advanced Topics in CS Theory</div><div class="course-meta"><span>6 Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-project">Research</span><div class="course-code">PHD502</div><div class="course-name">Doctoral Dissertation</div><div class="course-meta"><span>Open Credits</span></div></div>
            <div class="course-card sr"><span class="course-type type-elective">Elective</span><div class="course-code">PHD503</div><div class="course-name">Publication &amp; Conference Track</div><div class="course-meta"><span>4 Credits</span></div></div>
        </div>
    </div>

    <!-- SCS: Specialities -->
    <div class="spec-strips">
        <div style="text-align:center;margin-bottom:48px;">
            <div class="eyebrow">What Makes SCS Special</div>
            <h2 class="sec-title">Our <em>Specialities</em></h2>
            <div class="gold-line" style="margin:12px auto;"></div>
        </div>
        <div class="spec-strip-grid">
            <div class="spec-strip sr">
                <div class="spec-strip-icon">🧠</div>
                <div class="spec-strip-name">Theoretical Computer Science</div>
                <div class="spec-strip-desc">Deep focus on algorithms, automata, complexity theory, and formal languages — the intellectual bedrock of all modern computing systems.</div>
                <div class="spec-strip-tags"><span class="spec-tag-pill">Algorithms</span><span class="spec-tag-pill">Complexity Theory</span><span class="spec-tag-pill">Automata</span></div>
            </div>
            <div class="spec-strip sr">
                <div class="spec-strip-icon">🔒</div>
                <div class="spec-strip-name">Cryptography &amp; Security Science</div>
                <div class="spec-strip-desc">Advanced cryptographic protocols, post-quantum security, zero-knowledge proofs, and formal verification of secure systems.</div>
                <div class="spec-strip-tags"><span class="spec-tag-pill">Post-Quantum</span><span class="spec-tag-pill">ZKP</span><span class="spec-tag-pill">Formal Verification</span></div>
            </div>
            <div class="spec-strip sr">
                <div class="spec-strip-icon">🧬</div>
                <div class="spec-strip-name">AI &amp; Computational Intelligence</div>
                <div class="spec-strip-desc">Research-grade machine learning covering reinforcement learning, causal inference, interpretable AI, and foundational model science.</div>
                <div class="spec-strip-tags"><span class="spec-tag-pill">Reinforcement Learning</span><span class="spec-tag-pill">Causal AI</span><span class="spec-tag-pill">LLMs</span></div>
            </div>
            <div class="spec-strip sr">
                <div class="spec-strip-icon">📡</div>
                <div class="spec-strip-name">Systems &amp; Distributed Computing</div>
                <div class="spec-strip-desc">Design and analysis of operating systems, distributed databases, networking protocols, and high-performance parallel computing.</div>
                <div class="spec-strip-tags"><span class="spec-tag-pill">Distributed Systems</span><span class="spec-tag-pill">HPC</span><span class="spec-tag-pill">Consensus Protocols</span></div>
            </div>
        </div>
    </div>

</div><!-- end #panel-scs -->

<!-- VISION / MISSION -->
<section style="background:var(--ink);">
    <div style="text-align:center;margin-bottom:48px;">
        <div class="eyebrow">Core Identity</div>
        <h2 class="sec-title">Vision &amp; <em>Mission</em></h2>
        <div class="gold-line" style="margin:12px auto;"></div>
    </div>
    <div class="vision-cards">
        <div class="vision-big-card vision-v">
            <div class="vision-bg-letter">V</div>
            <div class="eyebrow" style="margin-bottom:8px;">Our Vision</div>
            <h2>To be a globally recognised centre of excellence</h2>
            <p style="margin-top:16px;">...in Computer Applications education, innovation, and research — shaping digital leaders who drive meaningful change across industries, institutions, and societies worldwide.</p>
        </div>
        <div class="vision-big-card vision-m">
            <div class="vision-bg-letter">M</div>
            <div class="eyebrow" style="margin-bottom:8px;">Our Mission</div>
            <h2>Nurturing technically excellent, ethically grounded graduates</h2>
            <p style="margin-top:16px;">...who solve real-world problems through the power of computing, lead with integrity, and contribute meaningfully to a rapidly evolving digital economy.</p>
        </div>
    </div>
</section>

<!-- VM CARDS -->
<section style="background:var(--deep);">
    <div style="text-align:center;margin-bottom:48px;">
        <div class="eyebrow">Accreditations</div>
        <h2 class="sec-title">Quality &amp; <em>Recognition</em></h2>
        <div class="gold-line" style="margin:12px auto;"></div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
        <div class="vm-card sr"><h4>🏆 NBA Accredited</h4><p>Accredited by the National Board of Accreditation for quality assurance in technical education delivery and outcomes.</p></div>
        <div class="vm-card sr"><h4>📋 NAAC 'A' Grade</h4><p>Recognised by NAAC for excellence in academic processes, infrastructure, student support, and research culture.</p></div>
        <div class="vm-card sr"><h4>✅ AICTE Approved</h4><p>All programs are AICTE approved, ensuring regulatory compliance and recognition across India's technical education ecosystem.</p></div>
        <div class="vm-card sr"><h4>🌐 ISO 9001:2015</h4><p>Certified for quality management systems covering academic delivery, administration, and continuous improvement processes.</p></div>
        <div class="vm-card sr"><h4>📊 NIRF Ranked</h4><p>Consistently ranked by the National Institutional Ranking Framework for research output, teaching quality, and graduate outcomes.</p></div>
        <div class="vm-card sr"><h4>🤝 Industry Alliance</h4><p>Formal MoUs with 80+ organisations including Google, Microsoft, and Amazon for placements, curriculum design, and research.</p></div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials">
    <div style="text-align:center;margin-bottom:48px;">
        <div class="eyebrow">Alumni Voices</div>
        <h2 class="sec-title">Words From Our <em>Graduates</em></h2>
        <div class="gold-line" style="margin:12px auto;"></div>
    </div>
    <div class="testi-grid">
        <div class="testi-card sr">
            <div class="stars">★★★★★</div>
            <div class="testi-text">"FCIT gave me a foundation so strong that I cleared Google's interviews straight from campus. No other department could have prepared me like this."</div>
            <div class="testi-author"><div class="testi-avatar">AK</div><div><div class="testi-name">Aman Kumar</div><div class="testi-role">Software Engineer, Google | MCA '22</div></div></div>
        </div>
        <div class="testi-card sr">
            <div class="stars">★★★★★</div>
            <div class="testi-text">"The research culture at FCIT is genuinely exceptional. My supervisor pushed me to publish two papers before graduation — something I didn't think was possible."</div>
            <div class="testi-author"><div class="testi-avatar">NJ</div><div><div class="testi-name">Nisha Joshi</div><div class="testi-role">ML Engineer, Flipkart | MCA '21</div></div></div>
        </div>
        <div class="testi-card sr">
            <div class="stars">★★★★★</div>
            <div class="testi-text">"The labs here are industry-grade. I walked into my first job at Deloitte already knowing every tool my team used on day one. Incredible preparation."</div>
            <div class="testi-author"><div class="testi-avatar">KP</div><div><div class="testi-name">Karan Patel</div><div class="testi-role">Security Analyst, Deloitte | MCA '23</div></div></div>
        </div>
    </div>
</section>
<script>
function switchDept(id) {
    // Switch tab buttons
    document.querySelectorAll('.dept-switch-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + id).classList.add('active');

    // Switch panels
    document.querySelectorAll('.dept-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('panel-' + id).classList.add('active');

    // Re-trigger scroll reveal for newly visible items
    document.querySelectorAll('#panel-' + id + ' .sr').forEach(el => {
        el.classList.remove('visible');
        setTimeout(() => el.classList.add('visible'), 50);
    });
}

function showSemester(btn, panelId) {
    // Find the closest courses-section and reset all tabs/grids within it
    const section = btn.closest('.courses-section');
    section.querySelectorAll('.course-tab').forEach(t => t.classList.remove('active'));
    section.querySelectorAll('.course-grid').forEach(g => g.style.display = 'none');

    btn.classList.add('active');
    document.getElementById(panelId).style.display = 'grid';
}
</script>

<?php luxuryFooter(); ?>
</body>
</html>
