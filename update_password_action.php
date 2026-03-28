<?php
session_start();
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // 1. Basic Validation
    if ($new_pass !== $confirm_pass) {
        header("Location: Reset-Password.php?token=$token&error=Passwords do not match.");
        exit();
    }

    if (strlen($new_pass) < 8) {
        header("Location: Reset-Password.php?token=$token&error=Password must be at least 8 characters long.");
        exit();
    }

    // 2. HANAPIN ANG USER ID GAMIT ANG TOKEN (Importante para sa Audit Log!)
    $stmt_find = $conn->prepare("SELECT id, fullname FROM users WHERE reset_token = ? LIMIT 1");
    $stmt_find->bind_param("s", $token);
    $stmt_find->execute();
    $res_user = $stmt_find->get_result();

    if ($res_user->num_rows === 1) {
        $user_data = $res_user->fetch_assoc();
        $target_user_id = $user_data['id'];
        $target_fullname = $user_data['fullname'];

        // 3. Hash the new password
        $hashed_password = password_hash($new_pass, PASSWORD_DEFAULT);

        // 4. Update password and NULL the token
        $update_stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, token_expire = NULL WHERE id = ?");
        $update_stmt->bind_param("si", $hashed_password, $target_user_id);

        if ($update_stmt->execute()) {
            
            insertAuditLog($conn, $target_user_id, "Password Reset", "User $target_fullname successfully reset their password via email.");

            header("Location: Login-Page.php?success=Password updated successfully! You can now log in.");
        } else {
            header("Location: Reset-Password.php?token=$token&error=Database error. Please try again.");
        }
    } else {
        header("Location: Forgot-Password.php?error=Invalid or expired token.");
    }
    exit();
}