<?php 
session_start();
// include('security.php');
include('includes/header.php');
include('includes/navbar.php');
?>

<?php
include("../conn.php");
include('database/dbconfig.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Query to fetch players and their assigned coaches
$query = "SELECT pr.id AS player_id, pr.user_img, pr.duration, pr.category, pr.pname, 
                 pr.fname, pr.mname, pr.nationality, pr.dob, pr.sex, pr.guardian_no, 
                 pr.residence_no, pr.email_id, pr.height, pr.weight, pr.address, 
                 pr.size, pr.level, pr.arm, pr.bowler_type, pr.wk, pr.batting, 
                 pr.preference, pr.captain_exp, c.id AS coach_id, c.name AS coach_name
          FROM test.player_registration pr
          LEFT JOIN adminpanel.coaches c ON pr.assigned_coach_id = c.id
          ORDER BY pr.id";

// Execute the query
$data = mysqli_query($connection, $query);

// Query to fetch coach slots remaining (based on max 30 players per coach)
$slot_query = "SELECT c.id AS coach_id, c.name AS coach_name, 
                      (30 - COUNT(pr.id)) AS slots_left
               FROM adminpanel.coaches c
               LEFT JOIN test.player_registration pr ON pr.assigned_coach_id = c.id
               GROUP BY c.id";
$slot_data = mysqli_query($connection, $slot_query);

// Create an array to store coach slots
$coach_slots = [];
while ($row = mysqli_fetch_assoc($slot_data)) {
    $coach_slots[$row['coach_id']] = $row['slots_left'];
}

// Check if the query was successful
if (!$data) {
    die('Query Error: ' . mysqli_error($connection));
}

$total = mysqli_num_rows($data);
echo "Total players found: $total"; // Debugging: Print the number of rows returned

if ($total != 0) {
?>
    <html>
        <head>
            <style>
                .table_container{
                    max-height: 400px;
                    overflow-y: auto;
                    overflow-x: auto;
                    border: 1px solid #ddd;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                }
                th, td {
                    padding: 10px;
                    border: 1px solid #ddd;    
                }
                .update, .delete {
                    background-color: green;
                    color: white;
                    border: 0;
                    outline: none;
                    border-radius: 5px;
                    height: 23px;
                    width: 80px;
                    font-weight: bold;
                    cursor: pointer; 
                }
                .delete {
                    margin-top: 10px;
                    background-color: red;
                }
            </style>
        </head>
    <body>
        <h4 align="center"><mark>Displaying Player Registrations</mark></h4> <br>
        <div class="table_container">
            <table border="2" cellspacing="5">
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Duration</th>
                    <th>Category</th>
                    <th>Player Name</th>
                    <th>Father's Name</th>
                    <th>Mother's Name</th>
                    <th>Nationality</th>
                    <th>DOB</th>
                    <th>Gender</th>
                    <th>Guardian's Number</th>
                    <th>Landline Number</th>
                    <th>Email ID</th>
                    <th>Height</th>
                    <th>Weight</th>
                    <th>Address</th>
                    <th>Size</th>
                    <th>Level</th>
                    <th>Arm</th>
                    <th>Bowler Type</th>
                    <th>WK</th>
                    <th>Batting</th>
                    <th>Preference</th>
                    <th>Captaincy Experience</th>
                    <th>Assigned Coach</th>
                    <th>Coach Slots Left</th>
                    <th>Operations</th>
                </tr>
                <?php
                while ($result = mysqli_fetch_assoc($data)) {
                    $coach_id = $result['coach_id'];
                    $slots_left = isset($coach_slots[$coach_id]) ? $coach_slots[$coach_id] : 0; // Get slots left, default to 0 if not found
                    echo "<tr>
                            <td>".$result['player_id']."</td>
                            <td><img src='../".$result['user_img']."' height='100px' width='100px' alt='Photo'></td>
                            <td>".$result['duration']."</td>
                            <td>".$result['category']."</td>
                            <td>".$result['pname']."</td>
                            <td>".$result['fname']."</td>
                            <td>".$result['mname']."</td>
                            <td>".$result['nationality']."</td>
                            <td>".$result['dob']."</td>
                            <td>".$result['sex']."</td>
                            <td>".$result['guardian_no']."</td>
                            <td>".$result['residence_no']."</td>
                            <td>".$result['email_id']."</td>
                            <td>".$result['height']."</td>
                            <td>".$result['weight']."</td>
                            <td>".$result['address']."</td>
                            <td>".$result['size']."</td>
                            <td>".$result['level']."</td>
                            <td>".$result['arm']."</td>
                            <td>".$result['bowler_type']."</td>
                            <td>".$result['wk']."</td>
                            <td>".$result['batting']."</td>
                            <td>".$result['preference']."</td>
                            <td>".$result['captain_exp']."</td>
                            <td>".$result['coach_name']."</td>
                            <td>".$slots_left." slots left</td>
                            <td>
                                <a href='../update_player_registration.php?id=$result[player_id]'><input type='submit' value='Update' class='update'></a>
                                <a href='../delete_player.php?id=$result[player_id]'><input type='submit' value='Delete' class='delete' onclick='return diwas()'></a>
                            </td>
                        </tr>";
                }
                
                ?>
            </table>
        </div>
    </body>
    </html>

<?php
} else {
    echo "No records found";
}
?>

<script>
    function diwas() {
        return confirm('Are you sure you want to delete this record?');
    }
</script>
</body>
</html>
