<?php
session_start();
require_once 'dbconn.php';   // same-folder connection
$username = $_SESSION['name']  ?? 'Guest';
$isAuth   = isset($_SESSION['user_id']);  

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['publish_btn']) ) {
    
    $targetClaimId = $_POST['claim_id']; //get id from the hidden input field
    $targetEmail = $_POST['user_email']; //get email from the hidden input field

    if ($targetClaimId){
        $updateSql = "UPDATE item_claims SET status = 'claimed' where id = ?";

        $statement = mysqli_prepare($conn,$updateSql);

        if($statement){
            
            mysqli_stmt_bind_param($statement,"i",$targetClaimId);

            mysqli_stmt_execute($statement);
            mysqli_stmt_close($statement);

            $to = $targetEmail;
            $subject = 'Item Claim Confirmation';
            $message = '<html>
                            <head>
                                <title>Item Claim Confirmation</title>
                            <head>
                            <body>
                                <p>Hello</p>
                                <p>Your item claim has been approved. Please kindly come to our center to collect your item.</p>
                                <p>Thanks, <br>[Re:Use Admin]</p>
                            </body>
                        </html>';
            $headers = "MIME-Version: 1.0"."\r\n"; //MIME = Multipurpose Internet Mail Extensions,to specify the nature and format of data being sent over the internet
            $headers .= "Content-type: text/html;charset=UTF-8"."\r\n";
            $headers .= "From: Re:Use Admin <xunlim372@gmail.com>";

            if(@mail($to, $subject, $message, $headers)){
                echo "<script>alert('Confirmation email sent to $targetEmail');</script>";
            }else{
                echo "<script>alert('Database updated, but email failed. Server might not be adjusted for mail().');</script>";
            }
        }
    }
}

$query = "SELECT i.id AS claim_id, u.email, bt.title, bt.image_path, bt.item_description  
        FROM item_claims i 
        JOIN users u ON i.user_id = u.id 
        JOIN board_items bt ON i.item_id = bt.id
        WHERE i.status = 'pending'";

$results = mysqli_query($conn,$query); 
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
    <a href="dono_coor_homepage.php" class="logo">[Re:Use]</a>
    <nav>
        <a href="dono_coor_homepage.php">Home</a>
        <a href="#">Inbox</a>
        <a href="#">Contact Us</a>
        <?php if ($isAuth): ?>
            <a href="login.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="signin-btn">Sign in</a>
        <?php endif; ?>
    </nav>
</header>
<div class = "email_confirmation_page">
    <h1 class='welcome-rule'>Email Confirmation</h1>
    <div class = "email-table">
        <table>
            <tr>
                <th>Emails</th>
            </tr>
            <?php 
            if (mysqli_num_rows($results) > 0){
                while ($row = mysqli_fetch_assoc($results)) //Keep fetching the next row of data until none left
                {
                $title = $row['title'];
                $claim_id = $row['claim_id'];
                $email = $row['email'];
                $rawPath    = '../bulletinBoard/images/'.$row['image_path'];

                $cleanPath = str_replace('\\','/',$rawPath); //replace backslashes with forward slashes
                $fullPath = htmlspecialchars($cleanPath,ENT_QUOTES); //use htmlspecialchars to prevent breaking JavaScript
                $desc = htmlspecialchars($row['item_description'],ENT_QUOTES); //use htmlspecialchars to prevent breaking JavaScript

                echo "<tr class='selectable-row' data-id='$claim_id' onclick='selectRow(this, $claim_id, \"$email\", \"$fullPath\", \"$desc\",\"$title\")'>";
                echo "<td class = 'email_data'>" . $email . "</td>"; 
                echo "</tr>";
                }
            }else{
                echo "<tr class='selectable-row-non-clickable'>";
                echo "<td class = 'email_data'>No emails right now</td>";
                echo "</tr>";
            }
                
            ?>
        </table>
    </div>
    <div class = "item_description">
        <img id = "display_image" src="" alt="" class = "displayed_image">
        <h2 id = "title">Select an email to view title</h2>
        <h3 id = "item_description">Select an email to view details</h3>
    </div>
    <form method = "POST" action="" onsubmit = "return checkSelection()">
        <input type="hidden" name="claim_id" id="claim_id" required>
        <input type="hidden" name="user_email" id="user_email" required>
        <input type="submit" name="publish_btn" value="Send Email" class="publish_confirmation_btn">
    </form>
</div>    
</body>
</html>
<script src="email_confirmation.js"></script>
<script src="../bulletinBoard/checkSelection.js"></script>

