<?php
include('admin/database/dbconfig.php');
$result = mysqli_query($connection, "SELECT name, experience, specialization, achievements, photo FROM coaches");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coach Details</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body{
            background: purple;
        }
        .position{
            margin-top: 20px;
            background-color: fuchsia;
            margin-bottom: 20px;
            position: absolute;
            width: 70%;
            left: 15%;
        }
        h1{
            text-align: center;
            font-size: 40px;
            margin-top: 20px;
            margin-bottom: 20px;
            
        }
        .desc{
            text-align: justify;
            margin-right: 5%;
            margin-left: 5%;
            font-size: 20px;
            margin-bottom: 8px;
        }
        li{
            font-size: 20px;
            text-align: justify;
            margin-top: 5px;
            margin-bottom: 5px;
        }
        
        img{
            float: left;
            width: 30%;
            margin-bottom: 5px;
        }
        .position h2{
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <nav>
    <div class="wrapper">
        <div class="border">
        <div class="top_nav">
            <div class="left">
                <div class="cams"><p>Cricket Academy Management System</p></div>
            </div>
            <div class="right">
                <ul>
                    <li><a href="signup.php">SIGNUP</a></li>
                    <li><a href="login.php">LOGIN</a></li>
                    <!--<li><a href="admin/boss.php">ADMIN</a></li>-->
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
    </div>
    </nav>
    <div class="position">
    <h1>Coach Details</h1>
    <p class="desc"></p>

<div style="display: flex; flex-wrap: wrap; gap: 20px;">
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <div style="width: 450px; border: 1px solid #ddd; padding: 15px; border-radius: 10px; text-align: center;">
            <img src="<?php echo $row['photo']; ?>" alt="Coach Photo" style="width: 60%; margin-left:20%; margin-right:20%; height: 300px; object-fit: cover; border-radius: 10px;">
            <h2 style="margin-top: 10px;"><?php echo $row['name']; ?></h2>
            <p style="margin-top: 10px;"><h3><b><mark>Experience:</mark></b></h3> <p style="font-size: 20px;"><?php echo $row['experience']; ?></p></p>
            <p style="margin-top: 10px;"><h3><b><mark>Specialization:</mark></b></h3> <p style="font-size: 20px;"> <?php echo $row['specialization']; ?></p></p>
            
            <h3 style="margin-top: 10px;"><b><mark>Achievements:</mark></b></h3>
            <p style="font-size: 20px;">
            <ul>
                
                <?php 
                $achievements = explode("<br />", nl2br($row['achievements']));
                foreach ($achievements as $point) {
                    echo "<li>$point</li>";
                }
                ?>
                
            </ul>
            </p>
        </div>
    <?php } ?>
</div>
    </div>
</body>
</html>