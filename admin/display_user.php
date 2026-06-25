<html>
    <head>
        <title>Display</title>
        <style>
            body{
                background: #D071f9;
            }
            table{
                background-color:rgb(79, 205, 236);
                border-collapse: collapse;
                border-spacing: 0;
                width: 85%;
                border: 1px solid black;
            }
            th, td{
                border: 1px solid black;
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
                background-color: red;
            }
        </style>
    </head>


<?php
include('security.php');
include('includes/header.php');
include('includes/navbar.php');
?>
<?php
include("../conn.php");
error_reporting(0);

$query = "SELECT * FROM registration";
$data = mysqli_query($conn, $query);

$total = mysqli_num_rows($data);

if($total != 0)
{
    ?>

    <h4 align="center"><mark>Displaying User Records</mark></h4><br>
    <center>
        <table style="border-collapse: collapse;"
        cellspacing = "7" width="85%">
            <tr>
                <th width="5%">ID</th>
                <th width="20%">Full Name</th>
                <th width="10%">Username</th>
                <th width="10%">Mobile Number</th>
                <th width="20%">Email</th>
                <th width="20%">Operations</th>
            </tr>

    <?php
    while ($result = mysqli_fetch_assoc($data))
    {
        echo "<tr>
            <td>".$result['id']."</td>
            <td>".$result['full_name']."</td>
            <td>".$result['username']."</td>
            <td>".$result['mbl_number']."</td>
            <td>".$result['email']."</td>
            <td><a href='../update_design.php?id=$result[id]'><input type='submit' value='Update' class='update'></a>

            <a href='../delete_user.php?id=$result[id]'><input type='submit' value='Delete' class='delete' onclick='return diwas()'></a></td>
        </tr>";
    }
}
else
{
    echo "No records found";
}
?>

<?php
include('includes/scripts.php');
include('includes/footer.php');
?>

</table>
</center>
<script>
    function diwas()
    {
        return confirm('Are you sure you want to delete this record?');
    }
</script>
