<?php
session_start();
// Siguraduhin na may fresh token bawat load ng login page
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://cdn.boxicons.com/3.0.3/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>LogIn | AURA</title>
    <link rel="stylesheet" href="Login-Page.css">
    <script type="text/javascript" src="Login-Page.js" defer></script>

</head>
    <body>
        <div class="page-wrapper">
            <div class="login-container">
                <h2>Sign In</h2>
                <p>Enter your credentials to manage your AURA portal.</p>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert-box alert-success" 
                        style="background: #d1fae5; color: #065f46; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border-left: 5px solid #10b981; display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-circle-check"></i>
                        <span><?php echo htmlspecialchars($_GET['success']); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert-box alert-danger" id="errorAlert" 
                        style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border-left: 5px solid #ef4444; display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                    </div>
                <?php endif; ?>

                
                
                <form id="loginForm" action="login_check.php" method="POST" >
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['token']; ?>">
                    <div class="form-group">
                        <label>Username or Email</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-circle-user"></i>
                            <input type="text" id="username" name="username" placeholder="e.g. admin_hotel" required autocomplete="username">
                        </div>
                    </div>

                    <div class="form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <label>Password</label>
                            <a href="Forgot-Password.php" style="font-size: 12px; color: #0ea5e9; font-weight: 600; text-decoration: none;">Forgot Password?</a>
                        </div>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-shield-halved"></i>
                            <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                            <i class="fa-solid fa-eye" id="togglePassword" style="cursor: pointer; position: absolute; right: 15px; color: #64748b;"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        Login to System <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </button>
                </form>
            </div>

            <div class="brand-content">
                <h1>AURA<span>.</span></h1>
                <p>The next-generation "Atmosphere" for Hotel Operations. A unified command center for Admin, HR, Managers, and Staff.</p>
            </div>
        </div>
        
    </body>