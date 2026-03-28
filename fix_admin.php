<?php
include "db_conn.php";

// 1. Siguraduhin na 255 ang haba ng password column
$sql1 = "ALTER TABLE users MODIFY COLUMN password VARCHAR(255) NOT NULL";
mysqli_query($conn, $sql1);

// 2. Burahin ang luma para iwas duplicate error
mysqli_query($conn, "DELETE FROM users WHERE username = 'admin_aura'");

// 3. Mag-generate ng bagong hash
$new_password = "password123";
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// 4. I-insert ang bagong Admin
$sql2 = "INSERT INTO users (fullname, username, password, role, job_department, basic_salary) 
         VALUES ('Admin Carlo', 'admin_aura', '$hashed_password', 'admin', 'None', 0.00)";

if (mysqli_query($conn, $sql2)) {
    echo "<h1>SUCCESS!</h1>";
    echo "Stucture fixed and Admin account created.<br>";
    echo "<b>Username:</b> admin_aura<br>";
    echo "<b>Password:</b> password123<br>";
    echo "<br><a href='Login-Page.php'>Go to Login Page</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>