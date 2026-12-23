<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

// If already logged in, redirect to the right place immediately
if (isset($_SESSION['admin_id']) && ($_SESSION['role'] ?? '') === 'admin') {
    header("Location: ../admin/dashboard.php");
    exit();
}
if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? 'user') === 'user') {
    header("Location: lost_item.php");
    exit();

}
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $role     = strtolower(trim($user['role'] ?? 'user'));
            $fullname = trim(($user['fname'] ?? '') . ' ' . ($user['mname'] ?? ''));

            // Clear any previous role session before setting the new one
            unset($_SESSION['user_id'], $_SESSION['admin_id'], $_SESSION['admin_name']);

            $_SESSION['role']     = $role;
            $_SESSION['email']    = $user['email'];
            $_SESSION['fullname'] = $fullname !== '' ? $fullname : $user['email'];

            if ($role === 'admin') {
                $_SESSION['admin_id']   = $user['id'];
                $_SESSION['admin_name'] = $_SESSION['fullname'];
                header("Location: ../admin/dashboard.php");
                exit();
            } else {
                $_SESSION['user_id'] = $user['id'];
                header("Location: lost_item.php");
                exit();
            }
        } else {
            $error = "Invalid Email or Password.";
        }
    } catch (PDOException $e) {
        $error = "Login error: " . $e->getMessage();
    }
}

$is_page = true;
include '../includes/header.php';
?>

<div class="auth-container" style="max-width: 400px; margin: 30px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
    <h2>Account Login</h2>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'access_denied'): ?>
        <p style="color: red; background: #fdf7f7; padding: 10px; border: 1px solid #ebccd1; border-radius: 4px; font-size: 14px;">
            ⚠️ You must log in first to access this page.
        </p>
    <?php endif; ?>

    <?php if (isset($_GET['registered'])): ?>
        <p style="color: green; background: #dff0d8; padding: 10px; border-radius: 4px;">Registration successful! Please login below.</p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p style="color: red; background: #fdf7f7; padding: 10px; border-radius: 4px;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Email Address:</label><br>
            <input type="email" name="email" required style="width:100%; padding:8px; margin-top:5px; box-sizing:border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Password:</label><br>
            <input type="password" name="password" required style="width:100%; padding:8px; margin-top:5px; box-sizing:border-box;">
        </div>

        <button type="submit" style="width:100%; background:#ff6600; color:white; padding:10px; border:none; border-radius:4px; font-weight:bold; cursor:pointer;">Login</button>
    </form>

    <p style="text-align: center; margin-top: 15px;">Don't have an account? <a href="register.php" style="color: #004080; font-weight: bold;">Register here</a></p>
</div>

<?php include '../includes/footer.php'; ?>