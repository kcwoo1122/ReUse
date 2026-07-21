<?php 
include 'dbconn.php';
include 'header.php'; 

// --- HANDLE ALERT SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $msg = $conn->real_escape_string($_POST['alert_msg']);
    $severity = $conn->real_escape_string($_POST['severity']);
    
    if(!empty($msg) && !empty($severity)){
        $sql = "INSERT INTO alerts (message, type) VALUES ('$msg', '$severity')";
        if($conn->query($sql) === TRUE) {
            echo "<script>alert('Alert Issued Successfully!');</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>

<main>
    <div class="form-wrapper">
        <div style="margin-bottom: 30px;"></div>

        <div class="form-box">
            <h2>Issue Alert</h2>
            <form action="" method="POST">
                <div class="form-group">
                    <input type="text" name="alert_msg" class="form-control" placeholder="Enter alert message..." required>
                </div>
                <div class="form-group">
                    <select name="severity" class="form-control" required>
                        <option value="" disabled selected>Select Severity/Category</option>
                        <option value="high">High Priority</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="info">General Info</option>
                    </select>
                </div>
                <button type="submit" class="confirm-btn">Send Alert</button>
            </form>
        </div>
    </div>
</main>

</body>
</html>