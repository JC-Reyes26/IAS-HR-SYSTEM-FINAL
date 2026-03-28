<?php
session_start();
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $target_name = $_POST['target_name'];
    $admin_id = $_SESSION['id'];

    // I-hash ang default password: "password123"
    $new_pass = password_hash("@Password123", PASSWORD_DEFAULT);

    $sql = "UPDATE users SET password = '$new_pass' WHERE id = '$user_id'";

    if (mysqli_query($conn, $sql)) {
        // I-LOG SA AUDIT LOGS!
        logActivity($conn, $admin_id, "Password Reset", "Reset password for $target_name to default '@Password123'");
        
        header("Location: User-Management-Admin.php?success=Password reset successfully!");
    } else {
        header("Location: User-Management-Admin.php?error=Failed to reset password.");
    }
    exit();
}