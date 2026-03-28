<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "db_conn.php";

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: Login-Page.php?error=Access Denied.");
    exit();
}

$user_id = $_SESSION['id'];
$sql = "SELECT *, email FROM users WHERE id = '$user_id'"; 
$res = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($res);

$admin_fullname = $user['fullname'] ?? $_SESSION['fullname'];
$admin_initial = strtoupper(substr($admin_fullname, 0, 1));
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
    <title>HR | AURA</title>
    <link rel="stylesheet" href="Self-Service-Admin.css">
    <script type="text/javascript" src="Self-Service-Admin.js" defer></script>
</head>
<body>
    
    <nav>
        <div class="logo-details">
        <div class="brand-content-nav">
            <h1>AURA<span>.</span></h1>
        </div>
    </div>

        <i class='bxr bx-menu' id="sidebar-toggle"></i>

        <ul>
            <li>
                <a href="Dashboard-Admin.php">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="Employee-Management-Admin.php">
                    <i class="fa-solid fa-users"></i>
                    <span>Employee Management</span>
                </a>
            </li>
            <li>
                <a href="Attendance-Leave-Admin.php">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Attendance & Leave</span>
                </a>
            </li>
            <li>
                <a href="Payroll-Admin.php">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    <span>Payroll</span>
                </a>
            </li>
            <li>
                <a href="User-Management-Admin.php">
                    <i class="fa-solid fa-user-shield"></i>
                    <span>User Management</span>
                </a>
            </li>
            <li>
                <a href="Audit-Logs-Admin.php">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <span>Audit Logs</span>
                </a>
            </li>
            <li>
                <a href="Report-Admin.php">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Reports</span>
                </a>
            </li>
            <li class="active">
                <a href="Self-Service-Admin.php">
                    <i class="fa-solid fa-user-gear"></i>
                    <span>Self-Service</span>
                </a>
            </li>

            <div class="copyrighted">
                <p>© 2026 AURA</p>
            </div>
            
        </ul>
    </nav>
    
    <section class="content">

        <section class="header">
            <span class="time" id="clock">00:00:00 AM</span>

            <div class="header-right">
                <a href="" class="notification">
                    <i class='bxr bxs-bell'></i>
                    <span class="num">8</span>
                </a>

                <div class="user-pill" id="profileToggle">
                    <span class="pill-name"><?php echo $_SESSION['fullname']; ?></span>
                    <div class="pill-img">
                        <?php if (!empty($user['profile_pic']) && file_exists('uploads/'.$user['profile_pic'])): ?>
                            <img src="uploads/<?php echo $user['profile_pic']; ?>" alt="Profile">
                        <?php else: ?>
                            <div class="initials-avatar">
                                <?php echo $admin_initial; ?>
                            </div>
                        <?php endif; ?>
                    </div>


                    <ul class="profile-link">
                        <div class="dropdown-header">
                            <p class="d-name"><?php echo $_SESSION['fullname']; ?></p>
                            <p class="d-role"><?php echo ucfirst($_SESSION['role']); ?></p>
                        </div>
                        <hr>
                        <li>
                            <a href="logout.php" class="logout-link">
                                <i class='bxr bxs-door-open'></i>
                                <span>Log out</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>  

       
       <main>
            <div class="title">
                <h2>Account Settings</h2>
                <p>Manage your profile information and security preferences</p>
            </div>

            <div class="toast-container">
                <?php if (isset($_GET['error'])) { ?>
                    <div class="toast error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?php echo $_GET['error']; ?></span>
                    </div>
                <?php } ?>

                <?php if (isset($_GET['success'])) { ?>
                    <div class="toast success">
                        <i class="fa-solid fa-circle-check"></i>
                        <span><?php echo $_GET['success']; ?></span>
                    </div>
                <?php } ?>
            </div>

            <div class="content-wrapper">
                <div class="settings-card profile-info-side">
                    <div class="profile-img-container">
                        <?php if (!empty($user['profile_pic']) && file_exists('uploads/'.$user['profile_pic'])): ?>
                            <img src="uploads/<?php echo $user['profile_pic']; ?>" alt="Profile">
                        <?php else: ?>
                            <div class="initials-avatar-large">
                                <?php echo $admin_initial; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="user-details">
                        <h3><?php echo $user['fullname']; ?></h3>
                        <span class="role-tag"><?php echo $_SESSION['role']; ?></span>

                        <div style="margin-top: 8px; display: flex; align-items: center; justify-content: center; gap: 5px; color: var(--primary); font-size: 13px; font-weight: 500;">
                            <i class="fa-solid fa-envelope" style="font-size: 12px;"></i>
                            <span><?php echo htmlspecialchars($user['email'] ?? 'No email set'); ?></span>
                        </div>
                    </div>
                    

                    <hr style="margin: 20px 0; border: 0; border-top: 1px solid var(--hrlinelightgray);">

                    <p class="upload-hint">Upload a high-quality avatar to represent your account in the system.</p>
                    
                    <form action="update_profile_action.php" method="POST" enctype="multipart/form-data">
                        <input type="file" name="profile_image" id="fileInput" hidden onchange="this.form.submit()">
                        <button type="button" class="btn-primary btn-outline" onclick="document.getElementById('fileInput').click()">
                            <i class="fa-solid fa-camera"></i> Change Photo
                        </button>
                    </form>
                </div>

                <div class="settings-card security-settings-side">
                    <h4><i class="fa-solid fa-shield-halved" style="color: var(--bluehover);"></i> Login & Security</h4>
                    
                    <div class="form-group" style="margin-bottom: 25px;">
                        <label>Primary Admin Email (Verified)</label>
                        <div style="position: relative;">
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly 
                                style="background: #f1f5f9; cursor: not-allowed; border: 1.5px solid #e2e8f0; color: #64748b;">
                            <i class="fa-solid fa-lock" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 12px;"></i>
                        </div>
                        <small style="color: #94a3b8; font-size: 11px;">This email is used for 2FA and password recovery. Locked for security.</small>
                    </div>
                    
                    <form action="change_password_action.php" method="POST">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_pass" placeholder="••••••••" required>
                        </div>

                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="new_pass" placeholder="Enter new password" required>
                        </div>

                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" name="confirm_pass" placeholder="Repeat new password" required>
                        </div>

                        <button type="submit" class="btn-primary">
                            <i class="fa-solid fa-key"></i> Update Security Credentials
                        </button>
                    </form>
                </div>
            </div>
       </main>

    </section>
</body>
</html>