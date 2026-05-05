<?php
// Database connection settings
$server_name = "localhost";
$db_username = "root";
$db_password = "";
$db_name = "adminpanel";

// Create connection
$connection = mysqli_connect($server_name, $db_username, $db_password, $db_name);

// Check the connection
if (!$connection) {
    die('Connection failed: ' . mysqli_connect_error());
}

// Optional: Uncomment this line if you need the connection confirmation
// echo "Database connected successfully";
?>
