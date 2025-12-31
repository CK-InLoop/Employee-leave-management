<?php
session_start();
include("../config/db.php");

if($_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn,
    "UPDATE leaves SET status='$status' WHERE id='$id'"
);

header("Location: dashboard.php");
