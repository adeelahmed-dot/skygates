<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location:http://localhost/airportResevationSystem/user/login.php");
    exit();
}
?>