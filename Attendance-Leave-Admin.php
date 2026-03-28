<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "db_conn.php";

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: Login-Page.php?error=Access Denied.");
    exit();
} 

date_default_timezone_set('Asia/Manila');
$today = date('Y-m-d');

// 1. Bilangin ang Present Today (Attendance)
$today = date('Y-m-d');
$sql_present = "SELECT COUNT(DISTINCT user_id) as total FROM attendance_logs WHERE log_date = '$today'";
$res_present = mysqli_query($conn, $sql_present);
$total_present = mysqli_fetch_assoc($res_present)['total'] ?? 0;

// 2. Bilangin ang Pending Leaves
$sql_pending = "SELECT COUNT(*) as total FROM leave_requests WHERE status = 'Pending'";
$res_pending = mysqli_query($conn, $sql_pending);
$total_pending = mysqli_fetch_assoc($res_pending)['total'] ?? 0;

// 3. Kunin ang listahan para sa Attendance Table
$sql_attendance = "SELECT a.*, u.fullname, u.job_department 
                   FROM attendance_logs a 
                   JOIN users u ON a.user_id = u.id 
                   WHERE a.log_date = '$today' 
                   ORDER BY a.time_in DESC";
$res_attendance = mysqli_query($conn, $sql_attendance);

// 4. Kunin ang listahan para sa Leave Table
$sql_leaves = "SELECT l.*, u.fullname 
               FROM leave_requests l 
               JOIN users u ON l.user_id = u.id 
               ORDER BY l.created_at DESC";
$res_leaves = mysqli_query($conn, $sql_leaves);

// for profile pic update
$current_user_id = $_SESSION['id'];
$user_query = mysqli_query($conn, "SELECT profile_pic, fullname FROM users WHERE id = '$current_user_id'");
$user_data = mysqli_fetch_assoc($user_query);

$profile_image = $user_data['profile_pic'] ?? ''; 
$admin_fullname = $user_data['fullname'] ?? $_SESSION['fullname'];
$admin_initial = strtoupper(substr($admin_fullname, 0, 1));

$sql_attendance = "SELECT a.*, u.fullname, u.job_department 
                   FROM attendance_logs a 
                   INNER JOIN users u ON a.user_id = u.id 
                   WHERE a.log_date = '$today' 
                   ORDER BY a.time_in DESC";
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
    <link rel="stylesheet" href="Attendance-Leave-Admin.css">
    <script type="text/javascript" src="Attendance-Leave-Admin.js" defer></script>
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
            <li class="active">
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
            <?php if (isset($_GET['success'])): ?>
                <div id="status-toast" style="position: fixed; top: 20px; right: 20px; background: #dcfce7; color: #15803d; padding: 15px 25px; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border-left: 5px solid #22c55e; z-index: 9999; animation: slideIn 0.5s ease;">
                    <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
                <script>
                    setTimeout(() => { document.getElementById('status-toast').style.display = 'none'; }, 4000);
                </script>
            <?php endif; ?>
            
            <header>
                <h2>Leave Management</h2>
            </header>

            <div class="content-wrapper">
                <div class="kpi-grid">
                    <div class="kpi-card success">
                        <div class="kpi-info">
                            <h3><?php echo $total_present; ?></h3>
                            <p>Present Today</p>
                        </div>
                        <div class="kpi-icon-wrapper">
                            <i class="fa-solid fa-user-check"></i>
                        </div>
                    </div>
                    
                    <div class="kpi-card warning">
                        <div class="kpi-info">
                            <h3><?php echo $total_pending; ?></h3>
                            <p>Pending Leave Requests</p>
                        </div>
                        <div class="kpi-icon-wrapper">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                    </div>

                    <div class="kpi-card info">
                        <div class="kpi-info">
                            <h3><?php echo date('M d'); ?></h3>
                            <p>Today's Schedule</p>
                        </div>
                        <div class="kpi-icon-wrapper">
                            <i class="fa-solid fa-calendar-day"></i>
                        </div>
                    </div>
            </div>  

                <div class="tabs">
                    <div class="tab-item active" onclick="switchTab('attendance')">
                        <i class="fa-solid fa-clipboard-user"></i> Daily Attendance
                    </div>
                    <div class="tab-item" onclick="switchTab('leave')">
                        <i class="fa-solid fa-envelope-open-text"></i> Leave Requests 
                        <?php if($total_pending > 0): ?>
                            <span class="tab-badge"><?php echo $total_pending; ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div id="attendance-section" class="tab-content">
                    <div class="controls-bar">
                        <div class="search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" placeholder="Search daily attendance...">
                        </div>
                        <input type="date" value="<?php echo date('Y-m-d'); ?>" class="date-picker">
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Department</th>
                                    <th>Time In</th>
                                    <th>Time Out</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($res_attendance)) { 
                                    $initial = strtoupper(substr($row['fullname'], 0, 1));
                                ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 30px; height: 30px; background: #e0f2fe; color: #0ea5e9; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700;">
                                                <?php echo $initial; ?>
                                            </div>
                                            <span style="font-weight: 600;"><?php echo $row['fullname']; ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo $row['job_department']; ?></td>
                                    <td style="font-weight: 500; color: var(--primary);"><?php echo $row['time_in'] ? date('h:i A', strtotime($row['time_in'])) : '--:--'; ?></td>
                                    <td style="font-weight: 500;"><?php echo $row['time_out'] ? date('h:i A', strtotime($row['time_out'])) : '--:--'; ?></td>
                                    <td>
                                        <span class="badge <?php echo ($row['status'] == 'Present') ? 'status-active' : 'status-offline'; ?>">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="leave-section" class="tab-content" style="display:none;">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Leave Type</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($leave = mysqli_fetch_assoc($res_leaves)) { 
                                    $l_initial = strtoupper(substr($leave['fullname'], 0, 1));
                                    $type_class = "type-" . strtolower(str_replace(' ', '', $leave['leave_type']));
                                ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 30px; height: 30px; background: #f1f5f9; color: #64748b; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700;">
                                                <?php echo $l_initial; ?>
                                            </div>
                                            <span style="font-weight: 600;"><?php echo $leave['fullname']; ?></span>
                                        </div>
                                    </td>
                                    <td><span class="leave-type-tag <?php echo $type_class; ?>"><?php echo $leave['leave_type']; ?></span></td>
                                    <td style="font-size: 13px; color: var(--text-light);">
                                        <?php echo date('M d', strtotime($leave['start_date'])) . " - " . date('M d', strtotime($leave['end_date'])); ?>
                                    </td>
                                    <td><span class="badge <?php echo ($leave['status'] == 'Approved') ? 'status-active' : (($leave['status'] == 'Rejected') ? 'status-offline' : 'pending'); ?>">
                                        <?php echo $leave['status']; ?>
                                    </span></td>
                                    <td>
                                        <?php if($leave['status'] == 'Pending'): ?>
                                            <div class="action-btns">
                                                <a href="leave_action.php?id=<?php echo $leave['id']; ?>&status=Approved" class="btn-action btn-approve" title="Approve"><i class="fa-solid fa-check"></i></a>
                                                <a href="leave_action.php?id=<?php echo $leave['id']; ?>&status=Rejected" class="btn-action btn-reject" title="Reject"><i class="fa-solid fa-xmark"></i></a>
                                            </div>
                                        <?php else: ?>
                                            <small style="color: var(--text-light); font-weight: 600; font-style: italic;">Processed</small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> 
        </main>

    </section>
</body>
</html>