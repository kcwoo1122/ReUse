<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Participation Form</title>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Participation Form</title>
    <link rel="stylesheet" href="style.css">
  </head>
<body>

  <div class="navbar">
    <div class="logo">[Re:Use]</div>
    <nav>
      <ul>
        <li><a href="user.php">Home</a></li>
        <li><a href="inbox.php">Inbox</a></li>
        <li><a href="contactUs.php">Contact Us</a></li>
        <li><a href="login.php">Logout</a></li>
      </ul>
    </nav>
  </div>

  <div class="container">
    <div class="form-container">
      <h2>Participation Form</h2>
      <form action="success.php" method="POST">
        <div class="form-group">
          <label for="name">Name</label>
          <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
          <label for="tpnumber">TP Number</label>
          <input type="text" id="tpnumber" name="tpnumber" required>
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required>
        </div>
        <button type="submit" class="confirm-btn">Confirm Participation</button>
      </form>
    </div>
  </div>

  <!-- SUCCESS POP-UP -->
  <div id="successModal" class="modal">
    <div class="modal-content">
      <h2>✅ Successfully Participated!</h2>
      <p>Thank you for joining our workshop. We’ve received your details and will contact you soon.</p>
      <a href="index.php" class="close-btn">Back to Workshops</a>
    </div>
  </div>

  <script>
    // Show pop-up if URL has ?success=1
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('success') === '1') {
      document.getElementById('successModal').style.display = 'flex';
    }
  </script>

</body>

</html>
