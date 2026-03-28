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

$user_id = $_SESSION['id'];

// Fetch Profile Pic (Same as dashboard)
$user_id = $_SESSION['id']; 
$current_user_id = $user_id; 

$user_query = mysqli_query($conn, "SELECT profile_pic, fullname FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);

$profile_image = $user_data['profile_pic'] ?? ''; 
$admin_fullname = $user_data['fullname'] ?? $_SESSION['fullname'];
$admin_initial = strtoupper(substr($admin_fullname, 0, 1));

// Filter Logic: Default ay current month
$month_filter = isset($_GET['month']) ? $_GET['month'] : date('Y-m');

$sql_all = "SELECT * FROM attendance_logs 
            WHERE user_id = '$user_id' 
            AND log_date LIKE '$month_filter%' 
            ORDER BY log_date DESC";
$result_all = mysqli_query($conn, $sql_all);

// Bilangin ang stats para sa napiling buwan
$count_present = 0;
$count_late = 0;

// Re-run query or loop through result for stats
$stats_query = "SELECT status FROM attendance_logs WHERE user_id = '$user_id' AND log_date LIKE '$month_filter%'";
$res_stats = mysqli_query($conn, $stats_query);
while($st = mysqli_fetch_assoc($res_stats)) {
    if($st['status'] == 'Present') $count_present++;
    if($st['status'] == 'Late') $count_late++;
}
mysqli_data_seek($result_all, 0); // I-reset ang pointer para magamit ulit sa table loop sa baba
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
    <link rel="stylesheet" href="My-Attendance.css">
    <script type="text/javascript" src="My-Attendance.js" defer></script>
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
            <li class="active">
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
            <div class="title2">
                <div>
                    <h2>My Attendance History</h2>
                    <p>Track your daily time-in and time-out records.</p>
                </div>
                <form action="" method="GET" class="filter-form">
                    <input type="month" name="month" value="<?php echo $month_filter; ?>" onchange="this.form.submit()" style="padding: 8px; border-radius: 5px; border: 1px solid var(--hrlinelightgray);">
                </form>
            </div>

            <div class="dashboard-wrapper">
                <div class="attendance-stats-row">
                    <div class="stat-mini-card">
                        <i class="fa-solid fa-calendar-check" style="color: var(--success);"></i>
                        <span>Present: <strong><?php echo $count_present; ?> Days</strong></span>
                    </div>
                    <div class="stat-mini-card">
                        <i class="fa-solid fa-clock" style="color: var(--accent);"></i>
                        <span>Late: <strong><?php echo $count_late; ?> Times</strong></span>
                    </div>
                    <div class="stat-mini-card">
                        <i class="fa-solid fa-circle-info" style="color: var(--primary);"></i>
                        <span>Work Days: <strong><?php echo mysqli_num_rows($result_all); ?></strong></span>
                    </div>
                </div>

                <div class="mini-table-card">
                    <table>
                        <thead>
                            <tr>
                                <th>Date & Day</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Total Hours</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(mysqli_num_rows($result_all) > 0) {
                                while($row = mysqli_fetch_assoc($result_all)) { 
                                    $is_late = ($row['status'] == 'Late');
                                    $has_time_out = (!empty($row['time_out']) && $row['time_out'] != '00:00:00');
                            ?>
                            <tr>
                                <td>
                                    <div style="font-weight:600; color: var(--text-main);"><?php echo date('M d, Y', strtotime($row['log_date'])); ?></div>
                                    <small style="color: var(--text-light);"><?php echo date('l', strtotime($row['log_date'])); ?></small>
                                </td>
                                <td>
                                    <div class="time-box in">
                                        <i class="fa-solid fa-right-to-bracket"></i>
                                        <?php echo date('h:i A', strtotime($row['time_in'])); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="time-box out <?php echo $has_time_out ? '' : 'on-duty'; ?>">
                                        <i class="fa-solid fa-right-from-bracket"></i>
                                        <?php echo $has_time_out ? date('h:i A', strtotime($row['time_out'])) : 'On Duty'; ?>
                                    </div>
                                </td>
                                <td style="font-family: 'Inter', sans-serif; font-weight: 500;">
                                    <?php 
                                        if($has_time_out) {
                                            $t1 = strtotime($row['time_in']); $t2 = strtotime($row['time_out']);
                                            $diff = round(abs($t2 - $t1) / 3600, 1);
                                            echo $diff . " hrs";
                                        } else { echo "--"; }
                                    ?>
                                </td>
                                <td>
                                    <span class="status-badge <?php echo $is_late ? 'bg-warning' : 'bg-success'; ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php } } else { echo "<tr><td colspan='5' style='text-align:center; padding: 50px;'>No records for this month.</td></tr>"; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
       </main>

    </section>
</body>
</html>