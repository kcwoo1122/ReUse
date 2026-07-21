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

        /* ===== ECO CHALLENGE LAYOUT (WIREFRAME EXACT) ===== */
        .eco-challenge-container {
            margin: 40px auto;
            padding: 20px;
            width: 90%;
            max-width: 600px;
            text-align: center;
        }

        .challenge-title {
            font-size: 2em;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .challenge-image-placeholder {
            width: 100%;
            height: 200px;
            background-color: #d4edda;
            border: 2px solid #999;
            position: relative;
            margin-bottom: 20px;
        }
        .challenge-image-placeholder::before {
            content: " ";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80%;
            height: 80%;
            border: 2px solid #999;
            transform: rotate(45deg);
        }
        .challenge-image-placeholder::after {
            content: " ";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(135deg);
            width: 80%;
            height: 80%;
            border: 2px solid #999;
        }

        .challenge-subtitle {
            font-size: 1.3em;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .challenge-description {
            margin-bottom: 20px;
            line-height: 1.4;
        }

        .join-btn {
            padding: 12px 32px;
            background-color: #d4edda;
            border: none;
            border-radius: 6px;
            font-size: 1em;
            font-weight: bold;
            color: #155724;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .join-btn:hover {
            background-color: #c3e6cb;
        }

        /* ===== HIDE AUTH-ONLY BY DEFAULT ===== */
        [data-visible="auth"] {
            display: none;
        }

        ..challenge-image {
            width: 100%;
            max-height: 200px;
            object-fit: contain;
            object-position: center;
            border: 1px solid #999;
            border-radius: 6px;
            background-color: #d4edda;
            margin-bottom: 20px;
            border-radius: 6px;
            display: block;
        }

        .join-btn-link {
            padding: 12px 32px;
            background-color: #d4edda;
            border: none;
            border-radius: 6px;
            font-size: 1em;
            font-weight: bold;
            color: #155724 !important;
            cursor: pointer;
            transition: background-color 0.2s;
            text-decoration: none;
            display: inline-block; 
        }
.join-btn-link:hover {
    background-color: #c3e6cb;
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

<!-- ===== ECO CHALLENGE PAGE (WIREFRAME EXACT) ===== -->
<div class="eco-challenge-container">
    <h1 class="challenge-title">Eco Challenge</h1>
    <img src="waterbottle.png" alt="Eco Challenge Banner" class="challenge-image">
    <div class="challenge-subtitle">October Challenge</div>
    <div class="challenge-description">Drink Lots of Water!</div>
    <a href="submissionsForm.php" class="join-btn-link">Join Challenge</a>
</div>
<!-- ===== SHOW AUTH-ONLY ELEMENTS IF LOGGED IN ===== -->
<script>
<?php if ($isAuth): ?>
document.querySelectorAll('[data-visible="auth"]').forEach(el => el.style.display = 'flex');
<?php endif; ?>
</script>

</body>
</html>
