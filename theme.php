<?php
/**
 * FCIT — Faculty of Computing & Information Technology
 * Luxury Dark Academic Theme — Inspired by GMU Reference Design
 */

require_once 'config/db.php';

// Fetch all site settings into global $s array
$s = [];
$res = $conn->query("SELECT skey, svalue FROM site_settings");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $s[$row['skey']] = $row['svalue'];
    }
}

// Helper to safely output a setting value
if (!function_exists('s')) {
    function s($key, $s, $default = '') {
        return htmlspecialchars($s[$key] ?? $default, ENT_QUOTES, 'UTF-8');
    }
}

function luxuryHead(string $title = 'FCIT — Faculty of Computing & Information Technology'): void { ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --ink:   #0C0F1A;
            --deep:  #111827;
            --mid:   #1E2A45;
            --gold:  #D4A853;
            --amber: #F0C87A;
            --white: #FFFFFF;
            --muted: rgba(255,255,255,0.5);
            --font-heading: 'Cormorant Garamond', Georgia, serif;
            --font-body:    'Syne', system-ui, sans-serif;
        }

        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        html { scroll-behavior:smooth; }
        body {
            font-family: var(--font-body);
            background: var(--ink);
            color: var(--white);
            overflow-x: hidden;
            cursor: none;
        }

        ::-webkit-scrollbar { width:5px; }
        ::-webkit-scrollbar-track { background: var(--ink); }
        ::-webkit-scrollbar-thumb { background: var(--gold); border-radius:3px; }
        ::selection { background: rgba(212,168,83,0.25); color: var(--amber); }

        /* CURSOR */
        .cursor { position:fixed; width:10px; height:10px; background:var(--gold); border-radius:50%; pointer-events:none; z-index:9999; transform:translate(-50%,-50%); transition:width 0.3s,height 0.3s; mix-blend-mode:difference; }
        .cursor-ring { position:fixed; width:36px; height:36px; border:1.5px solid var(--gold); border-radius:50%; pointer-events:none; z-index:9998; transform:translate(-50%,-50%); transition:transform 0.18s ease,width 0.3s,height 0.3s,opacity 0.3s; opacity:0.5; }

        /* TOPBAR */
        .topbar { background:var(--gold); color:var(--ink); font-size:0.72rem; font-weight:600; letter-spacing:0.5px; padding:6px 48px; display:flex; justify-content:space-between; align-items:center; }
        .topbar a { color:var(--ink); text-decoration:none; margin-left:20px; opacity:0.75; transition:opacity 0.2s; }
        .topbar a:hover { opacity:1; }

        /* NAV */
        nav { position:fixed; top:32px; left:0; right:0; z-index:100; padding:0 48px; display:flex; justify-content:space-between; align-items:center; transition:all 0.3s ease; }
        .nav-logo { display:flex; align-items:center; gap:14px; text-decoration:none; }
        .nav-emblem { width:50px; height:50px; background:linear-gradient(135deg,var(--gold),var(--amber)); border-radius:12px; display:flex; align-items:center; justify-content:center; font-family:var(--font-heading); font-weight:700; font-size:1.5rem; color:var(--ink); box-shadow:0 0 30px rgba(212,168,83,0.4); }
        .nav-name { line-height:1.2; }
        .nav-name .site-abbr { font-size:1.1rem; font-weight:800; color:var(--white); letter-spacing:2px; }
        .nav-name .site-full  { font-size:0.65rem; color:var(--muted); letter-spacing:1px; text-transform:uppercase; }
        .nav-links-list { display:flex; align-items:center; gap:6px; list-style:none; }
        .nav-links-list a { color:rgba(255,255,255,0.7); text-decoration:none; font-size:0.82rem; font-weight:600; padding:8px 14px; border-radius:8px; letter-spacing:0.4px; transition:all 0.2s; }
        .nav-links-list a:hover, .nav-links-list a.active-nav { color:var(--gold); background:rgba(212,168,83,0.08); }
        .nav-apply { background:var(--gold) !important; color:var(--ink) !important; padding:10px 22px !important; border-radius:8px !important; font-weight:700 !important; margin-left:8px; }
        .nav-apply:hover { background:var(--amber) !important; transform:translateY(-2px); box-shadow:0 6px 20px rgba(212,168,83,0.35) !important; }
.nav-dropdown {
    position: relative;
}

.dropdown-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: rgba(255,255,255,0.7);
    font-weight: 600;
    cursor: pointer;
    background: none;
    border: none;
    font-size: 0.82rem;
    transition: var(--transition);
}

.dropdown-btn:hover {
    color: var(var(--gold));
}

.dropdown-btn i {
    font-size: 0.7rem;
    transition: var(--transition);
}

.nav-dropdown:hover .dropdown-btn i {
    transform: rotate(180deg);
}

.dropdown-content {
    position: absolute;
    top: 100%;
    left: 0;
    background: var(--gold);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    min-width: 200px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: var(--transition);
    margin-top: 0.5rem;
    padding: 0.5rem 0;
    box-shadow: var(--shadow-lg);
}

.nav-dropdown:hover .dropdown-content {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-link {
    display: block;
    padding: 0.75rem 1.5rem;
    color: var(--text-primary);
    text-decoration: none;
    transition: var(--transition);
    font-size: 0.9rem;
}

.dropdown-link:hover {
    background: var(--bg-secondary);
    color: var(var(--gold));
    padding-left: 2rem;
    border-left: 2px solid var(var(--gold));
}
        /* MARQUEE */
        .marquee-wrap { position:fixed; top:102px; left:0; right:0; background:var(--gold); padding:10px 0; overflow:hidden; z-index:99; }
        .marquee-track { display:flex; gap:60px; white-space:nowrap; animation:marquee 22s linear infinite; }
        .marquee-track span { font-size:0.75rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--ink); flex-shrink:0; }
        .marquee-dot { color:rgba(12,15,26,0.4) !important; }
        @keyframes marquee { from{transform:translateX(0)} to{transform:translateX(-50%)} }

        /* SHARED */
        section { padding:100px 80px; }
        .eyebrow { font-size:0.7rem; letter-spacing:3.5px; text-transform:uppercase; color:var(--gold); font-weight:700; margin-bottom:10px; }
        .sec-title { font-family:var(--font-heading); font-size:clamp(2rem,4vw,3rem); font-weight:600; line-height:1.2; color:var(--white); margin-bottom:16px; }
        .sec-title em { font-style:italic; color:var(--gold); }
        .gold-line { width:44px; height:2px; background:var(--gold); border-radius:2px; margin-bottom:32px; }

        /* BUTTONS */
        .btn-gold { background:linear-gradient(135deg,var(--gold),var(--amber)); color:var(--ink); font-weight:700; font-size:0.88rem; padding:14px 30px; border-radius:10px; text-decoration:none; letter-spacing:0.3px; transition:all 0.25s; display:inline-block; box-shadow:0 4px 20px rgba(212,168,83,0.3); border:none; cursor:pointer; }
        .btn-gold:hover { transform:translateY(-3px); box-shadow:0 10px 30px rgba(212,168,83,0.45); }
        .btn-ghost { border:1.5px solid rgba(255,255,255,0.2); color:rgba(255,255,255,0.8); font-weight:600; font-size:0.88rem; padding:14px 30px; border-radius:10px; text-decoration:none; letter-spacing:0.3px; transition:all 0.25s; cursor:pointer; background:transparent; display:inline-block; }
        .btn-ghost:hover { border-color:var(--gold); color:var(--gold); transform:translateY(-3px); }
        .btn-dark { background:var(--ink); color:var(--white); padding:14px 30px; border-radius:10px; font-weight:700; font-size:0.88rem; text-decoration:none; transition:all 0.25s; white-space:nowrap; display:inline-block; }
        .btn-dark:hover { background:var(--deep); transform:translateY(-2px); box-shadow:0 8px 24px rgba(0,0,0,0.25); }
        .btn-outline-dark { border:2px solid rgba(12,15,26,0.25); color:var(--ink); padding:13px 30px; border-radius:10px; font-weight:600; font-size:0.88rem; text-decoration:none; transition:all 0.25s; white-space:nowrap; display:inline-block; }
        .btn-outline-dark:hover { border-color:var(--ink); transform:translateY(-2px); }

        /* SCROLL REVEAL */
        .sr { opacity:0; transform:translateY(24px); transition:opacity 0.65s ease,transform 0.65s ease; }
        .sr.visible { opacity:1; transform:translateY(0); }

        /* STAT PILLS */
        .stat-pill { background:rgba(255,255,255,0.04); backdrop-filter:blur(16px); border:1px solid rgba(255,255,255,0.08); border-radius:16px; padding:18px 24px; display:flex; align-items:center; gap:16px; min-width:200px; transition:all 0.3s; }
        .stat-pill:hover { background:rgba(212,168,83,0.08); border-color:rgba(212,168,83,0.25); transform:translateX(-6px); }
        .stat-icon { font-size:1.5rem; }
        .stat-val  { font-family:var(--font-heading); font-size:1.6rem; font-weight:700; color:var(--gold); line-height:1; }
        .stat-lbl  { font-size:0.72rem; color:var(--muted); letter-spacing:0.5px; margin-top:2px; }

        /* TAGS */
        .tag { font-size:0.65rem; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; padding:3px 8px; border-radius:3px; display:inline-block; margin-bottom:8px; }
        .tag-event     { background:#1a2a4a; color:#60a5fa; }
        .tag-placement { background:#1a3022; color:#4ade80; }
        .tag-research  { background:#3a1a2a; color:#f472b6; }
        .tag-notice    { background:#2a2010; color:#fbbf24; }
        .tag-workshop  { background:#1a2a20; color:#34d399; }

        /* NEWS ITEMS */
        .news-item { padding:22px; border:1px solid rgba(255,255,255,0.06); border-radius:12px; transition:all 0.25s; cursor:pointer; }
        .news-item:hover { border-color:rgba(212,168,83,0.3); background:rgba(212,168,83,0.04); }
        .news-title { font-size:0.88rem; color:rgba(255,255,255,0.8); font-weight:600; line-height:1.5; margin-bottom:4px; }
        .news-date  { font-size:0.72rem; color:var(--muted); }

        /* PROG CARD */
        .prog-level { font-size:0.65rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; background:rgba(212,168,83,0.15); color:var(--gold); padding:4px 10px; border-radius:4px; display:inline-block; margin-bottom:16px; }
        .prog-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1px; background:rgba(255,255,255,0.06); border-radius:16px; overflow:hidden; }
        .prog-card { background:var(--deep); padding:40px 32px; transition:all 0.3s; position:relative; overflow:hidden; }
        .prog-card::before { content:''; position:absolute; bottom:0; left:0; right:0; height:2px; background:var(--gold); transform:scaleX(0); transition:transform 0.3s; transform-origin:left; }
        .prog-card:hover::before { transform:scaleX(1); }
        .prog-card:hover { background:rgba(30,42,69,0.8); }
        .prog-card h3 { font-family:var(--font-heading); font-size:1.4rem; font-weight:600; color:var(--white); line-height:1.3; margin-bottom:12px; }
        .prog-card p  { font-size:0.82rem; color:var(--muted); line-height:1.7; margin-bottom:20px; }
        .prog-meta    { font-size:0.75rem; color:rgba(255,255,255,0.35); }
        .prog-meta strong { color:rgba(255,255,255,0.65); }
        .prog-arrow { position:absolute; top:32px; right:32px; width:36px; height:36px; border:1px solid rgba(255,255,255,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.9rem; color:var(--muted); transition:all 0.3s; }
        .prog-card:hover .prog-arrow { background:var(--gold); border-color:var(--gold); color:var(--ink); transform:rotate(45deg); }

        /* FEATURED */
        .featured { background:var(--deep); display:grid; grid-template-columns:1.2fr 1fr; padding:0; min-height:520px; }
        .feat-left  { padding:80px; display:flex; flex-direction:column; justify-content:center; border-right:1px solid rgba(255,255,255,0.06); }
        .feat-right { padding:60px; display:flex; flex-direction:column; gap:20px; }
        .feat-list  { list-style:none; display:flex; flex-direction:column; gap:14px; margin-bottom:36px; }
        .feat-list li { display:flex; align-items:flex-start; gap:14px; color:rgba(255,255,255,0.6); font-size:0.9rem; line-height:1.6; }
        .feat-list li::before { content:'✦'; color:var(--gold); flex-shrink:0; margin-top:2px; }

        /* ABOUT STRIP */
        .about-strip { background:var(--deep); display:grid; grid-template-columns:1fr 1fr; padding:0; overflow:hidden; }
        .about-left  { padding:80px; border-right:1px solid rgba(255,255,255,0.06); }
        .about-left p { color:rgba(255,255,255,0.55); font-size:0.92rem; line-height:1.9; margin-bottom:16px; }
        .about-right { padding:80px; display:grid; grid-template-columns:1fr 1fr; gap:1px; background:rgba(255,255,255,0.06); }
        .about-right > div { background:var(--deep); padding:36px 32px; display:flex; flex-direction:column; justify-content:flex-end; transition:background 0.3s; }
        .about-right > div:hover { background:rgba(212,168,83,0.05); }
        .big-num   { font-family:var(--font-heading); font-size:3.2rem; font-weight:700; color:var(--gold); line-height:1; }
        .num-label { font-size:0.78rem; color:var(--muted); margin-top:6px; letter-spacing:0.5px; }

        /* DEPT GRID */
        .dept-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; }
        .dept-card { background:var(--deep); border-radius:14px; padding:32px 24px; border:1px solid rgba(255,255,255,0.05); transition:all 0.3s; cursor:pointer; position:relative; overflow:hidden; }
        .dept-card::after { content:''; position:absolute; inset:0; background:linear-gradient(135deg,rgba(212,168,83,0.08),transparent); opacity:0; transition:opacity 0.3s; }
        .dept-card:hover::after { opacity:1; }
        .dept-card:hover { transform:translateY(-6px); border-color:rgba(212,168,83,0.25); box-shadow:0 20px 40px rgba(0,0,0,0.3); }
        .dept-icon { font-size:2rem; margin-bottom:16px; }
        .dept-card h4 { font-size:0.95rem; font-weight:700; color:var(--white); margin-bottom:8px; line-height:1.4; }
        .dept-card p  { font-size:0.78rem; color:var(--muted); line-height:1.6; }
        .dept-link    { display:inline-flex; align-items:center; gap:6px; font-size:0.75rem; color:var(--gold); font-weight:600; margin-top:16px; letter-spacing:0.5px; }

        /* TESTIMONIALS */
        .testimonials { background:var(--mid); }
        .testi-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
        .testi-card { background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.07); border-radius:16px; padding:32px; transition:all 0.3s; }
        .testi-card:hover { background:rgba(212,168,83,0.06); border-color:rgba(212,168,83,0.2); }
        .stars       { color:var(--gold); font-size:0.85rem; margin-bottom:16px; letter-spacing:2px; }
        .testi-text  { font-family:var(--font-heading); font-size:1.1rem; color:rgba(255,255,255,0.75); line-height:1.7; font-style:italic; margin-bottom:20px; }
        .testi-author { display:flex; align-items:center; gap:12px; }
        .testi-avatar { width:42px; height:42px; border-radius:50%; background:linear-gradient(135deg,var(--gold),var(--amber)); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.9rem; color:var(--ink); flex-shrink:0; }
        .testi-name  { font-size:0.85rem; font-weight:700; color:var(--white); }
        .testi-role  { font-size:0.72rem; color:var(--muted); }

        /* HERO CHIP */
        .hero-chip { display:inline-flex; align-items:center; gap:8px; background:rgba(212,168,83,0.12); border:1px solid rgba(212,168,83,0.3); color:var(--amber); font-size:0.72rem; letter-spacing:2.5px; text-transform:uppercase; font-weight:700; padding:8px 16px; border-radius:100px; margin-bottom:28px; }
        .chip-dot  { width:6px; height:6px; background:var(--gold); border-radius:50%; animation:blink 1.5s infinite; }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

        /* ANIMATIONS */
        @keyframes heroReveal { from{opacity:0;transform:translateY(40px)} to{opacity:1;transform:translateY(0)} }
        @keyframes float { from{transform:translate(0,0) scale(1)} to{transform:translate(20px,-30px) scale(1.05)} }
        @keyframes pulse { from{opacity:0.5} to{opacity:1} }
        .orb { position:absolute; border-radius:50%; filter:blur(60px); animation:float 8s ease-in-out infinite alternate; pointer-events:none; }
        .orb1 { width:400px; height:400px; background:rgba(212,168,83,0.08); top:-100px; right:-100px; }
        .orb2 { width:300px; height:300px; background:rgba(30,42,69,0.6); bottom:100px; right:200px; animation-delay:2s; }
        .orb3 { width:200px; height:200px; background:rgba(212,168,83,0.06); top:200px; left:100px; animation-delay:4s; }

        /* CTA BANNER */
        .cta-banner { background:linear-gradient(135deg,var(--gold) 0%,#c8933b 100%); padding:80px; display:flex; justify-content:space-between; align-items:center; position:relative; overflow:hidden; }
        .cta-banner::before { content:'FCIT'; position:absolute; right:-40px; font-family:var(--font-heading); font-size:15rem; font-weight:700; color:rgba(0,0,0,0.08); pointer-events:none; line-height:1; }
        .cta-text { position:relative; z-index:1; }
        .cta-text h2 { font-family:var(--font-heading); font-size:2.8rem; font-weight:700; color:var(--ink); line-height:1.15; margin-bottom:12px; }
        .cta-text p  { color:rgba(12,15,26,0.65); font-size:0.95rem; max-width:380px; line-height:1.7; }
        .cta-actions { position:relative; z-index:1; display:flex; gap:14px; flex-direction:column; align-items:flex-end; }

        /* FOOTER */
        footer { background:#080B14; padding:60px 80px 30px; }
        .footer-grid { display:grid; grid-template-columns:1.8fr 1fr 1fr 1fr; gap:48px; padding-bottom:48px; border-bottom:1px solid rgba(255,255,255,0.06); margin-bottom:28px; }
        .footer-brand .tagline-text { font-size:0.82rem; color:rgba(255,255,255,0.4); line-height:1.8; margin-top:14px; max-width:280px; }
        footer h5 { font-size:0.72rem; letter-spacing:2px; text-transform:uppercase; color:var(--gold); font-weight:700; margin-bottom:18px; }
        footer ul { list-style:none; display:flex; flex-direction:column; gap:10px; }
        footer ul li a { color:rgba(255,255,255,0.45); text-decoration:none; font-size:0.82rem; transition:color 0.2s; }
        footer ul li a:hover { color:var(--gold); }
        .footer-bottom { display:flex; justify-content:space-between; align-items:center; font-size:0.75rem; color:rgba(255,255,255,0.25); }
        .footer-bottom a { color:rgba(255,255,255,0.35); text-decoration:none; }
        .footer-bottom a:hover { color:var(--gold); }
        .social-row { display:flex; gap:10px; margin-top:20px; }
        .social-btn { width:36px; height:36px; border-radius:8px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.08); display:flex; align-items:center; justify-content:center; font-size:0.9rem; color:var(--muted); text-decoration:none; transition:all 0.2s; }
        .social-btn:hover { background:var(--gold); color:var(--ink); border-color:var(--gold); }

        /* TERMINAL */
        .hero-terminal {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(212,168,83,0.2);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 24px 60px rgba(0,0,0,0.5),0 0 0 1px rgba(255,255,255,0.04);
    backdrop-filter: blur(20px);
    width: 100%;
    max-width: 800px;      /* longer */
    min-height: 520px;     /* taller */
    margin-left: -180px;    /* shift left */
    position: center;
}
        .hero-terminal::before { content:''; position:absolute; top:0; left:0; right:0; height:2px; background:linear-gradient(90deg,var(--gold),var(--amber)); }
        .terminal-header { background:rgba(212,168,83,0.06); border-bottom:1px solid rgba(255,255,255,0.06); padding:14px 18px; display:flex; align-items:center; gap:14px; }
        .terminal-float { animation: floatTerminal 4s ease-in-out infinite;box-shadow: 0 30px 80px rgba(0, 0, 0, 0.35); }
         @keyframes floatTerminal {
        0%, 100% {
        transform: translateY(0) rotate(-1.5deg);
        }
        50% {
        transform: translateY(-15px) rotate(1.5deg);
        }
        }
        .terminal-dots  { display:flex; gap:7px; }
        .terminal-dot   { width:12px; height:12px; border-radius:50%; }
        .dot-red    { background:#ff5f57; }
        .dot-yellow { background:#ffbd2e; }
        .dot-green  { background:#28c840; }
        .terminal-title-text { font-size:0.75rem; color:rgba(212,168,83,0.55); letter-spacing:1.5px; font-weight:600; flex:1; text-align:center; text-transform:uppercase; }
        .terminal-body  { padding:20px 22px; font-family:'Courier New',monospace; font-size:0.82rem; line-height:1.9; }
        .t-line   { display:block; }
        .t-prompt { color:var(--gold); font-weight:700; margin-right:8px; }
        .t-cmd    { color:#60a5fa; }
        .t-arg    { color:#f0c87a; }
        .t-out    { color:rgba(255,255,255,0.45); padding-left:20px; }
        .t-cursor { display:inline-block; width:9px; height:1.1em; background:var(--gold); vertical-align:middle; animation:blink 1s step-end infinite; }

        /* PAGE HERO (inner pages) */
        .page-hero { min-height:65vh; position:relative; display:flex; justify-content:space-between; align-items:center; gap:40px; padding:170px 80px 100px; overflow:hidden; flex-wrap:wrap; }
        .page-hero-bg { position:absolute; inset:0; background:radial-gradient(ellipse 70% 70% at 65% 45%,rgba(30,42,69,0.9) 0%,transparent 70%),linear-gradient(160deg,#0C0F1A 0%,#0e1520 50%,#111827 100%); }
        .page-hero-bg::before { content:''; position:absolute; inset:0; background-image:linear-gradient(rgba(212,168,83,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(212,168,83,0.04) 1px,transparent 1px); background-size:56px 56px; mask-image:radial-gradient(ellipse 80% 80% at 55% 50%,black,transparent); -webkit-mask-image:radial-gradient(ellipse 80% 80% at 55% 50%,black,transparent); }
        .page-hero-bg::after  { content:''; position:absolute; inset:0; background:radial-gradient(ellipse 45% 55% at 70% 35%,rgba(212,168,83,0.1) 0%,transparent 65%); animation:pulse 5s ease-in-out infinite alternate; }
        .page-hero-content { position:relative; z-index:2; max-width:720px; }
        .breadcrumb { display:flex; align-items:center; gap:10px; font-size:0.75rem; color:var(--muted); margin-bottom:28px; animation:heroReveal 0.8s ease both; }
        .breadcrumb a { color:var(--gold); text-decoration:none; font-weight:600; transition:opacity 0.2s; }
        .breadcrumb a:hover { opacity:0.8; }
        .breadcrumb span { color:rgba(255,255,255,0.2); }
        .page-hero h1 { font-family:var(--font-heading); font-size:clamp(2.8rem,6vw,5rem); font-weight:300; line-height:1.08; letter-spacing:-1px; color:var(--white); margin-bottom:22px; animation:heroReveal 0.8s 0.1s ease both; }
        .page-hero h1 em     { font-style:italic; color:var(--gold); font-weight:300; }
        .page-hero h1 strong { font-weight:700; display:block; }
        .page-hero-sub { font-size:1rem; color:rgba(255,255,255,0.55); line-height:1.8; max-width:540px; margin-bottom:38px; animation:heroReveal 0.8s 0.2s ease both; }
        .page-hero-actions { display:flex; gap:14px; flex-wrap:wrap; animation:heroReveal 0.8s 0.3s ease both; }

        /* HOD CARD */
        .hod-float { position:relative; margin:60px auto 0; z-index:2; animation:heroReveal 1s 0.4s ease both; background:rgba(255,255,255,0.04); backdrop-filter:blur(20px); border:1px solid rgba(212,168,83,0.2); border-radius:20px; padding:36px 32px; width:100%; max-width:400px; text-align:center; box-shadow:0 24px 60px rgba(0,0,0,0.4),0 0 0 1px rgba(255,255,255,0.04); }
        .hod-float::before { content:''; position:absolute; top:0; left:0; right:0; height:2px; background:linear-gradient(90deg,var(--gold),var(--amber)); border-radius:20px 20px 0 0; }
        .hod-avatar { width:80px; height:80px; background:linear-gradient(135deg,var(--gold),var(--amber)); border-radius:50%; margin:0 auto 16px; display:flex; align-items:center; justify-content:center; font-family:var(--font-heading); font-weight:700; font-size:1.8rem; color:var(--ink); box-shadow:0 0 24px rgba(212,168,83,0.35); line-height:1; }
        .hod-tag  { font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; color:var(--gold); font-weight:700; margin-bottom:8px; }
        .hod-name { font-family:var(--font-heading); font-size:1.3rem; font-weight:700; color:var(--white); margin-bottom:6px; }
        .hod-role { font-size:0.8rem; color:var(--muted); margin-bottom:20px; }
        .hod-quote-wrap { background:rgba(212,168,83,0.07); border-top:2px solid var(--gold); border-radius:8px; padding:16px; text-align:center; }
        .hod-quote-wrap p { font-family:var(--font-heading); font-size:0.9rem; color:rgba(255,255,255,0.65); line-height:1.65; font-style:italic; }

        /* VM CARDS */
        .vm-card { background:var(--ink); border-radius:14px; padding:28px; border-left:3px solid var(--gold); transition:transform 0.3s; }
        .vm-card:hover { transform:translateX(4px); }
        .vm-card h4 { font-size:0.68rem; letter-spacing:2.5px; text-transform:uppercase; color:var(--gold); font-weight:700; margin-bottom:10px; }
        .vm-card p  { font-size:0.88rem; color:rgba(255,255,255,0.6); line-height:1.75; }

        /* STATS BAR */
        .stats-bar { background:var(--deep); border-top:1px solid rgba(255,255,255,0.05); border-bottom:1px solid rgba(255,255,255,0.05); padding:0 80px; display:grid; grid-template-columns:repeat(4,1fr); }
        .stat-cell { text-align:center; padding:30px 12px; border-right:1px solid rgba(255,255,255,0.05); transition:background 0.3s; }
        .stat-cell:last-child { border-right:none; }
        .stat-cell:hover { background:rgba(212,168,83,0.04); }
        .stat-cell-icon { font-size:1.3rem; margin-bottom:8px; }
        .stat-cell-val  { font-family:var(--font-heading); font-size:2rem; font-weight:700; color:var(--gold); line-height:1; }
        .stat-cell-lbl  { font-size:0.7rem; color:var(--muted); margin-top:4px; letter-spacing:0.5px; }

        /* ACADEMICS TABS */
        .tab-row  { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:32px; }
        .tab-btn  { padding:10px 22px; border:1px solid rgba(255,255,255,0.12); border-radius:8px; background:transparent; color:rgba(255,255,255,0.6); font-family:var(--font-body); font-size:0.82rem; font-weight:600; cursor:pointer; transition:all 0.25s; }
        .tab-btn:hover  { border-color:rgba(212,168,83,0.4); color:var(--gold); }
        .tab-btn.active { background:var(--gold); color:var(--ink); border-color:var(--gold); }
        .tab-panel { display:none; } .tab-panel.active { display:block; }
        .course-table { width:100%; border-collapse:collapse; }
        .course-table th { background:rgba(212,168,83,0.12); color:var(--gold); font-size:0.72rem; letter-spacing:2px; text-transform:uppercase; padding:14px 16px; text-align:left; border-bottom:1px solid rgba(212,168,83,0.25); }
        .course-table td { padding:14px 16px; font-size:0.85rem; color:rgba(255,255,255,0.75); border-bottom:1px solid rgba(255,255,255,0.05); transition:background 0.2s; }
        .course-table tr:hover td { background:rgba(212,168,83,0.04); }
        .course-badge { display:inline-block; padding:3px 8px; border-radius:4px; font-size:0.68rem; font-weight:700; letter-spacing:0.5px; }
        .badge-core  { background:rgba(212,168,83,0.15); color:var(--gold); }
        .badge-elec  { background:rgba(96,165,250,0.15); color:#60a5fa; }
        .badge-lab   { background:rgba(74,222,128,0.15); color:#4ade80; }

        /* RESEARCH */
        .research-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; }
        .research-card { background:var(--deep); border:1px solid rgba(255,255,255,0.05); border-radius:14px; padding:32px 26px; transition:all 0.3s; }
        .research-card:hover { border-color:rgba(212,168,83,0.3); transform:translateY(-4px); box-shadow:0 16px 40px rgba(0,0,0,0.3); }
        .rc-icon { font-size:2.2rem; margin-bottom:16px; }
        .rc-name { font-family:var(--font-heading); font-size:1.2rem; font-weight:600; color:var(--white); margin-bottom:8px; }
        .rc-desc { font-size:0.8rem; color:var(--muted); line-height:1.7; margin-bottom:14px; }
        .rc-tags { display:flex; flex-wrap:wrap; gap:6px; }
        .rc-tag  { font-size:0.65rem; font-weight:700; padding:3px 8px; border-radius:4px; background:rgba(212,168,83,0.1); color:rgba(212,168,83,0.8); border:1px solid rgba(212,168,83,0.2); }

        /* PROJECTS */
        .projects-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
        .project-card { background:var(--deep); border:1px solid rgba(255,255,255,0.05); border-radius:16px; overflow:hidden; transition:all 0.3s; }
        .project-card:hover { border-color:rgba(212,168,83,0.3); transform:translateY(-6px); box-shadow:0 20px 50px rgba(0,0,0,0.35); }
        .proj-thumb { height:180px; background:linear-gradient(135deg,rgba(212,168,83,0.1),rgba(30,42,69,0.5)); display:flex; align-items:center; justify-content:center; font-size:3rem; position:relative; border-bottom:1px solid rgba(255,255,255,0.06); }
        .proj-status { position:absolute; top:14px; right:14px; font-size:0.65rem; font-weight:700; padding:4px 10px; border-radius:4px; letter-spacing:1px; text-transform:uppercase; }
        .status-active    { background:rgba(74,222,128,0.15); color:#4ade80; border:1px solid rgba(74,222,128,0.3); }
        .status-completed { background:rgba(212,168,83,0.15); color:var(--gold); border:1px solid rgba(212,168,83,0.3); }
        .proj-body  { padding:24px; }
        .proj-title { font-family:var(--font-heading); font-size:1.3rem; font-weight:600; color:var(--white); margin-bottom:8px; }
        .proj-desc  { font-size:0.82rem; color:var(--muted); line-height:1.7; margin-bottom:14px; }
        .proj-tags  { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:16px; }
        .proj-tag   { font-size:0.65rem; font-weight:700; padding:3px 8px; border-radius:4px; background:rgba(30,42,69,0.8); color:rgba(255,255,255,0.6); border:1px solid rgba(255,255,255,0.08); }
        .proj-meta  { display:flex; gap:16px; font-size:0.75rem; color:var(--muted); border-top:1px solid rgba(255,255,255,0.06); padding-top:14px; }
        .proj-meta span { color:var(--gold); font-weight:700; }

        /* TIMELINE */
        .timeline { position:relative; padding-left:40px; }
        .timeline::before { content:''; position:absolute; left:12px; top:0; bottom:0; width:2px; background:linear-gradient(to bottom,var(--gold),rgba(212,168,83,0.1)); }
        .timeline-item { position:relative; padding-bottom:40px; }
        .timeline-dot  { position:absolute; left:-34px; top:4px; width:16px; height:16px; border-radius:50%; background:var(--gold); box-shadow:0 0 12px rgba(212,168,83,0.5); }
        .timeline-date { font-size:0.7rem; letter-spacing:1.5px; text-transform:uppercase; color:var(--gold); font-weight:700; margin-bottom:6px; }
        .timeline-card { background:var(--deep); border:1px solid rgba(255,255,255,0.06); border-radius:12px; padding:24px; transition:all 0.3s; }
        .timeline-card:hover { border-color:rgba(212,168,83,0.25); }
        .timeline-title { font-family:var(--font-heading); font-size:1.2rem; font-weight:600; color:var(--white); margin-bottom:8px; }
        .timeline-desc  { font-size:0.85rem; color:var(--muted); line-height:1.7; }

        /* COMMUNITY */
        .club-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; }
        .club-card { background:var(--deep); border-radius:14px; padding:32px 24px; border:1px solid rgba(255,255,255,0.05); transition:all 0.3s; text-align:center; }
        .club-card:hover { border-color:rgba(212,168,83,0.25); transform:translateY(-6px); box-shadow:0 20px 40px rgba(0,0,0,0.3); }
        .club-icon { font-size:2.5rem; margin-bottom:14px; }
        .club-name { font-family:var(--font-heading); font-size:1.3rem; font-weight:600; color:var(--white); margin-bottom:6px; }
        .club-desc { font-size:0.8rem; color:var(--muted); line-height:1.7; margin-bottom:12px; }
        .club-members { font-size:0.72rem; color:var(--gold); font-weight:700; letter-spacing:0.5px; }

        /* NOTICE LIST */
        .notice-list { display:flex; flex-direction:column; }
        .notice-item { display:flex; gap:16px; padding:18px 0; border-bottom:1px solid rgba(255,255,255,0.05); transition:padding-left 0.2s; cursor:pointer; }
        .notice-item:hover { padding-left:8px; }
        .notice-date  { font-size:0.7rem; color:var(--muted); min-width:80px; padding-top:2px; line-height:1.6; }
        .notice-body  { flex:1; }
        .notice-title { font-size:0.87rem; color:rgba(255,255,255,0.78); line-height:1.55; font-weight:500; }

        /* CONTACT */
        .contact-grid { display:grid; grid-template-columns:1fr 1fr; gap:0; }
        .contact-left  { padding:80px; border-right:1px solid rgba(255,255,255,0.06); }
        .contact-right { padding:80px; }
        .contact-info-card { display:flex; gap:20px; align-items:flex-start; padding:24px; background:var(--deep); border:1px solid rgba(255,255,255,0.06); border-radius:14px; margin-bottom:16px; transition:all 0.3s; }
        .contact-info-card:hover { border-color:rgba(212,168,83,0.25); background:rgba(212,168,83,0.04); }
        .contact-ic-icon { width:44px; height:44px; border-radius:10px; background:rgba(212,168,83,0.12); border:1px solid rgba(212,168,83,0.25); display:flex; align-items:center; justify-content:center; color:var(--gold); font-size:1.1rem; flex-shrink:0; }
        .contact-ic-label { font-size:0.68rem; letter-spacing:1.5px; text-transform:uppercase; color:var(--muted); margin-bottom:4px; font-weight:700; }
        .contact-ic-value { font-size:0.9rem; color:var(--white); font-weight:600; }
        .form-row   { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px; }
        .form-field { margin-bottom:16px; }
        .form-field label { display:block; font-size:0.72rem; letter-spacing:1.5px; text-transform:uppercase; color:var(--gold); font-weight:700; margin-bottom:8px; }
        .form-field input,.form-field textarea,.form-field select { width:100%; background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.1); border-radius:10px; padding:14px 16px; color:var(--white); font-family:var(--font-body); font-size:0.9rem; transition:all 0.25s; outline:none; }
        .form-field input:focus,.form-field textarea:focus,.form-field select:focus { border-color:rgba(212,168,83,0.5); background:rgba(212,168,83,0.04); }
        .form-field textarea { resize:vertical; min-height:140px; }

        /* FACULTY BIG GRID */
        .faculty-big-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
        .fac-big-card { background:var(--deep); border:1px solid rgba(255,255,255,0.05); border-radius:16px; overflow:hidden; transition:all 0.3s; }
        .fac-big-card:hover { border-color:rgba(212,168,83,0.3); transform:translateY(-6px); box-shadow:0 20px 50px rgba(0,0,0,0.35); }
        .fac-big-header { background:linear-gradient(135deg,rgba(212,168,83,0.12),rgba(212,168,83,0.04)); border-bottom:1px solid rgba(212,168,83,0.15); padding:28px; text-align:center; }
        .fac-big-av { width:70px; height:70px; border-radius:50%; background:linear-gradient(135deg,var(--gold),var(--amber)); display:inline-flex; align-items:center; justify-content:center; font-family:var(--font-heading); font-size:1.5rem; font-weight:700; color:var(--ink); margin-bottom:12px; box-shadow:0 4px 20px rgba(212,168,83,0.35); }
        .fac-big-name  { font-family:var(--font-heading); font-size:1.3rem; font-style:italic; color:var(--white); margin-bottom:4px; }
        .fac-big-title { font-size:0.72rem; letter-spacing:1.5px; text-transform:uppercase; color:var(--gold); }
        .fac-big-body  { padding:24px; }
        .fac-spec-tags { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:14px; }
        .fac-spec-tag  { font-size:0.65rem; font-weight:700; padding:3px 8px; border-radius:4px; background:rgba(212,168,83,0.1); color:rgba(212,168,83,0.8); border:1px solid rgba(212,168,83,0.2); }
        .fac-bio { font-size:0.82rem; color:var(--muted); line-height:1.75; margin-bottom:16px; }
        .fac-stats-row { display:flex; gap:1px; background:rgba(255,255,255,0.06); border-radius:10px; overflow:hidden; margin-bottom:16px; }
        .fac-stat-cell { flex:1; text-align:center; padding:12px 8px; background:var(--ink); }
        .fac-stat-val  { font-family:var(--font-heading); font-size:1.3rem; font-weight:700; color:var(--gold); line-height:1; }
        .fac-stat-lbl  { font-size:0.65rem; color:var(--muted); margin-top:2px; letter-spacing:0.5px; }
        .fac-contact   { display:flex; gap:8px; }
        .fac-contact-btn { width:34px; height:34px; border-radius:8px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.08); display:flex; align-items:center; justify-content:center; color:var(--muted); font-size:0.85rem; text-decoration:none; transition:all 0.2s; }
        .fac-contact-btn:hover { background:var(--gold); color:var(--ink); border-color:var(--gold); }

        /* COMPACT FAC ROW */
        .fac-row-list { display:flex; flex-direction:column; gap:14px; }
        .fac-card-row { display:flex; align-items:center; gap:16px; background:var(--deep); border:1px solid rgba(255,255,255,0.05); border-radius:12px; padding:18px; transition:all 0.25s; }
        .fac-card-row:hover { border-color:rgba(212,168,83,0.25); transform:translateX(6px); }
        .fac-av { width:50px; height:50px; border-radius:50%; background:linear-gradient(135deg,var(--gold),var(--amber)); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.9rem; color:var(--ink); flex-shrink:0; }
        .fac-name { font-size:0.9rem; font-weight:700; color:var(--white); }
        .fac-role { font-size:0.75rem; color:var(--muted); margin-top:2px; }
        .fac-spec { font-size:0.72rem; color:var(--gold); font-weight:600; margin-top:3px; }

        /* VISION */
        .vision-cards { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:60px; }
        .vision-big-card { padding:48px; border-radius:16px; position:relative; overflow:hidden; }
        .vision-big-card.vision-v { background:linear-gradient(135deg,rgba(30,42,69,0.8),rgba(15,20,25,0.9)); border:1px solid rgba(212,168,83,0.25); }
        .vision-big-card.vision-m { background:var(--deep); border:1px solid rgba(255,255,255,0.06); }
        .vision-big-card h2 { font-family:var(--font-heading); font-size:2rem; color:var(--white); margin-bottom:16px; }
        .vision-big-card p  { font-size:0.9rem; color:rgba(255,255,255,0.6); line-height:1.9; }
        .vision-bg-letter { position:absolute; right:-20px; bottom:-30px; font-family:var(--font-heading); font-size:10rem; font-weight:700; color:rgba(212,168,83,0.06); pointer-events:none; line-height:1; }
        .values-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; }
        .value-card  { background:var(--deep); border:1px solid rgba(255,255,255,0.05); border-radius:14px; padding:32px 24px; transition:all 0.3s; }
        .value-card:hover { border-color:rgba(212,168,83,0.25); transform:translateY(-4px); }
        .value-icon { font-size:2rem; margin-bottom:14px; }
        .value-name { font-family:var(--font-heading); font-size:1.2rem; font-weight:600; color:var(--white); margin-bottom:8px; }
        .value-desc { font-size:0.82rem; color:var(--muted); line-height:1.7; }

        /* PLACEMENT */
        .placement-sec { background:var(--mid); }
        .placement-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; }
        .place-card { background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.07); border-radius:14px; padding:26px 22px; transition:all 0.3s; }
        .place-card:hover { background:rgba(212,168,83,0.06); border-color:rgba(212,168,83,0.25); transform:translateY(-4px); }
        .place-company { font-size:1.05rem; font-weight:800; color:var(--white); margin-bottom:4px; }
        .place-role    { font-size:0.78rem; color:var(--muted); margin-bottom:12px; }
        .place-pkg     { display:inline-block; background:rgba(212,168,83,0.12); border:1px solid rgba(212,168,83,0.25); color:var(--gold); font-size:0.82rem; font-weight:700; padding:4px 12px; border-radius:6px; }

        /* SPEC CARDS (reference-style specialization grid) */
        .spec-sec  { background:var(--deep); }
        .spec-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; }
        .spec-card { background:var(--ink); border-radius:14px; padding:30px 24px; border:1px solid rgba(255,255,255,0.05); transition:all 0.3s; cursor:pointer; }
        .spec-card:hover { border-color:rgba(212,168,83,0.3); background:rgba(212,168,83,0.04); transform:translateY(-4px); box-shadow:0 12px 32px rgba(0,0,0,0.3); }
        .spec-icon { font-size:2rem; margin-bottom:14px; }
        .spec-name { font-size:0.9rem; font-weight:700; color:var(--white); line-height:1.4; margin-bottom:6px; }
        .spec-desc { font-size:0.78rem; color:var(--muted); line-height:1.65; }

        /* LAB CARDS */
        .labs-sec  { background:var(--deep); }
        .labs-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; }
        .lab-card  { background:var(--ink); border:1px solid rgba(255,255,255,0.05); border-radius:14px; padding:32px 26px; transition:all 0.3s; }
        .lab-card:hover { border-color:rgba(212,168,83,0.3); background:rgba(212,168,83,0.03); transform:translateY(-4px); box-shadow:0 16px 40px rgba(0,0,0,0.3); }
        .lab-icon { font-size:2.2rem; margin-bottom:16px; }
        .lab-name  { font-family:var(--font-heading); font-size:1.2rem; font-weight:600; color:var(--white); margin-bottom:8px; }
        .lab-spec  { font-size:0.8rem; color:var(--muted); line-height:1.7; }

        /* FACULTY LIST (compact row style) */
        .faculty-list { display:flex; flex-direction:column; gap:14px; }
        .faculty-card { display:flex; align-items:center; gap:16px; background:var(--deep); border:1px solid rgba(255,255,255,0.05); border-radius:12px; padding:18px; transition:all 0.25s; }
        .faculty-card:hover { border-color:rgba(212,168,83,0.25); transform:translateX(6px); box-shadow:0 6px 20px rgba(0,0,0,0.2); }
        .fac-avatar { width:50px; height:50px; border-radius:50%; background:linear-gradient(135deg,var(--gold),var(--amber)); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.9rem; color:var(--ink); flex-shrink:0; }
        .fac-name   { font-size:0.9rem; font-weight:700; color:var(--white); }
        .fac-role   { font-size:0.75rem; color:var(--muted); margin-top:2px; }
        .fac-spec   { font-size:0.72rem; color:var(--gold); font-weight:600; margin-top:3px; }

        /* NOTICES + FACULTY 2-col layout */
        .notices-faculty { background:var(--ink); display:grid; grid-template-columns:1fr 1fr; padding:0; }
        .notices-col     { padding:80px; border-right:1px solid rgba(255,255,255,0.06); }
        .faculty-col     { padding:80px; }

        /* HERO (HOME PAGE) */
        .hero { min-height:100vh; position:relative; display:flex; align-items:center; padding:180px 80px 100px; overflow:hidden; }
        .hero-bg { position:absolute; inset:0; background:radial-gradient(ellipse 80% 60% at 70% 40%,rgba(30,42,69,0.8) 0%,transparent 70%),linear-gradient(160deg,#0C0F1A 0%,#111827 50%,#1a1f35 100%); }
        .hero-bg::before { content:''; position:absolute; inset:0; background-image:linear-gradient(rgba(212,168,83,0.05) 1px,transparent 1px),linear-gradient(90deg,rgba(212,168,83,0.05) 1px,transparent 1px); background-size:60px 60px; mask-image:radial-gradient(ellipse 80% 80% at 50% 50%,black,transparent); -webkit-mask-image:radial-gradient(ellipse 80% 80% at 50% 50%,black,transparent); }
        .hero-bg::after { content:''; position:absolute; inset:0; background:radial-gradient(ellipse 50% 50% at 75% 30%,rgba(212,168,83,0.12) 0%,transparent 60%); animation:pulse 4s ease-in-out infinite alternate; }
        .hero-content { position:relative; z-index:2; max-width:600px; flex:1; animation:heroReveal 1s ease both; }
        .hero-content h1 { font-family:var(--font-heading); font-size:clamp(3.2rem,7vw,5.5rem); font-weight:300; line-height:1.08; letter-spacing:-1px; color:var(--white); margin-bottom:24px; animation:heroReveal 1s 0.15s ease both; }
        .hero-content h1 em { font-style:italic; color:var(--gold); font-weight:300; }
        .hero-content h1 strong { font-weight:700; display:block; }
        .hero-sub { font-size:1rem; color:rgba(255,255,255,0.55); line-height:1.8; max-width:460px; margin-bottom:40px; font-weight:400; animation:heroReveal 1s 0.3s ease both; }
        .hero-actions { display:flex; gap:14px; flex-wrap:wrap; animation:heroReveal 1s 0.4s ease both; }

        /* HERO RIGHT — terminal float */
        .hero-right { position:absolute; right:80px; bottom:80px; z-index:2; display:flex; flex-direction:column; gap:14px; animation:heroReveal 1s 0.5s ease both; width:340px; }
        .terminal-float { background:rgba(255,255,255,0.04); backdrop-filter:blur(20px); border:1px solid rgba(212,168,83,0.2); border-radius:20px; overflow:hidden; box-shadow:0 24px 60px rgba(0,0,0,0.5),0 0 0 1px rgba(255,255,255,0.04); position:relative; }
        .terminal-float::before { content:''; position:absolute; top:0; left:0; right:0; height:2px; background:linear-gradient(90deg,var(--gold),var(--amber)); }
        .tf-header { background:rgba(212,168,83,0.06); border-bottom:1px solid rgba(255,255,255,0.06); padding:14px 18px; display:flex; align-items:center; gap:14px; }
        .tf-dots { display:flex; gap:7px; }
        .tf-dot { width:11px; height:11px; border-radius:50%; }
        .tf-dot-r { background:#ff5f57; }
        .tf-dot-y { background:#febc2e; }
        .tf-dot-g { background:#28c840; }
        .tf-label { font-size:0.72rem; color:rgba(212,168,83,0.6); letter-spacing:1.5px; font-weight:600; flex:1; text-align:center; text-transform:uppercase; }
        .tf-body { padding:18px 22px; font-family:'Courier New',monospace; font-size:0.8rem; line-height:2; }
        .tf-line { display:flex; gap:8px; }
        .tf-prompt { color:var(--gold); font-weight:700; flex-shrink:0; }
        .tf-cmd { color:#60a5fa; }
        .tf-arg { color:rgba(255,255,255,0.7); }
        .tf-out { color:rgba(255,255,255,0.5); padding-left:16px; }
        .tf-cursor { display:inline-block; width:8px; height:14px; background:var(--gold); animation:blink 1s step-end infinite; vertical-align:middle; }

        /* RESPONSIVE */
        @media (max-width:1100px) {
            section { padding:72px 40px; }
            .about-strip,.featured,.contact-grid { grid-template-columns:1fr; }
            .prog-grid,.research-grid,.projects-grid { grid-template-columns:repeat(2,1fr); }
            .dept-grid,.testi-grid,.faculty-big-grid { grid-template-columns:repeat(2,1fr); }
            .spec-grid { grid-template-columns:repeat(2,1fr); }
            .labs-grid { grid-template-columns:repeat(2,1fr); }
            .notices-faculty { grid-template-columns:1fr; }
            .notices-col,.faculty-col { padding:60px 40px; }
            .footer-grid { grid-template-columns:1fr 1fr; }
            .hod-float { margin-top:40px; }
            .stats-bar { grid-template-columns:repeat(2,1fr); }
            .vision-cards { grid-template-columns:1fr; }
        }
        @media (max-width:768px) {
            section { padding:60px 24px; }
            .hero { padding:160px 24px 80px; }
            .hero-right { display:none; }
            nav { padding:0 24px; }
            .nav-links-list { display:none; }
            .topbar { padding:6px 20px; font-size:0.65rem; }
            .marquee-wrap { top:90px; }
            .page-hero { padding:160px 24px 80px; }
            .page-hero h1 { font-size:2.5rem; }
            .prog-grid,.research-grid,.projects-grid,.club-grid { grid-template-columns:1fr; }
            .dept-grid,.testi-grid { grid-template-columns:1fr 1fr; }
            .faculty-big-grid { grid-template-columns:1fr; }
            .cta-banner { flex-direction:column; gap:32px; align-items:flex-start; padding:48px 24px; }
            .cta-actions { align-items:flex-start; }
            .footer-grid { grid-template-columns:1fr; }
            footer { padding:48px 24px 24px; }
            .values-grid { grid-template-columns:1fr 1fr; }
            .hero-right-panel { display:none; }
        }
        /* ── DEPT SWITCHER (About Page) ── */
.dept-switch-wrap {
    background: var(--deep);
    padding: 0 80px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    display: flex;
    gap: 0;
    position: sticky;
    top: 102px;
    z-index: 90;
}
.dept-switch-btn {
    padding: 20px 36px;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.4);
    cursor: pointer;
    border-bottom: 2px solid transparent;
    transition: all 0.25s;
    user-select: none;
    display: flex;
    align-items: center;
    gap: 10px;
}
.dept-switch-btn:hover {
    color: rgba(255,255,255,0.75);
    background: rgba(255,255,255,0.02);
}
.dept-switch-btn.active {
    color: var(--gold);
    border-bottom-color: var(--gold);
    background: rgba(212,168,83,0.05);
}
.dept-switch-badge {
    font-size: 0.62rem;
    background: rgba(212,168,83,0.12);
    color: var(--amber);
    border: 1px solid rgba(212,168,83,0.25);
    padding: 2px 8px;
    border-radius: 20px;
    letter-spacing: 1px;
}
.dept-switch-btn.active .dept-switch-badge {
    background: var(--gold);
    color: var(--ink);
}

/* ── DEPT PANELS ── */
.dept-panel { display: none; }
.dept-panel.active { display: block; }

/* ── DEPT HERO BAND ── */
.dept-band {
    padding: 60px 80px;
    display: grid;
    grid-template-columns: 1.3fr 1fr;
    gap: 0;
    min-height: 320px;
    position: relative;
    overflow: hidden;
}
.dept-band-left {
    padding-right: 60px;
    border-right: 1px solid rgba(255,255,255,0.06);
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.dept-band-left p {
    font-size: 0.92rem;
    color: rgba(255,255,255,0.55);
    line-height: 1.9;
    margin-bottom: 16px;
}
.dept-band-right {
    padding-left: 60px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: rgba(255,255,255,0.05);
    align-content: start;
}
.dept-band-stat {
    background: var(--deep);
    padding: 32px 28px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    transition: background 0.3s;
}
.dept-band-stat:hover { background: rgba(212,168,83,0.05); }
.dept-band-num   { font-family: var(--font-heading); font-size: 2.8rem; font-weight: 700; color: var(--gold); line-height: 1; }
.dept-band-lbl   { font-size: 0.75rem; color: var(--muted); margin-top: 6px; letter-spacing: 0.4px; }

/* ── COURSES TABLE ── */
.courses-section { background: var(--ink); padding: 80px; }
.courses-header  { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px; }

.course-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 32px; }
.course-tab  {
    padding: 8px 20px;
    border-radius: 8px;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    cursor: pointer;
    border: 1px solid rgba(255,255,255,0.1);
    color: rgba(255,255,255,0.5);
    transition: all 0.2s;
    background: transparent;
}
.course-tab:hover  { border-color: rgba(212,168,83,0.4); color: var(--amber); }
.course-tab.active { background: var(--gold); color: var(--ink); border-color: var(--gold); }

.course-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1px; background: rgba(255,255,255,0.05); border-radius: 16px; overflow: hidden; }

.course-card {
    background: var(--deep);
    padding: 28px 26px;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
}
.course-card::before {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 2px;
    background: var(--gold);
    transform: scaleX(0);
    transition: transform 0.3s;
    transform-origin: left;
}
.course-card:hover::before  { transform: scaleX(1); }
.course-card:hover          { background: rgba(30,42,69,0.8); }
.course-code   { font-size: 0.68rem; font-weight: 700; letter-spacing: 2px; color: var(--gold); margin-bottom: 8px; text-transform: uppercase; }
.course-name   { font-family: var(--font-heading); font-size: 1.1rem; font-weight: 600; color: var(--white); line-height: 1.35; margin-bottom: 8px; }
.course-meta   { font-size: 0.75rem; color: var(--muted); display: flex; gap: 12px; flex-wrap: wrap; }
.course-type   { display: inline-block; font-size: 0.62rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; padding: 2px 8px; border-radius: 4px; margin-bottom: 10px; }
.type-core     { background: #1a2a4a; color: #60a5fa; }
.type-elective { background: #1a3022; color: #4ade80; }
.type-lab      { background: #3a1a2a; color: #f472b6; }
.type-project  { background: #2a2010; color: #fbbf24; }

/* ── SPECIALITY STRIPS ── */
.spec-strips { background: var(--deep); padding: 80px; }
.spec-strip-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
.spec-strip {
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 16px;
    padding: 36px 32px;
    background: var(--ink);
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
}
.spec-strip::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(212,168,83,0.06), transparent);
    opacity: 0;
    transition: opacity 0.3s;
}
.spec-strip:hover::after { opacity: 1; }
.spec-strip:hover { border-color: rgba(212,168,83,0.25); transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,0.3); }

.spec-strip-icon { font-size: 2.2rem; margin-bottom: 16px; }
.spec-strip-name { font-size: 1rem; font-weight: 700; color: var(--white); margin-bottom: 8px; }
.spec-strip-desc { font-size: 0.82rem; color: var(--muted); line-height: 1.75; margin-bottom: 16px; }
.spec-strip-tags { display: flex; flex-wrap: wrap; gap: 6px; }
.spec-tag-pill   {
    font-size: 0.65rem; font-weight: 600;
    padding: 3px 10px; border-radius: 20px;
    background: rgba(212,168,83,0.1);
    border: 1px solid rgba(212,168,83,0.2);
    color: rgba(212,168,83,0.8);
}

@media (max-width: 1100px) {
    .dept-band       { grid-template-columns: 1fr; }
    .dept-band-left  { padding-right: 0; border-right: none; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 40px; margin-bottom: 40px; }
    .dept-band-right { padding-left: 0; grid-template-columns: repeat(4, 1fr); }
    .courses-section { padding: 60px 40px; }
    .course-grid     { grid-template-columns: repeat(2, 1fr); }
    .spec-strips     { padding: 60px 40px; }
    .dept-switch-wrap { padding: 0 40px; }
}
@media (max-width: 768px) {
    .dept-switch-wrap  { padding: 0 20px; top: 90px; }
    .dept-switch-btn   { padding: 16px 20px; font-size: 0.72rem; }
    .dept-band         { padding: 40px 24px; }
    .dept-band-right   { grid-template-columns: 1fr 1fr; }
    .courses-section   { padding: 48px 24px; }
    .course-grid       { grid-template-columns: 1fr; }
    .spec-strips       { padding: 48px 24px; }
    .spec-strip-grid   { grid-template-columns: 1fr; }
}
    </style>
<?php } // end luxuryHead()


function luxuryNav(string $active = ''): void { 
    global $conn, $s;
    ?>
    <div class="cursor" id="cursor"></div>
    <div class="cursor-ring" id="cursorRing"></div>

    <div class="topbar">
        <span> FCIT Department — Faculty of Computing &amp; Information Technology</span>
        <div>
            <a href="#">Admissions 2025–26</a>
            <a href="admin/login.php">Admin Login</a>
            
        </div>
    </div>

    <nav id="mainNav">
        <a href="index.php" class="nav-logo">
            <?php if (!empty($s['site_logo'])): ?>
                <img src="<?= $s['site_logo'] ?>" alt="Logo" style="height:48px; width:auto; border-radius:8px;">
            <?php else: ?>
                <div class="nav-emblem">F</div>
            <?php endif; ?>
            <div class="nav-name">
                <div class="site-abbr">FCIT</div>
                <div class="site-full">Faculty of Computing &amp; IT</div>
            </div>
        </a>
        <ul class="nav-links-list">
            <li><a href="index.php"       class="<?= $active==='home'         ? 'active-nav':'' ?>">Home</a></li>
            
            <li class="nav-dropdown">
                    <button class="nav-link dropdown-btn">School <i class="fas fa-chevron-down"></i></button>
                    <div class="dropdown-content">
                        <a href="SCA.php" class="dropdown-link">School Of Computer Application</a>
                        <a href="SCS.php" class="dropdown-link">School of Computer Science</a>
                    </div>
                </li>
            <li><a href="gallery.php"     class="<?= $active==='gallery'      ? 'active-nav':'' ?>">Gallery</a></li>
            <li><a href="research.php"    class="<?= $active==='research'     ? 'active-nav':'' ?>">Research</a></li>
            <li><a href="projects.php"    class="<?= $active==='projects'     ? 'active-nav':'' ?>">Projects</a></li>
            <li><a href="achievements.php" class="<?= $active==='achievements' ? 'active-nav':'' ?>">Achievements</a></li>
            <li><a href="community.php"   class="<?= $active==='community'    ? 'active-nav':'' ?>">Community</a></li>
            <li><a href="faculty.php"     class="<?= $active==='faculty'      ? 'active-nav':'' ?>">Faculty</a></li>
            <li><a href="contact.php" class="nav-apply">Contact →</a></li>
        </ul>
    </nav>

    <div class="marquee-wrap">
        <div class="marquee-track">
            <?php 
            $banners = $conn->query("SELECT banner_text FROM site_banners WHERE status = 1 ORDER BY sort_order ASC, id DESC");
            if ($banners && $banners->num_rows > 0):
                $items = [];
                while($b = $banners->fetch_assoc()) $items[] = htmlspecialchars($b['banner_text']);
                
                // Repeat twice for infinite scroll seamlessness
                $displayItems = array_merge($items, $items);
                foreach($displayItems as $text): ?>
                    <span><?= $text ?></span><span class="marquee-dot">✦</span>
                <?php endforeach;
            else: ?>
                <span>Welcome to FCIT — Faculty of Computing &amp; IT</span><span class="marquee-dot">✦</span>
                <span>Admissions Open 2025–26</span><span class="marquee-dot">✦</span>
            <?php endif; ?>
        </div>
    </div>

    <script>
    const _cur=document.getElementById('cursor'),_ring=document.getElementById('cursorRing');
    let mx=0,my=0,rx=0,ry=0;
    document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;});
    (function animC(){_cur.style.left=mx+'px';_cur.style.top=my+'px';rx+=(mx-rx)*0.12;ry+=(my-ry)*0.12;_ring.style.left=rx+'px';_ring.style.top=ry+'px';requestAnimationFrame(animC);})();
    document.querySelectorAll('a,button,.prog-card,.dept-card,.testi-card,.project-card,.fac-big-card,.club-card,.research-card,.fac-card-row,.news-item,.notice-item,.place-card').forEach(el=>{
        el.addEventListener('mouseenter',()=>{_cur.style.width='20px';_cur.style.height='20px';_ring.style.width='56px';_ring.style.height='56px';_ring.style.opacity='0.8';});
        el.addEventListener('mouseleave',()=>{_cur.style.width='10px';_cur.style.height='10px';_ring.style.width='36px';_ring.style.height='36px';_ring.style.opacity='0.5';});
    });
    const _nav=document.getElementById('mainNav'),_mq=document.querySelector('.marquee-wrap');
    window.addEventListener('scroll',()=>{
        if(window.scrollY>80){_nav.style.background='rgba(8,11,20,0.94)';_nav.style.backdropFilter='blur(18px)';_nav.style.padding='10px 48px';_nav.style.top='0';_nav.style.borderBottom='1px solid rgba(255,255,255,0.07)';if(_mq)_mq.style.top='70px';}
        else{_nav.style.background='';_nav.style.backdropFilter='';_nav.style.padding='';_nav.style.top='32px';_nav.style.borderBottom='';if(_mq)_mq.style.top='102px';}
    });
    function initSR(){const obs=new IntersectionObserver(entries=>{entries.forEach((e,i)=>{if(e.isIntersecting){setTimeout(()=>e.target.classList.add('visible'),(i%5)*80);obs.unobserve(e.target);}});},{threshold:0.1});document.querySelectorAll('.sr:not(.visible)').forEach(el=>obs.observe(el));}
    document.addEventListener('DOMContentLoaded',initSR);
    if(document.readyState!=='loading')initSR();
    </script>
<?php } // end luxuryNav()


function luxuryFooter(): void { ?>
    <div class="cta-banner">
        <div class="cta-text">
            <h2>Your Future Begins<br>at FCIT.</h2>
            <p>Applications are open for the 2025–26 academic year. Seats are limited — take the first step toward your extraordinary tech future today.</p>
        </div>
        <div class="cta-actions">
            <a href="contact.php" class="btn-dark">Apply for Admission 2025 →</a>
            <a href="academics.php" class="btn-outline-dark">View Programs</a>
        </div>
    </div>

    <footer>
        <div class="footer-grid">
            <div class="footer-brand">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:4px;">
                    <div class="nav-emblem" style="width:42px;height:42px;font-size:1.2rem;border-radius:10px;">F</div>
                    <div>
                        <div style="font-size:1rem;font-weight:800;color:var(--white);letter-spacing:2px;">FCIT</div>
                        <div style="font-size:0.65rem;color:var(--muted);letter-spacing:1px;text-transform:uppercase;">Faculty of Computing &amp; IT</div>
                    </div>
                </div>
                <div class="tagline-text">Nurturing innovation, excellence, and purpose in computing education. Shaping tomorrow's digital leaders — one line of code at a time.</div>
                <div class="social-row">
                    <a href="https://www.instagram.com/gmsafgcdvg?igsh=MWc5NDVuem9zMXI5MQ==" class="social-btn"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.instagram.com/gmu_bca_official?igsh=MXJlZ2hvd3JoajU5Mg==" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://www.facebook.com/share/1886qdz3mL/" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://youtube.com/@gmudvg?si=zj0zJ7fL2LlFtrmz" class="social-btn"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div>
                <h5>Academics</h5>
                <ul>
                    <li><a href="academics.php">MCA Programme</a></li>
                    <li><a href="research.php">Research Centers</a></li>
                    <li><a href="projects.php">Student Projects</a></li>
                </ul>
            </div>
            <div>
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="contact.php">Admissions 2025</a></li>
                    <li><a href="achievements.php">Achievements</a></li>
                    <li><a href="community.php">Community &amp; Clubs</a></li>
                    <li><a href="faculty.php">Faculty Directory</a></li>
                </ul>
            </div>
            <div>
                <h5>Contact</h5>
                <ul>
                    <li><a href="contact.php">📍 FACULTY OF COMPUTING AND IT ,1st Floor , Room No:W120</a></li>
                    <li><a href="#">📞 +91-9141158736</a></li>
                    <li><a href="#">📧 dean.fcit@gmu.ac.in</a></li>
                    <li><a href="#">🌐 https://gmu.ac.in</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> FCIT Department. All Rights Reserved.</span>
            <span><a href="#">Privacy Policy</a> &nbsp;|&nbsp; <a href="#">Terms of Use</a> &nbsp;|&nbsp; <a href="#">Sitemap</a></span>
        </div>
    </footer>
<?php } // end luxuryFooter()
?>
