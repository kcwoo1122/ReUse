<?php
/* dbconn.php  –  ONE PDO connection for the whole app */
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "reuse_db";
$conn = new mysqli($servername, $username_db, $password_db, $dbname);
if (!$conn){
    die("Connection failed: ". mysqli_connect_error());
}
// $host = 'localhost';
// $db   = 'assignment';
// $user = 'root';
// $pass = '';
// $charset = 'utf8mb4';

// $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
// $options = [
//     PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
//     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//     PDO::ATTR_EMULATE_PREPARES   => false,
// ];
// try {
//     $pdo = new PDO($dsn, $user, $pass, $options);
// } catch (PDOException $e) {
//     http_response_code(500);
//     exit('Database connection failed: ' . $e->getMessage());
// }

?>
