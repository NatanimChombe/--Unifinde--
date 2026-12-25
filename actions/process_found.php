<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/register_found.php");
    exit();
}

// Optional/nullable for guest found-item submissions
$userId      = (isset($_SESSION['user_id']) && (int) $_SESSION['user_id'] > 0) ? (int) $_SESSION['user_id'] : null;
$category    = trim((string)($_POST['category'] ?? ''));
$finderName  = trim((string)($_POST['finder_name'] ?? ''));
$rawPhone    = trim((string)($_POST['phone_number'] ?? ''));
$placeFound  = trim((string)($_POST['place_found'] ?? ''));
$dateFound   = trim((string)($_POST['date_found'] ?? ''));
$itemName    = trim((string)($_POST['item_name'] ?? ''));
$description = trim((string)($_POST['description'] ?? ''));

// Server-side digits-only phone guard
$phoneNumber = preg_replace('/\D+/', '', $rawPhone);
if (!preg_match('/^[0-9]{7,15}$/', $phoneNumber)) {
    header("Location: ../pages/register_found.php?error=invalid_phone");
    exit();
}

if ($finderName === '' || $itemName === '' || $description === '') {
    header("Location: ../pages/register_found.php?error=missing_fields");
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
        INSERT INTO found_items
            (user_id, finder_name, phone_number, category, item_name, description, item_photo, date_found, place_found)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $userId,
        $finderName,
        $phoneNumber,
        $category !== '' ? $category : null,
        $itemName,
        $description,
        $photoPath,
        $dateFound !== '' ? $dateFound : null,
        $placeFound !== '' ? $placeFound : null,
    ]);

    header("Location: ../pages/found_item.php?success=1");
    exit();
} catch (PDOException $e) {
    error_log('UniFind process_found error: ' . $e->getMessage());
    header("Location: ../pages/register_found.php?error=db");
    exit();
}
