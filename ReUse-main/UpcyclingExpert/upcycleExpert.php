<?php
require_once 'dbconn.php';   // same-folder connection
session_start();
$username = $_SESSION['name']  ?? 'Guest';
$isAuth   = isset($_SESSION['id']);  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Page</title>
    <style>
        /* ===== RESET & BASE STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #fff;
        }

        /* ===== TOP BAR ===== */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            background-color: #fff;
            border-bottom: 1px solid #ddd;
        }
        .top-bar .logo {
            font-weight: bold;
            font-size: 1.2em;
            text-decoration: none;
            color: #333;
        }
        .top-bar a {
            text-decoration: none;
            color: #333;
            margin-left: 20px;
        }

        /* ===== WELCOME BANNER ===== */
        .welcome {
            text-align: center;
            padding: 20px;
            font-size: 1.5em;
            font-weight: bold;
        }

        /* ===== ACTION CARDS LAYOUT (WIREFRAME EXACT) ===== */
        .action-cards {
            padding: 0 20px;
            max-width: 600px;
            margin: 0 auto;
        }

        .action-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 12px;
        }

        .action-card {
            background-color: #d4edda; /* Light green */
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            color: #155724;
            font-weight: bold;
            transition: background-color 0.2s;
            flex: 1 1 calc(50% - 6px);
            min-width: 120px;

            /* ✅ PERFECT CENTERING INSIDE BOX */
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .action-card:hover {
            background-color: #c3e6cb;
        }

        /* First row: single centered card */
        .action-row.single {
            justify-content: center;
        }
        .action-row.single .action-card {
            flex: 0 0 auto;
            width: auto;
            max-width: 300px;
        }

        /* ===== FULL WIDTH SECTIONS (GREY, INTERACTABLE) ===== */
        .content-section {
            margin: 20px auto;
            padding: 20px;
            width: 90%;
            max-width: 600px;
            background-color: #d4edda; /* Soft grey */
            border: 2px solid #d4edda;
            text-align: center;
            font-size: 1.3em;
            font-weight: bold;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }
        .content-section:hover {
            opacity: 0.9;
        }

        /* ===== HIDE AUTH-ONLY BY DEFAULT ===== */
        [data-visible="auth"] {
            display: none;
        }

        /* ===== NEW: DIVIDER LINE BELOW ACTION CARDS ===== */
        .divider {
            margin: 20px auto;
            width: 90%;
            max-width: 600px;
            height: 2px;
            background-color: #999;
        }

        /* ===== NEW: HOST CAMPUS WORKSHOPS BANNER (INTERACTABLE) ===== */
        .workshop-banner {
            margin: 0 auto 20px;
            padding: 12px 20px;
            width: 90%;
            max-width: 600px;
            background-color: #d4edda;
            border: 2px solid #d4edda;
            text-align: center;
            font-size: 1.3em;
            font-weight: bold;
            cursor: pointer; /* Now interactable */
            text-decoration: none;
            color: inherit;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .workshop-banner:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<!-- ===== TOP BAR ===== -->
<header class="top-bar">
    <a href="upcycleExpert.php" class="logo">[Re:Use]</a>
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

<!-- ===== WELCOME BANNER ===== -->
<section class="welcome">
    Welcome <strong><?php echo htmlspecialchars($username); ?></strong>!
</section>

<!-- ===== ACTION CARDS (WIREFRAME LAYOUT) ===== -->
<div class="action-cards">

    <!-- Row 1: Rule Lookup (centered single card) -->
    <div class="action-row single">
        <a href="../donation-coordinator/rule_lookup.php" class="action-card">Rule Lookup</a>
    </div>

    <!-- Row 2: Join Eco-Challenge + Workshops -->
    <div class="action-row">
        <a href="../ecoChallenge/ecoChallenge.php" class="action-card">Join Eco-Challenge</a>
        <a href="../join-workshop/index.php" class="action-card">Workshops</a>
    </div>

    <!-- Row 3: Recycling Quiz + Pledge Wall -->
    <div class="action-row">
        <a href="../recycleQuiz/recyclingQuiz.php" class="action-card">Recycling Quiz</a>
        <a href="../pledgewall/pledge_wall.php" class="action-card">Pledge Wall</a>
    </div>

</div>

<!-- ===== NEW: DIVIDER LINE ===== -->
<div class="divider"></div>

<!-- ===== NEW: WORKSHOP BANNER (INTERACTABLE) ===== -->
<a href="workshopForm.php" class="workshop-banner">
    Host Campus Workshops
</a>


<!-- ===== CONTENT SECTIONS (GREY, INTERACTABLE) ===== -->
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