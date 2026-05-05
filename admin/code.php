<?php
session_start();
include('security.php');
include('database/dbconfig.php');

$connection = mysqli_connect("localhost", "root", "", "adminpanel");

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST['registerbtn'])) 
{
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['confirmpassword'];
    $usertype = $_POST['usertype'];

    if ($password === $cpassword) 
    {
        $query="INSERT INTO register (username, email, password, usertype) VALUES ('$username','$email','$password','$usertype')";
        $query_run = mysqli_query($connection, $query);
        if ($query_run)
        {
            // echo "Saved"
            $_SESSION['success'] = "Admin Profile Added";
            header('Location: register.php');
        } 
        else 
        {
            $_SESSION['status']="Admin Profile NOT Added";
            header('Location: register.php');
        }
    } 
    else 
    {
        $_SESSION['status'] = "Passwords do not match!";
        header('Location: register.php');
    }
} 
else 
{
    $_SESSION['status'] = "Invalid Access!";
    header('Location: register.php');
}

if (isset($_POST['edit_btn'])) {
    $id = $_POST['edit_id'];
    $query = "SELECT * FROM register WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);
}

if (isset($_POST['updatebtn'])) {
    $id = $_POST['edit_id'];
    $username = $_POST['edit_username'];
    $email = $_POST['edit_email'];
    $password = $_POST['edit_password'];

    $query = "UPDATE register SET username='$username', email='$email', password='$password' WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Your data is updated";
        header('Location: register.php');
    } else {
        $_SESSION['status'] = "Your data is not updated";
        header('Location: register.php');
    }
}

if (isset($_POST['delete_btn']))
{
    $id=$_POST['delete_id'];

    $query="DELETE FROM register WHERE id='$id'";
    $query_run=mysqli_query($connection, $query);

    if ($query_run)
    {
        $_SESSION['success']="<script>alert('Your data has been successfully deleted!')</script>";
        echo "<script>alert('Data deted successfully'); window.location.reload(); </script>";
        
    }
    else
    {
        $_SESSION['status']="Error deleting this data!";
        echo "<script>alert('Error deleting data');window.location.reload();</script>";
        
    }
}

if(isset($_POST['login_btn']))
{
    $email_login=$_POST['email'];
    $password_login=$_POST['password'];

    $query="SELECT * FROM register WHERE email='$email_login' AND password='$password_login' ";
    $query_run=mysqli_query($connection, $query);

    if(mysqli_fetch_array($query_run))
    {
        $_SESSION['username']=$email_login;
        header('Location: boss.php');
    }
    else
    {
        $_SESSION['status']='Sorry, your Email Id or Password is invalid';
        header('Location: login.php');
    }
}

if(isset($_POST['logout_btn']))
{
    session_destroy();
    unset($_SESSION['username']);
}
?>
