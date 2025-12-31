<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

if(isset($_POST['apply'])){
    $from = $_POST['from_date'];
    $to = $_POST['to_date'];
    $reason = $_POST['reason'];
    $uid = $_SESSION['user_id'];

    mysqli_query($conn,
        "INSERT INTO leaves (user_id, from_date, to_date, reason)
         VALUES ('$uid','$from','$to','$reason')"
    );

    echo "Leave applied successfully";
}
?>

<form method="POST">
    From: <input type="date" name="from_date" required><br><br>
    To: <input type="date" name="to_date" required><br><br>
    Reason:<br>
    <textarea name="reason" required></textarea><br><br>
    <button name="apply">Apply Leave</button>
</form>
