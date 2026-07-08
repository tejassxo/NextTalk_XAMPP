<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/header.php';

// Generate first letter of username for avatar
$firstLetter = strtoupper(substr($_SESSION['username'], 0, 1));
?>

<div class="app-container">
    <!-- LEFT SIDEBAR -->
    <aside class="sidebar">
        <header class="sidebar-header">
            <div class="profile-info">
                <div class="avatar me"><?php echo $firstLetter; ?></div>
                <h2><?php echo htmlspecialchars($_SESSION['username']); ?></h2>
            </div>
            <a href="logout.php" class="logout-btn" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></a>
        </header>
        
        <div class="sidebar-section">
            <h3>Workspaces (Discord)</h3>
            <!-- Note the 'active' class on the first item -->
            <div class="contact-item active" onclick="switchChat('channel', 1, 'general', this)">
                <i class="fa-solid fa-hashtag"></i> general
            </div>
            <div class="contact-item" onclick="switchChat('channel', 2, 'development', this)">
                <i class="fa-solid fa-hashtag"></i> development
            </div>
        </div>

        <div class="sidebar-section">
            <h3>Direct Messages</h3>
            <div class="contact-item" onclick="switchChat('dm', 2, 'Bravo', this)">
                <i class="fa-solid fa-user"></i> Bravo
            </div>
        </div>
    </aside>

    <!-- RIGHT CHAT AREA -->
    <main class="chat-area">
        <header class="chat-header">
            <div class="chat-avatar" id="activeChatAvatar"><i class="fa-solid fa-hashtag"></i></div>
            <div class="chat-header-info">
                <h3 id="activeChatName">general</h3>
                <span id="activeChatStatus">Workspace Channel</span>
            </div>
        </header>
        
        <div class="chat-messages" id="chatBox">
            <!-- Messages render here -->
        </div>

        <div class="chat-input-area">
            <button class="icon-btn"><i class="fa-regular fa-face-smile"></i></button>
            <button class="icon-btn"><i class="fa-solid fa-paperclip"></i></button>
            
            <div class="input-wrapper">
                <input type="text" id="messageInput" placeholder="Type a message...">
            </div>
            
            <button class="icon-btn" id="sendBtn"><i class="fa-solid fa-paper-plane"></i></button>
        </div>
    </main>
</div>

<script>
    const myUserId = <?php echo $_SESSION['user_id']; ?>;
</script>

<?php include 'includes/footer.php'; ?>
