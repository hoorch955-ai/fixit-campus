<?php
// Database connection and shared helper functions
session_start();
date_default_timezone_set('Asia/Karachi');

// MySQL on XAMPP (localhost). View the data at http://localhost/phpmyadmin
$DB_HOST = 'localhost';
$DB_NAME = 'fixit_campus';
$DB_USER = 'root';
$DB_PASS = '';          // XAMPP default: empty password

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec("SET time_zone = '+05:00'");
} catch (PDOException $e) {
    die('Database connection failed. Start MySQL in XAMPP and import database/fixit_campus.sql in phpMyAdmin.<br>Error: '
        . htmlspecialchars($e->getMessage()));
}

// Escape output to prevent XSS
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// Allow only logged-in users with the given role
function require_role($role) {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== $role) {
        header('Location: index.php');
        exit;
    }
}

function status_badge($status) {
    $class = strtolower(str_replace(' ', '-', $status));
    return '<span class="badge ' . $class . '">' . e($status) . '</span>';
}

function page_header($title) {
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>' . e($title) . ' - FixIt Campus</title>';
    echo '<link rel="stylesheet" href="style.css"></head><body>';
    echo '<header class="topbar"><div class="brand">';
    // University logo: shown only if images/cui-logo.jpg exists
    if (file_exists(__DIR__ . '/images/cui-logo.jpg')) {
        echo '<img src="images/cui-logo.jpg" alt="COMSATS University Islamabad logo" class="logo">';
    }
    echo '<span>FixIt Campus<small>COMSATS University Islamabad, Sahiwal Campus</small></span></div>';
    if (isset($_SESSION['user_id'])) {
        echo '<nav>';
        if ($_SESSION['role'] === 'admin') {
            echo '<a href="admin.php">All Complaints</a><a href="summary.php">Summary</a>';
        } else {
            echo '<a href="student.php">My Complaints</a>';
        }
        echo '<span class="user">' . e($_SESSION['name']) . ' (' . e($_SESSION['role']) . ')</span>';
        echo '<a href="logout.php" class="logout">Logout</a></nav>';
    }
    echo '</header><main class="container">';
}

function page_footer() {
    echo '</main><footer>Campus Complaint and Maintenance Management System</footer></body></html>';
}
