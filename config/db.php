<?php
$conn = mysqli_connect("localhost", "root", "", "leave_management");
if(!$conn){
    die("DB Connection Failed");
}
echo "Database Connected";
?>
