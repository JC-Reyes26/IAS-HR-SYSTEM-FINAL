<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check kung dumaan sa login page (dapat may temp_user_id)
if (!isset($_SESSION['temp_user_id'])) {
    header("Location: Login-Page.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="Login-Page.css">
    <title>Verify Identity | AURA</title>
</head>
<body>
    <div class="page-wrapper">
        <div class="login-container">
            <h2>Two-Step Verification</h2>
            <p>We sent a 6-digit code to your registered email. Please enter it below.</p>

            <form action="otp_action.php" method="POST">
                <div class="form-group">
                    <label>Enter 6-Digit Code</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-key"></i>
                        <input type="text" name="otp_input" maxlength="6" placeholder="000000" required 
                               style="text-align: center; font-size: 24px; letter-spacing: 10px;">
                    </div>
                </div>
                <button type="submit" class="btn-login">Verify Account</button>
            </form>
            <div style="margin-top: 20px; text-align: center;">
                <a href="Login-Page.php" style="font-size: 13px; color: #64748b;">Cancel Login</a>
            </div>
        </div>
    </div>
</body>
</html>