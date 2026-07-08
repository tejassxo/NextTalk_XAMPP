<?php
session_start();
require 'includes/db.php';

// If already logged in, redirect to chat
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: home.php");
        exit();
    } else {
        $error = "User not found. Please register.";
    }
}
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-box">
        <h2>System Login</h2>
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'registered') echo "<p class='success'>Registration successful. Please login.</p>"; ?>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Enter your username" required>
            <button type="submit" class="auth-btn">Login</button>
        </form>
        <p class="auth-link">New user? <a href="register.php">Create an account</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
