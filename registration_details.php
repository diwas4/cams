<?php
// Retrieve form data
$duration = $_POST['duration'];
$category = $_POST['category'];
$pname = $_POST['pname'];
$fname = $_POST['fname'];
$mname = $_POST['mname'];
$nationality = $_POST['nationality'];
$dob = $_POST['dob'];
$sex = $_POST['sex'];
$guardianno = $_POST['guardian_no'];
$landlineno = $_POST['residence_no'];
$email = $_POST['email_id'];
$height = $_POST['height'];
$weight = $_POST['weight'];
$address = $_POST['address'];
$size = $_POST['size'];
$level = $_POST['level'];
$arm = $_POST['arm'];
$delivery = $_POST['bowler_type'];
$wk = $_POST['yes'] ?? 'no'; // Default to 'no' if not selected
$batting = $_POST['right'] ?? 'left'; // Default to 'left' if not selected
$preference = $_POST['batting'] ?? 'bowling'; // Default to 'bowling' if not selected
$captaincy = $_POST['yes'] ?? 'no'; // Default to 'no' if not selected
$photo = $_FILES['file']['name'];

// File upload
$target_dir = "uploads/";
$target_file = $target_dir . basename($photo);
if (!move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
    echo "Sorry, there was an error uploading your file.";
    exit;
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'test');
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Insert data into the database
$stmt = $conn->prepare("INSERT INTO player_registration (duration, reg_category, player_name, father_name, mother_name,
 nationality, DOB, sex, guardian_no, landline_no, email_id, height_inches, weight_kg, res_address, jersey_size, level, 
 bowling_arm, bowling_type, wicket_keeping, batting_hand, main_pref, captaincy_exp, pl_photo)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssisiisiissssssssss", $duration, $category, $pname, $fname, $mname, $nationality, $dob, $sex,
 $guardianno, $landlineno, $email, $height, $weight, $address, $size, $level, $arm, $delivery, $wk, $batting, 
 $preference, $captaincy, $photo);

if ($stmt->execute()) {
    echo "Registration successful!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
