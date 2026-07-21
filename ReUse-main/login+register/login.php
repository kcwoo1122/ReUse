<?php
session_start();
require_once 'dbconn.php';          // $pdo (PDO connection)

$error = '';

if (isset($_POST['login'])) {
    $loginInput = trim($_POST['email']); // form field still id="email"
    $pass  = $_POST['pass'];

    if (empty($loginInput) || empty($pass)) {
        $error = 'Please enter both login and password.';
    } else {
        /* 1. match against name OR email in assignment.users */
        $sql='SELECT id, name, password_hash FROM users WHERE name = ? OR email = ?';

        if($stmt = mysqli_prepare($conn,$sql)){
            mysqli_stmt_bind_param($stmt,'ss',$loginInput,$loginInput);

            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            if($row = mysqli_fetch_assoc($result)){
                if(password_verify($pass, $row['password_hash'])){
                    $roleSql = "SELECT role_id FROM user_roles WHERE user_id = ?";

                    $roleRow = null;
                    
                    if($roleStmt = mysqli_prepare($conn, $roleSql)){
                        mysqli_stmt_bind_param($roleStmt ,"i", $row['id']);
                        mysqli_stmt_execute($roleStmt);
                        $roleResult = mysqli_stmt_get_result($roleStmt);
                        $roleRow = mysqli_fetch_assoc($roleResult);
                        mysqli_stmt_close($roleStmt);
                    }

                    $role_id = isset($roleRow['role_id']) ? $roleRow['role_id'] : 1;

                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['name'] = $row['name'];
                    $_SESSION['role'] = $role_id;

                    header("Location: redirect.php");
                    exit();
                } else{
                    $error = "Invalid password";
                }
            } else{
                $error = "User not found";
            }
            mysqli_stmt_close($stmt);
        } else{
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
    <title>Login</title>
    <link rel="stylesheet" href="registration.css">
</head>
<body>

<header class="mob-bar">
    <a href="guest.php" class="logo">[Re:Use]</a>
    <nav><a href="guest.php">Home</a><a href="#">Contact Us</a><a href="login.php" class="active">Sign in</a></nav>
</header>
<header class="desk-bar">
    <a href="guest.php" class="logo">[Re:Use]</a>
    <nav><a href="guest.php">Home</a><a href="#">Contact Us</a><a href="login.php" class="active">Sign in</a></nav>
</header>

<div class="login-wrapper">
    <div class="card">
        <h1 class="form-title">Sign in</h1>

        <?php if (!empty($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="post" class="login-form">
            <label>SIGN IN WITH ACCOUNT NAME</label>
            <input type="text" name="email" required>

            <label>PASSWORD</label>
            <input type="password" name="pass" required>

            <button type="submit" name="login">Sign in</button>
            <!-- FORGOT-PASSWORD LINK REMOVED -->
            <a href="register.php" class="switch-link">Don't have an account yet? Register</a>
        </form>
    </div>
</div>

</body>
</html>