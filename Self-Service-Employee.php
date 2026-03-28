    <?php 
    date_default_timezone_set('Asia/Manila');
    if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
    include "db_conn.php";

    if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'employee') {
    header("Location: Login-Page.php?error=Access Denied.");
    exit();
}

    // for profile pic update or fetch
    $current_user_id = $_SESSION['id'];
    $user_query = mysqli_query($conn, "SELECT profile_pic, fullname, email, contact_number, address FROM users WHERE id = '$current_user_id'");
    $user_data = mysqli_fetch_assoc($user_query);

    $profile_image = $user_data['profile_pic'] ?? ''; 
    $admin_fullname = $user_data['fullname'] ?? $_SESSION['fullname'];
    $admin_initial = strtoupper(substr($admin_fullname, 0, 1));

    date_default_timezone_set('Asia/Manila');

    // Kunin ang listahan ng lahat ng payslips mula sa 'payrolls' table
    $sql_payslips = "SELECT * FROM payrolls WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql_payslips);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res_payslips = $stmt->get_result();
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
        <title>Employee Portal | AURA</title>
        <link rel="stylesheet" href="Self-Service-Employee.css">
        <script type="text/javascript" src="Self-Service-Employee.js" defer></script>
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
                    <a href="Dashboard-Employee.php">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Dashboard</span>
                    </a>    
                </li>
                <li>
                    <a href="My-Attendance.php">
                        <i class="fa-solid fa-users"></i>
                        <span>My Attendance</span>
                    </a>
                </li>
                <li>
                    <a href="My-Leaves.php">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span>My Leaves</span>
                    </a>
                </li>
                <li>
                    <a href="My-Payslip.php">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        <span>My Payslip</span>
                    </a>
                </li>
                <li class="active">
                    <a href="Self-Service-Employee.php">
                        <i class="fa-solid fa-user-gear"></i>
                        <span>Profile Settings</span>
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
                            <?php if (!empty($profile_image) && file_exists('uploads/'.$profile_image)): ?>
                                <img src="uploads/<?php echo $profile_image; ?>" alt="Profile">
                            <?php else: ?>
                                <div class="initials-avatar"><?php echo $admin_initial; ?></div>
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
                <header>
                    <h2>Profile Settings</h2>
                    <p>Update your personal information and account security.</p>
                </header>

                <div class="toast-container">
                    <?php if (isset($_GET['error'])): ?>
                        <div class="toast error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span><?php echo $_GET['error']; ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['success'])): ?>
                        <div class="toast success">
                            <i class="fa-solid fa-circle-check"></i>
                            <span><?php echo $_GET['success']; ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="content-wrapper">
                    <form action="update_profile_action.php" method="POST" enctype="multipart/form-data">
                        <div class="settings-grid">
                            
                            <div class="settings-card profile-info-side">
                                <div style="flex: 1; display: flex; flex-direction: column; justify-content: center;">
                                    <div class="profile-img-container">
                                        <?php if (!empty($profile_image) && file_exists('uploads/'.$profile_image)): ?>
                                            <img src="uploads/<?php echo $profile_image; ?>" id="preview" alt="Profile Preview">
                                        <?php else: ?>
                                            <div class="initials-avatar-large"><?php echo $admin_initial; ?></div>
                                        <?php endif; ?>
                                        <button type="button" class="cam-btn" onclick="document.getElementById('fileInput').click()"><i class="fa-solid fa-camera"></i></button>
                                    </div>
                                    <div class="user-details">
                                        <h3><?php echo $_SESSION['fullname']; ?></h3>
                                        <span class="role-tag"><?php echo ucfirst($_SESSION['role']); ?></span>
                                    </div>
                                    <p class="upload-hint">Update your professional avatar</p>
                                </div>
                                
                                <input type="file" name="profile_image" id="fileInput" hidden onchange="this.form.submit()">
                                <input type="hidden" name="current_pic" value="<?php echo $user_data['profile_pic']; ?>">
                            </div>

                            <div class="settings-card security-settings-side">
                                <div>
                                    <h4 class="section-label"><i class="fa-solid fa-user-gear"></i> Personal Information</h4>
                                    
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Full Name</label>
                                            <input type="text" value="<?php echo $_SESSION['fullname']; ?>" disabled style="background: #f8fafc;">
                                        </div>
                                        <div class="form-group">
                                            <label>Registered Email Address</label>
                                            <div style="position: relative;">
                                                <input type="email" value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>" readonly 
                                                    style="background: #f1f5f9; cursor: not-allowed; color: #64748b; padding-right: 35px;">
                                                <i class="fa-solid fa-lock" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 12px; color: #94a3b8;"></i>
                                            </div>
                                            <small style="color: #94a3b8; font-size: 10px;">To change your email, please contact the HR Department.</small>
                                        </div>
                                        <div class="form-group">
                                            <label>Contact Number</label>
                                            <input type="text" name="contact" value="<?php echo htmlspecialchars($user_data['contact_number'] ?? ''); ?>" placeholder="e.g. 0912 345 6789">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Home Address</label>
                                        <textarea name="address" rows="2" placeholder="Unit/Street, Barangay, City, Province"><?php echo htmlspecialchars($user_data['address'] ?? ''); ?></textarea>
                                    </div>

                                    <hr class="divider">
                                    
                                    <h4 class="section-label"><i class="fa-solid fa-lock"></i> Security & Password</h4>
                                    <div class="form-group">
                                        <label>New Password</label>
                                        <input type="password" name="new_pass" placeholder="Leave blank to keep current password">
                                        <small style="color: var(--text-light); font-size: 11px;">Min. 8 characters required to update.</small>
                                    </div>
                                </div>

                                <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
                                    <button type="submit" class="btn-primary">
                                        <i class="fa-solid fa-check-double"></i> Save Profile Changes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                
    
        </main>
        </section>
    </body>
    </html>