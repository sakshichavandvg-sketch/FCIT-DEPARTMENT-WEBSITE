<?php
// ============================================================
// DELETE FACULTY — removes record + photo file
// No HTML needed — processes and redirects immediately
// ============================================================
require_once '../config/auth.php';
require_once '../config/db.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect('faculty.php', 'Invalid ID.', 'error');
}

// Fetch the record first to get photo filename
$stmt = $conn->prepare("SELECT photo FROM faculty WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    redirect('faculty.php', 'Faculty member not found.', 'error');
}

// Delete photo file from server
if ($row['photo'] && file_exists('../uploads/faculty/' . $row['photo'])) {
    unlink('../uploads/faculty/' . $row['photo']);
}

// Delete database record
$stmt = $conn->prepare("DELETE FROM faculty WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();

redirect('faculty.php', 'Faculty member deleted.');
?>