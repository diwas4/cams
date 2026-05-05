
<?php
include('database/dbconfig.php');
session_start();
include ('includes/header.php');
include ('includes/navbar.php');

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM coaches WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $coach = mysqli_fetch_assoc($result);
}

if(isset($_POST['update'])) {
    $name = $_POST['name'];
    $experience = $_POST['experience'];
    $specialization = $_POST['specialization'];
    $achievements = $_POST['achievements'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];

    // Handle Image Upload
    if (!empty($_FILES['photo']['name'])) {
        $photo_name = $_FILES['photo']['name'];
        $photo_tmp = $_FILES['photo']['tmp_name'];
        $photo_path = "uploads/" . $photo_name;

        // Move uploaded file to uploads directory
        move_uploaded_file($photo_tmp, $photo_path);


    $sql = "UPDATE coaches SET 
            name='$name', 
            experience='$experience', 
            specialization='$specialization',
            achievements='$achievements', 
            contact='$contact', email='$email',
            photo='$photo_path' 
            WHERE id=$id";
    }
    else
    {
        // Update without changing photo
        $sql = "UPDATE coaches SET name='$name', 
        experience='$experience', 
        specialization='$specialization', 
        achievements='$achievements',
        contact='$contact', email='$email'
        WHERE id=$id";
    }

    if(mysqli_query($connection, $sql)){
        echo "<script>alert('Coach updated successfully!'); window.location.href='manage_coach.php';</script>";
    } else {
        echo "Error updating record: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Coach</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2>Edit Coach</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" class="form-control" name="name" value="<?php echo $coach['name']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Experience:</label>
                <input type="text" class="form-control" name="experience" value="<?php echo $coach['experience']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Specialization:</label>
                <input type="text" class="form-control" name="specialization" value="<?php echo $coach['specialization']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Achievements:</label>
                <textarea class="form-control" name="achievements" required><?php echo $coach['achievements']; ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Contact:</label>
                <input type="text" class="form-control" name="contact" value="<?php echo $coach['contact']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="text" class="form-control" name="email" value="<?php echo $coach['email']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Current Photo:</label><br>
                <img src="<?php echo $coach['photo']; ?>" width="150px">
            </div>

            <div class="mb-3">
                <label class="form-label">Update Photo (Optional):</label>
                <input type="file" class="form-control" name="photo">
            </div>

            <button type="submit" name="update" class="btn btn-primary">Update Coach</button>
        </form>
    </div>
</body>
</html>
<?php 
include ('includes/scripts.php');
include ('includes/footer.php'); 
?>
