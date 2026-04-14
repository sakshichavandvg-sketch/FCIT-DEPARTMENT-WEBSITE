<?php
// ============================================================
// SHARED HEAD — CSS for all admin pages
// ============================================================
?>
<style>
:root {
    --gold:   #D4A853;
    --amber:  #f0c060;
    --ink:    #0C0F1A;
    --deep:   #111827;
    --panel:  #161b22;
    --border: rgba(255,255,255,0.07);
    --muted:  rgba(255,255,255,0.4);
    --white:  #ffffff;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    background: var(--ink);
    color: var(--white);
    min-height: 100vh;
    font-size: 14px;
    line-height: 1.6;
}

/* ── LAYOUT ─────────────────────────────────── */
.admin-wrapper { display: flex; min-height: calc(100vh - 60px); }

.admin-main {
    flex: 1;
    padding: 32px 36px;
    overflow-x: hidden;
}

/* ── TOP NAV ─────────────────────────────────── */
.admin-topnav {
    height: 60px;
    background: var(--panel);
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 24px;
    position: sticky;
    top: 0;
    z-index: 100;
}
.topnav-logo {
    font-size: 1.1rem;
    font-weight: 800;
    letter-spacing: -0.5px;
    color: var(--white);
}
.topnav-logo span { color: var(--gold); }
.topnav-right {
    display: flex;
    align-items: center;
    gap: 16px;
    font-size: 0.82rem;
    color: var(--muted);
}
.topnav-user { color: var(--white); font-weight: 600; }
.topnav-logout {
    color: rgba(255,95,87,0.8);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.8rem;
    padding: 5px 12px;
    border: 1px solid rgba(255,95,87,0.3);
    border-radius: 6px;
    transition: background 0.2s;
}
.topnav-logout:hover { background: rgba(255,95,87,0.1); }

/* ── SIDEBAR ─────────────────────────────────── */
.admin-sidebar {
    width: 220px;
    background: var(--panel);
    border-right: 1px solid var(--border);
    padding: 24px 0;
    flex-shrink: 0;
    min-height: calc(100vh - 60px);
}
.sidebar-section-label {
    font-size: 0.62rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.2);
    padding: 0 20px;
    margin: 16px 0 8px;
}
.sidebar-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 20px;
    color: rgba(255,255,255,0.5);
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.2s;
    border-left: 3px solid transparent;
}
.sidebar-link:hover { background: rgba(255,255,255,0.04); color: var(--white); }
.sidebar-link.active {
    color: var(--gold);
    background: rgba(212,168,83,0.08);
    border-left-color: var(--gold);
}
.sidebar-icon { font-size: 1rem; width: 20px; text-align: center; }

/* ── PAGE HEADER ─────────────────────────────── */
.admin-topbar {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 28px;
}
.page-title { font-size: 1.5rem; font-weight: 700; }
.page-sub   { color: var(--muted); font-size: 0.82rem; margin-top: 4px; }
.back-link  { color: var(--gold); text-decoration: none; font-size: 0.82rem; }

/* ── STAT CARDS ──────────────────────────────── */
.stat-cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 28px;
}
.stat-card {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 22px 20px;
    transition: border-color 0.2s;
}
.stat-card:hover { border-color: rgba(212,168,83,0.25); }
.stat-card-icon { font-size: 1.5rem; margin-bottom: 8px; }
.stat-card-val  { font-size: 1.8rem; font-weight: 700; color: var(--gold); line-height: 1; }
.stat-card-lbl  { font-size: 0.75rem; color: var(--muted); margin-top: 4px; margin-bottom: 12px; }
.stat-card-link { font-size: 0.75rem; color: var(--gold); text-decoration: none; font-weight: 600; }

/* ── CARDS ───────────────────────────────────── */
.admin-card {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 20px;
}
.admin-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border);
}
.admin-card-header h2 { font-size: 1rem; font-weight: 600; }

/* ── TABLE ───────────────────────────────────── */
.admin-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.84rem;
}
.admin-table th {
    text-align: left;
    padding: 10px 14px;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--muted);
    border-bottom: 1px solid var(--border);
}
.admin-table td {
    padding: 14px 14px;
    border-bottom: 1px solid rgba(255,255,255,0.03);
    vertical-align: middle;
}
.admin-table tr:hover td { background: rgba(255,255,255,0.02); }

/* ── BADGES ──────────────────────────────────── */
.dept-badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 6px;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    background: rgba(212,168,83,0.12);
    color: var(--amber);
    border: 1px solid rgba(212,168,83,0.2);
}
.status-badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.68rem;
    font-weight: 700;
}
.status-active   { background: rgba(40,200,64,0.12); color: #28c840; border: 1px solid rgba(40,200,64,0.2); }
.status-inactive { background: rgba(255,95,87,0.12); color: #ff7f7a; border: 1px solid rgba(255,95,87,0.2); }

/* ── AVATARS ─────────────────────────────────── */
.table-avatar {
    width: 40px; height: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid rgba(212,168,83,0.3);
}
.table-avatar-placeholder {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold), var(--amber));
    color: var(--ink);
    font-size: 0.72rem;
    font-weight: 800;
    display: flex; align-items: center; justify-content: center;
}

/* ── ACTION BUTTONS ──────────────────────────── */
.action-btns { display: flex; gap: 6px; }
.btn-edit, .btn-delete {
    display: inline-flex; align-items: center; justify-content: center;
    width: 32px; height: 32px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: background 0.2s;
    cursor: pointer;
    border: none;
    background: transparent;
}
.btn-edit:hover   { background: rgba(96,165,250,0.15); }
.btn-delete:hover { background: rgba(255,95,87,0.15); }

/* ── FORMS ───────────────────────────────────── */
.form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-grid-4 { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; }

.form-group { margin-bottom: 18px; }
.form-group label {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 7px;
}
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 9px;
    padding: 11px 14px;
    color: var(--white);
    font-size: 0.88rem;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    font-family: inherit;
    resize: vertical;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: rgba(212,168,83,0.5);
    box-shadow: 0 0 0 3px rgba(212,168,83,0.07);
}
.form-group select option { background: #1e2535; }
.form-hint { font-size: 0.72rem; color: rgba(255,255,255,0.25); margin-top: 5px; display: block; }
.file-input { padding: 8px 14px; cursor: pointer; }

.toggle-label { display: flex; align-items: center; gap: 10px; cursor: pointer; }
.toggle-label input[type=checkbox] { width: 18px; height: 18px; accent-color: var(--gold); }
.toggle-text { font-size: 0.88rem; color: var(--white); text-transform: none; letter-spacing: 0; font-weight: 500; }

.form-actions { display: flex; gap: 12px; align-items: center; margin-top: 8px; }

/* ── BUTTONS ─────────────────────────────────── */
.btn-gold-sm {
    display: inline-block;
    background: linear-gradient(135deg, var(--gold), #c49840);
    color: var(--ink);
    padding: 9px 20px;
    border-radius: 9px;
    font-size: 0.82rem;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    border: none;
    transition: opacity 0.2s, transform 0.15s;
}
.btn-gold-sm:hover { opacity: 0.9; transform: translateY(-1px); }

.btn-outline-sm {
    display: inline-block;
    background: transparent;
    color: var(--muted);
    padding: 9px 20px;
    border-radius: 9px;
    font-size: 0.82rem;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid rgba(255,255,255,0.12);
    transition: border-color 0.2s, color 0.2s;
}
.btn-outline-sm:hover { border-color: rgba(255,255,255,0.3); color: var(--white); }

/* ── MISC ────────────────────────────────────── */
.error-box {
    background: rgba(255,95,87,0.08);
    border: 1px solid rgba(255,95,87,0.3);
    color: #ff9f9a;
    padding: 16px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 0.86rem;
}

.quick-links {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 8px;
}
.quick-link {
    display: inline-block;
    background: var(--panel);
    border: 1px solid var(--border);
    color: var(--muted);
    padding: 10px 18px;
    border-radius: 10px;
    font-size: 0.82rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
}
.quick-link:hover { border-color: rgba(212,168,83,0.3); color: var(--gold); }

.filter-bar {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}
.filter-input, .filter-select {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 9px;
    padding: 9px 14px;
    color: var(--white);
    font-size: 0.84rem;
    outline: none;
}
.filter-input { flex: 1; min-width: 200px; }
.filter-input:focus, .filter-select:focus { border-color: rgba(212,168,83,0.4); }

/* Flash messages */
.flash { margin-bottom: 20px; padding: 12px 20px; border-radius: 9px; font-size: 0.86rem; }

@media (max-width: 1024px) {
    .stat-cards { grid-template-columns: repeat(2,1fr); }
    .form-grid-4 { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 768px) {
    .admin-sidebar { display: none; }
    .form-grid-2 { grid-template-columns: 1fr; }
}
</style>