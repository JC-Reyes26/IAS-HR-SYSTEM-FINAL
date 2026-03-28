<?php
session_start();

// 1. Check kung may active session ID
if (!isset($_SESSION['id'])) {
    echo "expired";
    exit();
}

// 2. OPTIONAL: Auto-logout after 30 minutes of inactivity
$idle_limit = 1800; // 30 minutes
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $idle_limit)) {
    session_unset();
    session_destroy();
    echo "expired";
    exit();
}

// I-update ang timestamp bawat "beat" ng JS
$_SESSION['last_activity'] = time();
echo "active";
?>