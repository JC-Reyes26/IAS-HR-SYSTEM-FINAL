<?php 
date_default_timezone_set('Asia/Manila');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "db_conn.php";

if (!isset($_SESSION['username'])) {
    header("Location: Login-Page.php");
    exit();
}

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

// B. Check kung may ACTIVE duty ngayon (Time In exists but Time Out is NULL)
$today = date('Y-m-d');
$check_att_sql = "SELECT * FROM attendance_logs WHERE user_id = '$user_id' AND log_date = '$today' AND (time_out IS NULL OR time_out = '')";
$check_att = mysqli_query($conn, $check_att_sql);


if (mysqli_num_rows($check_att) > 0) {
    $att_status = "Naka-Duty";
} else {
    $att_status = "Off-Duty";
}

// C. Fetch Recent Logs para sa Table (Isang beses lang ito dapat)
$sql_recent = "SELECT * FROM attendance_logs WHERE user_id = '$user_id' ORDER BY log_date DESC, time_in DESC LIMIT 5";
$res_recent = mysqli_query($conn, $sql_recent);

// D. Leave Credits
$leave_credits = 15;

// 1. Bilangin ang kabuuang "Present" days ng employee na ito
$sql_total_present = "SELECT COUNT(*) as total FROM attendance_logs WHERE user_id = '$user_id' AND status = 'Present'";
$res_present = mysqli_query($conn, $sql_total_present);
$total_present_days = mysqli_fetch_assoc($res_present)['total'] ?? 0;

// 2. Bilangin ang kabuuang "Late" minutes ng employee na ito ngayong buwan
$current_month = date('m');
$sql_total_lates = "SELECT SUM(minutes_late) as total_lates FROM attendance_logs 
                    WHERE user_id = '$user_id' AND MONTH(log_date) = '$current_month'";
$res_lates = mysqli_query($conn, $sql_total_lates);
$my_total_lates = mysqli_fetch_assoc($res_lates)['total_lates'] ?? 0;

// 3. Check Pending Leave Requests
$sql_my_leaves = "SELECT COUNT(*) as pending FROM leave_requests WHERE user_id = '$user_id' AND status = 'Pending'";
$res_my_leaves = mysqli_query($conn, $sql_my_leaves);
$my_pending_leaves = mysqli_fetch_assoc($res_my_leaves)['pending'] ?? 0;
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
    <link rel="stylesheet" href="Dashboard-Employee.css">
    <script type="text/javascript" src="Dashboard-Employee.js" defer></script>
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
            <li class="active">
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
            <div class="title">
                <div class="title">
                <h1>Dashboard</h1>
                </div>
            </div>

            <div class="toast-container">
                <?php if (isset($_GET['error'])): ?>
                    <div class="toast error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success'])): ?>
                    <div class="toast success">
                        <i class="fa-solid fa-circle-check"></i>
                        <span><?php echo htmlspecialchars($_GET['success']); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="title2">
                <h2>Welcome, <?php echo explode(' ', $_SESSION['fullname'])[0]; ?>!</h2>
                <p>Have a productive day at the hotel.</p>
            </div>

            <div class="dashboard-wrapper">
                <div class="kpi-grid">
                    <div class="kpi-card <?php echo ($att_status == 'Naka-Duty') ? 'success' : ''; ?>">
                        <div class="kpi-info">
                            <h3><?php echo $att_status; ?></h3>
                            <p>Work Status</p>
                        </div>
                        <div class="kpi-icon-wrapper">
                            <i class="fa-solid fa-user-clock"></i>
                        </div>
                    </div>

                    <div class="kpi-card warning">
                        <div class="kpi-info">
                            <h3><?php echo $leave_credits; ?></h3>
                            <p>Available Leaves</p>
                        </div>
                        <div class="kpi-icon-wrapper">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                    </div>

                    <div class="kpi-card success">
                        <div class="kpi-info">
                            <h3><?php echo $total_present_days; ?></h3>
                            <p>Total Present</p>
                        </div>
                        <div class="kpi-icon-wrapper">
                            <i class="fa-solid fa-calendar-day"></i>
                        </div>
                    </div>

                    <div class="kpi-card info">
                        <div class="kpi-info">
                            <h3><?php echo $my_total_lates; ?>m</h3>
                            <p>Monthly Lates</p>
                        </div>
                        <div class="kpi-icon-wrapper">
                            <i class="fa-solid fa-stopwatch"></i>
                        </div>
                    </div>
                </div>
                <div class="bundy-clock-card">
                    <span class="live-time" id="bundy-time">00:00:00 AM</span>
                    <span class="live-date" id="bundy-date">Loading date...</span>
                    
                    <div class="punch-actions">
                        <form action="punch_action.php" method="POST">
                            <button type="submit" name="action" value="in" class="btn-punch btn-in" <?php echo ($att_status == 'Naka-Duty') ? 'disabled' : ''; ?>>
                                <i class="fa-solid fa-right-to-bracket"></i> Time In
                            </button>
                        </form>
                        <form action="punch_action.php" method="POST">
                            <button type="submit" name="action" value="out" class="btn-punch btn-out" <?php echo ($att_status == 'Off-Duty') ? 'disabled' : ''; ?>>
                                <i class="fa-solid fa-right-from-bracket"></i> Time Out
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mini-table-card">
                    <h4>My Recent Attendance History</h4>
                    <table style="width:100%; border-collapse: collapse; margin-top: 15px;">
                        <thead>
                            <tr style="text-align:left; border-bottom: 2px solid var(--hrlinelightgray); font-size:13px; color:var(--text-light);">
                                <th style="padding:10px;">Date</th>
                                <th style="padding:10px;">Time In</th>
                                <th style="padding:10px;">Time Out</th>
                                <th style="padding:10px;">Status</th> </tr>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($log_row = mysqli_fetch_assoc($res_recent)): ?>
                            <tr style="border-bottom: 1px solid var(--hrlinelightgray); font-size:14px;">
                                <td style="padding:10px; font-weight:600;"><?php echo date('M d, Y', strtotime($log_row['log_date'])); ?></td>
                                <td style="padding:10px;"><?php echo date('h:i A', strtotime($log_row['time_in'])); ?></td>
                                <td style="padding:10px;">
                                    <?php echo (!empty($log_row['time_out'])) ? date('h:i A', strtotime($log_row['time_out'])) : '<span style="color:var(--accent); font-weight:bold;">Currently Duty</span>'; ?>
                                </td>
                                <td style="padding:10px;">
                                    <span style="background: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                                        <?php echo $log_row['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
           

       </main>

    </section>

    <<div class="alert-container-floating">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert-box-float alert-success" id="status-alert">
                <i class="fa-solid fa-circle-check"></i>
                <span><?php echo htmlspecialchars($_GET['success']); ?></span>
                <div class="alert-progress"></div>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert-box-float alert-danger" id="status-alert">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                <div class="alert-progress"></div>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>