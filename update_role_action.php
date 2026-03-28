<?php
session_start();
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $new_role = mysqli_real_escape_string($conn, $_POST['new_role']);
    $admin_id = $_SESSION['id'];

    $sql = "UPDATE users SET role = '$new_role' WHERE id = '$user_id'";
    
    if (mysqli_query($conn, $sql)) {
        // I-Log ang promotion/demotion sa Audit Logs
        $action = "Update Role";
        $details = "Admin changed user ID $user_id role to $new_role.";
        mysqli_query($conn, "INSERT INTO audit_logs (user_id, action, details) VALUES ('$admin_id', '$action', '$details')");
        
        header("Location: User-Management-Admin.php?success=Role updated successfully!");
    } else {
        header("Location: User-Management-Admin.php?error=Failed to update role.");
    }
}