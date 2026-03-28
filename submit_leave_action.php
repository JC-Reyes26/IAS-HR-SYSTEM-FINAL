<?php
session_start();
include "db_conn.php";

// 1. Security Check: Dapat naka-login at dapat Employee
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'employee') {
    header("Location: Login-Page.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['id'];
    $leave_type = mysqli_real_escape_string($conn, $_POST['leave_type']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    // 2. Simple Validation: Dapat hindi mas maaga ang End Date sa Start Date
    if (strtotime($end_date) < strtotime($start_date)) {
        header("Location: My-Leaves.php?error=End date cannot be earlier than start date!");
        exit();
    }

    // 3. INSERT Logic using Prepared Statement
    $sql = "INSERT INTO leave_requests (user_id, leave_type, start_date, end_date, reason, status) 
            VALUES (?, ?, ?, ?, ?, 'Pending')";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $user_id, $leave_type, $start_date, $end_date, $reason);

    if ($stmt->execute()) {
        // I-log sa Audit Logs para alam ni Admin
        $action = "Leave Application";
        $details = "Employee applied for $leave_type ($start_date to $end_date)";
        $ip = $_SERVER['REMOTE_ADDR'];
        
        $log_sql = "INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)";
        $log_stmt = $conn->prepare($log_sql);
        $log_stmt->bind_param("isss", $user_id, $action, $details, $ip);
        $log_stmt->execute();

        header("Location: My-Leaves.php?success=Leave request submitted successfully!");
    } else {
        header("Location: My-Leaves.php?error=Something went wrong. Please try again.");
    }
    
    $stmt->close();
    $conn->close();
    exit();
}