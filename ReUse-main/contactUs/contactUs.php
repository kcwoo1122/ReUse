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

        /* ===== CONTACT US FORM LAYOUT (WIREFRAME EXACT) ===== */
        .contact-us-container {
            margin: 20px auto;
            padding: 20px;
            width: 90%;
            max-width: 600px;
            background-color: #fff;
        }

        .contact-header {
            background-color: #d4edda;
            padding: 20px;
            text-align: center;
            font-size: 1.8em;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .contact-title {
            font-size: 1.5em;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .contact-subtext {
            margin-bottom: 20px;
            line-height: 1.4;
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

        .hotline-section {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .hotline-label {
            font-weight: bold;
            margin-right: 20px;
        }

        .hotline-numbers {
            text-align: left;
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

        /* Error state styling */
        .form-field.error {
            background-color: #f8d7da;
            color: #721c24;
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
        <a href="#">Contact Us</a>
        <?php if ($isAuth): ?>
            <a href="login.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="signin-btn">Sign in</a>
        <?php endif; ?>
    </nav>
</header>

<!-- ===== NEW: CONTACT US FORM (WIREFRAME EXACT) ===== -->
<div class="contact-us-container">
    <div class="contact-header">Contact Us</div>
    <h2 class="contact-title">Contact Us</h2>
    <p class="contact-subtext">We'd love to hear from you! Reach out with any questions, feedback, and we'll get back to you as soon as possible!</p>
    
    <!-- Form wrapper for validation -->
    <form id="contactForm">
        <input type="text" id="name" class="form-field" placeholder="Name" />
        <input type="text" id="tpNumber" class="form-field" placeholder="TP Number" />
        <input type="text" id="gender" class="form-field" placeholder="Gender" />
        <input type="text" id="dob" class="form-field" placeholder="Date of Birth" />
        <input type="text" id="email" class="form-field" placeholder="Email" />
        
        <div class="hotline-section">
            <div class="hotline-label">Hotline Numbers</div>
            <div class="hotline-numbers">
                <div>+ 60 12-345 6789</div>
                <div>+ 60 17-890 1234</div>
            </div>
        </div>
        
        <button type="submit" class="submit-btn">Submit</button>
    </form>
</div>

<!-- Popup Screen -->
<div id="popup" class="popup-overlay">
    <div class="popup-content">
        <h3 class="popup-title">Success!</h3>
        <p class="popup-message">Your form has been submitted successfully.</p>
        <button class="close-popup" onclick="closePopup()">Close</button>
    </div>
</div>

<!-- ===== SHOW AUTH-ONLY ELEMENTS IF LOGGED IN ===== -->
<script>
<?php if ($isAuth): ?>
document.querySelectorAll('[data-visible="auth"]').forEach(el => el.style.display = 'flex');
<?php endif; ?>

// Client-side validation
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent default form submission
    
    const nameInput = document.getElementById('name');
    const tpNumberInput = document.getElementById('tpNumber');
    const genderInput = document.getElementById('gender');
    const dobInput = document.getElementById('dob');
    const emailInput = document.getElementById('email');
    
    const name = nameInput.value.trim();
    const tpNumber = tpNumberInput.value.trim();
    const gender = genderInput.value.trim();
    const dob = dobInput.value.trim();
    const email = emailInput.value.trim();
    
    // Reset all error states
    [nameInput, tpNumberInput, genderInput, dobInput, emailInput].forEach(input => {
        input.classList.remove('error');
    });
    
    // Check if any field is empty
    let hasError = false;
    if (!name) {
        nameInput.value = 'Forms must be filled in';
        nameInput.classList.add('error');
        hasError = true;
    }
    if (!tpNumber) {
        tpNumberInput.value = 'Forms must be filled in';
        tpNumberInput.classList.add('error');
        hasError = true;
    }
    if (!gender) {
        genderInput.value = 'Forms must be filled in';
        genderInput.classList.add('error');
        hasError = true;
    }
    if (!dob) {
        dobInput.value = 'Forms must be filled in';
        dobInput.classList.add('error');
        hasError = true;
    }
    if (!email) {
        emailInput.value = 'Forms must be filled in';
        emailInput.classList.add('error');
        hasError = true;
    }
    
    if (!hasError) {
        // Clear error messages if all fields are filled
        [nameInput, tpNumberInput, genderInput, dobInput, emailInput].forEach(input => {
            input.classList.remove('error');
        });
        // Show popup
        document.getElementById('popup').style.display = 'flex';
    }
});

function closePopup() {
    document.getElementById('popup').style.display = 'none';
}
</script>

</body>
</html>