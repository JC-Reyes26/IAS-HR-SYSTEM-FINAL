<?php
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['user_id'];
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    // --- DITO IDADAGDAG ANG EMAIL ---
    $email = mysqli_real_escape_string($conn, $_POST['email']); 
    
    $role = $_POST['role'];
    $salary = $_POST['basic_salary']; 
    
    $job_dept = ($role === 'employee') ? $_POST['job_department'] : 'None';

    // --- ISAMA ANG email = '$email' SA SET CLAUSE SA BABA ---
    $sql = "UPDATE users SET 
            fullname='$fullname', 
            username='$username', 
            email='$email', 
            role='$role', 
            job_department='$job_dept',
            basic_salary='$salary' 
            WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: Employee-Management-Admin.php?success=Employee updated successfully!");
        exit();
    } else {
        header("Location: Employee-Management-Admin.php?error=Error updating record: " . mysqli_error($conn));
        exit();
    }
}
?>