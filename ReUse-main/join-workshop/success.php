<?php
// success.php — Save form data to file and redirect

// Get form data
$name = $_POST['name'] ?? '';
$tp_number = $_POST['tpnumber'] ?? '';
$email = $_POST['email'] ?? '';

// Basic validation
if (empty($name) || empty($tp_number) || empty($email)) {
    header("Location: participation.php?error=missing");
    exit();
}

// Format data
$data = "Name: $name | TP Number: $tp_number | Email: $email | Date: " . date('Y-m-d H:i:s') . "\n";

// Save to file
file_put_contents('participants.txt', $data, FILE_APPEND | LOCK_EX);

// Redirect to show success pop-up
header("Location: participation.php?success=1");
exit();
?>