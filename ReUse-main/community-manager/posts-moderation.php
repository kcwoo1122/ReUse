<?php
session_start();

// Handle reset request (for testing)
if (isset($_GET['reset']) && $_GET['reset'] == 1) {
    unset($_SESSION['post_deleted']);
    header('Location: posts-moderation.php');
    exit;
}

// Initialize session flag if not set
if (!isset($_SESSION['post_deleted'])) {
    $_SESSION['post_deleted'] = false;
}

// Handle form submission (Delete or Keep)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete') {
        $_SESSION['post_deleted'] = true;
    }
    // "Keep" does nothing — post remains visible
    header('Location: posts-moderation.php');
    exit;
}

$showPost = !$_SESSION['post_deleted'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts Moderation - [Re:Use]</title>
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
        <?php if ($showPost): ?>
            <div class="moderation-card">
                <h1>Posts Moderation</h1>
                <div class="post-preview">
                    <img src="images/beforechairrevival.png" alt="Before revival">
                    <img src="images/afterchairrevival.png" alt="After revival">
                </div>
                <div class="post-info">
                    <p><strong>Title:</strong> Old Chair Revival</p>
                    <p><strong>Submitted by:</strong> DIY_Jane</p>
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
                <h1>Post Deleted</h1>
                <p>The post has been removed from moderation.</p>
            </div>
        <?php endif; ?>

        <!-- Reset link for testing (optional – remove before final submission if needed) -->
        <?php if (isset($_SESSION['post_deleted']) && $_SESSION['post_deleted']): ?>
            <div style="text-align: center; margin-top: 20px;">
                <a href="?reset=1" class="btn" style="background-color: #6c757d; display: inline-block; text-decoration: none;">
                    ↺ Reset Session (Show Post Again)
                </a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>