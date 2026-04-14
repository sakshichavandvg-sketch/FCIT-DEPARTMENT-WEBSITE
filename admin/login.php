<?php
// ============================================================
// ADMIN LOGIN PAGE
// URL: http://localhost/your-project/admin/login.php
// ============================================================

session_start();

// If already logged in, go straight to dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

require_once '../config/db.php';

$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Basic validation
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        // Fetch admin by email using prepared statement
        $stmt = $conn->prepare("SELECT id, name, email, password FROM admins WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin  = $result->fetch_assoc();
        $stmt->close();

        if ($admin && password_verify($password, $admin['password'])) {
            // Password matches — create session
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email']= $admin['email'];

            // Regenerate session ID to prevent session fixation attack
            session_regenerate_id(true);

            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — FCIT</title>
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Segoe UI', system-ui, sans-serif;
    background: #0C0F1A;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

/* background orbs */
body::before, body::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    pointer-events: none;
}
body::before {
    width: 400px; height: 400px;
    background: rgba(212,168,83,0.08);
    top: -100px; right: -100px;
}
body::after {
    width: 300px; height: 300px;
    background: rgba(30,42,69,0.6);
    bottom: -80px; left: -80px;
}

.login-card {
    background: #111827;
    border: 1px solid rgba(212,168,83,0.2);
    border-radius: 20px;
    padding: 48px 44px;
    width: 100%;
    max-width: 420px;
    position: relative;
    z-index: 2;
    box-shadow: 0 32px 80px rgba(0,0,0,0.6);
}

.login-logo {
    text-align: center;
    margin-bottom: 32px;
}
.login-logo .badge {
    display: inline-block;
    background: linear-gradient(135deg, #D4A853, #f0c060);
    color: #0C0F1A;
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 4px 12px;
    border-radius: 20px;
    margin-bottom: 12px;
}
.login-logo h1 {
    font-size: 1.8rem;
    color: #fff;
    font-weight: 700;
    letter-spacing: -0.5px;
}
.login-logo h1 span { color: #D4A853; }
.login-logo p {
    font-size: 0.8rem;
    color: rgba(255,255,255,0.4);
    margin-top: 6px;
}

.form-group { margin-bottom: 20px; }
.form-group label {
    display: block;
    font-size: 0.78rem;
    font-weight: 600;
    color: rgba(255,255,255,0.5);
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 8px;
}
.form-group input {
    width: 100%;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    padding: 13px 16px;
    color: #fff;
    font-size: 0.92rem;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
}
.form-group input:focus {
    border-color: rgba(212,168,83,0.5);
    box-shadow: 0 0 0 3px rgba(212,168,83,0.08);
}

.btn-login {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #D4A853, #c49840);
    color: #0C0F1A;
    font-size: 0.92rem;
    font-weight: 700;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    letter-spacing: 0.5px;
    margin-top: 8px;
    transition: opacity 0.2s, transform 0.15s;
}
.btn-login:hover { opacity: 0.92; transform: translateY(-1px); }

.error-msg {
    background: rgba(255,95,87,0.1);
    border: 1px solid rgba(255,95,87,0.3);
    color: #ff7f7a;
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 0.84rem;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.login-footer {
    text-align: center;
    margin-top: 24px;
    font-size: 0.75rem;
    color: rgba(255,255,255,0.2);
}

.divider {
    height: 1px;
    background: rgba(255,255,255,0.07);
    margin: 28px 0;
}
</style>
</head>
<body>

<div class="login-card">
    <div class="login-logo">
        <div class="badge">Admin Panel</div>
        <h1>FC<span>IT</span></h1>
        <p>Faculty of Computing &amp; Information Technology</p>
    </div>

    <?php if ($error): ?>
    <div class="error-msg">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php" autocomplete="off">

        <div class="form-group">
            <label>Email Address</label>
            <input
                type="email"
                name="email"
                placeholder="admin@fcit.edu"
                value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="••••••••"
                required
            >
        </div>

        <button type="submit" class="btn-login">Sign In to Dashboard →</button>
    </form>

    <div class="divider"></div>
    <div class="login-footer">
        🔒 Secure admin access · FCIT &copy; <?= date('Y') ?>
    </div>
</div>

</body>
</html>