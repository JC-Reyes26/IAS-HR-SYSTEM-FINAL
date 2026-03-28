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

// 1. Kunin ang filters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$role_filter = isset($_GET['role_filter']) ? $_GET['role_filter'] : 'All Roles';

// 2. Base Query
$sql_users = "SELECT * FROM users WHERE 1=1";
if (!empty($search)) {
    $sql_users .= " AND (fullname LIKE '%$search%' OR username LIKE '%$search%')";
}

// In-update na Role Filter logic
if ($role_filter === 'Admin') {
    $sql_users .= " AND role = 'admin'";
} elseif ($role_filter === 'Employee') {
    $sql_users .= " AND role = 'employee'";
}

$sql_users .= " ORDER BY id DESC";
$result_users = mysqli_query($conn, $sql_users);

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
    <link rel="stylesheet" href="User-Management-Admin.css">
    <script type="text/javascript" src="User-Management-Admin.js" defer></script>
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
            <li class="active">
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
            <header>
                <h2>User Account Management</h2>
            </header>

            <div class="toast-container">
                <?php if (isset($_GET['error'])): ?>
                    <div class="toast error" id="status-toast">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success'])): ?>
                    <div class="toast success" id="status-toast">
                        <i class="fa-solid fa-circle-check"></i>
                        <span><?php echo htmlspecialchars($_GET['success']); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="content-wrapper">
                <div class="controls-bar">
                    <form action="" method="GET" class="search-group">
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by username or linked employee...">
                        <select name="role_filter" onchange="this.form.submit()" style="padding: 10px; border-radius: 8px; border: 1px solid var(--border-color); outline: none; font-family: 'Inter', sans-serif;">
                            <option <?php echo ($role_filter == 'All Roles') ? 'selected' : ''; ?>>All Roles</option>
                            <option <?php echo ($role_filter == 'Admin') ? 'selected' : ''; ?>>Admin / HR</option>
                            <option <?php echo ($role_filter == 'Employee') ? 'selected' : ''; ?>>Employee</option>
                        </select>
                        <button type="submit" style="display:none;"></button> </form>
                    <button class="btn-add-user" onclick="window.location.href='Employee-Management-Admin.php'"><i class="fa-solid fa-user-plus"></i> Create System User</button>
                </div>

                <div class="table-container">   
                    <table>
                        <thead>
                            <tr>
                                <th>System Account</th>
                                <th>Linked Employee</th>
                                <th>Role</th>
                                <th>Last Login</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                if (mysqli_num_rows($result_users) > 0) {
                                    while($user = mysqli_fetch_assoc($result_users)) { 
                                        $user_id_check = $user['id'];
                                        $today_date = date('Y-m-d');
                                        
                                        // Online/Offline Logic
                                        $check_online = mysqli_query($conn, "SELECT id FROM audit_logs WHERE user_id = '$user_id_check' AND DATE(created_at) = '$today_date' LIMIT 1");
                                        $is_active_today = (mysqli_num_rows($check_online) > 0);
                                        $status_label = $is_active_today ? "Active Now" : "Inactive Today";
                                        $status_color = $is_active_today ? "var(--success)" : "var(--text-light)";
                                        $status_icon = $is_active_today ? "fa-circle-check" : "fa-circle";

                                        $is_admin = ($user['role'] == 'admin');
                                        $role_class = $is_admin ? 'role-admin' : 'role-employee';
                                        $display_role = $is_admin ? 'Admin / HR' : 'Staff Employee';
                                        $initial = strtoupper(substr($user['fullname'], 0, 1));
                                        
                                        // Safe Strings for JS
                                        $u_name = addslashes($user['username']);
                                        $u_email = addslashes($user['email']);
                                ?>
                            <tr>
                                <td>
                                    <div style="display: flex; flex-direction: column;">
                                        <span style="font-weight: 700; color: var(--text-main); font-family: 'Inter', sans-serif;">
                                            @<?php echo htmlspecialchars($user['username']); ?>
                                        </span>
                                        <small style="color: var(--primary); font-size: 11px;">
                                            <i class="fa-solid fa-envelope" style="font-size: 10px;"></i> <?php echo htmlspecialchars($user['email']); ?>
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 32px; height: 32px; background: #f1f5f9; color: #64748b; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; border: 1px solid #e2e8f0;">
                                            <?php echo $initial; ?>
                                        </div>
                                        <span style="font-weight: 500;"><?php echo htmlspecialchars($user['fullname']); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="role-badge <?php echo $role_class; ?>">
                                        <i class="fa-solid <?php echo $is_admin ? 'fa-user-shield' : 'fa-user-tag'; ?>" style="font-size: 10px; margin-right: 5px;"></i>
                                        <?php echo $display_role; ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-light" style="font-weight: 600; color: var(--text-light);">
                                        <?php echo $is_admin ? 'Full System Access' : 'Portal Access Only'; ?>
                                    </small>
                                </td> 
                                <td>
                                    <div style="display: flex; flex-direction: column;">
                                        <span style="display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: <?php echo $status_color; ?>;">
                                            <i class="fa-solid <?php echo $status_icon; ?>" style="font-size: 10px;"></i> 
                                            <?php echo $status_label; ?>
                                        </span>
                                        <?php if(!$is_active_today): ?>
                                            <small style="font-size: 10px; color: var(--text-light); font-weight: 400;">No activity recorded today</small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <button type="button" class="btn-action" title="Reset Password" 
                                                onclick="confirmReset('<?php echo $user['id']; ?>', '<?php echo $user['username']; ?>')">
                                            <i class="fa-solid fa-key"></i>
                                        </button>
                                        <button type="button" class="btn-action btn-perm" title="Update Role" 
                                                onclick="openPermissionModal('<?php echo $user['id']; ?>', '<?php echo $user['username']; ?>', '<?php echo $user['role']; ?>')">
                                            <i class="fa-solid fa-shield-halved"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center; padding: 50px; color: var(--text-light);'>No users found in the database.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
       </main>

       <div class="modal-overlay" id="resetConfirmModal">
            <div class="modal" style="text-align: center;">
                <div style="color: var(--accent); font-size: 50px; margin-bottom: 15px;">
                    <i class="fa-solid fa-key"></i>
                </div>
                <h3>Reset Password?</h3>
                <p style="color: var(--graytext); font-size: 14px; margin-top: 10px;">
                    You are about to reset the password for <strong id="targetUserName"></strong> to the default password.
                </p>
                <div class="modal-footer" style="justify-content: center; margin-top: 25px; gap: 10px;">
                    <button class="btn-secondary" onclick="closeResetModal()">Cancel</button>
                    <form action="reset_password_action.php" method="POST" id="confirmResetForm" style="display:inline;">
                        <input type="hidden" name="user_id" id="reset_user_id">
                        <button type="submit" class="btn-primary" style="background: var(--accent);">Confirm Reset</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal-overlay" id="editPermissionModal">
            <div class="modal">
                <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3><i class="fa-solid fa-user-shield"></i> Update Permissions</h3>
                    <button class="close-btn" onclick="closePermissionModal()" style="border:none; background:none; font-size: 20px; cursor:pointer;">&times;</button>
                </div>
                <form action="update_role_action.php" method="POST">
                    <input type="hidden" name="user_id" id="perm_user_id">

                    <div class="form-group" style="text-align: left; margin-bottom: 15px;">
                        <label style="font-weight: 600; display: block; margin-bottom: 8px;">Username & Email</label>
                        <div style="background: #f8fafc; padding: 10px; border-radius: 8px; border: 1px solid var(--border-color);">
                            <div style="font-weight: 700;" id="perm_display_username"></div>
                            <div style="font-size: 12px; color: var(--primary);" id="perm_display_email"></div>
                        </div>
                    </div>

                    <div class="form-group" style="text-align: left; margin-bottom: 20px;">
                        <label style="font-weight: 600; display: block; margin-bottom: 8px;">System Access Role</label>
                        <select name="new_role" id="perm_role" required style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px;">
                            <option value="admin">Admi / HR</option>
                            <option value="employee">Employee (Default)</option>
                        </select>
                    </div>

                    <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 10px;">
                        <button type="button" class="btn-secondary" onclick="closePermissionModal()">Cancel</button>
                        <button type="submit" class="btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

    </section>
</body>
</html>