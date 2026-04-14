<?php
// ============================================================
// DATABASE CONNECTION FILE
// Include this at the top of any page that needs DB access:
//   require_once '../config/db.php';  (from /admin/ folder)
//   require_once 'config/db.php';     (from root folder)
// ============================================================

define('DB_HOST', '127.0.0.1');   // XAMPP default
define('DB_USER', 'root');        // XAMPP default username
define('DB_PASS', '');            // XAMPP default = empty password
define('DB_NAME', 'fcit_db');     // database we created

// Create MySQLi connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection — stop everything if it fails
if ($conn->connect_error) {
    die('
        <div style="font-family:sans-serif;padding:40px;background:#1a0000;color:#ff5f57;border:1px solid #ff5f57;border-radius:8px;max-width:600px;margin:40px auto;">
            <h2>Database Connection Failed</h2>
            <p>' . $conn->connect_error . '</p>
            <p style="color:#aaa;font-size:0.85rem;">
                Check: XAMPP MySQL is running · DB name is fcit_db · username is root · password is empty
            </p>
        </div>
    ');
}

// Set character set to UTF-8 (handles Indian language characters)
$conn->set_charset('utf8mb4');
?>