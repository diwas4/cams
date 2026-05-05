<?php

$full_name = $_POST['full_name'];
$username = $_POST['username'];
$mbl_number = $_POST['mbl_number'];
$email = $_POST['email'];
$password = $_POST['password'];

	// Database connection
	$conn = new mysqli('localhost','root','','test');
	if($conn->connect_error){
		echo "$conn->connect_error";
		die("Connection Failed : ". $conn->connect_error);
	} else {
		$stmt = $conn->prepare("insert into registration(full_name, username, mbl_number, email, password) values(?, ?, ?, ?, ?)");
		$stmt->bind_param("ssiss", $full_name, $username, $mbl_number, $email, $password);
		$execval = $stmt->execute();
		echo $execval;
		echo "Registration successfully...";
		$stmt->close();
		$conn->close();
	}
?> 

