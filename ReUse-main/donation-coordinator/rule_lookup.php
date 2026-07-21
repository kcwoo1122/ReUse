  <?php
session_start();
require_once 'dbconn.php';   // same-folder connection
$username = $_SESSION['name']  ?? 'Guest';
$isAuth   = isset($_SESSION['user_id']);  

$sql = "SELECT * FROM rules";

$result = mysqli_query($conn, $sql);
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
        <a href="../login+register/redirect.php">Home</a>
        <a href="inbox.php">Inbox</a>
        <a href="contactUs.php">Contact Us</a>
        <?php if ($isAuth): ?>
            <a href="login.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="signin-btn">Sign in</a>
        <?php endif; ?>
    </nav>
</header>
<h1 class='welcome-rule'>Rule Lookup</h1>
<hr class = 'line_rl'>
    <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<p class='rule_p'>-Rule " . $row["id"] . ": " . $row["description"] . "</p>";
            }
        } else {
            echo "<p class='rule_p'>No rules found in the database.</p>";
        }
    ?>
<hr class = 'line_rl2'>
</body>


