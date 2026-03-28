<?php
session_start();
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['id'];
    $current_pass = $_POST['current_pass'];
    $new_pass = $_POST['new_pass'];
    $confirm_pass = $_POST['confirm_pass'];

    // 1. Validation: Siguraduhin na hindi empty
    if (empty($current_pass) || empty($new_pass) || empty($confirm_pass)) {
        header("Location: Self-Service-Admin.php?error=All fields are required");
        exit();
    }

    // 2. Kunin ang hashed password mula sa database gamit ang Prepared Statement
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // 3. I-verify ang CURRENT password muna
    if (!$user || !password_verify($current_pass, $user['password'])) {
        header("Location: Self-Service-Admin.php?error=Incorrect current password");
        exit();
    }

    // 4. Check kung pareho ang luma at bago
    if ($current_pass === $new_pass) {
        header("Location: Self-Service-Admin.php?error=New password cannot be the same as current password");
        exit();
    }

    // 5. STRONG PASSWORD VALIDATION (Tumatanggap ng # at iba pang symbols)
    $password_regex = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\s]).{8,}$/";
    if (!preg_match($password_regex, $new_pass)) {
        header("Location: Self-Service-Admin.php?error=Password is too weak! Use 8+ chars, uppercase, number, and a symbol like #.");
        exit();
    }

    // 6. Validation: Dapat match ang New at Confirm Password
    if ($new_pass !== $confirm_pass) {
        header("Location: Self-Service-Admin.php?error=New passwords do not match");
        exit();
    }

    // 7. SUCCESS! I-hash at i-save na
    $hashed_new_password = password_hash($new_pass, PASSWORD_DEFAULT);
    
    $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $update_stmt->bind_param("si", $hashed_new_password, $user_id);
    
    if ($update_stmt->execute()) {
        logActivity($conn, $user_id, "Security Update", "User successfully changed their password.");
        header("Location: Self-Service-Admin.php?success=Password updated successfully!");
    } else {
        header("Location: Self-Service-Admin.php?error=Database error. Try again.");
    }
    exit();
} else {
        // Maling lumang password
        header("Location: Self-Service-Admin.php?error=Incorrect current password");
    }
    exit();
?>