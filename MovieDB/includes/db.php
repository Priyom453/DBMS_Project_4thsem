<?php
session_start();
// ── DATABASE CONFIG ──────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'moviedb');
// ── UPLOAD PATHS ─────────────────────────────────────────────
define('UPLOAD_DIR',    $_SERVER['DOCUMENT_ROOT'] . '/MovieDB/uploads/posters/');
define('UPLOAD_URL',    '/MovieDB/uploads/posters/');
define('ACTOR_DIR',     $_SERVER['DOCUMENT_ROOT'] . '/MovieDB/uploads/actors/');
define('ACTOR_URL',     '/MovieDB/uploads/actors/');
define('SERIES_DIR',    $_SERVER['DOCUMENT_ROOT'] . '/MovieDB/uploads/series/');
define('SERIES_URL',    '/MovieDB/uploads/series/');
// ── CONNECTION ───────────────────────────────────────────────
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) die(json_encode(['error' => $conn->connect_error]));
$conn->set_charset('utf8mb4');
// ── HELPER FUNCTIONS ─────────────────────────────────────────
function isLoggedIn()  { return isset($_SESSION['user_id']); }
function isAdmin()     { return isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; }
function currentUser() { return $_SESSION['username'] ?? 'Guest'; }
function userId()      { return isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0; }
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../login.php');
        exit;
    }
}
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ../login.php');
        exit;
    }
}
// ── UPLOAD HELPER ────────────────────────────────────────────
function handleUpload($fileKey, $dir, $prefix) {
    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'No file uploaded'];
    }
    $file = $_FILES[$fileKey];
    $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed)) return ['success' => false, 'error' => 'Only JPG/PNG/WebP allowed'];
    if ($file['size'] > 5 * 1024 * 1024) return ['success' => false, 'error' => 'Max 5MB'];
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $fname = $prefix . '_' . time() . '.' . $ext;
    $path  = $dir . $fname;
    if (move_uploaded_file($file['tmp_name'], $path)) {
        return ['success' => true, 'filename' => $fname, 'path' => $path];
    }
    return ['success' => false, 'error' => 'Upload failed'];
}
?>
