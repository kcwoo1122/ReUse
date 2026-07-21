<?php
session_start();
require_once 'dbconn.php';   // same-folder connection
$username = $_SESSION['name']  ?? 'Guest';
$isAuth   = isset($_SESSION['user_id']);  

$query = "SELECT bt.title, u.name, bt.created_at 
            FROM board_items bt 
            JOIN users u ON bt.user_id = u.id
            ORDER BY bt.created_at DESC";

$results = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Confirmation</title>
    <link rel="stylesheet" href="dono_coor.css">
</head>
<body>
<header class="top-bar">
    <a href="" class="logo">[Re:Use]</a>
    <nav>
        <a href="dono_coor_homepage.php">Home</a>
        <a href="inbox.php">Inbox</a>
        <a href="contactUs.php">Contact Us</a>
        <?php if ($isAuth): ?>
            <a href="login.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="signin-btn">Sign in</a>
        <?php endif; ?>
    </nav>
</header>
<h1 class ='welcome-donation'>Donation log</h1>        
<table class = 'logs_table'>
    <?php
    if (mysqli_num_rows($results) > 0){
    ?>
    <th class = 'logs_table_th'>Donor Name</th>
    <th class = 'logs_table_th'>Item Donated</th>
    <th class = 'logs_table_th'>Date</th>
    <tr>
        <td>
            <?php
                while($row = mysqli_fetch_assoc($results)){
                    $title = htmlspecialchars($row['title']);
                    $name = htmlspecialchars($row['name']);
                    $date = htmlspecialchars($row['created_at'],ENT_QUOTES); //use htmlspecialchars to prevent breaking JavaScript
                    
                    $niceDate = date("M j, Y", strtotime($date));
                    
                    echo "<tr>";
                    echo "<td class = 'logs_table_td'>" . $name . "</td>";
                    echo "<td class = 'logs_table_td'>" . $title . "</td>";
                    echo "<td class = 'logs_table_td'>" . $niceDate . "</td>";
                    echo "</tr>";
                }
            ?>
        </td>
    </tr>
    <?php
    }else{
        echo "<tr>";
        echo "<td class = 'logs_table_th'>No logs right now</td>";
        echo "</tr>";
    }
    ?>
</table>
</body>


