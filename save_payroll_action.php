<?php
session_start();
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Debugging Tip: Kung mag-error pa rin, i-uncomment mo ito para makita ang pinapasa ng form:
    // print_r($_POST); die();

    $user_id = $_POST['user_id'];
    $pay_period_start = $_POST['pay_period_start'];
    $pay_period_end = $_POST['pay_period_end'];
    $gross_salary = $_POST['gross_salary'];
    $deductions = $_POST['deductions'];
    $net_salary = $_POST['net_salary'];

    // SQL insertion base sa table structure mo: 
    // id, user_id, pay_period_start, pay_period_end, gross_salary, deductions, net_salary, status, created_at
    $sql = "INSERT INTO payrolls (user_id, pay_period_start, pay_period_end, gross_salary, deductions, net_salary, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, 'Paid', NOW())";
    
    $stmt = $conn->prepare($sql);
    
    // Bind parameters: i=int, s=string, d=double/decimal
    // user_id(i), start(s), end(s), gross(d), deduct(d), net(d)
    $stmt->bind_param("issddd", $user_id, $pay_period_start, $pay_period_end, $gross_salary, $deductions, $net_salary);

    if ($stmt->execute()) {
        header("Location: Payroll-Admin.php?success=Payroll posted successfully!");
    } else {
        header("Location: Payroll-Admin.php?error=Database Error: " . $stmt->error);
    }
    exit();
}