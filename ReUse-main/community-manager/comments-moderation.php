<?php
session_start();

// Handle reset request (for testing)
if (isset($_GET['reset']) && $_GET['reset'] == 1) {
    unset($_SESSION['comment_deleted']);
    header('Location: comments-moderation.php');
    exit;
}

// Initialize session flag if not set
if (!isset($_SESSION['comment_deleted'])) {
    $_SESSION['comment_deleted'] = false;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete') {
        $_SESSION['comment_deleted'] = true;
    }
    // "Keep" does nothing — comment remains
    header('Location: comments-moderation.php');
    exit;
}

$showComment = !$_SESSION['comment_deleted'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comments Moderation - [Re:Use]</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">[Re:Use]</div>
        <nav>
            <ul>
                <li><a href="home.html">Home</a></li>
                <li><a href="inbox.html">Inbox</a></li>
                <li><a href="contact.html">Contact Us</a></li>
                <li><a href="login.html">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <?php if ($showComment): ?>
            <div class="moderation-card">
                <h1>Comments Moderation</h1>
                <div class="comment-box">
                    <p><strong>Username:</strong> user123</p>
                    <p><strong>Comment Text:</strong> Your project looks like shit!</p>
                    <p><strong>Reason for report:</strong> Inappropriate language</p>
                </div>
                <div class="action-buttons">
                    <form method="POST">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit" class="btn-delete">Delete</button>
                    </form>
                    <button type="button" class="btn-keep" onclick="window.location.href='home.html'">Keep</button>
                </div>
            </div>
        <?php else: ?>
            <div class="moderation-card">
                <h1>Comment Deleted</h1>
                <p>The reported comment has been removed.</p>
            </div>
        <?php endif; ?>

        <!-- Reset link for testing (optional) -->
        <?php if (isset($_SESSION['comment_deleted']) && $_SESSION['comment_deleted']): ?>
            <div style="text-align: center; margin-top: 20px;">
                <a href="?reset=1" class="btn" style="background-color: #6c757d; display: inline-block; text-decoration: none;">
                    ↺ Reset Session (Show Comment Again)
                </a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>