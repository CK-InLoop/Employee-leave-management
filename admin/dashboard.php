<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$result = mysqli_query($conn,
    "SELECT leaves.*, users.name 
     FROM leaves 
     JOIN users ON leaves.user_id = users.id"
);
?>

<table border="1">
<tr>
    <th>Employee</th>
    <th>From</th>
    <th>To</th>
    <th>Reason</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['name'] ?></td>
    <td><?= $row['from_date'] ?></td>
    <td><?= $row['to_date'] ?></td>
    <td><?= $row['reason'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <a href="update.php?id=<?= $row['id'] ?>&status=approved">Approve</a> |
        <a href="update.php?id=<?= $row['id'] ?>&status=rejected">Reject</a>
    </td>
</tr>
<?php } ?>
</table>
