<?php 
include("conn.php");

$id = $_GET['id'];

$query = "SELECT * FROM registration WHERE id = '$id'";
$data = mysqli_query($conn, $query);

$total = mysqli_num_rows($data);
$result = mysqli_fetch_assoc($data);
?>

<!doctype html>
<html lang="en">
<head>
	<title>Update User Details</title>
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
		<form method="post" autocomplete="off" onsubmit="return validation()">
			<h1>Update User Info</h1>
			<div class="input-box">
				<input type="text" name="full_name" id="full_name" value="<?php echo $result['full_name']; ?>" placeholder="Full Name" required>
				<br><span id="full_namee"></span>
				<i class='bx bxs-user' ></i>
			</div>
			<div class="input-box">
				<input type="text" name="username" id="username" value="<?php echo $result['username']; ?>" placeholder="Username" required>
				<br><span id="usernamee"></span>
				<i class='bx bxs-user' ></i>
			</div>
			<div class="input-box">
				<input type="number" name="mbl_number" id="mbl_number" value="<?php echo $result['mbl_number']; ?>" placeholder="Mobile Number" required>
				<br><span id="mbl_numberr"></span>
				<i class='bx bxs-user' ></i>
			</div>
			<div class="input-box">
				<input type="email" name="email" id="email" value="<?php echo $result['email']; ?>" placeholder="Email Address" required>
				<br><span id="emaill"></span>
				<i class='bx bxs-user' ></i>
			</div>
			<div class="input-box">
				<input type="password" name="password" id="password" value="<?php echo $result['password']; ?>" placeholder="Password" required>
				<br><span id="passwordd"></span>
				<i class='bx bxs-lock-alt'></i>
			</div>
			<input type="submit" name="update" value="Update Details" class="btn">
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
	if(isset($_POST['update']))
	{
		$fname = $_POST['full_name'];
		$username = $_POST['username'];
		$mblno = $_POST['mbl_number'];
		$email = $_POST['email'];
		$password = $_POST['password'];

        $query = "UPDATE registration SET full_name='$fname', username='$username', mbl_number='$mblno', 
        email='$email', password='$password' WHERE id='$id' ";

		$data = mysqli_query($conn, $query);

		if($data)
		{
			echo "<script>alert('Record Updated');</script>";
            ?>
            <meta http-equiv = "refresh" content = "0; url = http://localhost/cricket/admin/display_user.php"/>
            <?php
		}
		else
		{
			echo "<script>alert('Failed To Update');</script>";
		}
	}
?>
