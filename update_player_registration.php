<?php
error_reporting(E_ALL);
ini_set('display_errors', E_ALL);
include("conn.php"); 
$id = $_GET['id'];


$query = "SELECT * FROM player_registration WHERE id = '$id'";
$data = mysqli_query($conn, $query);

$total = mysqli_num_rows($data);
$result = mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Registration Details</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        *{
	        margin: 0;
	        padding: 0;
	        box-sizing: border-box;
	        font-family: "Poppins", sans-serif;
        }
        .container form{
            font-size: 20px;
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
            font-size: 20px;
            background: rgb(176, 20, 243);
            color: white;
            padding: 2px 4px;
            border-radius: 5px;
        }
        select{
            font-size: 20px;
            background-color: rgb(176, 20, 243);
            color: white;
            border-radius: 5px;
        }
        body{
            background-color:rgb(176, 20, 243);
        }
        .container form .btn{
            font-style: bold;
            width: 90%;
            padding: 8px 10px;
            border: 0;
            background-color:rgb(176, 20, 243);
            cursor: pointer;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .container form .btn:hover{
            background: purple;
        }
        .container{
            max-width: 600px;
            width: 100%;
            background-color: fuchsia;
            margin: 20px auto;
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
            margin-right: 20px;
        }
        
        .container form label{
            width: 300px;
        }
        .container form input, .container form select {
        width: 300px; /* Fixed width for all input fields */
        text-align: center;
        }
        span{
            color: blue;
            font-size: 18px;
        }
    </style>
</head>
<body>
<div class="container">
    <form action="#" method="POST" enctype="multipart/form-data" autocomplete="off" onsubmit="return validation()">
        <h2 align="center">Training Registration Form:</h2><br>

        <div class="form-group">
            <label for="duration">Training Duration</label>
    <select name="duration" id="duration" required>
        <option value="1month" name="duration"
        <?php 
                if($result['duration']=='1month')
                {
                    echo "selected";
                }
            ?>
        >1 Month</option>
        <option value="3months" name="duration"
        <?php 
                if($result['duration']=='3months')
                {
                    echo "selected";
                }
            ?>
        >3 months</option>
        <option value="6months" name="duration"
        <?php 
                if($result['duration']=='6 Months')
                {
                    echo "selected";
                }
            ?>
        >6 Months</option>
        <option value="1year" name="duration"
        <?php 
                if($result['duration']=='1year')
                {
                    echo "selected";
                }
            ?>
        >1 Year</option>
        <br><span id="dur"></span>
    </select><br><br>
    </div>

    <div class="form-group">
    <label for="category">Registration for Category</label><br>
    <select name="category" id="category" required>
        <option value="u13" name="category"
        <?php 
                if($result['category']=='u13')
                {
                    echo "selected";
                }
            ?>
        >Under 13</option>
        <option value="u16" name="category"
        <?php 
                if($result['category']=='u16')
                {
                    echo "selected";
                }
            ?>
        >Under 16</option>
        <option value="u19" name="category"
        <?php 
                if($result['category']=='u19')
                {
                    echo "selected";
                }
            ?>
        >Under 19</option>
        <option value="plus19" name="category"
        <?php 
                if($result['category']=='plus19')
                {
                    echo "selected";
                }
            ?>
        >Above 19</option>
    </select><br><br>
    </div>
    
    <div class="form-group">
    <label for="pname">Player Name</label><br>
    <input type="text" id="pname" name="pname" value="<?php echo $result['pname']; ?>" required><br><br>
    </div>

    <div class="form-group">
    <label for="fname">Father's Name</label><br>
    <input type="text" id="fname" name="fname" value="<?php echo $result['fname']; ?>" required><br><br>
    </div>

    <div class="form-group">
    <label for="mname">Mother's Name</label><br>
    <input type="text" id="mname" name="mname" value="<?php echo $result['mname']; ?>" required><br><br>
    </div>

    <div class="form-group">
    <label for="nationality">Nationality</label><br>
    <input type="text" id="nationality" name="nationality" value="<?php echo $result['nationality']; ?>" required><br><br>
    </div>

    <div class="form-group">
    <label for="dob">Date of Birth</label><br>
    <input type="date" id="dob" name="dob" value="<?php echo $result['dob']; ?>" required><br><br>
    </div>

    <div class="form-group">
    <label for="sex">Sex</label><br>
    <select name="sex" id="sex" required>
        <option value="male" name="sex"
        <?php 
                if($result['sex']=='male')
                {
                    echo "selected";
                }
            ?>
        >Male</option>
        <option value="female" name="sex"
        <?php 
                if($result['sex']=='female')
                {
                    echo "selected";
                }
            ?>
        >Female</option>
    </select><br><br>
    </div>

    <div class="form-group">
    <label for="guardian_no">Guardian's Mobile Number</label><br>
    <input type="text" id="guardian_no" name="guardian_no" value="<?php echo $result['guardian_no']; ?>" required><br><br>
    </div>

    <div class="form-group">
    <label for="residence_no">Residence Landline Number</label><br>
    <input type="text" id="residence_no" name="residence_no" value="<?php echo $result['residence_no']; ?>" required><br><br>
    </div>

    <div class="form-group">
    <label for="email_id">Email ID</label><br>
    <input type="email" id="email_id" name="email_id" value="<?php echo $result['email_id']; ?>" required><br><br>
    </div>

    <div class="form-group">
    <label for="height">Height (inches)</label><br>
    <input type="number" id="height" name="height" value="<?php echo $result['height']; ?>" required><br><br>
    </div>

    <div class="form-group">
    <label for="weight">Weight (kg)</label><br>
    <input type="number" id="weight" name="weight" value="<?php echo $result['weight']; ?>" required><br><br>
    </div>

    <div class="form-group">
    <label for="address">Resident Address</label><br>
    <input type="text" id="address" name="address" value="<?php echo $result['address']; ?>" required><br><br>
    </div>

    <div class="form-group">
    <label for="size">Jersey Size</label><br>
    <select name="size" id="size" required>
        <option value="small" name="size"
        <?php 
                if($result['size']=='small')
                {
                    echo "selected";
                }
            ?>
        >Small</option>
        <option value="medium" name="size"
        <?php 
                if($result['size']=='medium')
                {
                    echo "selected";
                }
            ?>
        >Medium</option>
        <option value="large" name="size"
        <?php 
                if($result['size']=='large')
                {
                    echo "selected";
                }
            ?>
        >Large</option>
    </select><br><br>
    </div>

    <h2 align="center">About Your Game:</h2><br>
    <div class="form-group">
        <label for="level">Level</label><br>
            <select name="level" id="level" required>
                <option value="beginner" name="level"
                <?php 
                if($result['level']=='beginner')
                {
                    echo "selected";
                }
            ?>
                >Beginner</option>
                <option value="intermediate" name="level"
                <?php 
                if($result['level']=='intermediate')
                {
                    echo "selected";
                }
            ?>
                >Intermediate</option>
                <option value="pro" name="level"
                <?php 
                if($result['level']=='pro')
                {
                    echo "selected";
                }
            ?>
                >Pro</option>
            </select><br><br>
            </div>

            <div class="form-group">
            <label for="arm">Bowling Arm</label><br>
            <select name="arm" id="arm" required>
                <option value="left" name="arm"
            <?php 
                if($result['arm']=='left')
                {
                    echo "selected";
                }
            ?>
                >Left</option>
                <option value="right" name="arm"
                <?php 
                if($result['arm']=='right')
                {
                    echo "selected";
                }
            ?>
                >Right</option>
                <option value="both" name="arm"
                <?php 
                if($result['arm']=='both')
                {
                    echo "selected";
                }
            ?>
                >Both</option>
            </select><br><br>
            </div>

            <div class="form-group">
            <label for="bowler_type">Bowling Type</label><br>
            <select name="bowler_type" id="bowler_type" required>
                <option value="medium_fast" name="bowler_type"
                <?php 
                if($result['bowler_type']=='medium_fast')
                {
                    echo "selected";
                }
            ?>
                >Medium Fast</option>
                <option value="offspin" name="bowler_type"
                <?php 
                if($result['bowler_type']=='offspin')
                {
                    echo "selected";
                }
            ?>
                >Off Spin</option>
                <option value="legspin" name="bowler_type"
                <?php 
                if($result['bowler_type']=='legspin')
                {
                    echo "selected";
                }
            ?>
                >Leg Spin</option>
                <option value="chinaman" name="bowler_type"
                <?php 
                if($result['bowler_type']=='chinaman')
                {
                    echo "selected";
                }
            ?>
                >Chinaman</option>
            </select><br><br>
            </div>

            <div class="form-group">
            <label>Wicketkeeping</label><br>
            <input type="radio" ` name="wk" value="yes" required
            
            <?php
                if($result['wk'] == "yes")
                {
                    echo "checked";
                }
            ?>
            
            >
            <label>Yes</label>
            <input type="radio" name="wk" value="no" style="margin-left: 10px;" required
            <?php
                if($result['wk'] == "no")
                {
                    echo "checked";
                }
            ?>
            >
            <label>No</label><br><br>
            </div>

            <div class="form-group">
            <label for="batting" name="batting">Batting</label><br>
            <input type="radio" id="left" name="batting" value="left" required
            <?php
                if($result['batting'] == "left")
                {
                    echo "checked";
                }
            ?>
            >
            <label for="left">Left</label>
            <input type="radio" id="right" name="batting" value="right" style="margin-left: 10px;" required
            <?php
                if($result['batting'] == "right")
                {
                    echo "checked";
                }
            ?>
            >
            <label for="right">Right</label><br><br>
            </div>

            <div class="form-group">
            <label for="preference" name="preference">Main Preference</label><br>
            <input type="radio" id="batting" name="preference" value="batting" required
            <?php
                if($result['preference'] == "batting")
                {
                    echo "checked";
                }
            ?>
            >
            <label for="batting">Batting</label>
            <input type="radio" id="bowling" name="preference" value="bowling" style="margin-left: 10px;" required
            <?php
                if($result['preference'] == "bowling")
                {
                    echo "checked";
                }
            ?>>
            <label for="bowling">Bowling</label><br><br>
            </div>

            <div class="form-group">
            <label for="captain_exp">Captaincy Experience</label><br>
            <input type="radio" id="yes" name="captain_exp" value="yes" required
            <?php
                if($result['captain_exp'] == "yes")
                {
                    echo "checked";
                }
            ?>
            >
            <label for="yes">Yes</label>
            <input type="radio" id="no" name="captain_exp" value="no" style="margin-left: 10px;" required
            <?php
                if($result['captain_exp'] == "no")
                {
                    echo "checked";
                }
            ?>
            >
            <label for="no">No</label><br><br>
            </div>

            <div class="form-group">
            <label for="photo">Player Photo</label><br>
            <input type="file" name="uploadfile" value="<?php echo $result['user_img'] ?>" required><br><br>
            </div>

            <input type="submit" class="btn" value="Update Details" name="update">
            
    </form>
    </div>

</body>
</html>

<?php
    if($_POST['update'])
    {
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
  //$photo = $_FILES['user_img']['name'];

    $query = "UPDATE player_registration SET duration='$duration', category='$category', pname='$pname', 
    fname='$fname', mname='$mname', nationality='$nationality', dob='$dob', sex='$sex', guardian_no='$guardianno', 
    residence_no='$landlineno', email_id='$email', height='$height', weight='$weight', address='$address', 
    size='$size', level='$level', arm='$arm', bowler_type='$delivery', wk='$wk', batting='$batting', 
    preference='$preference', captain_exp='$captaincy', user_img='$folder' WHERE id='$id'";
$data = mysqli_query($conn, $query);
if($data)
{
    echo "<script>alert('Record Updated');</script>";
    ?>
    <meta http-equiv = "refresh" content = "0; url = http://localhost/cricket/admin/display.php"/>
    <?php
}
else
{
    echo "<script>alert('Failed To Update');</script>";
}
}
else{
    echo "Error Occurred";
}
?>
