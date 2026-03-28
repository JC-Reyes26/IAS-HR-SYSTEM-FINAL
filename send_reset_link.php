<?php
date_default_timezone_set('Asia/Manila');
session_start();
include "db_conn.php";
include "mailer_config.php"; // Siguraduhing tama ang setup nito (Step 3 kanina)

if (isset($_POST['reset_request'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // 1. I-verify kung ang email ay registered sa system
    $check_email = mysqli_query($conn, "SELECT id, fullname FROM users WHERE email = '$email' LIMIT 1");

    if (mysqli_num_rows($check_email) > 0) {
        $user = mysqli_fetch_assoc($check_email);
        $user_id = $user['id'];
        $user_name = $user['fullname'];

        // 2. Generate Secure Token and Expiration (1 hour from now)
        $token = bin2hex(random_bytes(32)); // 64-character hex string
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // 3. I-update ang record sa Database
        $update_sql = "UPDATE users SET reset_token = ?, token_expire = ? WHERE id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ssi", $token, $expires, $user_id);

        if ($stmt->execute()) {
            // 4. I-prepare ang Email Content
            $reset_link = "http://localhost/aura_hr/Reset-Password.php?token=$token";
            
            $subject = "AURA HR - Password Reset Request";
            $message = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; border: 1px solid #e2e8f0; padding: 20px; border-radius: 10px;'>
                    <h2 style='color: #0ea5e9;'>AURA.</h2>
                    <p>Hi <b>$user_name</b>,</p>
                    <p>We received a request to reset your password. If you didn't make this request, you can safely ignore this email.</p>
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='$reset_link' style='background-color: #0ea5e9; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Reset Your Password</a>
                    </div>
                    <p style='font-size: 12px; color: #64748b;'>This link will expire in 1 hour.</p>
                    <hr style='border: 0; border-top: 1px solid #f1f5f9; margin: 20px 0;'>
                    <p style='font-size: 11px; color: #94a3b8;'>If the button above doesn't work, copy and paste this link into your browser:<br>$reset_link</p>
                </div>
            ";

            // 5. Isend na ang email!
            if (sendEmail($email, $subject, $message)) {
                header("Location: Login-Page.php?success=Check your email for the reset link.");
            } else {
                header("Location: Forgot-Password.php?error=System could not send the email. Please contact Admin.");
            }
        } else {
            header("Location: Forgot-Password.php?error=Database error. Please try again.");
        }
    } else {
        header("Location: Forgot-Password.php?error=Email address not registered in AURA.");
    }
} else {
    header("Location: Forgot-Password.php");
}
exit();
?>