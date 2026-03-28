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

// 1. Kunin ang Filter Values
$month = $_GET['month'] ?? date('m');
$cutoff = $_GET['cutoff'] ?? '1';
$search = $_GET['emp_search'] ?? '';

// 2. I-set ang Date Range
$year = date('Y'); 
if ($cutoff == '1') {
    $start_date = "$year-$month-01";
    $end_date = "$year-$month-15";
} else {
    $start_date = "$year-$month-16";
    $end_date = date("Y-m-t", strtotime("$year-$month-01"));
}

// 3. SQL Query
$sql_payroll_list = "SELECT u.id, u.fullname, u.basic_salary, 
                    (SELECT COALESCE(SUM(minutes_late), 0) FROM attendance_logs 
                     WHERE user_id = u.id AND DATE(log_date) BETWEEN '$start_date' AND '$end_date') as total_lates
                    FROM users u 
                    WHERE u.role != 'admin'";

if (!empty($search)) {
    $sql_payroll_list .= " AND u.fullname LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
}

$sql_payroll_list .= " ORDER BY u.fullname ASC";
$res_payroll_list = mysqli_query($conn, $sql_payroll_list);

// 4. PRE-CALCULATION para sa Summary Cards
$total_gross_all = 0;
$total_net_all = 0;
$total_deductions_all = 0;
$payroll_data = []; // I-save muna natin dito ang results

$sql_payroll_list = "SELECT u.id, u.fullname, u.basic_salary, 
                    (SELECT COALESCE(SUM(minutes_late), 0) FROM attendance_logs 
                     WHERE user_id = u.id AND DATE(log_date) BETWEEN '$start_date' AND '$end_date') as total_lates,
                    p.status AS payroll_status
                    FROM users u 
                    LEFT JOIN payrolls p ON u.id = p.user_id 
                         AND p.pay_period_start = '$start_date' 
                         AND p.pay_period_end = '$end_date'
                    WHERE u.role != 'admin'";

// 2. DAGDAGAN NG SEARCH FILTER KUNG MERON
if (!empty($search)) {
    $sql_payroll_list .= " AND u.fullname LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
}

$sql_payroll_list .= " ORDER BY u.fullname ASC";
$res_payroll_list = mysqli_query($conn, $sql_payroll_list);

// 3. PRE-CALCULATION LOOP
$total_gross_all = 0;
$total_net_all = 0;
$total_deductions_all = 0;
$payroll_data = [];

while($row = mysqli_fetch_assoc($res_payroll_list)) {
    $basic_salary = $row['basic_salary'] ?? 0;
    $basic_half = $basic_salary / 2;
    $lates = $row['total_lates'] ?? 0;

    $minute_rate = ($basic_salary > 0) ? ($basic_salary / 22 / 8) / 60 : 0;
    $late_deduction = round($lates * $minute_rate, 2);
    $gov_contribution = round($basic_half * 0.04, 2); 
    
    $current_deductions = $late_deduction + $gov_contribution;
    $allowance = 250.00;
    $net_salary = ($basic_half + $allowance) - $current_deductions;

    $total_gross_all += $basic_half;
    $total_deductions_all += $current_deductions;
    $total_net_all += $net_salary;

    // --- ITO ANG KRITIKAL: I-save ang status sa array ---
    $row['computed_basic'] = $basic_half;
    $row['computed_lates'] = $lates;
    $row['computed_deductions'] = $current_deductions;
    $row['computed_net'] = $net_salary;
    
    // Kung ang payroll_status ay 'Paid', yun ang gagamitin, kung hindi, 'Pending'
    $row['payroll_display_status'] = ($row['payroll_status'] == 'Paid') ? 'Paid' : 'Pending';

    $payroll_data[] = $row;
}

// for profile pic update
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
    <link rel="stylesheet" href="Payroll-Admin.css">
    <script type="text/javascript" src="Payroll-Admin.js" defer></script>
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
            <li class="active">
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

           <div class="alert-container">
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert-box alert-success" id="statusAlert">
                        <i class="fa-solid fa-circle-check"></i>
                        <span><?php echo htmlspecialchars($_GET['success']); ?></span>
                        <div class="alert-progress"></div>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert-box alert-danger" id="statusAlert">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                        <div class="alert-progress"></div>
                    </div>
                <?php endif; ?>
            </div>
            
            <header>
                <h2>Payroll Management</h2>
            </header>

            <div class="content-wrapper">
                <div class="payroll-summary">
                    <div class="summary-card">
                        <h4>Total Gross (Cut-off)</h4>
                        <p>₱ <?php echo number_format($total_gross_all, 2); ?></p>
                    </div>
                    <div class="summary-card">
                        <h4>Total Deductions</h4>
                        <p style="color: var(--danger);">₱ <?php echo number_format($total_deductions_all, 2); ?></p>
                    </div>
                    <div class="summary-card total-net">
                        <h4>Total Net Pay</h4>
                        <p style="color: var(--primary);">₱ <?php echo number_format($total_net_all, 2); ?></p>
                    </div>
                </div>

                <div class="controls-bar">
                    <form action="" method="GET" class="filter-group">
                        <select name="month">
                            <option value="03" <?php echo $month == '03' ? 'selected' : ''; ?>>March 2026</option>
                            <option value="02" <?php echo $month == '02' ? 'selected' : ''; ?>>February 2026</option>
                        </select>
                        <select name="cutoff">
                            <option value="1" <?php echo $cutoff == '1' ? 'selected' : ''; ?>>1st Cut-off (1-15)</option>
                            <option value="2" <?php echo $cutoff == '2' ? 'selected' : ''; ?>>2nd Cut-off (16-30)</option>
                        </select>
                        <input type="text" name="emp_search" placeholder="Search employee..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn-approve" style="background: var(--primary);"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
                    </form>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Employee Name</th>
                                <th>Basic Pay (Cutoff)</th>
                                <th>Allowances</th>
                                <th>Deductions (Lates/Gov)</th>
                                <th class="text-right">Net Salary</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($payroll_data as $row) { ?>
                            <tr>
                                <td class="bold"><?php echo $row['fullname']; ?></td>
                                <td>₱ <?php echo number_format($row['computed_basic'], 2); ?></td>
                                <td>₱ 250.00</td>
                                <td style="<?php echo ($row['computed_lates'] > 0) ? 'color: var(--danger); font-weight: 600;' : ''; ?>">
                                    ₱ <?php echo number_format($row['computed_deductions'], 2); ?>
                                    <?php if($row['computed_lates'] > 0): ?>
                                        <br><small style="font-size: 10px; color: var(--text-light);">
                                            <i class="fa-solid fa-clock"></i> <?php echo $row['computed_lates']; ?> mins late
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right bold">₱ <?php echo number_format($row['computed_net'], 2); ?></td>
                                <td>
                                    <?php if($row['payroll_display_status'] == 'Paid'): ?>
                                        <span class="status-badge status-paid">
                                            <i class="fa-solid fa-circle-check"></i> Posted
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge status-pending">
                                            <i class="fa-solid fa-clock"></i> Pending
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="view_payslip.php?id=<?php echo $row['id']; ?>&month=<?php echo $month; ?>&cutoff=<?php echo $cutoff; ?>" class="btn-action">
                                        <i class="fa-solid fa-eye"></i> Payslip
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
       </main>

    </section>
</body>
</html>