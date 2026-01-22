<?php
include "config.php";
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    mysqli_query($con,"DELETE FROM inquiries WHERE id=$id");
}
header("Location: manager_dashboard.php?page=buyers");
exit;
?>
