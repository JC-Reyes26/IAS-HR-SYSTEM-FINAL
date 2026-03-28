<?php
session_start();
include "db_conn.php";

date_default_timezone_set('Asia/Manila');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $user_id = $_SESSION['id'];
    $action = $_POST['action'];
    $today = date('Y-m-d');
    $now = date('H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'];

    if ($action === 'in') {
        $shift_start = "08:00:00"; // I-set mo rito ang standard start time niyo
        $minutes_late = 0;

        if ($now > $shift_start) {
            $start_time = new DateTime($shift_start);
            $actual_time = new DateTime($now);
            $interval = $start_time->diff($actual_time);
            $minutes_late = ($interval->h * 60) + $interval->i;
        }

        // Isama ang $minutes_late sa INSERT query
        $sql = "INSERT INTO attendance_logs (user_id, log_date, time_in, minutes_late, status) 
                VALUES ('$user_id', '$today', '$now', '$minutes_late', 'Present')";
        // 1. Check muna kung may existing record na para sa araw na ito
        $check_sql = "SELECT * FROM attendance_logs WHERE user_id = '$user_id' AND log_date = '$today'";
        $res = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($res) == 0) {
            // Walang record, so pwede mag-Time In
            $sql = "INSERT INTO attendance_logs (user_id, log_date, time_in, status) 
                    VALUES ('$user_id', '$today', '$now', 'Present')";
            
            if (mysqli_query($conn, $sql)) {
                // I-log sa Audit Logs
                mysqli_query($conn, "INSERT INTO audit_logs (user_id, action, details, ip_address) 
                                    VALUES ('$user_id', 'Time In', 'Employee clocked in at $now', '$ip')");
                
                header("Location: Dashboard-Employee.php?success=Timed In Successfully!");
            }
        } else {
            header("Location: Dashboard-Employee.php?error=You already timed in today.");
        }

            } else if ($action === 'out') {
            $check_sql = "SELECT id FROM attendance_logs 
                        WHERE user_id = '$user_id' 
                        AND log_date = '$today' 
                        AND (time_out IS NULL OR time_out = '00:00:00') 
                        ORDER BY id DESC LIMIT 1";
            
            $res = mysqli_query($conn, $check_sql);

            if (mysqli_num_rows($res) > 0) {
                $row = mysqli_fetch_assoc($res);
                $log_id = $row['id'];
                
                $sql = "UPDATE attendance_logs SET time_out = '$now' WHERE id = '$log_id'";
                
                if (mysqli_query($conn, $sql)) {
                    mysqli_query($conn, "INSERT INTO audit_logs (user_id, action, details, ip_address) 
                                        VALUES ('$user_id', 'Time Out', 'Employee clocked out at $now', '$ip')");
                    header("Location: Dashboard-Employee.php?success=Timed Out Successfully!");
                }
            } else {
                header("Location: Dashboard-Employee.php?error=No active duty found to Time Out.");
            }
        }
    exit();
}