<?php
include("conn.php");

$id = $_GET['id'];

$query = "DELETE FROM player_registration WHERE id='$id'";
$data = mysqli_query($conn, $query);

if ($data)
{
    echo "<script>alert('Record Deleted');</script>";
    ?>

    <meta http-equiv = "refresh" content = "0; url = http://localhost/cricket/admin/display.php"/>

    <?php

}
else
{
    echo "<script>alert('Failed To Delete');</script>";
}
?>