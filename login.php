<?php
session_start();
include 'config.php';

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query to check credentials
    $select = "SELECT * FROM registration WHERE username='$username' AND password='$password'";
    $query = mysqli_query($config, $select);

    if (mysqli_num_rows($query) == 1) {
        $_SESSION['username'] = $username; // Set session variable
        header("Location: reg.php"); // Redirect to registration page
        exit;
    } else {
        echo "<script>alert('Invalid Username or Password');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login Form</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
	<div class="wrapper">
		<form action="" method="POST" autocomplete="off">
			<h1>Login</h1>
			<div class="input-box">
				<input type="text" name="username" placeholder="Username" required>
				<i class='bx bxs-user'  ></i>
			</div>
			<div class="input-box">
				<input type="password" name="password" placeholder="Password" required>
				<i class='bx bxs-lock-alt'></i>
			</div>
			<!--
			<div class="forgot">
				<label><input type="checkbox">Remember Me</label>
				<a href="#" class="link" onclick="birsiyo()">Forgot password?</a>
			</div>
-->
			<button type="submit" class="btn" name="submit">Login</button>

			<div class="register">
				<p>Haven't registered yet? <a href="./signup.php"><u>Register Here</u></a></p>
			</div>
		</form>
		
	</div>
    <script>
        function birsiyo()
        {
            alert("This function is in development process!");
        }
    </script>
</body>
</html>
