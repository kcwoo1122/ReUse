<?php
session_start();
include 'dbconn.php'; // Database Connection

// --- HANDLE SUBMISSION ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_pledge'])) {
    $pledge_text = $conn->real_escape_string($_POST['pledge_text']);
    $category = $conn->real_escape_string($_POST['pledge_category']);
    $user_id = $_SESSION['user_id']; // From db_connect session

    // Combine for storage: "[Category] Text"
    $full_text = "[$category] " . $pledge_text;

    $sql = "INSERT INTO pledges (user_id, pledge_text, visibility) VALUES ('$user_id', '$full_text', 'public')";
    
    if ($conn->query($sql) === TRUE) {
        // Redirect to show success modal logic (using query param)
        header("Location: pledge_wall.php?success=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>[Re:Use] Pledge Wall</title>
    <style>
        /* --- CSS STYLES (Vanilla CSS) --- */
        :root {
            --bg-color: #ffffff;
            --box-bg: #d4edda; /* CHANGED: Updated to Green #d4edda */
            --text-color: #000;
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-color);
            color: var(--text-color);
        }

        /* Main Content Area */
        main {
            max-width: 800px;
            margin: 20px auto;
            text-align: center;
            padding: 0 20px;
        }

        h1 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        /* Tabs */
        .tabs {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .tab-btn {
            padding: 10px 30px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            background: none;
            transition: background-color 0.3s;
        }

        .tab-btn.active {
            background-color: var(--box-bg); 
        }

        /* Content Container */
        .content-box {
            background-color: var(--box-bg); 
            padding: 40px;
            border: 1px solid #000;
            min-height: 500px;
            position: relative;
        }

        /* --- VIEW 1: PLEDGE GRID --- */
        .pledge-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            text-align: left;
        }

        @media (max-width: 600px) {
            .pledge-grid { grid-template-columns: 1fr; }
        }

        .pledge-card {
            background: #fff;
            padding: 20px;
            border: 1px solid #000;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .avatar {
            width: 50px;
            height: 50px;
            background-color: #ffffff; 
            border: 1px solid #ccc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            overflow: hidden;
        }
        
        
        .avatar img { width: 100%; height: 100%; object-fit: cover; }

        .card-name { font-weight: bold; }
        .card-detail { font-size: 14px; font-weight: bold; }

        /* --- VIEW 2: MAKE PLEDGE FORM --- */
        .form-container {
            display: none; 
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            gap: 20px;
        }

        .form-container h2 {
            font-size: 32px;
            margin-bottom: 20px;
        }

        .form-input, .form-select {
            width: 80%;
            max-width: 400px;
            padding: 15px;
            font-size: 16px;
            border: none;
            margin-bottom: 10px;
        }

        .submit-btn {
            background-color: #fff;
            color: #000;
            padding: 15px 40px;
            font-size: 18px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            margin-top: 20px;
        }

        .submit-btn:hover {
            background-color: #d4edda; 
        }

        /* --- VIEW 3: SUCCESS MODAL --- */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            display: none; 
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal {
            background-color: #d4edda; 
            border: 1px solid #000;
            padding: 40px;
            width: 80%;
            max-width: 300px;
            text-align: center;
            position: relative;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .modal-close {
            position: absolute;
            top: 10px;
            right: 15px;
            cursor: pointer;
            font-size: 20px;
        }

        .modal-text {
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

    <main>
        <h1>Pledge Wall</h1>

        <div class="tabs">
            <button class="tab-btn active" id="btn-view" onclick="switchTab('view')">View Pledge</button>
            <button class="tab-btn" id="btn-make" onclick="switchTab('make')">Make Pledge</button>
        </div>

        <div class="content-box">
            
            <div id="view-section" class="pledge-grid">
                <?php
                // JOIN pledges with users to get the name
                $sql = "SELECT p.pledge_text, p.created_at, u.name 
                        FROM pledges p 
                        JOIN users u ON p.user_id = u.id 
                        ORDER BY p.created_at DESC";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        // Logic to separate "[Category]" from "Text"
                        $full_text = $row['pledge_text'];
                        $cat_display = "General";
                        $text_display = $full_text;

                        if (preg_match('/\[(.*?)\] (.*)/', $full_text, $matches)) {
                            $cat_display = $matches[1];
                            $text_display = $matches[2];
                        }
                        
                        // Get Initial for Avatar
                        $initial = substr($row['name'], 0, 1);

                        echo '
                        <div class="pledge-card">
                            <div class="card-header">
                                <div class="avatar">'.$initial.'</div>
                                <div class="card-name">'.htmlspecialchars($row['name']).'</div>
                            </div>
                            <div class="card-detail">"'.htmlspecialchars($text_display).'"</div>
                            <div class="card-detail" style="color:#2e7d32">Tag: '.htmlspecialchars($cat_display).'</div>
                            <div class="card-detail" style="font-weight:normal; color:#555">'.date("M d, Y", strtotime($row['created_at'])).'</div>
                        </div>';
                    }
                } else {
                    echo '<p style="grid-column: 1 / -1; text-align: center;">No pledges yet. Be the first!</p>';
                }
                ?>
            </div>

            <div id="make-section" class="form-container">
                <h2>Make A Pledge!</h2>
                <form action="" method="POST" style="width:100%; display:flex; flex-direction:column; align-items:center;">
                    <input type="text" name="pledge_text" class="form-input" placeholder="I pledge to..." required>
                    <select name="pledge_category" class="form-select" required>
                        <option value="" disabled selected>Dropdown Category</option>
                        <option value="Reduce">Reduce</option>
                        <option value="Reuse">Reuse</option>
                        <option value="Recycle">Recycle</option>
                    </select>
                    <button type="submit" name="submit_pledge" class="submit-btn">Post My Pledge</button>
                </form>
            </div>

            <div id="success-modal" class="modal-overlay" style="display: <?php echo isset($_GET['success']) ? 'flex' : 'none'; ?>;">
                <div class="modal">
                    <span class="modal-close" onclick="closeModal()">✕</span>
                    <div class="modal-text">Your pledge has<br>been posted!</div>
                </div>
            </div>

        </div>
    </main>

    <script>
        function switchTab(tab) {
            const viewSection = document.getElementById('view-section');
            const makeSection = document.getElementById('make-section');
            const btnView = document.getElementById('btn-view');
            const btnMake = document.getElementById('btn-make');

            if (tab === 'view') {
                viewSection.style.display = 'grid';
                makeSection.style.display = 'none';
                btnView.classList.add('active');
                btnMake.classList.remove('active');
            } else {
                viewSection.style.display = 'none';
                makeSection.style.display = 'flex';
                btnView.classList.remove('active');
                btnMake.classList.add('active');
            }
        }

        // Modified: Close modal removes the query 
        function closeModal() {
            document.getElementById('success-modal').style.display = 'none';
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
</body>

</html>
