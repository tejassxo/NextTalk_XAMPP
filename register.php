<?php
session_start();
require 'includes/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $mobile = trim($_POST['mobile']);
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Username validation
    if (empty($username)) {
        $error = "Username cannot be empty.";
    } elseif (!preg_match('/[a-zA-Z]/', $username)) {
        $error = "Username must contain at least one letter.";
    } elseif (!preg_match('/^[a-zA-Z0-9 ._-]{3,20}$/', $username)) {
        $error = "Username must be between 3 and 20 characters and contain only letters, numbers, spaces, dots, hyphens, or underscores.";
    }
    // Mobile number validation
    elseif (empty($mobile)) {
        $error = "Mobile number cannot be empty.";
    } elseif (!preg_match('/^[5-9]\d{9}$/', $mobile)) {
        $error = "Mobile number must be a valid 10-digit number starting with 5-9.";
    } elseif (preg_match('/^(\d)\1{9}$/', $mobile)) {
        $error = "Mobile number cannot be all repetitive digits.";
    } elseif (strpos("01234567890", $mobile) !== false || strpos("09876543210", $mobile) !== false) {
        $error = "Mobile number cannot be a simple sequential series.";
    }
    // Strict Password validation
    elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $error = "Password must contain at least one uppercase letter.";
    } elseif (!preg_match('/[a-z]/', $password)) {
        $error = "Password must contain at least one lowercase letter.";
    } elseif (!preg_match('/[0-9]/', $password)) {
        $error = "Password must contain at least one digit.";
    } elseif (!preg_match('/[@$!%*?&#]/', $password)) {
        $error = "Password must contain at least one special character (@$!%*?&#).";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (stripos($password, $username) !== false || (!empty($mobile) && stripos($password, $mobile) !== false)) {
        $error = "Password cannot contain your username or mobile number.";
    } else {
        // Check if username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $error = "Username already taken.";
        } else {
            // Check if mobile number exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE mobile = ?");
            $stmt->execute([$mobile]);
            if ($stmt->rowCount() > 0) {
                $error = "Mobile number already registered.";
            } else {
                // Insert new user with hashed password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, mobile, password) VALUES (?, ?, ?)");
                $stmt->execute([$username, $mobile, $hashed_password]);
                header("Location: login.php?msg=registered");
                exit();
            }
        }
    }
}
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-box">
        <h2>Create Account</h2>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Choose a unique username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
            <input type="text" name="mobile" placeholder="10-digit mobile number" value="<?php echo isset($_POST['mobile']) ? htmlspecialchars($_POST['mobile']) : ''; ?>" pattern="[5-9][0-9]{9}" title="10-digit mobile number starting with 5-9" required>
            <input type="password" name="password" placeholder="Create strict password" required>
            <input type="password" name="confirm_password" placeholder="Confirm password" required>
            <button type="submit" class="auth-btn">Register</button>
        </form>
        <p class="auth-link">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
