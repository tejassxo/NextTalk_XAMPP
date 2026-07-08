<?php
session_start();
require '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

$current_user_id = $_SESSION['user_id'];

try {
    // 1. Fetch all channels
    $channelStmt = $pdo->query("SELECT id, name FROM channels ORDER BY name ASC");
    $channels = $channelStmt->fetchAll();

    // 2. Fetch all users except the current authenticated user
    $userStmt = $pdo->prepare("SELECT id, username FROM users WHERE id != ? ORDER BY username ASC");
    $userStmt->execute([$current_user_id]);
    $dms = $userStmt->fetchAll();

    // 3. Output payload structure
    echo json_encode([
        "channels" => $channels,
        "dms" => $dms
    ]);
} catch (PDOException $e) {
    echo json_encode(["error" => "Failed to fetch sidebar components: " . $e->getMessage()]);
}
?>
