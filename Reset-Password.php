<?php
session_start();
include "db_conn.php";

$token = $_GET['token'] ?? '';

if (empty($token)) {
    header("Location: Login-Page.php?error=Invalid access.");
    exit();
}

// 1. I-verify kung valid at hindi pa expired ang token
$stmt = $conn->prepare("SELECT id FROM users WHERE reset_token = ? AND token_expire > NOW() LIMIT 1");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Kung expired o mali ang token, huwag payagan
    header("Location: Forgot-Password.php?error=The reset link is invalid or has expired. Please request a new one.");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Create New Password | AURA</title>
    <link rel="stylesheet" href="Login-Page.css">
</head>
<body>
    <div class="page-wrapper">
        <div class="login-container">
            <h2>Set New Password</h2>
            <p>Please enter a strong password to secure your account.</p>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert-box alert-danger" 
                    style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border-left: 5px solid #ef4444; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                </div>
            <?php endif; ?>

            <form action="update_password_action.php" method="POST">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                <div class="form-group">
                    <label>New Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="new_password" id="password" placeholder="Min. 8 characters" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-check-double"></i>
                        <input type="password" name="confirm_password" id="confirm_password" placeholder="Repeat new password" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Update Password <i class="fa-solid fa-shield-check"></i>
                </button>
            </form>
        </div>

        <div class="brand-content">
            <h1>AURA<span>.</span></h1>
            <p>Security First. Your account integrity is our top priority in the AURA ecosystem.</p>
        </div>
    </div>
</body>
</html>

<script>
document.getElementById('resetForm').onsubmit = function(e) {
    const pass = document.getElementById('password').value;
    const confirmPass = document.getElementById('confirm_password').value;
    const btn = document.getElementById('submitBtn');

    if (pass !== confirmPass) {
        e.preventDefault(); // Huwag ituloy ang submit
        alert("Passwords do not match! Please check again.");
        return false;
    }

    if (pass.length < 8) {
        e.preventDefault();
        alert("Password must be at least 8 characters long.");
        return false;
    }

    // Visual feedback upon success submit
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Updating...';
    btn.style.opacity = "0.7";
};
</script>