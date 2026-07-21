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

        /* ===== QUIZ CARD LAYOUT (WIREFRAME EXACT) ===== */
        .quiz-card-container {
            margin: 40px auto;
            padding: 20px;
            width: 90%;
            max-width: 600px;
            text-align: center;
        }

        .quiz-card {
            background-color: #d4edda;
            border: 2px solid #999;
            padding: 20px;
            text-align: center;
        }

        .quiz-title {
            font-size: 1.5em;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .quiz-description {
            margin-bottom: 20px;
            font-size: 1em;
        }

        .start-btn {
            padding: 12px 32px;
            background-color: #fff;
            border: 2px solid #999;
            border-radius: 6px;
            font-size: 1em;
            font-weight: bold;
            color: #333;
            cursor: pointer;
            transition: background-color 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .start-btn:hover {
            background-color: #f8f9fa;
        }

        /* ===== HIDE AUTH-ONLY BY DEFAULT ===== */
        [data-visible="auth"] {
            display: none;
        }
    </style>
</head>
<body>

<!-- ===== TOP BAR ===== -->
<header class="top-bar">
    <a href="upcycleExpert.php" class="logo">[Re:Use]</a>
    <nav>
        <a href="../login+register/redirect.php">Home</a>
        <a href="#">Inbox</a>
        <a href="#">Contact Us</a>
        <?php if ($isAuth): ?>
            <a href="login.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="signin-btn">Sign in</a>
        <?php endif; ?>
    </nav>
</header>

<!-- ===== RECYCLING QUIZ CARD (WIREFRAME EXACT) ===== -->
<div class="quiz-card-container">
    <div class="quiz-card">
        <h2 class="quiz-title">Recycling Knowledge Quiz</h2>
        <p class="quiz-description">Test Your Knowledge!</p>
        <a href="recyclingQuizQuestion.php" class="start-btn">Start Quiz</a>
    </div>
</div>

<!-- ===== SHOW AUTH-ONLY ELEMENTS IF LOGGED IN ===== -->
<script>
<?php if ($isAuth): ?>
document.querySelectorAll('[data-visible="auth"]').forEach(el => el.style.display = 'flex');
<?php endif; ?>
</script>

</body>
</html>