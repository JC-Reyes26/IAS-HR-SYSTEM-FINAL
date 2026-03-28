<?php
session_start(); 
include "db_conn.php";
include "mailer_config.php"; // Gamitin ang luma nating config

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']); 
    $role     = $_POST['role'];
    $salary   = filter_var($_POST['basic_salary'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    
    // basic validation
    if ($salary < 0) {
        header("Location: Employee-Management-Admin.php?error=Invalid salary amount!");
        exit();
    }
    
    $job_dept = ($role === 'employee' && isset($_POST['job_department'])) ? $_POST['job_department'] : 'None';

    // Check if user exists
    $check_sql = "SELECT id FROM users WHERE username = '$username' OR email = '$email' LIMIT 1";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        header("Location: Employee-Management-Admin.php?error=Username or Email already taken!");
        exit();
    } else {
        $raw_password = $_POST['password']; 
        $hashed_password = password_hash($raw_password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (fullname, username, email, password, role, job_department, basic_salary) 
                VALUES ('$fullname', '$username', '$email', '$hashed_password', '$role', '$job_dept', '$salary')";

        if (mysqli_query($conn, $sql)) {
            
            // --- GAMITIN ANG SENDEMAIL FUNCTION ---
            $subject = "Welcome to AURA - Your Account Credentials";
            $message = "
                <div style='font-family: sans-serif; border: 1px solid #eee; padding: 20px;'>
                    <h2 style='color: #0ea5e9;'>Welcome to AURA, $fullname!</h2>
                    <p>Your employee account has been successfully created.</p>
                    <hr>
                    <p><strong>Username:</strong> $username</p>
                    <p><strong>Password:</strong> $raw_password</p>
                    <hr>
                    <p>Login here: <a href='http://localhost/aura_hr/Login-Page.php'>AURA Portal</a></p>
                </div>
            ";

            if (sendEmail($email, $subject, $message)) {
                header("Location: Employee-Management-Admin.php?success=Employee added and email sent!");
            } else {
                header("Location: Employee-Management-Admin.php?success=Employee added, but email failed.");
            }
            exit();

        } else {
            header("Location: Employee-Management-Admin.php?error=Database error.");
            exit();
        }
    }
}
?>