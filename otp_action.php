<?php
session_start();
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['temp_user_id'];
    $otp_input = $_POST['otp_input'];

    // 1. Check sa DB kung match ang OTP
    $query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id' AND otp_code = '$otp_input'");

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);

        // 2. SUCCESS! I-set na ang Full Session Variables
        $_SESSION['id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['otp_verified'] = true;
        $_SESSION['last_otp_time'] = time(); 

        // 3. Linisin ang OTP sa DB (Security)
        mysqli_query($conn, "UPDATE users SET otp_code = NULL WHERE id = '$user_id'");

        // 4. Remove temp sessions
        unset($_SESSION['temp_user_id']);
        unset($_SESSION['temp_user_role']);

        // MAG-INSERT SA AUDIT LOGS
        $action = "OTP Verified";
        $details = "User successfully verified OTP and logged in.";
        $ip = $_SERVER['REMOTE_ADDR'];
        
        $log_stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
        $log_stmt->bind_param("isss", $row['id'], $action, $details, $ip);
        $log_stmt->execute();
        
        // 5. Redirect to Dashboard
        $loc = ($row['role'] == 'admin') ? "Dashboard-Admin.php" : "Dashboard-Employee.php";
        header("Location: $loc");
        exit();
    } else {
        header("Location: Verify-OTP.php?error=Invalid verification code.");
        exit();
    }
}
?>