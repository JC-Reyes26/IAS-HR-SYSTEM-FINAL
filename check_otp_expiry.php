<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Check kung naka-login ba ang user
if (!isset($_SESSION['id'])) {
    header("Location: Login-Page.php");
    exit();
}

// 2. I-set ang interval (2 minutes = 120 seconds)
$interval = 120; 

// 3. Check kung may 'last_otp_time' na sa session
if (isset($_SESSION['last_otp_time'])) {
    $seconds_passed = time() - $_SESSION['last_otp_time'];

    if ($seconds_passed > $interval) {
        // EXPIRED NA!
        unset($_SESSION['otp_verified']); 
        header("Location: Verify-OTP.php?error=Session expired. Please verify again.");
        exit();
    }
} else {
    // Kung verified naman pero wala pang timestamp (first time), 
    // pero dapat na-set na ito sa OTP-Verify.php logic natin.
    if (!isset($_SESSION['otp_verified'])) {
        header("Location: Verify-OTP.php");
        exit();
    }
}
?>