<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    http_response_code(401);
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Check apakah task milik user
    $check = mysqli_query($conn, "SELECT * FROM tasks WHERE id='$id' AND user_id='$user_id'");
    if(mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "DELETE FROM tasks WHERE id='$id'");
        http_response_code(200);
    } else {
        http_response_code(403);
    }
} else {
    http_response_code(400);
}
?>