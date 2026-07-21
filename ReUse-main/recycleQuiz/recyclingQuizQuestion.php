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
            background-color: #fff; /* ✅ Removed light green — now white */
            padding: 12px 20px;
            border: 1px solid #ddd; /* Added subtle border for definition */
            border-radius: 8px;
            text-decoration: none;
            color: #333;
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
            background-color: #f8f9fa; /* Light hover */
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

        /* ===== FULL WIDTH SECTIONS (REMOVED GREY — NOW WHITE WITH BORDER) ===== */
        .content-section {
            margin: 20px auto;
            padding: 20px;
            width: 90%;
            max-width: 600px;
            background-color: #fff; /* ✅ Removed grey — now white */
            border: 1px solid #ddd;
            text-align: center;
            font-size: 1.3em;
            font-weight: bold;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            color: #333;
        }
        .content-section:hover {
            background-color: #f8f9fa;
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
            height: 1px;
            background-color: #ddd; /* Lighter divider */
        }

        /* ===== NEW: HOST CAMPUS WORKSHOPS BANNER (INTERACTABLE) ===== */
        .workshop-banner {
            margin: 0 auto 20px;
            padding: 12px 20px;
            width: 90%;
            max-width: 600px;
            background-color: #fff; /* ✅ Removed light green */
            border: 1px solid #ddd;
            text-align: center;
            font-size: 1.3em;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .workshop-banner:hover {
            background-color: #f8f9fa;
        }

        /* ===== QUIZ QUESTION LAYOUT (WIREFRAME EXACT) ===== */
        .quiz-question-container {
            margin: 40px auto;
            padding: 20px;
            width: 90%;
            max-width: 600px;
            text-align: center;
        }

        .question-text {
            font-size: 1.5em;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .answer-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .answer-box {
            background-color: #d4edda; /* ✅ White boxes */
            border: 1px solid #ddd;
            padding: 20px;
            text-align: center;
            font-weight: bold;
            color: #333;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .answer-box:hover {
            background-color: #f8f9fa;
        }

        .submit-btn {
            padding: 12px 32px;
            background-color: #d4edda; /* ✅ White button */
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1em;
            font-weight: bold;
            color: #333;
            cursor: pointer;
            transition: background-color 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .submit-btn:hover {
            background-color: #f8f9fa;
        }
        
        /* Popup styles */
        .popup-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .popup-content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 80%;
        }

        .popup-title {
            font-size: 1.5em;
            font-weight: bold;
            margin-bottom: 15px;
            color: #155724;
        }

        .popup-message {
            margin-bottom: 20px;
        }

        .popup-gif {
            width: 100%;
            max-width: 200px;
            height: auto;
            margin: 0 auto 20px;
            display: block;
        }

        .close-popup {
            background-color: #d4edda;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        .close-popup:hover {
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
        <a href="contactUs.php">Contact Us</a>
        <?php if ($isAuth): ?>
            <a href="login.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="signin-btn">Sign in</a>
        <?php endif; ?>
    </nav>
</header>

<!-- ===== QUIZ QUESTION SECTION (WIREFRAME EXACT) ===== -->
<div class="quiz-question-container">
    <h2 class="question-text">How Many Recycling Bins Are There?</h2>
    <div class="answer-grid">
        <div class="answer-box" onclick="checkAnswer('3')">3</div>
        <div class="answer-box" onclick="checkAnswer('6')">6</div>
        <div class="answer-box" onclick="checkAnswer('7')">7</div>
    </div>
</div>

<!-- Popup Screen -->
<div id="popup" class="popup-overlay">
    <div class="popup-content">
        <img src="" alt="Result animation" class="popup-gif" id="popupGif">
        <h3 class="popup-title" id="popupTitle">Result</h3>
        <p class="popup-message" id="popupMessage"></p>
        <button class="close-popup" onclick="closePopup()">Close</button>
    </div>
</div>

<!-- ===== SHOW AUTH-ONLY ELEMENTS IF LOGGED IN ===== -->
<script>
<?php if ($isAuth): ?>
document.querySelectorAll('[data-visible="auth"]').forEach(el => el.style.display = 'flex');
<?php endif; ?>

function checkAnswer(selectedNumber) {
    const popupGif = document.getElementById('popupGif');
    
    if (selectedNumber === '3') {
        document.getElementById('popupTitle').textContent = 'Correct!';
        document.getElementById('popupMessage').textContent = '';
        popupGif.src = 'gif-emoji.gif'; // Replace with your correct GIF path
    } else {
        document.getElementById('popupTitle').textContent = 'Incorrect! Get 67\'d!';
        document.getElementById('popupMessage').textContent = '';
        popupGif.src = '67-6-7.gif'; // Replace with your wrong GIF path
    }
    document.getElementById('popup').style.display = 'flex';
}

function closePopup() {
    document.getElementById('popup').style.display = 'none';
}
</script>

</body>
</html>