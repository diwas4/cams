<?php
include('database/dbconfig.php');
session_start();

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($connection, "SELECT * FROM coaches WHERE id = $id");
    $coach = mysqli_fetch_assoc($result);
}

if(isset($_POST['update'])) {
    $name = $_POST['name'];
    $experience = $_POST['experience'];
    $specialization = $_POST['specialization'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];

    $sql = "UPDATE coaches SET 
            name='$name', experience='$experience', specialization='$specialization', 
            contact='$contact', email='$email' 
            WHERE id=$id";

    if(mysqli_query($connection, $sql)){
        echo "<script>alert('Coach updated successfully!'); window.location.href='manage_coach.php';</script>";
    } else {
        echo "Error updating record: " . mysqli_error($connection);
    }
}
?>