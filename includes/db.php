<?php
$host = 'localhost';
$dbname = 'hybrid_chat';
$user = 'root';
$pass = ''; // Leave empty for default XAMPP, change if you set a root password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Exposing the actual system error for debugging
    die("System Error: " . $e->getMessage());
}
?>
