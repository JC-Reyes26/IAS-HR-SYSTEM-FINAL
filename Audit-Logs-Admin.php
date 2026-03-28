<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "db_conn.php";

// Security Check
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: Login-Page.php?error=Access Denied.");
    exit();
}

// 1. Kunin ang mga filter values mula sa URL
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$date = isset($_GET['log_date']) ? $_GET['log_date'] : '';
$type = isset($_GET['action_type']) ? $_GET['action_type'] : 'all';

// 2. Base Query (WHERE 1=1 ay technique para madaling magdugtong ng AND)
$sql_logs = "SELECT a.*, u.fullname, u.username as actor_username 
             FROM audit_logs a 
             LEFT JOIN users u ON a.user_id = u.id 
             WHERE 1=1";

// 3. Search Filter (Hahanapin sa Name, Username, o Details)
if (!empty($search)) {
    $sql_logs .= " AND (u.fullname LIKE '%$search%' 
                    OR u.username LIKE '%$search%' 
                    OR a.details LIKE '%$search%' 
                    OR a.action LIKE '%$search%')";
}

// 4. Date Filter
if (!empty($date)) {
    $sql_logs .= " AND DATE(a.created_at) = '$date'";
}

// 5. Action Type Filter
if ($type !== 'all') {
    // Gagamit tayo ng LIKE para mahuli ang 'Added', 'Created', etc.
    $sql_logs .= " AND a.action LIKE '%$type%'";
}

$sql_logs .= " ORDER BY a.created_at DESC";
$result_logs = mysqli_query($conn, $sql_logs);

// 3. Current User Data (Header Sync)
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
    <link rel="stylesheet" href="Audit-Logs-Admin.css">
    <script type="text/javascript" src="Audit-Logs-Admin.js" defer></script>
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
            <li class="active">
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
            <header>
                <h2>System Audit Logs</h2>
            </header>

            <div class="content-wrapper">
                <div class="controls-bar">
                    <form action="Audit-Logs-Admin.php" method="GET" class="filter-group">
                        
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by User or Action...">
                        
                        <input type="date" name="log_date" value="<?php echo $date; ?>">
                        
                        <select name="action_type">
                            <option value="all" <?php echo ($type == 'all') ? 'selected' : ''; ?>>All Actions</option>
                            <option value="add" <?php echo ($type == 'add') ? 'selected' : ''; ?>>Added / Created</option>
                            <option value="update" <?php echo ($type == 'update') ? 'selected' : ''; ?>>Updated</option>
                            <option value="delete" <?php echo ($type == 'delete') ? 'selected' : ''; ?>>Deleted</option>
                            <option value="login" <?php echo ($type == 'login') ? 'selected' : ''; ?>>Login Activity</option>
                            <option value="password" <?php echo ($type == 'password') ? 'selected' : ''; ?>>Security / Password</option>
                            <option value="otp" <?php echo ($type == 'otp') ? 'selected' : ''; ?>>2FA / OTP Activity</option>   
                        </select>

                        <button type="submit" style="background: var(--bluehover); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                            <i class="fa-solid fa-filter"></i> Apply
                        </button>

                        <a href="Audit-Logs-Admin.php" style="text-decoration: none; color: var(--graytext); font-size: 14px; padding: 10px 15px; border: 2px solid var(--hrlinelightgray); border-radius: 8px; margin-left: 5px; display: inline-flex; align-items: center; transition: 0.3s; font-weight: 600;">
                            <i class="fa-solid fa-rotate-left" style="margin-right: 5px;"></i> Reset
                        </a>
                    </form>

                    <button onclick="window.print()" style="background:none; border: 1px solid var(--primary); color: var(--primary); padding: 8px 15px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                        <i class="fa-solid fa-download"></i> Print Logs
                    </button>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>User</th>
                                <th>Action Type</th>
                                <th>Description</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if (mysqli_num_rows($result_logs) > 0) {
                                while($log = mysqli_fetch_assoc($result_logs)) { 
                                    // Logic para sa kulay ng action tag
                                    $action_class = 'update'; // Default
                                    $action_text = strtoupper($log['action']);

                                    if (strpos(strtolower($action_text), 'add') !== false || strpos(strtolower($action_text), 'create') !== false) {
                                        $action_class = 'create';
                                    } elseif (strpos(strtolower($action_text), 'delete') !== false || strpos(strtolower($action_text), 'remove') !== false) {
                                        $action_class = 'delete';
                                    } elseif (strpos(strtolower($action_text), 'password') !== false || strpos(strtolower($action_text), 'otp') !== false) {
                                        $action_class = 'security';
                                    } else {
                                        $action_class = 'update';
                                    }
                            ?>
                            <tr>
                                <td class="timestamp"><?php echo date('Y-m-d H:i:s', strtotime($log['created_at'])); ?></td>
                                <td style="font-weight: 600;"><?php echo $log['fullname'] ?? 'System'; ?> 
                                    <small style="color:var(--text-light)">(<?php echo $log['actor_username'] ?? 'auto'; ?>)</small>
                                </td>
                                <td><span class="action-tag <?php echo $action_class; ?>"><?php echo $action_text; ?></span></td>
                                <td><?php echo $log['details']; ?></td>
                                <td class="ip-address"><?php echo $log['ip_address']; ?></td>
                            </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align:center;'>No system activities recorded yet.</td></tr>";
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