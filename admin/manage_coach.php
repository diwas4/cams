<?php
include('security.php');
include ('includes/header.php');
include ('includes/navbar.php');
?>
<?php
include('database/dbconfig.php');
$result = mysqli_query($connection, "SELECT * FROM coaches");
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
        table{
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;    
        }
        .update, .delete{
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
        .delete{
            margin-top: 10px;
            background-color: red;
        }
            </style>
        </head>
<h2>Manage Coaches</h2>
<div class="table_container">
<table border="1">
    <tr>
        <th>Photo</th>
        <th>Name</th>
        <th>Experience</th>
        <th>Specialization</th>
        <th>Achievements</th>
        <th>Contact</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>
    <?php
        $query = "SELECT * FROM coaches";
        $result = mysqli_query($connection, $query);

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td><img src='../" . $row['photo'] . "' width='80' height='80'></td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['experience'] . "</td>";
            echo "<td>" . $row['specialization'] . "</td>";
            echo "<td>" . nl2br($row['achievements']) . "</td>";
            echo "<td>" . $row['contact'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>
                    <a href='edit_coach.php?id=" . $row['id'] . "'><input type='submit' value='Update' 
            class='update'></a> | 
                    <a href='delete_coach.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")'>
                    <input type='submit' value='Delete' 
                class='delete'></a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
    
<?php 
include ('includes/scripts.php');
include ('includes/footer.php'); 
?>
