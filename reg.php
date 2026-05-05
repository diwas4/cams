<?php
include("conn.php"); 
?>

<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit;
}
// Create a separate connection for admin panel database (where coaches are stored)
$admin_conn = new mysqli("localhost", "root", "", "adminpanel"); // Change this to the actual admin DB name

if ($admin_conn->connect_error) {
    die("Admin DB Connection Failed: " . $admin_conn->connect_error);
}

// Fetch available coaches (coaches with less than 30 assigned players)
$query = "SELECT id, name FROM coaches WHERE player_count < 30";
$result = $admin_conn->query($query);

if (!$result) {
    die("Query Failed: " . $admin_conn->error);
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player Registration Form</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        *{
	        margin: 0;
	        padding: 0;
	        box-sizing: border-box;
	        font-family: "Poppins", sans-serif;
        }
        .container form{
            font-size: 15px;
            display: flex;
            flex-direction: column;
        }
        .container form .form-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }
        .container form input{
            font-size: 15px;
            background: rgb(176, 20, 243);
            color: white;
            padding: 2px 4px;
            border-radius: 5px;
        }
        select{
            font-size: 15px;
            background-color: rgb(176, 20, 243);
            color: white;
            border-radius: 5px;
        }
        body{
            background-color:rgb(176, 20, 243);
        }
        .container form .btn{
            font-style: bold;
            width: 100%;
            padding: 8px 10px;
            border: 0;
            background-color:rgb(176, 20, 243);
            cursor: pointer;
            border-radius: 5px;
            margin-bottom: 5px;
        }
        .container form .btn:hover{
            background: purple;
        }
        .container{
            max-width: 700px;
            width: 100%;
            background-color: fuchsia;
            margin: 0px auto;
            padding: 30px;
            box-shadow: 5px 5px 5px rgba(0,0,0,0.5);
        }
        .container .title{
            font-size: 24px;
            font-weight: 700;
            color:rgb(176, 20, 243);
            text-transform: uppercase;
        }
        label {
            margin-right: 30px;
        }
        
        .container form label{
            width: 350px;
        }
        .container form input, .container form select {
        width: 400px; /* Fixed width for all input fields */
        text-align: center;
        }
        span{
            color: blue;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <nav>
    <div class="wrapper">
        <div class="border"></div>
        <div class="top_nav">
            <div class="left">
                <div class="cams"><p>Cricket Academy Management System</p></div>
            </div>
            <div class="right">
                <ul>
                    <li><a href="signup.php">SIGNUP</a></li>
                    <li><a href="login.php">LOGIN</a></li>
                    
                </ul>
            </div>
        </div>
        <div class="bottom_nav">
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="coach.php">Coach</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="reg.php">Registration</a></li>
            </ul>
        </div>
    </div>
    </nav>
    <br>

    <div class="container">
    <form action="#" method="POST" enctype="multipart/form-data" autocomplete="off" onsubmit="return validation()">
        <h4 align="center">Training Registration Form:</h4>

        <div class="form-group">
            <label for="duration">Training Duration</label>
    <select name="duration" id="duration" required>
        <option value="1month" name="duration">1 Month</option>
        <option value="3months" name="duration">3 months</option>
        <option value="6months" name="duration">6 Months</option>
        <option value="1year" name="duration">1 Year</option>
        <span id="dur"></span>
    </select><br>
    </div>

    <div class="form-group">
    <label for="category">Registration for Category</label>
    <select name="category" id="category" required>
        <option value="u13">Under 13</option>
        <option value="u16">Under 16</option>
        <option value="u19">Under 19</option>
        <option value="plus19">Above 19</option>
    </select>
</div>      
    <div class="form-group">
        <label for="pname">Player Name</label>
        <input type="text" id="pname" name="pname" required><br>
        <span id="player"></span>
    </div>

    <div class="form-group">
        <label for="fname">Father's Name</label>
        <input type="text" id="fname" name="fname" required><br>
        <span id="father"></span>
    </div>

    <div class="form-group">
        <label for="mname">Mother's Name</label>
        <input type="text" id="mname" name="mname" required><br>
        <span id="mother"></span>
    </div>

    <div class="form-group">
        <label for="nationality">Nationality</label>
        <input type="text" id="nationality" name="nationality" required><br>
    </div>
        
    <div class="form-group">
    <label for="dob">Date of Birth</label>
    <input type="date" id="dob" name="dob" required>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    let categorySelect = document.getElementById("category");
    let dobInput = document.getElementById("dob");

    categorySelect.addEventListener("change", function () {
        let category = this.value;
        let today = new Date();
        
        let maxDate, minDate;

        if (category === "u13") {
            maxDate = today; // Current date
            minDate = new Date(today.getFullYear() - 13, today.getMonth(), today.getDate()); // 13 years ago
        } else if (category === "u16") {
            maxDate = new Date(today.getFullYear() - 13, today.getMonth(), today.getDate()); // 13 years ago
            minDate = new Date(today.getFullYear() - 16, today.getMonth(), today.getDate()); // 16 years ago
        } else if (category === "u19") {
            maxDate = new Date(today.getFullYear() - 16, today.getMonth(), today.getDate()); // 16 years ago
            minDate = new Date(today.getFullYear() - 19, today.getMonth(), today.getDate()); // 19 years ago
        } else if (category === "plus19") {
            maxDate = today; // Restrict future dates, but no min limit
            minDate = null;
        } else {
            dobInput.removeAttribute("max");
            dobInput.removeAttribute("min");
            return;
        }

        dobInput.setAttribute("max", maxDate.toISOString().split("T")[0]);
        if (minDate) {
            dobInput.setAttribute("min", minDate.toISOString().split("T")[0]);
        } else {
            dobInput.removeAttribute("min");
        }
    });

    // Apply restrictions when page loads
    categorySelect.dispatchEvent(new Event("change"));
});
</script>
    <div class="form-group">
        <label for="sex">Sex</label>
        <select name="sex" id="sex" required>
            <option value="male" name="sex">Male</option>
            <option value="female" name="sex">Female</option>
        </select><br>
    </div>
    
    <div class="form-group">
        <label for="guardian_no">Guardian's Mobile Number</label>
        <input type="text" id="guardian_no" name="guardian_no" required><br>
    </div>
            
    <div class="form-group">
        <label for="residence_no">Residence Landline Number</label>
        <input type="text" id="residence_no" name="residence_no" required><br>
    </div>
    
    <div class="form-group">
    <label for="email_id">Email ID</label>
    <input type="email" id="email_id" name="email_id" required><br>
</div>
<div class="form-group">
    <label for="height">Height (inches)</label>
    <!-- Allow users to type but restrict the range -->
    <input type="number" id="height" name="height" required min="50" max="90" placeholder="Enter height in inches" oninput="validateHeight()" />
    <span id="heightError" style="color: purple; display: none;">*Enter value between 50 & 90 inches**</span><br>
</div>

<div class="form-group">
    <label for="weight">Weight (kg)</label>
    <!-- Allow users to type but restrict the range -->
    <input type="number" id="weight" name="weight" required min="30" max="150" placeholder="Enter weight in kg" oninput="validateWeight()" />
    <span id="weightError" style="color: purple; display: none;">**Enter value between 30 & 150 kg**</span><br>
</div>

<script>
    // Validate height input
    function validateHeight() {
        var heightInput = document.getElementById("height");
        var heightError = document.getElementById("heightError");
        var heightValue = parseFloat(heightInput.value);

        // Check if height is within the specified range
        if (heightValue < 50 || heightValue > 90 || isNaN(heightValue)) {
            heightError.style.display = "inline"; // Show error message
            heightInput.setCustomValidity("<p>Height must be between 50 & 90 inches</p>");
        } else {
            heightError.style.display = "none"; // Hide error message
            heightInput.setCustomValidity(""); // Clear any custom validation message
        }
    }

    // Validate weight input
    function validateWeight() {
        var weightInput = document.getElementById("weight");
        var weightError = document.getElementById("weightError");
        var weightValue = parseFloat(weightInput.value);

        // Check if weight is within the specified range
        if (weightValue < 30 || weightValue > 150 || isNaN(weightValue)) {
            weightError.style.display = "inline"; // Show error message
            weightInput.setCustomValidity("<p>Weight must be between 30 & 150 kg</p>");
        } else {
            weightError.style.display = "none"; // Hide error message
            weightInput.setCustomValidity(""); // Clear any custom validation message
        }
    }
</script>

<div class="form-group">
    <label for="address">Resident Address</label>
    <input type="text" id="address" name="address" required><br>
</div>

<div class="form-group">
    <label for="size">Jersey Size</label>
    <select name="size" id="size" required>
        <option value="small" name="size">Small</option>
        <option value="medium" name="size">Medium</option>
        <option value="large" name="size">Large</option>
    </select><br>
</div>

        <h4 align="center">About Your Game:</h2>

        <div class="form-group">
            <label for="level">Level</label>
            <select name="level" id="level" required>
                <option value="beginner" name="level">Beginner</option>
                <option value="intermediate" name="level">Intermediate</option>
                <option value="pro" name="level">Pro</option>
            </select><br>
        </div>

        <div class="form-group">
            <label for="arm">Bowling Arm</label>
            <select name="arm" id="arm" required>
                <option value="left" name="arm">Left</option>
                <option value="right" name="arm">Right</option>
                <option value="both" name="arm">Both</option>
            </select><br>
        </div>

        <div class="form-group">
            <label for="bowler_type">Bowling Type</label>
            <select name="bowler_type" id="bowler_type" required>
                <option value="medium_fast" name="bowler_type">Medium Fast</option>
                <option value="offspin" name="bowler_type">Off Spin</option>
                <option value="legspin" name="bowler_type">Leg Spin</option>
                <option value="chinaman" name="bowler_type">Chinaman</option>
            </select><br>
        </div>

        <div class="form-group">
            <label>Wicketkeeping</label>
            <input type="radio" name="wk" value="yes" required>
            <label>Yes</label>
            <input type="radio" name="wk" value="no" style="margin-left: 10px;" required>
            <label>No</label><br>
        </div>

        <div class="form-group">
            <label for="batting" name="batting">Batting</label>
            <input type="radio" id="left" name="batting" value="left" required>
            <label for="left">Left</label>
            <input type="radio" id="right" name="batting" value="right" style="margin-left: 10px;" required>
            <label for="right">Right</label><br>
        </div>

        <div class="form-group">
            <label for="preference" name="preference">Main Preference</label>
            <input type="radio" id="batting" name="preference" value="batting" required>
            <label for="batting">Batting</label>
            <input type="radio" id="bowling" name="preference" value="bowling" style="margin-left: 10px;" required>
            <label for="bowling">Bowling</label><br>
        </div>

        <div class="form-group">
            <label for="captain_exp">Captaincy Experience</label>
            <input type="radio" id="yes" name="captain_exp" value="yes" required>
            <label for="yes">Yes</label>
            <input type="radio" id="no" name="captain_exp" value="no" style="margin-left: 10px;" required>
            <label for="no">No</label><br>
        </div>

        <div class="form-group">
            <label for="photo">Player Photo</label>
            <input type="file" name="uploadfile" style="width: 55%;" required><br>
        </div>
        <div class="form-group">
    <label for="coach">Choose Your Coach:</label>
    <select name="coach_id" id="coach" required>
        <option value="">Select a Coach</option>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
        <?php } ?>
    </select>
</div>


            
        <div class="form-group">
            <input type="submit" class="btn" value="Register" name="register">
        </div>
    
    </form>
    
    <a href="logout.php" class="btn">Logout</a> 
</div>

</body>
</html>


<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $coach_id = $_POST['coach_id']; // Get the selected coach ID

    // Check if the coach already has 30 players
    $coach_check_query = "SELECT player_count FROM coaches WHERE id = $coach_id";
    $coach_check_result = $admin_conn->query($coach_check_query);

    if ($coach_check_result && $coach_check_result->num_rows > 0) {
        $coach_data = $coach_check_result->fetch_assoc();
        $player_count = $coach_data['player_count'];

        if ($player_count >= 30) {
            echo "<script>alert('This coach has reached the maximum number of players. Please choose another coach.');</script>";
            exit;
        } else {
            // Update the coach's player count
            $update_player_count = "UPDATE coaches SET player_count = player_count + 1 WHERE id = $coach_id";
            $admin_conn->query($update_player_count);
        }
    } else {
        echo "<script>alert('Error: Unable to fetch coach data.');</script>";
        exit;
    }

    // Now proceed with the player registration
    $filename = $_FILES["uploadfile"]["name"];
    $tempname = $_FILES["uploadfile"]["tmp_name"];
    $folder = "images/".$filename;
    move_uploaded_file($tempname, $folder);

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
    $wk = $_POST['wk'];
    $batting = $_POST['batting'];
    $preference = $_POST['preference'];
    $captaincy = $_POST['captain_exp'];

    $query = "INSERT INTO player_registration (user_img, duration, category, pname, fname, mname, nationality, dob, sex, 
    guardian_no, residence_no, email_id, height, weight, address, size, level, arm, bowler_type, wk, batting, preference,
    captain_exp, assigned_coach_id) VALUES('$folder','$duration', '$category', '$pname', '$fname', '$mname', '$nationality',
    '$dob', '$sex', '$guardianno', '$landlineno', '$email', '$height', '$weight', '$address', '$size', '$level', '$arm',
    '$delivery', '$wk', '$batting', '$preference', '$captaincy', '$coach_id')";

    $data = mysqli_query($conn, $query);

    if($data) {
        echo "<script>alert('Data Inserted into Database');</script>";
    } else {
        echo "<script>alert('Failed');</script>";
    }
}
?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $player_name = $_POST['player_name'];
    $category = $_POST['category'];
    $coach_id = $_POST['coach_id']; // This now correctly refers to 'id' column in coaches table

    // Check if the coach has available slots
    $checkQuery = "SELECT player_count FROM adminpanel.coaches WHERE id = ?"; // Ensure you're checking in the 'adminpanel' database
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("i", $coach_id);
    $stmt->execute();
    $stmt->bind_result($player_count);
    $stmt->fetch();
    $stmt->close();

    if ($player_count < 30) {
        // Insert player details into player_registration table (change 'players' to 'player_registration')
        $insertQuery = "INSERT INTO player_registration (name, category, assigned_coach_id) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("ssi", $player_name, $category, $coach_id);
        $stmt->execute();
        $stmt->close();

        // Increase the player count for the assigned coach in the coaches table
        $updateCoachQuery = "UPDATE adminpanel.coaches SET player_count = player_count + 1 WHERE id = ?";
        $stmt = $conn->prepare($updateCoachQuery);
        $stmt->bind_param("i", $coach_id);
        $stmt->execute();
        $stmt->close();

        echo "Registration successful! Coach assigned.";
    } else {
        echo "This coach has reached the maximum limit. Please choose another.";
    }
}
?>
