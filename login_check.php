<?php
session_start();
include "db_conn.php";
include "mailer_config.php"; // Isama na natin dito sa itaas

/**
 * 1. RESTRICT ACCESS TO LOGGED IN USERS
 */
if (isset($_SESSION['id']) && $_SERVER["REQUEST_METHOD"] != "POST") {
    $loc = ($_SESSION['role'] == 'admin') ? "Dashboard-Admin.php" : "Dashboard-Employee.php";
    header("Location: $loc");
    exit();
}

// Function para sa Audit Logs
if (!function_exists('logActivity')) {
    function logActivity($conn, $user_id, $action, $details) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $action, $details, $ip);
        $stmt->execute();
    }
}

// Helper Function para sa Failed Attempts
function handleFailedAttempt() {
    if (!isset($_SESSION['attempts'])) {
        $_SESSION['attempts'] = 1;
    } else {
        $_SESSION['attempts']++;
    }

    if ($_SESSION['attempts'] >= 5) {
        $_SESSION['lockout_time'] = time() + 60; 
        header("Location: Login-Page.php?error=Max attempts reached. Locked for 60 seconds.");
    } else {
        $left = 5 - $_SESSION['attempts'];
        header("Location: Login-Page.php?error=Incorrect username or password. $left attempts left.");
    }
    exit();
}

// 2. MAIN LOGIN PROCESS
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // CSRF VALIDATION
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['token'] ?? '')) {
        header("Location: Login-Page.php?error=Security token expired. Please refresh the page.");
        exit();
    }

    // CHECK LOCKOUT STATUS
    if (isset($_SESSION['lockout_time'])) {
        $remaining = $_SESSION['lockout_time'] - time();
        if ($remaining > 0) {
            header("Location: Login-Page.php?error=Too many attempts. Try again after $remaining seconds.");
            exit();
        } else {
            unset($_SESSION['lockout_time']);
            unset($_SESSION['attempts']);
        }
    }

    $uname = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (empty($uname) || empty($pass)) {
        header("Location: Login-Page.php?error=Username and password are required.");
        exit();
    }

    // DATABASE CHECK (Username or Email)
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
    $stmt->bind_param("ss", $uname, $uname);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        
        if (password_verify($pass, $row['password'])) {
            
            $interval = 120; // 2 minutes 
            if (isset($_SESSION['otp_verified']) && $_SESSION['otp_verified'] === true) {
                $last_time = $_SESSION['last_otp_time'] ?? 0;
                
                if ((time() - $last_time) < $interval) {
                    // VALID PA! Skip OTP, log activity, and go to Dashboard
                    $_SESSION['id'] = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['role'] = $row['role'];
                    $_SESSION['fullname'] = $row['fullname'];

                    logActivity($conn, $row['id'], "Login (Skip OTP)", "User logged in within 2-minute OTP validity.");

                    $loc = ($row['role'] == 'admin') ? "Dashboard-Admin.php" : "Dashboard-Employee.php";
                    header("Location: $loc");
                    exit();
                }
            }

            // --- KUNG WALA PANG OTP O EXPIRED NA, DITO TUTULOY ANG CODE MO ---
            session_regenerate_id(true); 

            // 1. Generate 6-digit OTP
            $otp = rand(100000, 999999);
            $user_id = $row['id'];
            $user_email = $row['email'];

            // 2. I-save ang OTP sa DB
            $update_otp = $conn->prepare("UPDATE users SET otp_code = ? WHERE id = ?");
            $update_otp->bind_param("si", $otp, $user_id);
            $update_otp->execute();

            // 3. Temporary session setup
            $_SESSION['temp_user_id'] = $user_id;
            $_SESSION['temp_user_role'] = $row['role'];
            $_SESSION['temp_fullname'] = $row['fullname'];

            // 4. Email Message (yung dati mo pa ring code ito...)
            $subject = "AURA - Login Verification Code";
            $message = "
                <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
                    <h2 style='color: #0ea5e9;'>AURA.</h2>
                    <p>You are attempting to log in to your account. Please use the verification code below:</p>
                    <div style='background: #f0f9ff; padding: 20px; text-align: center; border-radius: 8px;'>
                        <span style='font-size: 32px; font-weight: 800; letter-spacing: 5px; color: #0ea5e9;'>$otp</span>
                    </div>
                </div>
            ";

            if (sendEmail($user_email, $subject, $message)) {
                logActivity($conn, $user_id, "OTP Sent", "Verification code sent to email");
                header("Location: Verify-OTP.php"); 
            } else {
                header("Location: Login-Page.php?error=Email delivery failed.");
            }
            exit();

        } else {
            handleFailedAttempt();
        }
    } else {
        handleFailedAttempt();
    }
} else {
    header("Location: Login-Page.php");
    exit();
}
?>