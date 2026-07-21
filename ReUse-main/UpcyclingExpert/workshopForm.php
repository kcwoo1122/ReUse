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

        /* ===== WORKSHOP FORM LAYOUT (WIREFRAME EXACT) ===== */
        .workshop-form {
            margin: 40px auto 20px;
            padding: 20px;
            width: 90%;
            max-width: 600px;
            background-color: #fff;
            text-align: center;
        }

        .form-title {
            font-size: 1.8em;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .form-field {
            width: 100%;
            padding: 12px 16px;
            margin-bottom: 12px;
            background-color: #d4edda;
            border: none;
            border-radius: 6px;
            text-align: left;
            font-size: 1em;
            font-weight: bold;
            color: #155724;
        }

        .submit-btn {
            margin-top: 20px;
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
        .submit-btn:hover {
            background-color: #c3e6cb;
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
        <a href="upcycleExpert.php">Home</a>
        <a href="#">Inbox</a>
        <a href="#">Contact Us</a>
        <?php if ($isAuth): ?>
            <a href="login.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="signin-btn">Sign in</a>
        <?php endif; ?>
    </nav>
</header>

<!-- ===== WORKSHOP FORM (WIREFRAME EXACT) ===== -->
<div class="workshop-form">
    <h2 class="form-title">Workshop Form</h2>
    <input type="text" class="form-field" placeholder="Workshop Title" />
    <input type="text" class="form-field" placeholder="Date & Time" />
    <input type="text" class="form-field" placeholder="Location" />
    <input type="text" class="form-field" placeholder="Description" />
    <button class="submit-btn">Submit</button>
</div>

<!-- ===== SHOW AUTH-ONLY ELEMENTS IF LOGGED IN ===== -->
<script>
<?php if ($isAuth): ?>
document.querySelectorAll('[data-visible="auth"]').forEach(el => el.style.display = 'flex');
<?php endif; ?>
</script>

</body>
</html>