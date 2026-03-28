<?php
session_start();
include "db_conn.php";

if (isset($_GET['id']) && isset($_GET['status'])) {
    $leave_id = mysqli_real_escape_string($conn, $_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $admin_id = $_SESSION['id'];

    // 1. Update ang Status sa leave_requests table
    $sql = "UPDATE leave_requests SET status = '$status' WHERE id = '$leave_id'";
    
    if (mysqli_query($conn, $sql)) {
        // 2. Kuhanin ang pangalan ng employee para sa Audit Logs
        $info_sql = "SELECT u.fullname, l.leave_type FROM leave_requests l 
                     JOIN users u ON l.user_id = u.id WHERE l.id = '$leave_id'";
        $info_res = mysqli_query($conn, $info_sql);
        $info = mysqli_fetch_assoc($info_res);
        $emp_name = $info['fullname'];
        $type = $info['leave_type'];

        // 3. I-Log sa Audit Logs
        $action = "Leave $status";
        $details = "Admin " . $_SESSION['username'] . " $status the $type for $emp_name.";
        $ip = $_SERVER['REMOTE_ADDR'];
        mysqli_query($conn, "INSERT INTO audit_logs (user_id, action, details, ip_address) 
                            VALUES ('$admin_id', '$action', '$details', '$ip')");

        header("Location: Attendance-Leave-Admin.php?success=Leave $status successfully!&tab=leave");
    } else {
        header("Location: Attendance-Leave-Admin.php?error=Something went wrong.&tab=leave");
    }
}