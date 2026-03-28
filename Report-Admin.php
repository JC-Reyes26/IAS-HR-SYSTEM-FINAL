<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "db_conn.php";

// 1. Security Check
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: Login-Page.php?error=Access Denied.");
    exit();
}

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-t');
$dept = $_GET['dept'] ?? 'All Departments';

// LIVE KPI: Payroll
$payroll_query = "SELECT SUM(basic_salary/2) as total_expense FROM users WHERE role != 'admin'";
if ($dept !== 'All Departments') {
    $payroll_query .= " AND job_department = '$dept'";
}
$payroll_res = mysqli_query($conn, $payroll_query);
$payroll_data = mysqli_fetch_assoc($payroll_res);
$current_total_expense = $payroll_data['total_expense'] ?? 0;

// LIVE KPI: Lates
$late_query = "SELECT SUM(COALESCE(minutes_late, 0)) as total_lates 
               FROM attendance_logs 
               WHERE DATE(log_date) BETWEEN '$start_date' AND '$end_date'";
$late_res = mysqli_query($conn, $late_query);
$late_data = mysqli_fetch_assoc($late_res);
$total_system_lates = $late_data['total_lates'] ?? 0;

// for profile pic update
$current_user_id = $_SESSION['id'];
$user_query = mysqli_query($conn, "SELECT profile_pic, fullname FROM users WHERE id = '$current_user_id'");
$user_data = mysqli_fetch_assoc($user_query);

$profile_image = $user_data['profile_pic'] ?? ''; 
$admin_fullname = $user_data['fullname'] ?? $_SESSION['fullname'];
$admin_initial = strtoupper(substr($admin_fullname, 0, 1));

// 4. GENERATE DYNAMIC PREVIEW DATA
$sql_preview = "SELECT u.id, u.fullname, u.job_department, u.basic_salary,
                (SELECT SUM(COALESCE(minutes_late, 0)) FROM attendance_logs 
                 WHERE user_id = u.id AND log_date BETWEEN '$start_date' AND '$end_date') as total_lates
                FROM users u 
                WHERE u.role != 'admin'";

if ($dept !== 'All Departments') {
    $sql_preview .= " AND u.job_department = '$dept'";
}

$sql_preview .= " ORDER BY u.fullname ASC LIMIT 50";
$res_preview = mysqli_query($conn, $sql_preview);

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
    <link rel="stylesheet" href="Report-Admin.css">
    <script type="text/javascript" src="Report-Admin.js" defer></script>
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
            <li class="active">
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
            <header>
                <h2>Reports Generator</h2>
            </header>

            <div class="content-wrapper">
                <div class="report-grid">
                    <div class="report-card" onclick="alert('Payroll Report Selected')">
                        <i class="fa-solid fa-money-check-dollar"></i>
                        <div>
                            <h4>Payroll Summary</h4>
                            <p>Earnings, deductions, and net pay totals.</p>
                        </div>
                    </div>
                    <div class="report-card" onclick="alert('Attendance Report Selected')">
                        <i class="fa-solid fa-user-clock"></i>
                        <div>
                            <h4>Attendance Report</h4>
                            <p>Absences, lates, and overtime hours.</p>
                        </div>
                    </div>
                    <div class="report-card" onclick="alert('Staffing Report Selected')">
                        <i class="fa-solid fa-hotel"></i>
                        <div>
                            <h4>Hotel Staffing</h4>
                            <p>Headcount by department and position.</p>
                        </div>
                    </div>
                </div>

                <form action="" method="GET" class="generator-box">
                    <div class="filter-row">
                        <div class="filter-item">
                            <label>Report Scope</label>
                            <select name="dept">
                                <option <?php echo ($dept == 'All Departments') ? 'selected' : ''; ?>>All Departments</option>
                                <option <?php echo ($dept == 'Front Desk') ? 'selected' : ''; ?>>Front Desk</option>
                                <option <?php echo ($dept == 'Housekeeping') ? 'selected' : ''; ?>>Housekeeping</option>
                                <option <?php echo ($dept == 'F&B Service') ? 'selected' : ''; ?>>F&B Service</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label>Start Date</label>
                            <input type="date" name="start_date" value="<?php echo $start_date; ?>">
                        </div>
                        <div class="filter-item">
                            <label>End Date</label>
                            <input type="date" name="end_date" value="<?php echo $end_date; ?>">
                        </div>
                        <button type="submit" class="btn-generate">Generate Preview</button>
                    </div>
                </form>

                <div class="report-section-card">
                    <div class="preview-header">
                        <div class="preview-title">
                            <h4><i class="fa-solid fa-eye"></i> Report Preview</h4>
                            <p>Coverage: <?php echo date('M d', strtotime($start_date)); ?> - <?php echo date('M d', strtotime($end_date)); ?></p>
                        </div>
                        <div class="export-btns">
                            <button type="button" class="btn-export btn-pdf"><i class="fa-solid fa-file-pdf"></i> PDF</button>
                            <button type="button" class="btn-export btn-excel"><i class="fa-solid fa-file-excel"></i> Excel</button>
                        </div>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Employee Name</th>
                                    <th>Department</th>
                                    <th>Basic Salary</th>
                                    <th>Late (Mins)</th>
                                    <th>Est. Net Pay</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                if (mysqli_num_rows($res_preview) > 0) {
                                    while($row = mysqli_fetch_assoc($res_preview)) { 
                                        $cutoff_pay = $row['basic_salary'] / 2;
                                        $late_deduction = ($row['total_lates'] ?? 0) * 5; 
                                        $net_pay = $cutoff_pay - $late_deduction;
                                ?>
                                <tr>
                                    <td style="font-weight:600;"><?php echo $row['fullname']; ?></td>
                                    <td><span class="dept-label"><?php echo $row['job_department']; ?></span></td>
                                    <td>₱<?php echo number_format($row['basic_salary'], 2); ?></td>
                                    <td style="color: <?php echo ($row['total_lates'] > 0) ? 'var(--red)' : 'var(--success)'; ?>; font-weight: 600;">
                                        <?php echo $row['total_lates'] ?? 0; ?>m
                                    </td>
                                    <td style="font-weight:700; color: var(--primary);">
                                        ₱<?php echo number_format($net_pay, 2); ?>
                                    </td>
                                </tr>
                                <?php } } else { echo "<tr><td colspan='5' style='text-align:center;'>No records found.</td></tr>"; } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            
            <div class="charts-container-wrapper">
                <div class="chart-card">
                    <h4>Payroll Budget Distribution</h4>
                    <canvas id="payrollChart" 
                            data-net="<?php echo $current_total_expense * 0.94; ?>" 
                            data-deduction="<?php echo $current_total_expense * 0.06; ?>">
                    </canvas>
                </div>

                <div class="chart-card">
                    <h4>Late Frequency Trend</h4>
                    <canvas id="attendanceChart" 
                            data-lates="<?php echo $total_system_lates; ?>">
                    </canvas>
                </div>
            </div>
       </main>

    </section>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <script type="text/javascript" src="Report-Admin.js" defer></script>
</body>
</html>