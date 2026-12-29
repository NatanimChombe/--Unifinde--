 <?php
require_once __DIR__ . '/../includes/auth_guard.php';
unifind_require_login('login_required_lost', '/pages/register_lost.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_page = true;

require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/item_helpers.php';

if (function_exists('unifind_require_login')) {
    unifind_require_login('login_required_lost');
} else {
    $isAuthed = isset($_SESSION['user_id'])
        || isset($_SESSION['admin_id'])
        || (($_SESSION['role'] ?? '') === 'admin');
    if (!$isAuthed) {
        $redirect = urlencode($_SERVER['REQUEST_URI'] ?? '/pages/register_lost.php');
        header('Location: /pages/login.php?error=login_required_lost&redirect=' . $redirect);
        exit();
    }
}

$categories = function_exists('getItemCategories') ? getItemCategories() : [
    'Student ID'     => 'fa-solid fa-id-card',
    'Meal Card'      => 'fa-solid fa-utensils',
    'National ID'    => 'fa-solid fa-address-card',
    'ATM Card'       => 'fa-solid fa-credit-card',
    'Driver License' => 'fa-solid fa-id-badge',
    'Bank Book'      => 'fa-solid fa-book',
    'PC'             => 'fa-solid fa-laptop',
    'Passport'       => 'fa-solid fa-passport',
];

$ownerName  = $_SESSION['fullname'] ?? '';
$ownerPhone = preg_replace('/\D+/', '', (string)($_SESSION['phone_number'] ?? ''));

$categoryItemTypes = [
    'Student ID'     => ['Student ID Card'],
    'Meal Card'      => ['Meal Card'],
    'National ID'    => ['National ID Card'],
    'ATM Card'       => ['CBE', 'Dashen Bank', 'Awash Bank', 'Abay Bank', 'Bunna Bank', 'Other Bank'],
    'Driver License' => ['Driving License'],
    'Bank Book'      => ['Bank Book'],
    'PC'             => ['Laptop', 'Desktop Computer', 'All-in-One Computer', 'Tablet Computer'],
    'Passport'       => ['Passport'],
];

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemName    = trim((string)($_POST['item_name'] ?? ''));
    $specialSign = trim((string)($_POST['special_sign'] ?? ''));
    $dateLost    = trim((string)($_POST['date_lost'] ?? ''));
    $placeLost   = trim((string)($_POST['place_lost'] ?? ''));
    $userId      = (int)($_SESSION['user_id'] ?? $_SESSION['admin_id'] ?? 0);

    if ($itemName === '' || $dateLost === '' || $placeLost === '') {
        $error = 'Please fill in all required lost-item fields.';
    } else {
        $photoPath = '';

        if (!empty($_FILES['item_photo']['name']) && (int)$_FILES['item_photo']['error'] === UPLOAD_ERR_OK) {
            $ext     = strtolower(pathinfo((string)$_FILES['item_photo']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (!in_array($ext, $allowed, true)) {
                $error = 'Only JPG, JPEG, PNG, WEBP, and GIF images are allowed.';
            } elseif ((int)$_FILES['item_photo']['size'] > 5 * 1024 * 1024) {
                $error = 'Photo must be less than 5 MB.';
            } else {
                $uploadDir = __DIR__ . '/../uploads';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0755, true);
                }
                $filename = 'lost_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
                $dest     = $uploadDir . '/' . $filename;
                if (move_uploaded_file($_FILES['item_photo']['tmp_name'], $dest)) {
                    $photoPath = 'uploads/' . $filename;
                } else {
                    $error = 'Failed to save uploaded image.';
                }
            }
        }

        if ($error === '') {
            try {
                if (!isset($pdo) || !($pdo instanceof PDO)) {
                    throw new RuntimeException('Database connection ($pdo) is not initialized.');
                }
                $stmt = $pdo->prepare(
                    'INSERT INTO lost_items (user_id, item_name, special_sign, date_lost, place_lost, item_photo) VALUES (?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $userId > 0 ? $userId : null,
                    $itemName,
                    $specialSign,
                    $dateLost,
                    $placeLost,
                    $photoPath,
                ]);
                $success = 'Lost item registered successfully!';
            } catch (Throwable $e) {
                error_log('Register lost item error: ' . $e->getMessage());
                $error = 'Database error while saving the lost item. Please try again.';
            }
        }
    }
}

$errorCode = $_GET['error'] ?? '';
$errorMessages = [
    'invalid_phone'  => 'Phone number must contain 7 to 15 digits only.',
    'missing_fields' => 'Please fill in all required lost-item fields.',
    'db'             => 'Database error while saving the lost item. Please try again.',
];
if ($error === '' && $errorCode !== '') {
    $error = $errorMessages[$errorCode] ?? 'Unable to submit lost item. Please try again.';
}

include __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
    .found-register-container { max-width: 1200px; margin: 36px auto; padding: 0 24px; color: #1e293b; }
    .found-register-title { text-align: center; font-size: 1.9rem; color: #0B2545; margin-bottom: 6px; }
    .found-register-subtitle { text-align: center; color: #64748b; margin-bottom: 28px; }
    .found-register-card { background: #fff; border: 1.5px solid #cbd5e1; border-top: 4px solid #0B2545; border-radius: 10px; padding: 32px; }
    .error-banner { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-weight: 600; }
    .success-banner { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-weight: 600; }
    .form-section { margin-bottom: 26px; padding-bottom: 22px; border-bottom: 1px solid #e2e8f0; }
    .form-section:last-of-type { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .form-section-title { font-size: 1.08rem; font-weight: 600; color: #0B2545; margin-bottom: 14px; padding-bottom: 5px; border-bottom: 2.5px solid #0B2545; display: inline-block; }
    .form-grid { display: grid; gap: 16px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .form-card-group label { display: block; font-weight: 500; margin-bottom: 6px; font-size: 0.9rem; color: #0B2545; }
    .form-card-group input, .form-card-group select, .form-card-group textarea { width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; background: #f8fafc; font-family: inherit; box-sizing: border-box; }
    .form-card-group textarea { resize: vertical; min-height: 90px; }
    .category-buttons { display: flex; flex-wrap: wrap; gap: 10px; }
    .cat-pill { position: relative; display: inline-flex; align-items: center; gap: 8px; background: #0B2545; color: #fff; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-size: 0.92rem; font-weight: 500; border: 1.5px solid #0B2545; }
    .cat-pill input { position: absolute; opacity: 0; width: 1px; height: 1px; pointer-events: none; }
    .cat-pill:has(input:checked) { background: #F97316; border-color: #F97316; }
    .cat-pill:has(input:focus-visible) { outline: 3px solid #0B2545; outline-offset: 2px; }
    .mobile-category-group { display: none; }
    .upload-dropzone { border: 1.5px dashed #0B2545; border-radius: 10px; padding: 24px; text-align: center; background: #f8fafc; }
    .upload-dropzone label { display: inline-block; background: #0B2545; color: #fff; padding: 9px 20px; border-radius: 8px; cursor: pointer; font-weight: 500; margin: 8px 0; }
    .upload-dropzone input { display: none; }
    .form-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px; padding-top: 20px; border-top: 1.5px solid #cbd5e1; }
    .btn-cancel-link { padding: 11px 22px; border-radius: 8px; background: #f1f5f9; color: #0B2545; border: 1.5px solid #cbd5e1; text-decoration: none; font-weight: 500; }
    .btn-submit-orange { background: #F97316; color: #fff; border: 1.5px solid #F97316; padding: 11px 26px; border-radius: 8px; font-weight: 600; cursor: pointer; }
    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
        .form-actions { flex-direction: column; }
        .category-section { display: none; }
        .mobile-category-group { display: block; }
    }
</style>

<main class="found-register-container">
    <h2 class="found-register-title">Register Lost Item</h2>
    <p class="found-register-subtitle">
        Complete the item details below so others on campus can help identify and return your lost item.
    </p>

    <?php if ($success !== ''): ?>
        <div class="success-banner">
            <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="error-banner">
            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <form action="/pages/register_lost.php" method="POST" enctype="multipart/form-data" class="found-register-card">
        <div class="form-section category-section">
            <h3 class="form-section-title">Item Category</h3>
            <div class="category-buttons">
                <?php $firstCat = true; ?>
                <?php foreach ($categories as $category => $iconClass): ?>
                    <label class="cat-pill">
                        <input type="radio" name="category" value="<?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $firstCat ? 'required' : ''; ?>>
                        <i class="<?php echo htmlspecialchars($iconClass, ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></i>
                        <?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>
                    </label>
                    <?php $firstCat = false; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="form-section">
            <h3 class="form-section-title">Owner Information</h3>
            <div class="form-grid form-grid-2">
                <div class="form-card-group">
                    <label for="owner_name">Full Name</label>
                    <input type="text" id="owner_name" name="owner_name" value="<?php echo htmlspecialchars($ownerName, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter your full name" required>
                </div>
                <div class="form-card-group">
                    <label for="phone_number">Phone Number (Digits Only)</label>
                    <input
                        type="tel"
                        id="phone_number"
                        name="phone_number"
                        value="<?php echo htmlspecialchars($ownerPhone, ENT_QUOTES, 'UTF-8'); ?>"
                        placeholder="09XXXXXXXX"
                        inputmode="numeric"
                        pattern="[0-9]{7,15}"
                        maxlength="15"
                        title="Enter 7 to 15 digits only (no letters or symbols)"
                        required
                    >
                </div>
            </div>
        </div>

        <div class="form-section">
            <h3 class="form-section-title">Place &amp; Date Lost</h3>
            <div class="form-grid form-grid-2">
                <div class="form-card-group">
                    <label for="place_lost">Place Lost</label>
                    <select id="place_lost" name="place_lost" required>
                        <option value="">Select place</option>
                        <option>Library</option>
                        <option>Cafeteria</option>
                        <option>Classroom</option>
                        <option>Laboratory</option>
                        <option>Student Dormitory</option>
                        <option>Administration Building</option>
                        <option>Playground</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="form-card-group">
                    <label for="date_lost">Date Lost</label>
                    <input type="date" id="date_lost" name="date_lost" required>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h3 class="form-section-title">Item Details</h3>
            <div class="form-grid form-grid-2">
                <div class="form-card-group mobile-category-group">
                    <label for="mobile_category">Item Category</label>
                    <select id="mobile_category">
                        <option value="">Select item category</option>
                        <?php foreach ($categories as $category => $iconClass): ?>
                            <option value="<?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-card-group">
                    <label for="item_name">Item Type</label>
                    <select name="item_name" id="item_name" required>
                        <option value="">Select item type</option>
                    </select>
                </div>
                <div class="form-card-group">
                    <label for="special_sign">Special Sign / Item Description</label>
                    <textarea id="special_sign" name="special_sign" placeholder="Describe the lost item (color, marks, unique signs, etc.)" required></textarea>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h3 class="form-section-title">Item Photo <small style="color:#64748b;font-weight:400">(Optional)</small></h3>
            <div class="upload-dropzone">
                <div style="font-size:1.8rem;margin-bottom:6px;color:#0B2545"><i class="fa-solid fa-camera" aria-hidden="true"></i></div>
                <label for="item_photo">Choose Photo</label>
                <input type="file" name="item_photo" id="item_photo" accept=".jpg,.jpeg,.png,.webp">
                <p>JPG, PNG or WEBP &bull; Max 5MB</p>
                <span id="lost-file-name">No file selected</span>
            </div>
        </div>

        <div class="form-actions">
            <a href="/index.php" class="btn-cancel-link">Cancel</a>
            <button type="submit" name="submit_lost" class="btn-submit-orange">Submit Lost Item</button>
        </div>
    </form>
</main>

<script>
    const lostItemTypes = <?php echo json_encode($categoryItemTypes, JSON_UNESCAPED_UNICODE); ?>;
    const mobileCatSelect = document.getElementById('mobile_category');
    const radioInputs = Array.from(document.querySelectorAll('input[name="category"]'));

    function populateItemTypes(categoryValue) {
        const select = document.getElementById('item_name');
        select.innerHTML = '<option value="">Select item type</option>';
        if (!categoryValue) return;
        (lostItemTypes[categoryValue] || [categoryValue]).forEach(type => {
            const option = document.createElement('option');
            option.value = option.textContent = type;
            select.appendChild(option);
        });
    }

    function syncCategoryRequired() {
        const isMobile = window.innerWidth <= 768;
        radioInputs.forEach((radio, idx) => {
            radio.required = !isMobile && idx === 0;
        });
        if (mobileCatSelect) {
            mobileCatSelect.required = isMobile;
        }
    }

    radioInputs.forEach(radio => {
        radio.addEventListener('change', function () {
            if (mobileCatSelect) mobileCatSelect.value = this.value;
            populateItemTypes(this.value);
        });
    });

    if (mobileCatSelect) {
        mobileCatSelect.addEventListener('change', function () {
            const chosen = this.value;
            radioInputs.forEach(radio => {
                radio.checked = (radio.value === chosen);
            });
            populateItemTypes(chosen);
        });
    }

    syncCategoryRequired();
    window.addEventListener('resize', syncCategoryRequired);

    const lostPhone = document.getElementById('phone_number');
    function enforceDigitsOnly(input) {
        const cleaned = input.value.replace(/\D+/g, '').slice(0, 15);
        if (input.value !== cleaned) input.value = cleaned;
    }
    lostPhone.addEventListener('input', () => enforceDigitsOnly(lostPhone));
    lostPhone.addEventListener('paste', (e) => {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text') || '';
        const cleaned = text.replace(/\D+/g, '').slice(0, 15 - lostPhone.value.length);
        lostPhone.value = (lostPhone.value + cleaned).slice(0, 15);
    });

    document.getElementById('item_photo').addEventListener('change', function () {
        const file = this.files[0];
        const fileName = document.getElementById('lost-file-name');
        if (!file) { fileName.textContent = 'No file selected'; return; }
        if (file.size > 5 * 1024 * 1024) { alert('Photo must be less than 5 MB'); this.value = ''; fileName.textContent = 'No file selected'; return; }
        fileName.textContent = 'Selected: ' + file.name;
    });
</script>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
