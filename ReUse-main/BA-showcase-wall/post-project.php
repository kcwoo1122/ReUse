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
                <li><a href="../utilityManager_role/inbox.php">Inbox</a></li>
                <li><a href="../contactUs/contactUs.php">Contact Us</a></li>
                <li><a href="../login+register/logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1>B&A Showcase Wall</h1>

        <!-- View/Post Toggle -->
        <div class="view-toggle">
            <button class="toggle-btn" onclick="location.href='index.php'">View Projects</button>
            <button class="toggle-btn active">Post Projects</button>
        </div>

        <?php
        // Check if form was submitted via POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Optional: Validate inputs here (for now, we just show alert)
            $form_type = isset($_POST['form_type']) ? $_POST['form_type'] : '';
            $category = isset($_POST['category']) ? $_POST['category'] : '';

            // Show alert and redirect using JavaScript
            echo '<script>
                alert("Your Post Has Been Posted!");
                window.location.href = "index.php";
            </script>';
            exit; // Stop further execution after redirect
        }
        ?>

        <div class="post-project-form">
            <h2>Post Your Project!</h2>

            <!-- Form with POST method -->
            <form method="POST" action="">
                <!-- Dropdown to select Form 1-5 -->
                <div class="form-group">
                    <input type="text"  placeholder="Enter Project Name...">
                </div>

                <!-- Dropdown Category -->
                <div class="form-group">
                    <select name="category" class="form-input" required>
                        <option value="" disabled selected>Dropdown Category</option>
                        <option value="furniture">Furniture</option>
                        <option value="decor">Home Decor</option>
                        <option value="clothing">Clothing & Accessories</option>
                        <option value="electronics">Electronics</option>
                    </select>
                </div>

                <div class="form-group">
                    <input type="submit" value="Post My Project" class="form-input" style="text-align: center; cursor: pointer;">
                </div>
            </form>
        </div>
    </main>
</body>
</html>