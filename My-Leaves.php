<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "db_conn.php";

// Security Check
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'employee') {
    header("Location: Login-Page.php?error=Access Denied.");
    exit();
}

$user_id = $_SESSION['id'];

// 1. Fetch Leave History
$sql_leaves = "SELECT * FROM leave_requests WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql_leaves);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res_leaves = $stmt->get_result();

// 2. Sample Balances (I-update ito base sa columns sa users table kung mayroon na)
$vl_left = 10; 
$sl_left = 5;

// for profile pic update or fetch
$user_id = $_SESSION['id']; 
$current_user_id = $user_id; 

$user_query = mysqli_query($conn, "SELECT profile_pic, fullname FROM users WHERE id = '$user_id'");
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
    <title>Employee Portal | AURA</title>
    <link rel="stylesheet" href="My-Leaves.css">
    <script type="text/javascript" src="My-Leaves.js" defer></script>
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
            <li class="active">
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
            <div class="toast-container">
                <?php if (isset($_GET['success'])): ?>
                    <div class="toast success" id="toast-alert">
                        <i class="fa-solid fa-circle-check"></i>
                        <span class="toast-msg"><?php echo htmlspecialchars($_GET['success']); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['error'])): ?>
                    <div class="toast error" id="toast-alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span class="toast-msg"><?php echo htmlspecialchars($_GET['error']); ?></span>
                    </div>
                <?php endif; ?>
            </div>
            
            <header>
                <h2>Leave Management</h2>
                <button class="btn-login" onclick="openLeaveModal()">
                    <i class="fa-solid fa-plus"></i> Apply Leave
                </button>
            </header>

            <div class="content-wrapper">
                <div class="leave-summary">
                    <div class="summary-card card-vl">
                        <p>Vacation Leave Balance</p>
                        <h3><?php echo $vl_left; ?> Days</h3>
                    </div>
                    <div class="summary-card card-sl">
                        <p>Sick Leave Balance</p>
                        <h3><?php echo $sl_left; ?> Days</h3>
                    </div>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Leave Type</th>
                                <th>Inclusive Dates</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($res_leaves->num_rows > 0): ?>
                                <?php while($row = $res_leaves->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div class="leave-type-info">
                                            <strong><?php echo $row['leave_type']; ?></strong>
                                            <span class="ref-code">Ref: #LR-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="date-range">
                                            <i class="fa-regular fa-calendar-check"></i>
                                            <span><?php echo date('M d, Y', strtotime($row['start_date'])); ?></span>
                                            <i class="fa-solid fa-arrow-right-long"></i>
                                            <span><?php echo date('M d, Y', strtotime($row['end_date'])); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo strtolower($row['status']); ?>">
                                            <i class="fa-solid fa-circle"></i>
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        <i class="fa-solid fa-folder-open"></i>
                                        <p>No leave requests found.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
           
       </main>

    </section>

    <div id="leaveModal" class="modal-overlay">
        <div class="modal-content">
            <h3>Apply for Leave</h3>
            <form action="submit_leave_action.php" method="POST">
                <div class="form-group">
                    <label>Leave Type</label>
                    <select name="leave_type" required>
                        <option value="" disabled selected>Select type...</option>
                        <option value="Vacation Leave">Vacation Leave</option>
                        <option value="Sick Leave">Sick Leave</option>
                        <option value="Emergency Leave">Emergency Leave</option>
                    </select>
                </div>

                <div style="display: flex; gap: 15px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Start Date</label>
                        <input type="date" name="start_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>End Date</label>
                        <input type="date" name="end_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Reason</label>
                    <textarea name="reason" rows="3" placeholder="State your reason clearly..." required></textarea>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="closeLeaveModal()">Cancel</button>
                    <button type="submit" class="btn-submit">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>