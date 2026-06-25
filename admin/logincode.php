<?php
session_start();
include('database/dbconfig.php');

$connection = mysqli_connect("localhost", "root", "", "adminpanel");

if(isset($_POST['login_btn']))
{
    $email_login = $_POST['emaill'];
    $password_login = $_POST['passwordd'];

    $query = "SELECT * FROM register WHERE email = '$email_login' AND password = '$password_login'";
    $query_run = mysqli_query($connection, $query);
    $usertypes = mysqli_fetch_array($query_run);

    if($usertypes['usertype'] == "admin")
    {
        $_SESSION['username'] = $email_login;
        header('Location: boss.php');
    }
    else if($usertypes['usertype'] == "user")
    {
        $_SESSION['username'] = $email_login;
        header('Location: ../index.html');
    }
    else
    {
        $_SESSION['status'] = "Email/Password is Invalid";
        header('Location: login.php');
    }
}

?>