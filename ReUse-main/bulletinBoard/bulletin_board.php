<?php
session_start();
require_once 'dbconn.php';   // same-folder connection
$username = $_SESSION['name']  ?? 'Guest';
$isAuth   = isset($_SESSION['user_id']);  

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['claim-btn'])){
    
    $claimedItemId = $_POST['item_id'];
    $userId = $_SESSION['user_id'] ?? null; //to get the userID of this session

    if($userId){
  
        mysqli_begin_transaction($conn); //start the transaction

        $all_queries_ok = true; //use this as a standard
        $error_message = "";

        $updateItemsSQL = "UPDATE board_items SET status = 'claimed' WHERE id = ?";
        $statement1 = mysqli_prepare($conn, $updateItemsSQL); //prepare the $updateItemsSQL for execution through $conn using var $statement1

        if($statement1){ //check if the $statement1 exists
            mysqli_stmt_bind_param($statement1,"i",$claimedItemId); //bind the i (integer) with $claimedItemId in the $statement1 
            if (!mysqli_stmt_execute($statement1)){ //if $statement1 fails to execute
                $all_queries_ok = false; //set the $all_queries_ok to false
                $error_message = "Failed to update item status"; //show error message
            }
            mysqli_stmt_close($statement1); //close the prepared statement
        }else{
            $all_queries_ok = false; //if $statement1 does not exists, the $all_queries_ok is set to false
            $error_message = "Failed to prepare item update";
        }
        
        if($all_queries_ok){
            $updateItemClaimsSQL = "INSERT INTO item_claims (item_id, user_id, status, created_at) VALUES (?,?,'pending',NOW())";
            $statement2 = mysqli_prepare($conn, $updateItemClaimsSQL); //prepares the $updateItemClaimsSQL for execution through $conn using var $statement2
            if($statement2){
                mysqli_stmt_bind_param($statement2,"ii",$claimedItemId,$userId); 
                if(!mysqli_stmt_execute($statement2)){  //if $statement2 fails to execute
                    $all_queries_ok = false; //all_queries_ok sets to false
                }
                mysqli_stmt_close($statement2); //close the prepared $statement2
            }else{
                $all_queries_ok = false;
                $error_message = "Failed to prepare claim insert";
            }
        }
        
        if($all_queries_ok){
            mysqli_commit($conn); //Changes are made when all queries are ok
            echo "<script>
                    alert('Item claimed successfully! Wait for confirmation email. Thank you!');
                    window.location.href = 'bulletin_board.php';
                  </script>";
            // header("Location: ".$_SERVER['PHP_SELF']);
            exit();
        } else{
            mysqli_rollback($conn); //undo all changes made in the uncommited transaction
            echo "Error claiming item: ".$error_message;
        }
    }else{
        echo "<script>alert('You must be logged in to claim an item.');</script>";
    }
}


$query = "SELECT bt.id, bt.title, bt.item_description, bt.status, bt.image_path 
        FROM board_items bt 
        WHERE status = 'claimable'";

$results = mysqli_query($conn, $query); 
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
    <a href="" class="logo">[Re:Use]</a>
    <nav>
        <a href="../login+register/redirect.php">Home</a>
        <a href="../utilityManager_role/inbox.php">Inbox</a>
        <a href="../contactUs/contactUs.php">Contact Us</a>
        <?php if ($isAuth): ?>
            <a href="../login+register/login.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="signin-btn">Sign in</a>
        <?php endif; ?>
    </nav>
</header>

<h1 class='welcome-bulletin'>Bulletin Board</h1>

<div class='post_and_view'>

    <a href = "bulletin_board.php" class='nav-btn active'>view items</a>
    <a href = "post_items.php" class="nav-btn">post items</a>

</div>

<div class="bulletin-board">
    <?php 
    if (mysqli_num_rows($results)>0){
        while ($row = mysqli_fetch_assoc($results)){
        
            $id = $row['id'];
            $desc = $row['item_description'];
            //$representing_name = condition ? if true : if false || ?htmlspecialchars: to convert special characters (<,>,&) into harmless html enitities
            $item_name = isset($row['title']) ?htmlspecialchars($row['title']) : 'Item Name';
            $status = isset($row['status']) ?htmlspecialchars($row['status']) : 'Status N/A';

            $rawPath = 'images/'.$row['image_path'];
            $cleanPath = str_replace('\\','/',$rawPath);
            $fullPath = htmlspecialchars($cleanPath, ENT_QUOTES);
        ?>
            <div class = "item-card-viewitems">
                <div class = "card-image">
                    <img src = "<?php echo $fullPath; ?>" alt = "<?php echo $item_name; ?>">
                </div>

                <div class = "card-details">
                    <h3><?php echo $item_name; ?></h3>
                    <p>Description: <?php echo htmlspecialchars($desc);?></p>
                    <p>Status: <?php echo $status;?></p>
                </div>
                
                <button class = "confirm-btn">Claim Item</button>

                <dialog class = "item-modal">
                    <form action = "" method = "POST">
                        <h1>Do you want to claim this item?</h1>
                        <input type = "hidden" name = "item_id" value = "<?php echo $id; ?>">
                        <button type = "submit" class = "claimandcancel-btn" name = "claim-btn">Yes</button>
                        <button type = "submit" class = "claimandcancel-btn" formmethod="dialog">No</button>
                    </form>
                </dialog>
            </div>
        <?php
        }
    }else{
        ?>
        <div class = "no-items-message">
            <h1> No items currently </h1>
            <p> Come back later! </p>
        </div>
    <?php
    }
    ?>
    
</div>
</body>
</html>

<script src='claim-item-modal.js'></script>
