<?php
// Database connection for FitPeak
// Copy this file to db_connect.php and fill in your credentials.
// Place db_connect.php inside your XAMPP htdocs project folder.

$host     = 'localhost';
$dbname   = 'fitpeak';
$username = 'root';
$password = '';          // Default XAMPP password is blank

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('<p style="color:red;font-family:sans-serif;padding:20px;">
         Database connection failed: ' . htmlspecialchars($e->getMessage()) . '<br>
         Make sure XAMPP is running and you have imported fitpeak.sql.</p>');
}
?>
