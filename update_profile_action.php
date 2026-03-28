<?php
session_start();
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['id'];
    $role = $_SESSION['role'];
    
    // 1. DYNAMIC REDIRECT: Para alam kung saan babalik (Admin vs Employee)
    $redirect_to = ($role === 'admin') ? "Self-Service-Admin.php" : "Self-Service-Employee.php";
    
    // 2. SANITIZE BASIC INPUTS
    $contact = mysqli_real_escape_string($conn, $_POST['contact'] ?? '');
    $address = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
    
    // 3. PASSWORD VALIDATION & ALERT
    $password_query = "";
    if (!empty($_POST['new_pass'])) {
        $new_pass_plain = $_POST['new_pass'];

        // Requirement: Min 8 chars
        if (strlen($new_pass_plain) < 8) {
            header("Location: $redirect_to?error=Password must be at least 8 characters long.");
            exit();
        }

        $new_pass_hashed = password_hash($new_pass_plain, PASSWORD_DEFAULT);
        $password_query = ", password = '$new_pass_hashed'";
    }

    // 4. SMART FILE UPLOAD LOGIC (Mula sa Admin code mo)
    // Chine-check kung 'profile_image' (Admin) o 'new_pic' (Employee) ang gamit na name sa HTML
    $file_field = isset($_FILES['profile_image']) ? 'profile_image' : (isset($_FILES['new_pic']) ? 'new_pic' : '');
    
    $profile_pic = $_POST['current_pic'] ?? ''; 

    if ($file_field !== '' && !empty($_FILES[$file_field]['name'])) {
        $file = $_FILES[$file_field];
        $fileName = $file['name'];
        $fileTmpName = $file['tmp_name'];
        $fileSize = $file['size'];
        $fileError = $file['error'];

        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = array('jpg', 'jpeg', 'png');

        if (in_array($fileExt, $allowed)) {
            if ($fileError === 0) {
                if ($fileSize < 5000000) { // 5MB limit
                    
                    // Generate Unique Name
                    $fileNameNew = "profile_" . $user_id . "_" . time() . "." . $fileExt;
                    $fileDestination = 'uploads/' . $fileNameNew;

                    if (move_uploaded_file($fileTmpName, $fileDestination)) {
                        
                        // BURAHIN ANG LUMANG PICTURE (Para hindi mapuno ang server)
                        if (!empty($profile_pic) && $profile_pic !== 'Pogi.jpg') {
                            $old_file_path = 'uploads/' . $profile_pic;
                            if (file_exists($old_file_path)) {
                                unlink($old_file_path);
                            }
                        }
                        $profile_pic = $fileNameNew;
                    } else {
                        header("Location: $redirect_to?error=Upload failed to move file.");
                        exit();
                    }
                } else {
                    header("Location: $redirect_to?error=File too large (Max 5MB).");
                    exit();
                }
            } else {
                header("Location: $redirect_to?error=There was an error uploading the file.");
                exit();
            }
        } else {
            header("Location: $redirect_to?error=Invalid file type (JPG, JPEG, PNG only).");
            exit();
        }
    }

    // 5. UPDATE DATABASE
    $sql = "UPDATE users SET 
            contact_number = '$contact', 
            address = '$address', 
            profile_pic = '$profile_pic' 
            $password_query 
            WHERE id = '$user_id'";

    if (mysqli_query($conn, $sql)) {
        // Log to Audit Logs (Importante ito para sa Admin trace)
        $action_log = "Update Profile Settings";
        $details = "User updated their account details and security.";
        $ip = $_SERVER['REMOTE_ADDR'];
        mysqli_query($conn, "INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES ('$user_id', '$action_log', '$details', '$ip')");

        header("Location: $redirect_to?success=Account updated successfully!");
    } else {
        header("Location: $redirect_to?error=Database update failed.");
    }
    exit();
}