<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B&A Showcase Wall</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">[Re:Use]</div>
        <nav>
            <ul>
                <li><a href="../login+register/redirect.php">Home</a></li>
                <li><a href="#">Inbox</a></li>
                <li><a href="#">Contact Us</a></li>
                <li><a href="#">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1>B&A Showcase Wall</h1>

        <!-- View/Post Toggle -->
        <div class="view-toggle">
            <button class="toggle-btn active" id="viewProjectsBtn">View Projects</button>
            <button class="toggle-btn" id="postProjectsBtn">Post Projects</button>
        </div>

        <!-- Project Grid -->
        <div class="project-grid">
            <!-- Project Card 1 -->
            <div class="project-card">
                <div class="image-container">
                    <!-- BEFORE IMAGE -->
                    <div class="image-placeholder">
                        <img src="images/beforechairrevival.png" alt="Before: Old Chair Revival" width="165" height="200"/>
                    </div>
                    <!-- AFTER IMAGE -->
                    <div class="image-placeholder">
                        <img src="images/afterchairrevival.png" alt="After: Old Chair Revival" width="165" height="200"/>
                    </div>
                </div>
                <div class="project-info">
                    <p><strong>Title:</strong> Old Chair Revival</p>
                    <p><strong>Username:</strong> DIY_Jane</p>
                    <p><strong>Like Count:</strong> 42</p>
                    <button class="btn" onclick="window.location.href='comments.html'">Comments</button>
                    <button class="btn" onclick="alert('Reported!')">Report</button>
                </div>
            </div>

            <!-- Project Card 2 -->
            <div class="project-card">
                <div class="image-container">
                    <!-- BEFORE IMAGE -->
                    <div class="image-placeholder">
                        <img src="images/beforebottlelampmakeover.png" alt="Before: Bottle Lamp Makeover" width="165" height="200"/>
                    </div>
                    <!-- AFTER IMAGE -->
                    <div class="image-placeholder">
                        <img src="images/afterbottlelampmakeover.png" alt="After: Bottle Lamp Makeover" width="165" height="200"/>
                    </div>
                </div>
                <div class="project-info">
                    <p><strong>Title:</strong> Bottle Lamp Makeover</p>
                    <p><strong>Username:</strong> EcoCrafty</p>
                    <p><strong>Like Count:</strong> 87</p>
                    <button class="btn" onclick="window.location.href='comments.html'">Comments</button>
                    <button class="btn" onclick="alert('Reported!')">Report</button>
                    
                </div>
            </div>
        </div>
    </main>

    <script>
        
        // Toggle to Post Projects page
        document.getElementById('postProjectsBtn').addEventListener('click', function() {
            window.location.href = 'post-project.php';
        });
    </script>
</body>
</html>