<?php
session_start();
$username = 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Page</title>
    <style>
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

        /* ===== CENTERED NAV BAR ===== */
        .main-nav {
            display: flex;
            justify-content: center;
            gap: 30px;
            padding: 12px 20px;
            background-color: #fff;
            border-bottom: 1px solid #ddd;
        }
        .main-nav a {
            text-decoration: none;
            color: #333;
        }

        .welcome {
            text-align: center;
            padding: 20px;
            font-size: 1.5em;
            font-weight: bold;
        }

        .grid-menu {
            padding: 0 20px;
            max-width: 600px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .action-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 12px;
        }

        .tile {
            background-color: #d4edda;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            color: #155724;
            font-weight: bold;
            transition: background-color 0.2s;
            flex: 1 1 calc(50% - 6px);
            min-width: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .tile:hover {
            background-color: #c3e6cb;
        }

        .action-row.single {
            justify-content: center;
        }
        .action-row.single .tile {
            flex: 0 0 auto;
            width: auto;
            max-width: 300px;
        }
    </style>
</head>
<body>

<!-- ===== TOP BAR ===== -->
<header class="top-bar">
    <a href="guest.php" class="logo">[Re:Use]</a>
    <a href="login.php" class="signin-btn">Sign in</a>
</header>

<!-- ===== CENTERED NAV BAR ===== -->
<nav class="main-nav">
    <a href="guest.php">Home</a>
    <a href="#">Inbox</a>
    <a href="#">Contact Us</a>
</nav>

<!-- ===== WELCOME BANNER ===== -->
<section class="welcome">Welcome <strong><?php echo htmlspecialchars($username); ?></strong>!</section>

<!-- ===== GRID MENU ===== -->
<div class="grid-menu">
    <div class="action-row single">
        <a href="#" class="tile">Rule Lookup</a>
    </div>
    <div class="action-row">
        <a href="#" class="tile">Join Eco-Challenge</a>
        <a href="#" class="tile">Workshops</a>
    </div>
    <div class="action-row">
        <a href="#" class="tile">Recycling Quiz</a>
    </div>
</div>

</body>
</html>