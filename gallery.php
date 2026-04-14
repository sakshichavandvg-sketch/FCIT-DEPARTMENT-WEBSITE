<?php
require_once 'theme.php';
require_once 'config/db.php';

$gallery = [];
$res = $conn->query("SELECT * FROM college_gallery ORDER BY created_at DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $gallery[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php luxuryHead('College Gallery — FCIT'); ?>
<style>
.gallery-grid {
    column-count: 3;
    column-gap: 24px;
    padding: 0 80px 100px;
}
@media (max-width: 1024px) { .gallery-grid { column-count: 2; } }
@media (max-width: 768px) { .gallery-grid { column-count: 1; padding: 0 40px 80px; } }

.gallery-card {
    break-inside: avoid;
    margin-bottom: 24px;
    background: var(--deep);
    border: 1px solid rgba(255,255,255,0.05);
    border-radius: 16px;
    overflow: hidden;
    position: relative;
    cursor: none; /* for custom cursor if present */
}

/* Hover effects */
.gallery-thumb-wrap {
    overflow: hidden;
    position: relative;
}
.gallery-thumb {
    width: 100%;
    display: block;
    transition: transform 0.5s cubic-bezier(0.2, 0.8, 0.2, 1);
}
.gallery-card:hover .gallery-thumb {
    transform: scale(1.05);
}
.gallery-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(0deg, rgba(12,15,26,0.95) 0%, rgba(12,15,26,0.2) 60%, transparent 100%);
    opacity: 0;
    transition: opacity 0.3s;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 24px;
}
.gallery-card:hover .gallery-overlay {
    opacity: 1;
}

.gallery-info {
    padding: 20px 24px;
}
.gallery-cat {
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 6px;
}
.gallery-title {
    font-family: var(--font-heading);
    font-size: 1.4rem;
    font-weight: 600;
    color: var(--white);
    line-height: 1.2;
    margin-bottom: 8px;
}
.gallery-desc {
    font-size: 0.85rem;
    color: var(--muted);
    line-height: 1.6;
}

/* Fallback if overlay isn't used */
.gallery-card:hover {
    border-color: rgba(212,168,83,0.3);
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}
</style>
</head>
<body>
<?php luxuryNav('gallery'); ?>

<div class="page-hero" style="min-height: 50vh; padding-top: 140px; padding-bottom: 60px;">
    <div class="page-hero-bg"></div>
    <div class="orb orb1"></div><div class="orb orb3"></div>
    <div class="page-hero-content">
        <div class="breadcrumb"><a href="index.php">FCIT Home</a><span>›</span><span style="color:var(--gold);">Gallery</span></div>
        <h1><em>Campus</em><strong>Gallery &amp; Events</strong></h1>
        <p class="page-hero-sub">A visual journey through our academic achievements, hackathons, research symposiums, and vibrant student life at FCIT.</p>
    </div>
</div>

<div class="gallery-grid">
    <?php if (empty($gallery)): ?>
        <div style="grid-column: 1 / -1; text-align: center; padding: 60px; color: var(--muted);">
            No gallery images found. Navigate to the admin panel to upload images.
        </div>
    <?php else: ?>
        <?php foreach ($gallery as $img): ?>
        <div class="gallery-card sr">
            <div class="gallery-thumb-wrap">
                <img src="<?= htmlspecialchars($img['image_path']) ?>" alt="<?= htmlspecialchars($img['title']) ?>" class="gallery-thumb">
                <div class="gallery-overlay">
                    <div class="gallery-cat"><?= htmlspecialchars($img['category']) ?></div>
                    <div class="gallery-title"><?= htmlspecialchars($img['title']) ?></div>
                </div>
            </div>
            <div class="gallery-info">
                <?php if (!empty($img['description'])): ?>
                    <div class="gallery-desc"><?= htmlspecialchars($img['description']) ?></div>
                <?php else: ?>
                    <div class="gallery-cat" style="margin:0;"><?= htmlspecialchars($img['category']) ?></div>
                    <div class="gallery-title" style="margin:0; font-size:1.2rem;"><?= htmlspecialchars($img['title']) ?></div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php luxuryFooter(); ?>
</body>
</html>
