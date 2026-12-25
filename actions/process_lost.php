<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/register_lost.php");
    exit();
}

$userId      = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
$category    = trim((string)($_POST['category'] ?? ''));
$studentName = trim((string)($_POST['student_name'] ?? ''));
$studentId   = trim((string)($_POST['student_id'] ?? ''));
$rawPhone    = trim((string)($_POST['phone_number'] ?? ''));
$dateLost    = trim((string)($_POST['date_lost'] ?? ''));
$placeLost   = trim((string)($_POST['place_lost'] ?? ''));
$itemName    = trim((string)($_POST['item_name'] ?? ''));
$specialSign = trim((string)($_POST['special_sign'] ?? ''));

// Server-side digits-only phone guard
$phoneNumber = preg_replace('/\D+/', '', $rawPhone);
if (!preg_match('/^[0-9]{7,15}$/', $phoneNumber)) {
    header("Location: ../pages/register_lost.php?error=invalid_phone");
    exit();
}

if ($userId <= 0) {
    header("Location: ../pages/login.php?error=login_required");
    exit();
}

if ($studentName === '' || $studentId === '' || $itemName === '' || $specialSign === '') {
    header("Location: ../pages/register_lost.php?error=missing_fields");
    exit();
}

$photoPath = null;
if (!empty($_FILES['item_photo']['name']) && $_FILES['item_photo']['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['item_photo']['name'], PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    if (in_array($ext, $allowedExt, true) && $_FILES['item_photo']['size'] <= 5 * 1024 * 1024) {
        $uploadDir = __DIR__ . '/../asset/upload/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        $fileName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (move_uploaded_file($_FILES['item_photo']['tmp_name'], $uploadDir . $fileName)) {
            $photoPath = 'asset/upload/' . $fileName;
        }
    }
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO lost_items
            (user_id, student_name, student_id, category, phone_number, item_name, special_sign, item_photo, date_lost, place_lost)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $userId,
        $studentName,
        $studentId,
        $category !== '' ? $category : null,
        $phoneNumber,
        $itemName,
        $specialSign,
        $photoPath,
        $dateLost !== '' ? $dateLost : null,
        $placeLost !== '' ? $placeLost : null,
    ]);

    header("Location: ../pages/lost_item.php?success=1");
    exit();
} catch (PDOException $e) {
    error_log('UniFind process_lost error: ' . $e->getMessage());
    header("Location: ../pages/register_lost.php?error=db");
    exit();
}
