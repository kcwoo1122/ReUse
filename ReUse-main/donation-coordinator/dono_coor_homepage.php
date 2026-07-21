<?php
session_start();
require_once 'dbconn.php';   // same-folder connection
$username = $_SESSION['name']  ?? 'Guest';
$isAuth   = isset($_SESSION['user_id']);  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Page</title>
    <link rel="stylesheet" href="dono_coor.css">
</head>
<body>

<!-- ===== TOP BAR ===== -->
<header class="top-bar">
    <a href="dono_coor_homepage.php" class="logo">[Re:Use]</a>
    <nav>
        <a href="dono_coor_homepage.php">Home</a>
        <a href="../utilityManager_role/inbox.php">Inbox</a>
        <a href="../contactUs/contactUs.php">Contact Us</a>
        <?php if ($isAuth): ?>
            <a href="../login+register/login.php">Logout</a>
        <?php else: ?>
            <a href="../User + login/login.php" class="signin-btn">Sign in</a>
        <?php endif; ?>
    </nav>
</header>

<!-- ===== WELCOME BANNER ===== -->
<section class="welcome">
    Welcome <strong><?php echo htmlspecialchars($username); ?></strong>!
</section>

<!-- ===== ACTION CARDS (WIREFRAME LAYOUT) ===== -->
<div class="action-cards">

    <!-- Row 1: Rule Lookup (centered single card) -->
    <div class="action-row single">
        <a href="rule_lookup.php" class="action-card">Rule Lookup</a>
    </div>

    <!-- Row 2: Join Eco-Challenge + Workshops -->
    <div class="action-row">
        <a href="../ecoChallenge/ecoChallenge.php" class="action-card">Join Eco-Challenge</a>
        <a href="../join-workshop/index.php" class="action-card">Workshops</a>
    </div>

    <!-- Row 3: Recycling Quiz + Pledge Wall -->
    <div class="action-row">
        <a href="../recycleQuiz/recyclingQuiz.php" class="action-card">Recycling Quiz</a>
        <a href="../pledgewall/pledge_wall.php" class="action-card" data-visible="auth">Pledge Wall</a>
    </div>

</div>

<!-- ===== NEW: DIVIDER LINE ===== -->
<div class="divider"></div>

<!-- ===== CONTENT SECTIONS (GREY, INTERACTABLE) ===== -->
<a href='email_confirmation.php' class="content-section-1" id="email-confirmation">
    Email Confirmation
</a>
<a href='donation_logs.php' class="content-section-1" id="donation-logs">
    Donation Logs
</a>
<a href="../bulletinBoard/bulletin_board.php" class="content-section">
    Bulletin Board
</a>

<a href="../BA-showcase-wall/index.php" class="content-section">
    Before & After<br>Showcase Wall
</a>

<!-- ===== SHOW AUTH-ONLY ELEMENTS IF LOGGED IN ===== -->
<script>
<?php if ($isAuth): ?>
document.querySelectorAll('[data-visible="auth"]').forEach(el => el.style.display = 'flex');
<?php endif; ?>
</script>

</body>

</html>
