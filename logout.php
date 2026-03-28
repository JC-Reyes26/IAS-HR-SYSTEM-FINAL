<?php
session_start();

unset($_SESSION['id']);
unset($_SESSION['username']);
unset($_SESSION['role']);
unset($_SESSION['fullname']);

header("Location: Login-Page.php");
exit();
?>