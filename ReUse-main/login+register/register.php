<?php
session_start();
require_once 'dbconn.php'; // Uses $conn (mysqli)

$error = '';
$step = (isset($_GET['step']) && $_GET['step'] == 2) ? 2 : 1;

/* ----------  STEP 1: Name & Password  ---------- */
if (isset($_POST['step1'])) {
    // Simple validation
    if ($_POST['password'] !== $_POST['cpassword']) {
        $error = "Passwords do not match.";
    } else {
        // Store data in session for the next step
        $_SESSION['reg_name'] = $_POST['acc_name'];
        $_SESSION['reg_raw']  = $_POST['password']; 
        
        // Go to Step 2
        header("Location: register.php?step=2");
        exit;
    }
}

/* ----------  STEP 2: Email & Finalize  ---------- */
if (isset($_POST['step2'])) {
    
    if ($_POST['email'] !== $_POST['cemail']) {
        $error = "E-mails do not match.";
    } else {
        $name  = $_SESSION['reg_name'];
        $pass  = $_SESSION['reg_raw'];
        $email = $_POST['email'];
        
        // Hash the password
        $hash  = password_hash($pass, PASSWORD_DEFAULT);

        /* 1. CHECK FOR DUPLICATES (Procedural) */
        $sqlChk = "SELECT id FROM users WHERE name = ? OR email = ?";
        
        if ($stmt = mysqli_prepare($conn, $sqlChk)) {
            mysqli_stmt_bind_param($stmt, "ss", $name, $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $error = 'Account Name or Email already exists.';
                mysqli_stmt_close($stmt); // Close duplicate check
            } else {
                mysqli_stmt_close($stmt); // Close duplicate check

                /* 2. INSERT NEW USER */
                $sqlInsert = "INSERT INTO users (name, email, password_hash, status) VALUES (?, ?, ?, 'active')";
                
                if ($stmt2 = mysqli_prepare($conn, $sqlInsert)) {
                    mysqli_stmt_bind_param($stmt2, "sss", $name, $email, $hash);
                    
                    if (mysqli_stmt_execute($stmt2)) {
                        // Get the new User ID
                        $new_user_id = mysqli_insert_id($conn);
                        mysqli_stmt_close($stmt2);

                        /* 3. ASSIGN DEFAULT ROLE (Role 1 = User) */
                        // If we don't do this, they can't log in!
                        $sqlRole = "INSERT INTO user_roles (user_id, role_id) VALUES (?, 1)";
                        if ($stmt3 = mysqli_prepare($conn, $sqlRole)) {
                            mysqli_stmt_bind_param($stmt3, "i", $new_user_id);
                            mysqli_stmt_execute($stmt3);
                            mysqli_stmt_close($stmt3);
                        }

                        /* 4. LOGIN & REDIRECT */
                        $_SESSION['user_id'] = $new_user_id;
                        $_SESSION['name']    = $name;
                        $_SESSION['role']    = 1; // Default role is 1

                        // Send them to the smart router (or directly to user page)
                        header('Location: redirect.php');
                        exit;
                    } else {
                        $error = "Registration failed (Insert Error).";
                    }
                } else {
                    $error = "Database error: " . mysqli_error($conn);
                }
            }
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="registration.css">
</head>
<body>

<header class="mob-bar">
    <a href="guest.php" class="logo">[Re:Use]</a>
    <nav>
        <a href="guest.php">Home</a>
        <a href="login.php">Sign in</a>
    </nav>
</header>
<header class="desk-bar">
    <a href="guest.php" class="logo">[Re:Use]</a>
    <nav>
        <a href="guest.php">Home</a>
        <a href="login.php">Sign in</a>
    </nav>
</header>

<div class="login-wrapper">
    <div class="card">
        <h1 class="form-title">CREATE YOUR ACCOUNT</h1>

        <?php if (!empty($error)): ?>
            <p class="error" style="color: red; text-align: center;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <?php if ($step === 1): ?>
            <form method="post" class="login-form">
                <label>Account Name</label>
                <input type="text" name="acc_name" required>

                <label>Choose Password</label>
                <input type="password" name="password" required>

                <label>Confirm Password</label>
                <input type="password" name="cpassword" required>

                <button type="submit" name="step1">Done</button>
                <a href="login.php" class="switch-link">Already have an account? Login</a>
            </form>

        <?php else: ?>
            <form method="post" class="login-form">
                <p style="text-align:center; margin-bottom:15px;">
                    Setting up for: <strong><?php echo htmlspecialchars($_SESSION['reg_name']); ?></strong>
                </p>
            
                <label>E-mail Address</label>
                <input type="email" name="email" required>

                <label>Confirm your E-mail Address</label>
                <input type="email" name="cemail" required>

                <button type="submit" name="step2">Continue</button>
                <a href="register.php?step=1" class="switch-link">Back</a>
            </form>
        <?php endif; ?>
    </div>
</div>

</body>
</html>