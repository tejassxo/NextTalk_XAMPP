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
    $login_input = trim($_POST['login_input']);
    $password = $_POST['password'] ?? '';
    
    if (empty($login_input) || empty($password)) {
        $error = "Username/Mobile Number and Password cannot be empty.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR mobile = ?");
        $stmt->execute([$login_input, $login_input]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: home.php");
            exit();
        } else {
            $error = "Invalid username/mobile number or password.";
        }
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
            <input type="text" name="login_input" placeholder="Username or 10-digit Mobile Number" value="<?php echo isset($_POST['login_input']) ? htmlspecialchars($_POST['login_input']) : ''; ?>" required>
            <input type="password" name="password" placeholder="Enter your password" required>
            <button type="submit" class="auth-btn">Login</button>
        </form>
        <p class="auth-link">New user? <a href="register.php">Create an account</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
