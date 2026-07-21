<?php
session_start();
require_once 'dbconn.php';   // same-folder connection
$username = $_SESSION['name']  ?? 'Guest';
$isAuth   = isset($_SESSION['user_id']);  
include 'header.php';
?>

<main>
    <h1 class="welcome-text">Welcome [Manager]!</h1>

    <div class="dashboard-grid">
        <a href="manage_rules.php" class="card">
            <h2>Update Campus Rules</h2>
        </a>

        <a href="issue_alert.php" class="card">
            <h2>Issue Campus-Wide Alerts</h2>
        </a>
    </div>
</main>

</body>
</html>