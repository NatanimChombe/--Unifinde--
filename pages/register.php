<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname    = trim($_POST['fname'] ?? '');
    $mname    = trim($_POST['mname'] ?? '');
    $lname    = trim($_POST['lname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (fname, mname, lname, email, password, role) VALUES (?, ?, ?, ?, ?, 'user')");
        $stmt->execute([$fname, $mname, $lname, $email, $password]);

        $_SESSION['user_id']  = $pdo->lastInsertId();
        $_SESSION['email']    = $email;
        $_SESSION['role']     = 'user';
        $_SESSION['fullname'] = trim($fname . ' ' . $mname);

        header("Location: ../index.php");
        exit();
    } catch (PDOException $e) {
        $error = "That email address is already registered or a database error occurred.";
    }
}

$is_page = true;
include '../includes/header.php';
?>

<div class="auth-container" style="max-width: 450px; margin: 30px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
    <h2>Campus User Registration</h2>
    <?php if ($error): ?>
        <p style="color: red; background: #fdf7f7; padding: 10px; border-radius: 4px; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST">
        <div style="margin-bottom: 10px;">
            <label style="font-weight: bold;">First Name (FName):</label><br>
            <input type="text" name="fname" required style="width:100%; padding:8px; margin-top:4px; box-sizing:border-box;">
        </div>
        <div style="margin-bottom: 10px;">
            <label style="font-weight: bold;">Middle Name (MName):</label><br>
            <input type="text" name="mname" required style="width:100%; padding:8px; margin-top:4px; box-sizing:border-box;">
        </div>
        <div style="margin-bottom: 10px;">
            <label style="font-weight: bold;">Last Name (LName):</label><br>
            <input type="text" name="lname" required style="width:100%; padding:8px; margin-top:4px; box-sizing:border-box;">
        </div>
        <div style="margin-bottom: 10px;">
            <label style="font-weight: bold;">Email Address:</label><br>
            <input type="email" name="email" required style="width:100%; padding:8px; margin-top:4px; box-sizing:border-box;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Password:</label><br>
            <input type="password" name="password" required style="width:100%; padding:8px; margin-top:4px; box-sizing:border-box;">
        </div>
        <button type="submit" style="width:100%; background:#004080; color:white; padding:10px; border:none; border-radius:4px; font-weight:bold; cursor:pointer;">Register Account</button>
    </form>

    <p style="text-align: center; margin-top: 15px;">Already have an account? <a href="login.php" style="color: #004080; font-weight: bold;">Login here</a></p>
</div>

<?php include '../includes/footer.php'; ?>