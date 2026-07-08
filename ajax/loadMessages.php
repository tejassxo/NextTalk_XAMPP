<?php
session_start();
require '../includes/db.php';

$user_id = $_SESSION['user_id'];
$scope = $_GET['scope']; 
$target_id = $_GET['target_id'];

if ($scope === 'channel') {
    $sql = "SELECT m.*, u.username FROM messages m 
            JOIN users u ON m.sender_id = u.id 
            WHERE m.channel_id = ? ORDER BY m.timestamp ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$target_id]);
} else if ($scope === 'dm') {
    $sql = "SELECT m.*, u.username FROM messages m 
            JOIN users u ON m.sender_id = u.id 
            WHERE (m.sender_id = ? AND m.receiver_id = ?) 
               OR (m.sender_id = ? AND m.receiver_id = ?) 
            ORDER BY m.timestamp ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $target_id, $target_id, $user_id]);
}

echo json_encode($stmt->fetchAll());
?>
