<?php
session_start();
include "db_conn.php";

if (isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    $current_admin_id = $_SESSION['id']; // Ang ID mo na naka-login

    // 1. SAFETY LOCK: Bawal i-delete ang sarili
    if ($id_to_delete == $current_admin_id) {
        header("Location: Employee-Management-Admin.php?error=You cannot delete your own account while logged in!");
        exit();
    }

    // 2. I-record muna ang Action sa Audit Logs bago i-delete
    // Kunin muna ang pangalan ng ididilete para sa details
    $user_query = mysqli_query($conn, "SELECT fullname FROM users WHERE id = '$id_to_delete'");
    $user_data = mysqli_fetch_assoc($user_query);
    $target_name = $user_data['fullname'];

    $sql = "DELETE FROM users WHERE id = '$id_to_delete'";

    if (mysqli_query($conn, $sql)) {
        // I-log ang pagbura
        logActivity($conn, $current_admin_id, "Deleted Employee", "Permanently removed account of $target_name");
        
        header("Location: Employee-Management-Admin.php?success=Employee deleted successfully!");
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>