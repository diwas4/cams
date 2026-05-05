<?php
include('database/dbconfig.php');

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete the coach record
    $sql = "DELETE FROM coaches WHERE id=$id";

    if(mysqli_query($connection, $sql)){
        echo "<script>alert('Coach deleted successfully!'); 
        window.location.href='manage_coach.php';</script>";
    } else {
        echo "Error deleting record: " . mysqli_error($connection);
    }
}
?>
