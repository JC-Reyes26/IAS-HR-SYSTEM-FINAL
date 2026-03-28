<?php 
session_start();
include "db_conn.php";

// 1. Security Check: Siguraduhin na may ID na pinasa
if (!isset($_GET['id'])) {
    header("Location: Payroll-Admin.php?error=No employee selected");
    exit();
}

$user_id = mysqli_real_escape_string($conn, $_GET['id']);
$month = $_GET['month'] ?? date('m');
$cutoff = $_GET['cutoff'] ?? '1';

// 2. Fetch Data: Kunin ang employee details at attendance lates sa isang query
$start_date = ($cutoff == '1') ? "2026-$month-01" : "2026-$month-16";
$end_date = ($cutoff == '1') ? "2026-$month-15" : "2026-$month-31";

$sql = "SELECT u.*, 
       (SELECT SUM(minutes_late) FROM attendance_logs 
        WHERE user_id = u.id AND DATE(log_date) BETWEEN '$start_date' AND '$end_date') as total_lates
        FROM users u WHERE u.id = '$user_id'";

$res = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($res);

if (!$data) {
    die("Employee record not found.");
}

// 3. Payroll Logic: Clean calculations
$basic_monthly = $data['basic_salary'];
$basic_cutoff = $basic_monthly / 2;
$total_minutes_late = $data['total_lates'] ?? 0;

// Minute Rate Formula: (Monthly / 22 days / 8 hours) / 60 mins
$minute_rate = ($basic_monthly / 22 / 8) / 60;
$late_deduction = $total_minutes_late * $minute_rate;

$gov_contribution = $basic_cutoff * 0.04; // 4% fixed for SSS/PhilHealth/PagIBIG
$allowance = 250.00; // Fixed allowance per cutoff

$total_deductions = $late_deduction + $gov_contribution;
$net_pay = ($basic_cutoff + $allowance) - $total_deductions;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip - <?php echo $data['fullname']; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #0ea5e9;
            --primary-dark: #0284c7;
            --text-main: #1e293b;
            --text-light: #64748b;
            --danger: #ef4444;
            --bg-gray: #f8fafc;
            --border: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { 
            font-family: 'Inter', 'Segoe UI', sans-serif; 
            background-color: #f1f5f9; 
            color: var(--text-main);
            padding: 40px 20px;
        }

        .payslip-card { 
            background: #ffffff; 
            max-width: 750px; 
            margin: 0 auto; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); 
            border: 1px solid var(--border);
        }

        .header { 
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--bg-gray);
            padding-bottom: 25px;
            margin-bottom: 25px;
        }

        .header .brand h1 { font-size: 28px; font-weight: 800; }
        .header .brand span { color: var(--primary); }
        .header .doc-type h2 { font-size: 16px; color: var(--text-light); text-transform: uppercase; letter-spacing: 1px; }

        .info-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px; margin-bottom: 30px; }
        .info-box h3 { font-size: 11px; text-transform: uppercase; color: var(--primary); margin-bottom: 8px; }
        .info-content p { font-size: 14px; margin-bottom: 4px; }

        .section-header { 
            background: var(--bg-gray); 
            padding: 10px 15px; 
            font-size: 12px;
            font-weight: 700; 
            margin-top: 25px; 
            color: var(--text-light);
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
        }

        .row { 
            display: flex; 
            justify-content: space-between; 
            padding: 12px 15px; 
            border-bottom: 1px solid var(--bg-gray);
            font-size: 14px;
        }

        .amount { font-weight: 600; }
        .deduction { color: var(--danger); }

        .total-row { 
            display: flex; 
            justify-content: space-between; 
            padding: 20px; 
            background: var(--text-main); 
            color: #fff; 
            border-radius: 8px; 
            margin-top: 30px; 
            font-size: 18px;
            font-weight: 700; 
        }
        .total-row span:last-child { color: var(--primary); }

        .footer-note { margin-top: 40px; text-align: center; font-size: 11px; color: var(--text-light); border-top: 1px dashed var(--border); padding-top: 20px; }

        .no-print { display: flex; justify-content: center; gap: 15px; margin-top: 30px; }
        .btn { padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; font-size: 14px; display: flex; align-items: center; gap: 8px; }
        .btn-print { background: var(--primary); color: white; }
        .btn-back { background: #fff; color: var(--text-light); border: 1px solid var(--border); }

        @media print {
            body { background: white; padding: 0; }
            .no-print { display: none; }
            .payslip-card { box-shadow: none; border: 1px solid #eee; max-width: 100%; margin: 0; }
            .total-row { background: #f1f5f9 !important; color: black !important; border: 1px solid #000; }
            .total-row span:last-child { color: #000 !important; }
        }
    </style>
    
</head>
    <body>

        <div class="payslip-card">
            <div class="header">
                <div class="brand"><h1>AURA<span>.</span></h1></div>
                <div class="doc-type"><h2>Payslip Statement</h2></div>
            </div>

            <div class="info-grid">
                <div class="info-box">
                    <h3>Employee Details</h3>
                    <div class="info-content">
                        <p><strong>Name:</strong> <?php echo $data['fullname']; ?></p>
                        <p><strong>Position:</strong> <?php echo ucfirst($data['role']); ?></p>
                        <p><strong>Department:</strong> <?php echo $data['job_department']; ?></p>
                    </div>
                </div>
                <div class="info-box">
                    <h3>Payroll Period</h3>
                    <div class="info-content">
                        <p><strong>Month:</strong> <?php echo date("F", mktime(0, 0, 0, $month, 10)); ?> 2026</p>
                        <p><strong>Cut-off:</strong> <?php echo ($cutoff == '1') ? '1st (1-15)' : '2nd (16-30)'; ?></p>
                    </div>
                </div>
            </div>

            <div class="section-header"><span>Earnings Description</span><span>Amount</span></div>
            <div class="row"><span>Basic Salary (Cut-off)</span><span class="amount">₱<?php echo number_format($basic_cutoff, 2); ?></span></div>
            <div class="row"><span>Fixed Allowance</span><span class="amount">₱<?php echo number_format($allowance, 2); ?></span></div>

            <div class="section-header"><span>Deductions</span><span>Amount</span></div>
            <div class="row">
                <span>Late Deductions (<?php echo $total_minutes_late; ?> mins)</span>
                <span class="amount deduction">-₱<?php echo number_format($late_deduction, 2); ?></span>
            </div>
            <div class="row">
                <span>Government Contributions</span>
                <span class="amount deduction">-₱<?php echo number_format($gov_contribution, 2); ?></span>
            </div>

            <div class="total-row">
                <span>NET TAKE HOME PAY</span>
                <span>₱<?php echo number_format($net_pay, 2); ?></span>
            </div>

            <div class="footer-note">
                <p>This is a computer-generated document from AURA Hotel Management System.</p>
                <p>Generated on <?php echo date("Y-m-d H:i:s"); ?></p>
            </div>
        </div>

        <div class="no-print">
            <button onclick="window.history.back()" class="btn btn-back">
                <i class="fa-solid fa-arrow-left"></i> Back
            </button>
            
            <button onclick="window.print()" class="btn btn-print">
                <i class="fa-solid fa-print"></i> Print
            </button>

            <form action="save_payroll_action.php" method="POST" style="display: inline;">
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                <input type="hidden" name="pay_period_start" value="<?php echo $start_date; ?>">
                <input type="hidden" name="pay_period_end" value="<?php echo $end_date; ?>">
                <input type="hidden" name="gross_salary" value="<?php echo ($basic_cutoff + $allowance); ?>">
                <input type="hidden" name="deductions" value="<?php echo $total_deductions; ?>">
                <input type="hidden" name="net_salary" value="<?php echo $net_pay; ?>">
                
                <button type="submit" class="btn" style="background: #1e293b; color: white; cursor: pointer;">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Post to Employee Portal
                </button>
            </form>
        </div>
    </body>
</html>