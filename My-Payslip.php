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
    $user_id = $_SESSION['id']; 
    $current_user_id = $user_id; 

    $user_query = mysqli_query($conn, "SELECT profile_pic, fullname FROM users WHERE id = '$user_id'");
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
        <link rel="stylesheet" href="My-Payslip.css">
        <script type="text/javascript" src="My-Payslip.js" defer></script>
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
                <li class="active">
                    <a href="My-Payslip.php">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        <span>My Payslip</span>
                    </a>
                </li>
                <li>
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
                <header>
                    <h2>My Earnings & Payslips</h2>
                    <p>View and download your official payroll records.</p>
                </header>
                <div class="content-wrapper">
                    <div class="payslip-grid">
        
                        <div class="payslip-list">
                            <h4>Payroll History</h4>
                            <?php if ($res_payslips->num_rows > 0): ?>
                                <?php while($row = $res_payslips->fetch_assoc()): ?>
                                <div class="payslip-item" onclick="viewPayslip(<?php echo $row['id']; ?>, this)">
                                    <div>
                                        <span class="payslip-date"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></span>
                                        <span class="payslip-ref">Ref: #PAY-<?php echo str_pad($row['id'], 5, '0', STR_PAD_LEFT); ?></span>
                                    </div>
                                    <span class="payslip-amount">₱<?php echo number_format($row['net_salary'], 2); ?></span>
                                </div>
                            <?php endwhile; ?>
                            <?php else: ?>
                                <div style="text-align: center; padding: 40px;">
                                    <i class="fa-solid fa-ghost" style="font-size: 30px; color: #cbd5e1;"></i>
                                    <p style="color: var(--text-light); margin-top: 10px;">No records found.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="payslip-view" id="payslipDetail">
                            <div style="text-align: center; padding-top: 100px; opacity: 0.5;">
                                <i class="fa-solid fa-receipt" style="font-size: 60px; color: var(--text-light);"></i>
                                <h3 style="margin-top: 20px; color: var(--text-light);">Select a record</h3>
                                <p>Click a payslip from the list to view the full breakdown.</p>
                            </div>
                        </div>

                    </div>
                </div>
                
                
                            
        </main>
        </section>
    </body>
    </html>