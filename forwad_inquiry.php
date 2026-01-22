<?php
include "config.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'manager'){
    header("Location: login_manager.php");
    exit;
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    mysqli_query($con,"UPDATE inquiries SET status='SENT' WHERE id=$id");
}

header("Location: manager_dashboard.php");
exit;
