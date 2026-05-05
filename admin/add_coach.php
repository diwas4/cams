<?php
include('database/dbconfig.php');
session_start(); 
include ('includes/header.php');
include ('includes/navbar.php');

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $experience = $_POST['experience'];
    $specialization = $_POST['specialization'];
    $achievements = nl2br($_POST['achievements']); 
    $contact = $_POST['contact'];
    $email = $_POST['email'];

    // ✅ Image Upload Handling
    if ($_FILES['photo']['name'] != '') {
        $photo_name = $_FILES['photo']['name'];
        $photo_tmp = $_FILES['photo']['tmp_name'];
        $upload_directory = "../uploads/";

        if (!is_dir($upload_directory)) {
            mkdir($upload_directory, 0777, true);
        }

        $photo_path = $upload_directory . basename($photo_name);

        if (move_uploaded_file($photo_tmp, $photo_path)) {
            $photo_path = "uploads/" . basename($photo_name);
        } else {
            echo "<script>alert('Error uploading file.');</script>";
            $photo_path = "";
        }
    } else {
        $photo_path = "";
    }

    // ✅ Insert into database
    $sql = "INSERT INTO coaches (photo, name, experience, specialization, achievements, contact, email) 
            VALUES ('$photo_path', '$name', '$experience', '$specialization', '$achievements', '$contact', '$email')";

    if (mysqli_query($connection, $sql)) {
        echo "<script>alert('Coach added successfully!'); window.location.href='manage_coach.php';</script>";
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
?>
<html>
    <head>
        <title>Add Coach</title>
</head>
<body>

<h2>Add Coach</h2>
<form action="add_coach.php" method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label class="form-label">Coach Name:</label>
        <input type="text" class="form-control" name="name" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Experience (years):</label>
        <input type="text" class="form-control" name="experience" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Specialization:</label>
        <input type="text" class="form-control" name="specialization" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Achievements:</label>
        <textarea class="form-control" name="achievements" required></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Contact:</label>
        <input type="text" class="form-control" name="contact" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email:</label>
        <input type="text" class="form-control" name="email" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Photo:</label><br>
        <input type="file" name="photo" accept="image/*" required>
    </div>

    <button type="submit" name="add"  class="btn btn-primary">Add Coach</button>
</form>
</body>
</html>
<?php

if(isset($_POST['add'])) {
    $name = $_POST['name'];
    $experience = $_POST['experience'];
    $specialization = $_POST['specialization'];
    $achievements = $_POST['achievements'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];

    // ✅ Handle Image Upload
    $photo_name = $_FILES['photo']['name'];
    $photo_tmp = $_FILES['photo']['tmp_name'];
    $photo_path = "uploads/" . $photo_name; // ✅ Folder to store images
    move_uploaded_file($photo_tmp, "../$photo_path");

    // Insert into database
    $sql = "INSERT INTO coaches (name, experience, specialization, achievements, contact, email, photo) 
            VALUES ('$name', '$experience', '$specialization', '$achievements' '$contact', '$email', '$photo_path')";

    if(mysqli_query($connection, $sql)){
        echo "<script>alert('Coach added successfully!'); window.location.href='manage_coach.php';</script>";
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
?>

<?php 
include ('includes/scripts.php');
include ('includes/footer.php'); 
?>
