<?php
session_start();
include("../config/db.php");

$uid = $_SESSION['user_id'];
$result = mysqli_query($conn,
    "SELECT * FROM leaves WHERE user_id='$uid'"
);
?>

<table border="1">
<tr>
    <th>From</th>
    <th>To</th>
    <th>Reason</th>
    <th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['from_date'] ?></td>
    <td><?= $row['to_date'] ?></td>
    <td><?= $row['reason'] ?></td>
    <td><?= $row['status'] ?></td>
</tr>
<?php } ?>
</table>
