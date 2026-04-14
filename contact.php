<?php
require_once 'theme.php';
$sent = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name && $email && $message) { $sent = true; }
    else { $error = 'Please fill in all required fields.'; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><?php luxuryHead('Contact — FCIT'); ?></head>
<body>
<?php luxuryNav('contact'); ?>

<div class="page-hero">
    <div class="page-hero-bg"></div>
    <div class="orb orb1"></div><div class="orb orb3"></div>
    <div class="page-hero-content">
        <div class="breadcrumb"><a href="index.php">FCIT Home</a><span>›</span><span style="color:var(--gold);">Contact</span></div>
        <div class="hero-chip"><div class="chip-dot"></div>We'd Love to Hear From You</div>
        <h1><em>Get in</em><strong>Touch With Us</strong></h1>
        <p class="page-hero-sub">Whether you're a prospective student, industry partner, researcher, or alumni — our team is ready to connect, answer your questions, and explore opportunities together.</p>
        <div class="page-hero-actions">
            <a href="academics.php" class="btn-gold">Explore Programs →</a>
            <a href="faculty.php" class="btn-ghost">Meet Faculty</a>
        </div>
    </div>
</div>

<!-- CONTACT GRID -->
<div style="background:var(--deep);">
    <div class="contact-grid">
        <!-- Left: Info -->
        <div class="contact-left">
            <div class="eyebrow">Reach Us</div>
            <h2 class="sec-title">Contact<br><em>Information</em></h2>
            <div class="gold-line"></div>

            <?php if ($sent): ?>
            <div style="background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);border-radius:12px;padding:20px;margin-bottom:24px;color:#4ade80;font-size:0.9rem;">
                ✓ Thank you, your message has been sent. We'll respond within 24 hours.
            </div>
            <?php elseif ($error): ?>
            <div style="background:rgba(248,113,113,0.1);border:1px solid rgba(248,113,113,0.3);border-radius:12px;padding:20px;margin-bottom:24px;color:#f87171;font-size:0.9rem;">
                ✕ <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <div class="contact-info-card">
                <div class="contact-ic-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div><div class="contact-ic-label">Address</div><div class="contact-ic-value">FACULTY OF COMPUTING AND IT ,1st Floor , Room No:W120</div></div>
            </div>
            <div class="contact-info-card">
                <div class="contact-ic-icon"><i class="fas fa-phone"></i></div>
                <div><div class="contact-ic-label">Phone</div><div class="contact-ic-value">+91-9141158736</div></div>
            </div>
            <div class="contact-info-card">
                <div class="contact-ic-icon"><i class="fas fa-envelope"></i></div>
                <div><div class="contact-ic-label">Email</div><div class="contact-ic-value">dean.fcit@gmu.ac.in</div></div>
            </div>
            <div class="contact-info-card">
                <div class="contact-ic-icon"><i class="fas fa-clock"></i></div>
                <div><div class="contact-ic-label">Office Hours</div><div class="contact-ic-value">Mon–Fri, 9:30 AM – 5:30 PM</div></div>
            </div>

            <div style="margin-top:32px;">
                <div style="font-size:0.72rem;letter-spacing:2px;text-transform:uppercase;color:var(--gold);font-weight:700;margin-bottom:14px;">Follow Us</div>
                <div class="social-row">
                    <a href="https://www.instagram.com/gmsafgcdvg?igsh=MWc5NDVuem9zMXI5MQ==" class="social-btn"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.instagram.com/gmu_bca_official?igsh=MXJlZ2hvd3JoajU5Mg==" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://www.facebook.com/share/1886qdz3mL/" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://youtube.com/@gmudvg?si=zj0zJ7fL2LlFtrmz" class="social-btn"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>

        <!-- Right: Form -->
        <div class="contact-right">
            <div class="eyebrow">Send a Message</div>
            <h2 class="sec-title">Write to <em>Us</em></h2>
            <div class="gold-line"></div>
            <form method="POST">
                <div class="form-row">
                    <div class="form-field"><label>Full Name *</label><input type="text" name="name" placeholder="Your full name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required></div>
                    <div class="form-field"><label>Email Address *</label><input type="email" name="email" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></div>
                </div>
                <div class="form-field"><label>Subject</label><input type="text" name="subject" placeholder="How can we help?" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>"></div>
                <div class="form-field"><label>Enquiry Type</label>
                    <select name="type">
                        <option>Admissions</option>
                        <option>Academic</option>
                        <option>Placement</option>
                        <option>Research Collaboration</option>
                        <option>General</option>
                    </select>
                </div>
                <div class="form-field"><label>Message *</label><textarea name="message" placeholder="Your message..."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></div>
                <button type="submit" class="btn-gold" style="width:100%;justify-content:center;">Send Message →</button>
            </form>
        </div>
    </div>
</div>

<?php luxuryFooter(); ?>
</body>
</html>
