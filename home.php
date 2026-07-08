<?php
session_start();
// Security Check: If no active session, kick to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/header.php';
?>

<div class="app-container">
    <aside class="sidebar">
        <header class="sidebar-header">
            <h2>Profile: <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
            <a href="logout.php" class="logout-btn">Logout</a>
        </header>
        
        <div class="sidebar-section">
            <h3>Workspaces (Discord)</h3>
            <div class="contact-item" onclick="switchChat('channel', 1, '#general')"># general</div>
            <div class="contact-item" onclick="switchChat('channel', 2, '#development')"># development</div>
        </div>

        <div class="sidebar-section">
            <h3>Direct Messages (WhatsApp)</h3>
            <div class="contact-item" onclick="switchChat('dm', 2, 'Bravo')">Bravo</div>
        </div>
    </aside>

    <main class="chat-area">
        <header class="chat-header">
            <h3 id="activeChatName">Select a chat</h3>
        </header>
        
        <div class="chat-messages" id="chatBox"></div>

        <div class="chat-input-area">
            <input type="text" id="messageInput" placeholder="Type a message...">
            <button id="sendBtn">Send</button>
        </div>
    </main>
</div>

<!-- Inject the session ID into JS dynamically so it knows who is logged in -->
<script>
    const myUserId = <?php echo $_SESSION['user_id']; ?>;
</script>

<?php include 'includes/footer.php'; ?>
