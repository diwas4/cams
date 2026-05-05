<?php 
include("conn.php");
?>

<!doctype html>
<html lang="en">
<head>
	<title>Signup Form</title>
	<link rel="stylesheet" type="text/css" href="stylesignup.css">
	<style>
		.input-box span{
			color: blue;
			font-size: 14px;
		}
	</style>
</head>
<body>
	<div class="wrapper">
		<form action="" method="post" autocomplete="off" onsubmit="return validation()">
			<h1>Registration Form</h1>
			<div class="input-box">
				<input type="text" name="full_name" id="full_name" placeholder="Full Name" >
				<br><span id="full_namee"></span>
				<i class='bx bxs-user' ></i>
			</div>
			<div class="input-box">
				<input type="text" name="username" id="username" placeholder="Username" >
				<br><span id="usernamee"></span>
				<i class='bx bxs-user' ></i>
			</div>
			<div class="input-box">
				<input type="number" name="mbl_number" id="mbl_number" placeholder="Mobile Number">
				<br><span id="mbl_numberr"></span>
				<i class='bx bxs-user' ></i>
			</div>
			<div class="input-box">
				<input type="email" name="email" id="email" placeholder="Email Address" >
				<br><span id="emaill"></span>
				<i class='bx bxs-user' ></i>
			</div>
			<div class="input-box">
				<input type="password" name="password" id="password" placeholder="Password" >
				<br><span id="passwordd"></span>
				<i class='bx bxs-lock-alt'></i>
			</div>
			<div class="login">
				<p>Do you already have an account?<a href="login.php"> Sign In</a></p>
			</div>
			<button type="submit" name="register" value="Register" class="btn">Submit</button>
		</form>
	</div>
	<script>
		function validation()
		{
			var full_name = document.getElementById('full_name').value;
			var username = document.getElementById('username').value;
			var mbl_number = document.getElementById('mbl_number').value;
			var email = document.getElementById('email').value;
			var password = document.getElementById('password').value;

		//FULL NAME
			if(full_name == "")
			{
				document.getElementById('full_namee').innerHTML = "**Please provide your full name**";
				return false;
			}
			else
			{
				document.getElementById('full_namee').innerHTML = "";
			}

		//USERNAME
			if(username == "")
			{
				document.getElementById('usernamee').innerHTML = "**Please provide your username**";
				return false;
			}
			if(username.length<4)
			{
				document.getElementById('usernamee').innerHTML = "**Username should exceed 3 characters**";
				return false;
			}
			if(!isNaN(username))
			{
				document.getElementById('usernamee').innerHTML = "**Numeric characters aren't allowed**";
				return false;
			}
			else
			{
				document.getElementById('usernamee').innerHTML = "";
			}

		//MOBILE NUMBER
			if(mbl_number == "")
			{
				document.getElementById('mbl_numberr').innerHTML = "**Please provide your mobile number**";
				return false;
			}
			if(isNaN(mbl_number))
			{
				document.getElementById('mbl_numberr').innerHTML = "**Only Numbers Are Allowed**";
				return false;
			}
			if(mbl_number.length<10)
			{
				document.getElementById('mbl_numberr').innerHTML = "**Number Should Be Of 10 Digits**";
				return false;
			}
			if(mbl_number.length>10)
			{
				document.getElementById('mbl_numberr').innerHTML = "**Number Should Not Exceed 10 Digits**";
				return false;
			}
			else
			{
				document.getElementById('mbl_numberr').innerHTML = "";
			}

		//EMAIL
			if(email == "")
			{
				document.getElementById('emaill').innerHTML = "**Please provide your email details**";
				return false;
			}
			if(email.indexOf('@')<=0)
			{
				document.getElementById('emaill').innerHTML = "**Invalid Position of @**";
				return false;
			}
			if(email.charAt(email.length-4)!='.' && email.charAt(email.length-3)!='.')
			{
				document.getElementById('emaill').innerHTML = "**Invalid Position of .**";
				return false;
			}
			else
			{
				document.getElementById('emaill').innerHTML = "";
			}

		//PASSWORD
			if(password == "")
			{
				document.getElementById('passwordd').innerHTML = "**Please provide your password**";
				return false;
			}
			if(password.length<8)
			{
				document.getElementById('passwordd').innerHTML = "**Can't Be Less Than 8 Characters**";
				return false;
			}
			if(password.search(/[0-9]/)==-1)
			{
				document.getElementById('passwordd').innerHTML = "**Must Contain Atleast 1 Numeric Character";
				return false;
			}
			if(password.search(/[a-z]/)==-1)
			{
				document.getElementById('passwordd').innerHTML = "**Must Contain Atleast 1 Lowercase Character";
				return false;
			}
			if(password.search(/[A-Z]/)==-1)
			{
				document.getElementById('passwordd').innerHTML = "**Must Contain Atleast 1 Uppercase Character";
				return false;
			}
			if(password.search(/[!\@\#\$\%\^\&\*\(\)\_\-\+\=\<\,\>]/)==-1)
			{
				document.getElementById('passwordd').innerHTML = "**Must Contain Atleast 1 Special Character";
				return false;
			}
			else
			{
				document.getElementById('passwordd').innerHTML = "";
			}
			
		}
	</script>
</body>
</html>

<?php
	if(isset($_POST['register']))
	{
		$fname = $_POST['full_name'];
		$username = $_POST['username'];
		$mblno = $_POST['mbl_number'];
		$email = $_POST['email'];
		$password = $_POST['password'];

		$query = "INSERT INTO registration (full_name, username, mbl_number, email, password) VALUES ('$fname','$username','$mblno','$email','$password')";
		$data = mysqli_query($conn, $query);

		if($data)
		{
			echo "<script>alert('Data Inserted Into Database');</script>";
		}
		else
		{
			echo "<script>alert('Failed To Insert Into Database');</script>";
		}
	}
?>