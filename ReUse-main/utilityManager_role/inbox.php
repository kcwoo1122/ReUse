<?php
session_start();
include 'dbconn.php'; // Connect to database

// Initialize array
$messages = [];

// 1. Fetch Alerts from Database
$sql_alerts = "SELECT message as title, created_at, type FROM alerts ORDER BY created_at DESC";
$result_alerts = $conn->query($sql_alerts);

if ($result_alerts && $result_alerts->num_rows > 0) {
    while($row = $result_alerts->fetch_assoc()) {
        // Map database types to your CSS classes
        $css_category = 'system'; 
        $tag_text = 'System';
        
        if($row['type'] == 'high') {
            $css_category = 'alert';
            $tag_text = 'Action Required';
        } elseif ($row['type'] == 'maintenance') {
            $css_category = 'system';
            $tag_text = 'Maintenance';
        }

        $messages[] = [
            'category' => $css_category,
            'title'    => $row['title'],
            'date'     => date("F j, Y, g:i A", strtotime($row['created_at'])), // Format like: January 24, 2026...
            'tag'      => $tag_text,
            'timestamp'=> strtotime($row['created_at']) // Used for sorting
        ];
    }
}

// 2. Fetch Badges (Rewards)
$user_id = $_SESSION['user_id'];
$sql_badges = "SELECT b.title, ub.earned_at 
               FROM user_badges ub 
               JOIN badges b ON ub.badge_id = b.id 
               WHERE ub.user_id = $user_id";
$result_badges = $conn->query($sql_badges);

if ($result_badges && $result_badges->num_rows > 0) {
    while($row = $result_badges->fetch_assoc()) {
        $messages[] = [
            'category' => 'green',
            'title'    => "Congratulations! You earned a '" . $row['title'] . "' Badge",
            'date'     => date("F j, Y, g:i A", strtotime($row['earned_at'])),
            'tag'      => 'Rewards',
            'timestamp'=> strtotime($row['earned_at'])
        ];
    }
}

// 3. Sort merged messages by newest first
usort($messages, function($a, $b) {
    return $b['timestamp'] - $a['timestamp'];
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inbox - Re:Use</title>
    <link rel="stylesheet" href="inboxstyle.css">
</head>
<body>

<?php include 'header.php'; ?>

    <section class="page-banner">
        <h1>Inbox</h1>
    </section>

    <main class="inbox-container">

     <div class="controls-bar">
    <div class="search-box">
        <input type="text" placeholder="Search by Title or Categories...">
    </div>
    
    <div class="filter-container">
        <button id="filterBtn" class="filter-btn">Filters ▾</button>
        
        <div id="filterMenu" class="filter-dropdown hidden">
            <a href="#" data-filter="all">All Messages</a>
            <a href="#" data-filter="system">System</a>
            <a href="#" data-filter="alert">Alerts</a>
            <a href="#" data-filter="green">Rewards</a>
        </div>
    </div>
</div>

<script src="filterinboxscript.js"></script>

<div class="message-list">

    <?php if (empty($messages)): ?>
        <div class="message-card" style="justify-content:center;">
            <p>No new messages.</p>
        </div>
    <?php else: ?>
        <?php foreach($messages as $msg): ?>
            <div class="message-card" data-category="<?php echo $msg['category']; ?>">
                <div class="msg-content">
                    <h3><?php echo htmlspecialchars($msg['title']); ?></h3>
                    <p class="msg-meta"><?php echo $msg['date']; ?></p>
                    <span class="tag <?php echo $msg['category']; ?>"><?php echo $msg['tag']; ?></span>
                </div>
                <div class="arrow-icon">›</div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>
</body>
</html>