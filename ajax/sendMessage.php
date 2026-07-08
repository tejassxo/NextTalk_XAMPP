<?php
session_start();
require '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_id = $_SESSION['user_id'];
    $scope = $_POST['scope'];
    $target_id = $_POST['target_id'];
    $message = trim($_POST['message']);

    if (!empty($message)) {
        if ($scope === 'channel') {
            $stmt = $pdo->prepare("INSERT INTO messages (sender_id, channel_id, message) VALUES (?, ?, ?)");
        } else {
            $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        }
        $stmt->execute([$sender_id, $target_id, $message]);
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Empty message"]);
    }
}
?>
