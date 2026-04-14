<?php
// ============================================================
// AUTH HELPER
// Include this at the top of every admin page to protect it.
// If admin is not logged in, they get redirected to login.
// ============================================================

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// This function checks if admin is logged in
function requireLogin() {
    if (!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id'])) {
        // Not logged in — send to login page
        header('Location: login.php');
        exit();
    }
}

// Helper: get current admin name from session
function adminName() {
    return isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin';
}

// Helper: sanitize any string before showing in HTML
function clean($str) {
    return htmlspecialchars(strip_tags(trim($str)), ENT_QUOTES, 'UTF-8');
}

// Helper: redirect with a flash message
function redirect($url, $msg = '', $type = 'success') {
    if ($msg) {
        $_SESSION['flash_msg']  = $msg;
        $_SESSION['flash_type'] = $type;
    }
    header('Location: ' . $url);
    exit();
}

// Helper: show and clear flash message
function flashMessage() {
    if (isset($_SESSION['flash_msg'])) {
        $type = $_SESSION['flash_type'] ?? 'success';
        $msg  = clean($_SESSION['flash_msg']);
        unset($_SESSION['flash_msg'], $_SESSION['flash_type']);
        $color = ($type === 'error') ? '#ff5f57' : '#28c840';
        $bg    = ($type === 'error') ? 'rgba(255,95,87,0.1)' : 'rgba(40,200,64,0.1)';
        echo "<div class='flash flash-{$type}' style='background:{$bg};border:1px solid {$color};color:{$color};padding:12px 20px;border-radius:8px;margin-bottom:20px;font-size:0.88rem;'>
                {$msg}
              </div>";
    }
}
?>