<?php
session_start();

require_once '../includes/db.php';

// Check if the student is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php?error=access_denied");
    exit();
}

// Check form submission
if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !isset($_POST['submit_lost'])) {

    header("Location: ../pages/register_lost.php");
    exit();
}


// Get form information
$user_id      = $_SESSION['user_id'];
$student_name = trim($_POST['student_name'] ?? '');
$student_id   = trim($_POST['student_id'] ?? '');
$phone_number = trim($_POST['phone_number'] ?? '');
$category     = trim($_POST['category'] ?? '');
$item_name    = trim($_POST['item_name'] ?? '');
$special_sign = trim($_POST['special_sign'] ?? '');
$date_lost    = !empty($_POST['date_lost']) ? $_POST['date_lost'] : null;
$place_lost   = !empty($_POST['place_lost']) ? trim($_POST['place_lost']) : null;


// Check required information
if (
    $student_name === '' ||
    $student_id === '' ||
    $phone_number === '' ||
    $category === '' ||
    $item_name === ''
) {
    die("Please complete all required fields.");
}


// Allowed categories
$allowed_categories = [
    'Student ID',
    'Meal Card',
    'National ID',
    'ATM Card',
    'Passport',
    'Driving License',
    'PC'
];

if (!in_array($category, $allowed_categories, true)) {
    die("Invalid item category.");
}


// Photo is optional
$photo_name = null;
$uploaded_file_path = null;

try {

    // Check whether a photo was uploaded
    if (
        isset($_FILES['item_photo']) &&
        $_FILES['item_photo']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['item_photo']['error'] !== UPLOAD_ERR_OK) {
            die("There was a problem uploading your photo.");
        }

        // Maximum photo size: 5 MB
        if ($_FILES['item_photo']['size'] > 5 * 1024 * 1024) {
            die("Photo must not be larger than 5 MB.");
        }

        // Check actual image type
        $finfo = new finfo(FILEINFO_MIME_TYPE);

        $mime_type = $finfo->file(
            $_FILES['item_photo']['tmp_name']
        );

        $allowed_types = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (
            !isset($allowed_types[$mime_type]) ||
            getimagesize($_FILES['item_photo']['tmp_name']) === false
        ) {
            die("Please upload a valid JPG, PNG, or WEBP image.");
        }

        // Generate unique photo filename
        $extension = $allowed_types[$mime_type];

        $photo_name = bin2hex(random_bytes(16)) . '.' . $extension;

        // Upload folder
        $upload_directory = __DIR__ . '/../asset/upload/';

        if (
            !is_dir($upload_directory) ||
            !is_writable($upload_directory)
        ) {
            die("The photo upload folder is missing or not writable.");
        }

        $uploaded_file_path = $upload_directory . $photo_name;

        // Save uploaded photo
        if (!move_uploaded_file(
            $_FILES['item_photo']['tmp_name'],
            $uploaded_file_path
        )) {
            die("Unable to save the uploaded photo.");
        }
    }


    // Insert information into the database
    $sql = "INSERT INTO lost_items
            (
                user_id,
                student_name,
                student_id,
                phone_number,
                category,
                item_name,
                special_sign,
                item_photo,
                date_lost,
                place_lost
            )
            VALUES
            (
                :user_id,
                :student_name,
                :student_id,
                :phone_number,
                :category,
                :item_name,
                :special_sign,
                :item_photo,
                :date_lost,
                :place_lost
            )";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':user_id'      => $user_id,
        ':student_name' => $student_name,
        ':student_id'   => $student_id,
        ':phone_number' => $phone_number,
        ':category'     => $category,
        ':item_name'    => $item_name,
        ':special_sign' => $special_sign,
        ':item_photo'   => $photo_name,
        ':date_lost'    => $date_lost,
        ':place_lost'   => $place_lost
    ]);


    // Redirect after successful registration
    header("Location: ../pages/lost_item.php?success=1");
    exit();


} catch (PDOException $e) {

    // Delete uploaded photo if database insertion fails
    if (
        $uploaded_file_path !== null &&
        file_exists($uploaded_file_path)
    ) {
        unlink($uploaded_file_path);
    }

    error_log($e->getMessage());

    die("Unable to register the lost item. Please check the database configuration.");


} catch (Throwable $e) {

    // Delete uploaded photo if another error occurs
    if (
        $uploaded_file_path !== null &&
        file_exists($uploaded_file_path)
    ) {
        unlink($uploaded_file_path);
    }

    error_log($e->getMessage());

    die("An unexpected error occurred while registering the lost item.");

}
?>
