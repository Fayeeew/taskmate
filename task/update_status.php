<?php
include("../config/db.php");

$id = $_POST['id'];
$status = $_POST['status'];

mysqli_query($conn, "UPDATE tasks SET status='$status' WHERE id='$id'");
?>