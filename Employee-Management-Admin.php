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

// SEARCH & DYNAMIC STATUS LOGIC
$today = date('Y-m-d');
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

// Gagamit tayo ng query na nagche-check sa attendance_logs
$sql = "SELECT u.*, 
        (SELECT id FROM attendance_logs 
         WHERE user_id = u.id 
         AND log_date = '$today' 
         AND (time_out IS NULL OR time_out = '') 
         LIMIT 1) as active_session 
        FROM users u";

if (!empty($search)) {
    $sql .= " WHERE (u.fullname LIKE '%$search%' OR u.username LIKE '%$search%' OR u.id LIKE '%$search%')";
}

$sql .= " ORDER BY u.id DESC";
$result = mysqli_query($conn, $sql);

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
    <link rel="stylesheet" href="Employee-Management-Admin.css">
    <script type="text/javascript" src="Employee-Management-Admin.js" defer></script>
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
            <li class="active">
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
            <header>
                <div class="header-left">
                    <h2>Employee Management</h2>
                </div>
            </header>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert-box alert-success" id="successAlert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span><?php echo htmlspecialchars($_GET['success']); ?></span>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert-box alert-danger" id="errorAlert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                </div>
            <?php endif; ?>

            <div class="content-wrapper">
                <div class="controls-bar">
                    <div class="search-filter">
                        <form action="" method="GET"> <input type="text" name="search" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" placeholder="Search employee name or ID...">
                        <button type="submit" class="btn-search"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </form>
                    </div>
                    <button class="btn-primary" onclick="openModal()"><i class="fa-solid fa-plus"></i> Add Employee</button>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>EMP ID</th>
                                <th>Name & Email</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) {
                                $display_dept = ($row['role'] === 'admin') ? 'Administration & HR' : $row['job_department'];
                                $salary = $row['basic_salary'] ?? 0;
                                $is_online = false;
                                $status_label = "Offline";
                                $badge_class = "status-offline";

                                if ($row['role'] === 'admin') {
                                    if ($row['id'] == $_SESSION['id']) {
                                        $is_online = true;
                                        $status_label = "Online Now";
                                        $badge_class = "status-active";
                                    } else {
                                        $status_label = "Admin Access";
                                    }
                                } else {
                                    if (!empty($row['active_session'])) {
                                        $is_online = true;
                                        $status_label = "On-Duty";
                                        $badge_class = "status-active";
                                    } else {
                                        $status_label = "Off-Duty";
                                    }
                                }
                            ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: var(--bluehover);">
                                        EMP-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <?php 
                                        $initial = strtoupper(substr($row['fullname'], 0, 1));
                                        if (!empty($row['profile_pic']) && file_exists('uploads/'.$row['profile_pic'])): ?>
                                            <img src="uploads/<?php echo $row['profile_pic']; ?>" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 2px solid <?php echo $is_online ? '#10b981' : '#e2e8f0'; ?>;">
                                        <?php else: ?>
                                            <div style="width: 32px; height: 32px; background: #e0f2fe; color: #0ea5e9; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; position: relative;">
                                                <?php echo $initial; ?>
                                                <?php if($is_online): ?>
                                                    <div style="position: absolute; bottom: 0; right: 0; width: 10px; height: 10px; background: #10b981; border: 2px solid white; border-radius: 50%;"></div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div style="font-weight: 600;"><?php echo $row['fullname']; ?></div>
                                            <div style="font-size: 11px; color: var(--text-light);"><i class="fa-solid fa-envelope"></i> <?php echo $row['email']; ?></div>
                                        </div>
                                    </div>
                                </td> 
                                <td><?php echo ucwords(str_replace('_', ' ', $row['role'])); ?></td>
                                <td style="color: var(--text-light); font-size: 13px;"><?php echo $display_dept; ?></td>
                                <td>
                                    <span class="badge <?php echo $badge_class; ?>">
                                        <?php echo $status_label; ?>
                                    </span>
                                </td>
                                <td class="action-btns">
                                   <button type="button" class="btn-edit" title="Edit" 
                                        onclick="openEditModal('<?php echo $row['id']; ?>', '<?php echo addslashes($row['fullname']); ?>', '<?php echo addslashes($row['username']); ?>', '<?php echo $row['role']; ?>', '<?php echo $row['job_department']; ?>', '<?php echo $salary; ?>', '<?php echo addslashes($row['email']); ?>',)">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    
                                    <button type="button" class="btn-delete" onclick="confirmDelete('<?php echo $row['id']; ?>')">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr> 
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center; padding: 40px;'>No employees found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>   
                </div>
            </div>
    
    
            <div class="modal-overlay" id="employeeModal">
                <div class="modal">
                    <div class="modal-header">
                        <h3>Add New Employee</h3>
                        <button class="close-btn" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    
                    <form action="add_employee_action.php" method="POST">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="fullname" placeholder="e.g. Maria Santos" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" placeholder="e.g. maria_santos" required>
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" placeholder="e.g. maria@aura-hotel.com" required>
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>

                       <div class="form-group">
                            <label>Basic Monthly Salary (₱)</label>
                            <input type="number" name="basic_salary" id="edit_basic_salary" step="0.01" required>
                        </div>

                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" id="role" onchange="toggleJobDept('add')" required>
                                <option value="" disabled selected>Select Role...</option>
                                <option value="admin">Admin / HR Office</option>
                                <option value="employee">Hotel Employee (Staff)</option>
                            </select>
                        </div>

                        <div class="form-group" id="jobDeptGroup" style="display: none;">
                            <label>Job Department</label>
                            <select name="job_department" id="jobDept">
                                <option value="Front Desk">Front Desk</option>
                                <option value="Maintenance">Maintenance</option>
                                <option value="Housekeeping">Housekeeping</option>
                                <option value="F&B">Food & Beverage</option>
                            </select>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn-secondary" onclick="closeModal()">Cancel</button>
                            <button type="submit" class="btn-primary">Save Employee</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="modal-overlay" id="editEmployeeModal">
                <div class="modal">
                    <div class="modal-header">
                        <h3>Edit Employee Information</h3>
                        <button class="close-btn" onclick="closeEditModal()"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    
                    <form action="edit_employee_action.php" method="POST">
                        <input type="hidden" name="user_id" id="edit_id">

                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="fullname" id="edit_fullname" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" id="edit_username" required>
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" id="edit_email" required>
                        </div>

                        <div class="form-group">
                            <label>Basic Monthly Salary (₱)</label>
                            <input type="number" name="basic_salary" placeholder="e.g. 25000" step="0.01" required>
                        </div>

                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" id="edit_role" onchange="toggleJobDept('edit')" required>
                                <option value="admin">Admin / HR Office</option>
                                <option value="employee">Hotel Employee (Staff)</option>
                            </select>
                        </div>

                        <div class="form-group" id="edit_jobDeptGroup" style="display: none;">
                            <label>Job Department</label>
                            <select name="job_department" id="edit_jobDept">
                                <option value="Front Desk">Front Desk</option>
                                <option value="Maintenance">Maintenance</option>
                                <option value="Housekeeping">Housekeeping</option>
                                <option value="F&B">Food & Beverage</option>
                            </select>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn-secondary" onclick="closeEditModal()">Cancel</button>
                            <button type="submit" class="btn-primary">Update Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>

    </section>

    <div class="modal-overlay" id="deleteConfirmModal">
        <div class="modal" style="text-align: center;">
            <i class="fa-solid fa-triangle-exclamation" style="font-size: 50px; color: var(--red); margin-bottom: 15px;"></i>
            <h3>Are you sure?</h3>
            <p style="color: var(--graytext); font-size: 14px; margin-top: 10px;">This action cannot be undone. The employee record will be permanently removed.</p>
            <div class="modal-footer" style="justify-content: center; margin-top: 25px;">
                <button class="btn-secondary" onclick="closeDeleteModal()">Cancel</button>
                <a href="#" id="finalDeleteBtn" class="btn-primary" style="background: var(--red); text-decoration: none;">Delete Employee</a>
            </div>
        </div>
    </div>
</body>
</html>