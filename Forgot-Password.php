<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Forgot Password | AURA</title>
    <!-- Gagamitin natin ang parehong CSS file -->
    <link rel="stylesheet" href="Login-Page.css"> 
</head>
<body>
    <div class="page-wrapper">
        <div class="login-container">
            <div style="margin-bottom: 20px;">
                <a href="Login-Page.php" style="color: #64748b; text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 5px;">
                    <i class="fa-solid fa-arrow-left"></i> Back to Login
                </a>
            </div>

            <h2>Reset Password</h2>
            <p>Don't worry! Enter your registered email and we'll send you a secure link to reset your password.</p>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert-box alert-danger" style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border-left: 5px solid #ef4444; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                </div>
            <?php endif; ?>

            <form action="send_reset_link.php" method="POST" id="resetForm">
                <div class="form-group">
                    <label>Email Address</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" placeholder="e.g. employee@aura.com" required>
                    </div>
                </div>

                <button type="submit" name="reset_request" id="submitBtn" class="btn-login" style="margin-top: 10px;">
                    <span id="btnText">Send Reset Link</span> <i class="fa-solid fa-paper-plane" id="btnIcon"></i>
                </button>
            </form>

            <script>
                document.getElementById('resetForm').onsubmit = function() {
                    const btn = document.getElementById('submitBtn');
                    const text = document.getElementById('btnText');
                    const icon = document.getElementById('btnIcon');
                    
                    btn.style.opacity = "0.7";
                    btn.style.pointerEvents = "none";
                    text.innerText = "Sending Link...";
                    icon.className = "fa-solid fa-spinner fa-spin";
                };
            </script>
            
            <div style="margin-top: 30px; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 20px;">
                <small style="color: #64748b;">Need help? Contact your System Administrator.</small>
            </div>
        </div>

        <div class="brand-content">
            <h1>AURA<span>.</span></h1>
            <p>Access Recovery. Ensuring security and seamless continuity for your Hotel Operations portal.</p>
        </div>
    </div>
</body>
</html>