<?php
session_start();
require_once 'dbconn.php';   // same-folder connection
require_once 'upload_image.php';
$username = $_SESSION['name']  ?? 'Guest';
$isAuth   = isset($_SESSION['user_id']);  

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])){

    $itemtitle = $_POST['item-name'];
    $itemdescription = $_POST['item-description'];
    $userID = $_SESSION['user_id'] ?? null;

    if (empty($itemtitle) && empty($itemdescription)){
        echo"<script>alert('Please enter all details before submitting');</script>";
    }
    elseif($userID){
        $uploadImage = uploadImage($_FILES['fileToUpload']); //send the image file posted to upload_image to check for errors

        if(isset($uploadImage['success'])){ 
            $fileName = $uploadImage['success']; 
            $updateBoardItems = "INSERT INTO board_items (user_id, title, item_description, status, created_at, image_path) 
            VALUES (?, ?, ?, 'claimable', NOW(), ?)";
            $statement = mysqli_prepare($conn, $updateBoardItems);
            mysqli_stmt_bind_param($statement,"isss",$userID,$itemtitle,$itemdescription,$fileName);
            mysqli_stmt_execute($statement);
            mysqli_stmt_close($statement);
            echo "<script>alert('Item posted successfully. Thank you'); window.location.href='bulletin_board.php';</script>";
           }else{
        $errmessage = $uploadImage['error']; //get error message from upload_image.php
        echo "<script>alert('$errmessage');</script>"; //show error message
        }
    }else{
        echo"<script>alert('Please login to post items');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletin Board</title>
    <link rel="stylesheet" href="bulletin_board.css">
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

<h1 class='welcome-bulletin'>Bulletin Board</h1>

<div class='post_and_view'>

    <a href = "bulletin_board.php" class = 'nav-btn'>view items</a>
    <a href = "post_items.php" class = 'nav-btn active'>post items</a>

</div>

<div class="bulletin-board">
    <div>
        <form method = 'POST' action='' enctype = "multipart/form-data" class = "item-card-postitems">
            <h3>Select Image to Upload.</h3>
            <input type = "file" name = "fileToUpload" id = "fileToUpload" hidden="hidden" accept = "image/*" onchange = "previewImage(event)">
            <label for = "fileToUpload" id="uploadLabel" class="uploadImage-btn">Select Image</label>
            <img id = 'preview' src = '#' alt = 'Image Preview' class = "preview-image" onclick="document.getElementById('fileToUpload').click()" style='cursor'>           
            <label class='text'>Title:</label> <input type="text" name="item-name" id="item_title">
            <br>
            <label class='text'>Description:</label> <input type="text" name="item-description" id="item_description"> 
            <br>
            <input type = "submit" value = "Upload Item" name = "submit" class = 'submit-item-btn'> 
    </div>
    
    
</div>
</body>
</html>
<script src='preview_image.js'></script>