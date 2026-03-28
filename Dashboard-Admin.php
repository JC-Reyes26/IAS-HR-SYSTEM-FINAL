<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "db_conn.php";

// 3. SECURITY CHECK: DAPAT NAKA-LOGIN AT ADMIN
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: Login-Page.php?error=Access Denied.");
    exit();
}

// --- DITO NA YUNG MGA QUERIES MO ---

// Query para mabilang ang active staff (role != 'admin' or whatever your logic is)
$res_emp = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role != 'admin'");
$total_employees = mysqli_fetch_assoc($res_emp)['total'] ?? 0;

// Query para sa Pending Leaves
$res_leaves = mysqli_query($conn, "SELECT COUNT(*) as pending FROM leave_requests WHERE status = 'Pending'");
$pending_leaves = mysqli_fetch_assoc($res_leaves)['pending'] ?? 0;

// Query para sa Active Today (Unique logins from audit_logs today)
$res_active = mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as active FROM audit_logs WHERE DATE(created_at) = CURDATE()");
$active_today = mysqli_fetch_assoc($res_active)['active'] ?? 0;

// KPI: PAYROLL STATUS
$current_month = date('m');
$year = date('Y');
$check_payroll = mysqli_query($conn, "SELECT status FROM payrolls WHERE MONTH(created_at) = '$current_month' AND YEAR(created_at) = '$year' LIMIT 1");
$payroll_status = (mysqli_num_rows($check_payroll) > 0) ? "Processed" : "Pending";

// CHARTS DATA: Count per Department
$depts = ['Housekeeping', 'Front Desk', 'F&B', 'Maintenance'];
$dept_counts = [];
foreach ($depts as $d) {
    $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE job_department = '$d'");
    $dept_counts[$d] = mysqli_fetch_assoc($q)['total'];
}

// ATTENDANCE DATA (Last 7 Days)
$attendance_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $day_name = date('D', strtotime($date));
    $res = mysqli_query($conn, "SELECT COUNT(*) as count FROM attendance_logs WHERE log_date = '$date'");
    $attendance_data[] = ['day' => $day_name, 'count' => mysqli_fetch_assoc($res)['count']];
}

// RECENT ACTIVITY
$sql_recent_activity = "SELECT a.*, u.fullname, u.profile_pic FROM audit_logs a 
                        LEFT JOIN users u ON a.user_id = u.id 
                        ORDER BY a.created_at DESC LIMIT 5";
$result_activity = mysqli_query($conn, $sql_recent_activity);

// for profile pic update or fetch
$current_user_id = $_SESSION['id'];
$user_query = mysqli_query($conn, "SELECT profile_pic, fullname FROM users WHERE id = '$current_user_id'");
$user_data = mysqli_fetch_assoc($user_query);

$profile_image = $user_data['profile_pic'] ?? ''; 
$admin_fullname = $user_data['fullname'] ?? $_SESSION['fullname'];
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
    <link rel="stylesheet" href="Dashboard-Admin.css">
    <script type="text/javascript" src="Dashboard-Admin.js" defer></script>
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
            <li>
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
                <h1>Dashboard Overview</h1>
                <p>Real-time insights and system activities at a glance.</p>
            </div>

           <header>
            <div class="header-left">
                <h2>Welcome back, <?php echo $_SESSION['fullname']; ?></h2>
                <p id="current-date">Loading date...</p>
            </div>
            <div class="header-right">
                <button class="btn-add" onclick="window.location.href='Employee-Management-Admin.php'"><i class="fa-solid fa-plus"></i> Add New User</button>
            </div>
        </header>

        <div class="dashboard-wrapper">
          <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-info">
                    <h3><?php echo number_format($total_employees); ?></h3>
                    <p>Total Staff</p>
                </div>
                <div class="kpi-icon-wrapper">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>

            <div class="kpi-card warning">
                <div class="kpi-info">
                    <h3><?php echo $pending_leaves; ?></h3>
                    <p>Pending Leaves</p>
                </div>
                <div class="kpi-icon-wrapper">
                    <i class="fa-solid fa-calendar-day"></i>
                </div>
            </div>

            <div class="kpi-card success">
                <div class="kpi-info">
                    <h3><?php echo $active_today; ?></h3>
                    <p>Active Now</p>
                </div>
                <div class="kpi-icon-wrapper">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>

            <div class="kpi-card info">
                <div class="kpi-info">
                    <h3 style="font-size: 22px;"><?php echo $payroll_status; ?></h3>
                    <p>Payroll Status</p>
                </div>
                <div class="kpi-icon-wrapper">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
            </div>
        </div>

            <div class="charts-grid">
                <div class="chart-card">
                    <h4>Staff by Department</h4>
                    <canvas id="deptChart" 
                        data-hk="<?php echo $count_hk; ?>" 
                        data-fd="<?php echo $count_fd; ?>" 
                        data-fb="<?php echo $count_fb; ?>" 
                        data-maint="<?php echo $count_maint; ?>">
                    </canvas>
                </div>
                <div class="chart-card">
                    <h4>Weekly Attendance Overview</h4>
                    <canvas id="attendanceChart" 
                            data-counts='<?php echo json_encode(array_column($attendance_data, "count")); ?>'
                            data-days='<?php echo json_encode(array_column($attendance_data, "day")); ?>'>
                    </canvas>
                </div>
            </div>

            <div class="table-card">
                <h4>Recent System Activity</h4>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Action Taken</th>
                                <th>Timestamp</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                if(mysqli_num_rows($result_activity) > 0) {
                                    while($log = mysqli_fetch_assoc($result_activity)) { 
                                        $action_text = strtolower($log['action']);
                                        $badge_class = "bg-success"; 

                                        if (strpos($action_text, 'delete') !== false) $badge_class = "bg-danger";
                                        if (strpos($action_text, 'update') !== false) $badge_class = "bg-warning";
                                        if (strpos($action_text, 'login') !== false) $badge_class = "bg-info";

                                        $log_fullname = $log['fullname'] ?? 'System';
                                        $log_initial = strtoupper(substr($log_fullname, 0, 1));
                            ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <?php if (!empty($log['profile_pic']) && file_exists('uploads/'.$log['profile_pic'])): ?>
                                            <img src="uploads/<?php echo $log['profile_pic']; ?>" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                                        <?php else: ?>
                                            <div style="width: 32px; height: 32px; background: #e0f2fe; color: #0ea5e9; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; border: 1px solid #bae6fd;">
                                                <?php echo $log_initial; ?>
                                            </div>
                                        <?php endif; ?>
                                        <span style="font-weight: 600;"><?php echo $log_fullname; ?></span>
                                    </div>
                                </td>
                                <td style="color: var(--graytext);"><?php echo $log['action']; ?></td>
                                <td style="color: var(--text-light); font-size: 13px;">
                                    <i class="fa-regular fa-clock" style="font-size: 11px; margin-right: 4px;"></i>
                                    <?php echo date('M d, h:i A', strtotime($log['created_at'])); ?>
                                </td>
                                <td><span class="badge <?php echo $badge_class; ?>">Completed</span></td>
                            </tr>
                            <?php 
                                    } 
                                } else {
                                    echo "<tr><td colspan='4' style='text-align:center; padding: 30px; color: var(--text-light);'>No recent activities recorded.</td></tr>";
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

       </main>

    </section>
</body>
</html>