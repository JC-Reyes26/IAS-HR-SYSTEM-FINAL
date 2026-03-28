<?php
session_start();
include "db_conn.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Gagamit tayo ng JOIN para makuha ang Employee info habang kinukuha ang Payroll data
    // Siguraduhin na tumutugma ito sa payrolls table columns mo
    $sql = "SELECT p.*, u.fullname, u.job_department, u.role 
            FROM payrolls p 
            JOIN users u ON p.user_id = u.id 
            WHERE p.id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if ($data) {
        ?>
        <div class="payslip-card-inner" style="animation: slideUp 0.3s ease;">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f8fafc; padding-bottom: 20px; margin-bottom: 30px;">
                <div>
                    <h1 style="font-size: 28px; font-weight: 800; color: var(--text-main);">AURA<span>.</span></h1>
                    <p style="font-size: 12px; color: var(--text-light); text-transform: uppercase; letter-spacing: 2px;">Official Salary Statement</p>
                </div>
                <div style="text-align: right;">
                    <h2 style="font-size: 16px; color: var(--bluehover); font-weight: 700;">Ref: #PAY-<?php echo str_pad($data['id'], 5, '0', STR_PAD_LEFT); ?></h2>
                    <p style="font-size: 13px; color: var(--text-light);"><?php echo date('F d, Y', strtotime($data['created_at'])); ?></p>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px; margin-bottom: 30px;">
                <div>
                    <h3 style="font-size: 11px; text-transform: uppercase; color: var(--bluehover); margin-bottom: 8px;">Employee Details</h3>
                    <p style="font-size: 15px; font-weight: 600; color: var(--text-main);"><?php echo $data['fullname']; ?></p>
                    <p style="font-size: 13px; color: var(--text-light);"><?php echo ucfirst($data['role']); ?> • <?php echo $data['job_department']; ?></p>
                </div>
                <div style="text-align: right;">
                    <h3 style="font-size: 11px; text-transform: uppercase; color: var(--bluehover); margin-bottom: 8px;">Pay Period</h3>
                    <p style="font-size: 14px; font-weight: 600; color: var(--text-main);">
                        <?php echo date('M d', strtotime($data['pay_period_start'])); ?> - <?php echo date('M d, Y', strtotime($data['pay_period_end'])); ?>
                    </p>
                    <p style="font-size: 12px; color: var(--success); font-weight: 700;">Status: PAID</p>
                </div>
            </div>

            <div style="background: #f8fafc; padding: 10px 15px; font-size: 12px; font-weight: 700; color: var(--text-light); border-radius: 6px; display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span>Earnings Description</span><span>Amount</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 10px 15px; border-bottom: 1px solid #f8fafc; font-size: 14px;">
                <span>Gross Salary (Base + Allowances)</span>
                <span style="font-weight: 600;">₱<?php echo number_format($data['gross_salary'], 2); ?></span>
            </div>

            <div style="background: #f8fafc; padding: 10px 15px; font-size: 12px; font-weight: 700; color: var(--text-light); border-radius: 6px; display: flex; justify-content: space-between; margin-top: 20px; margin-bottom: 10px;">
                <span>Deductions</span><span>Amount</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 10px 15px; border-bottom: 1px solid #f8fafc; font-size: 14px; color: var(--red);">
                <span>Total Mandatory Deductions & Lates</span>
                <span style="font-weight: 600;">-₱<?php echo number_format($data['deductions'], 2); ?></span>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding: 25px; background: #1e293b; color: #fff; border-radius: 12px; margin-top: 30px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
                <div>
                    <p style="font-size: 12px; text-transform: uppercase; color: #94a3b8; letter-spacing: 1px; margin-bottom: 4px;">Net Take Home Pay</p>
                    <h2 style="font-size: 32px; font-weight: 800; color: var(--bluehover);">₱<?php echo number_format($data['net_salary'], 2); ?></h2>
                </div>
                <i class="fa-solid fa-wallet" style="font-size: 40px; opacity: 0.2;"></i>
            </div>

            <div class="no-print" style="margin-top: 30px; display: flex; gap: 15px;">
                <button onclick="window.print()" style="flex: 1; padding: 15px; border-radius: 10px; border: none; background: #f1f5f9; color: var(--text-main); font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px;">
                    <i class="fa-solid fa-print"></i> Print Statement
                </button>
                <button style="flex: 1; padding: 15px; border-radius: 10px; border: none; background: var(--bluehover); color: white; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px;">
                    <i class="fa-solid fa-download"></i> Save as PDF
                </button>
            </div>

            <p style="text-align: center; font-size: 11px; color: var(--text-light); margin-top: 30px; border-top: 1px dashed var(--hrlinelightgray); padding-top: 20px;">
                This is a computer-generated document from AURA Hotel Management System. No signature is required.
            </p>
        </div>
        <?php
    } else {
        echo "<div style='text-align:center; padding-top:100px; color:var(--text-light);'>Payslip details could not be found.</div>";
    }
}
?>