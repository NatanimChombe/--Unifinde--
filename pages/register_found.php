 <?php
require_once __DIR__ . '/../includes/auth_guard.php';
unifind_require_login('login_required_found', '/pages/register_found.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/item_helpers.php';

// Mandatory login before viewing or submitting Register Found Item
unifind_require_login('login_required_found', '/pages/register_found.php');

$is_page = true;

$categories = function_exists('getItemCategories') ? getItemCategories() : array(
    'Student ID'     => 'fa-solid fa-id-card',
    'Meal Card'      => 'fa-solid fa-utensils',
    'National ID'    => 'fa-solid fa-address-card',
    'ATM Card'       => 'fa-solid fa-credit-card',
    'Driver License' => 'fa-solid fa-id-badge',
    'Bank Book'      => 'fa-solid fa-book',
    'PC'             => 'fa-solid fa-laptop',
    'Passport'       => 'fa-solid fa-passport',
);

$finderName  = $_SESSION['fullname'] ?? '';
$finderPhone = preg_replace('/\D+/', '', (string) ($_SESSION['phone_number'] ?? ''));

$categoryItemTypes = array(
    'Student ID'     => array('Student ID Card'),
    'Meal Card'      => array('Meal Card'),
    'National ID'    => array('National ID Card'),
    'ATM Card'       => array('CBE', 'Dashen Bank', 'Awash Bank', 'Abay Bank', 'Bunna Bank', 'Other Bank'),
    'Driver License' => array('Driving License'),
    'Bank Book'      => array('Bank Book'),
    'PC'             => array('Laptop', 'Desktop Computer', 'All-in-One Computer', 'Tablet Computer'),
    'Passport'       => array('Passport'),
);

$errorCode = $_GET['error'] ?? '';
$errorMessages = array(
    'invalid_phone'  => 'Phone number must contain 7 to 15 digits only.',
    'missing_fields' => 'Please fill in all required found-item fields.',
    'db'             => 'Database error while saving the found item. Please try again.',
);

include __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
    .found-register-container { max-width: 1200px; margin: 36px auto; padding: 0 24px; color: #1e293b; }
    .found-register-title { text-align: center; font-size: 1.9rem; color: #0B2545; margin-bottom: 6px; }
    .found-register-subtitle { text-align: center; color: #64748b; margin-bottom: 28px; }
    .found-register-card { background: #fff; border: 1.5px solid #cbd5e1; border-top: 4px solid #0B2545; border-radius: 10px; padding: 32px; }
    .error-banner { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-weight: 600; }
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
    .upload-dropzone { border: 1.5px dashed #0B2545; border-radius: 10px; padding: 24px; text-align: center; background: #f8fafc; cursor: pointer; touch-action: manipulation; }
    .upload-dropzone label { display: inline-block; background: #0B2545; color: #fff; padding: 9px 20px; border-radius: 8px; cursor: pointer; font-weight: 500; margin: 8px 0; touch-action: manipulation; }
    .upload-dropzone input[type="file"] { position: fixed; left: -9999px; opacity: 0; width: 1px; height: 1px; }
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
    <h2 class="found-register-title">Register Found Item</h2>
    <p class="found-register-subtitle">
        Complete the item details below to register a found item at Wachemo University.
    </p>

    <?php if ($errorCode !== ''): ?>
        <div class="error-banner">
            <?php echo htmlspecialchars($errorMessages[$errorCode] ?? 'Unable to submit found item. Please try again.', ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <form action="/actions/process_found.php" method="POST" enctype="multipart/form-data" class="found-register-card">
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
            <h3 class="form-section-title">Finder Information</h3>
            <div class="form-grid form-grid-2">
                <div class="form-card-group">
                    <label for="finder_name">Finder Name</label>
                    <input type="text" id="finder_name" name="finder_name" value="<?php echo htmlspecialchars($finderName, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter your full name" required>
                </div>
                <div class="form-card-group">
                    <label for="phone_number">Phone Number (Digits Only)</label>
                    <input
                        type="tel"
                        id="phone_number"
                        name="phone_number"
                        value="<?php echo htmlspecialchars($finderPhone, ENT_QUOTES, 'UTF-8'); ?>"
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
            <h3 class="form-section-title">Place &amp; Date Found</h3>
            <div class="form-grid form-grid-2">
                <div class="form-card-group">
                    <label for="place_found">Place Found</label>
                    <select id="place_found" name="place_found" required>
                        <option value="">Select place</option>
                        <option>Library</option><option>Cafeteria</option><option>Classroom</option>
                        <option>Laboratory</option><option>Student Dormitory</option>
                        <option>Administration Building</option><option>Playground</option><option>Other</option>
                    </select>
                </div>
                <div class="form-card-group">
                    <label for="date_found">Date Found</label>
                    <input type="date" id="date_found" name="date_found" required>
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
                    <label for="description">Item Description</label>
                    <textarea id="description" name="description" placeholder="Describe the found item (color, marks, etc.)" required></textarea>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h3 class="form-section-title">Item Photo <small style="color:#64748b;font-weight:400">(Optional)</small></h3>
            <div class="upload-dropzone" id="found-register-dropzone">
                <div style="font-size:1.8rem;margin-bottom:6px;color:#0B2545"><i class="fa-solid fa-camera" aria-hidden="true"></i></div>
                <label for="item_photo" id="found-register-label">Choose Photo</label>
                <input type="file" name="item_photo" id="item_photo" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp">
                <p>JPG, PNG or WEBP &bull; Max 5MB</p>
                <span id="found-file-name">No file selected</span>
            </div>
        </div>

        <div class="form-actions">
            <a href="/index.php" class="btn-cancel-link">Cancel</a>
            <button type="submit" name="submit_found" class="btn-submit-orange">Submit Found Item</button>
        </div>
    </form>
</main>

<script>
    const foundItemTypes  = <?php echo json_encode($categoryItemTypes, JSON_UNESCAPED_UNICODE); ?>;
    const mobileCatSelect = document.getElementById('mobile_category');
    const radioInputs     = Array.from(document.querySelectorAll('input[name="category"]'));

    function populateItemTypes(categoryValue) {
        const select = document.getElementById('item_name');
        select.innerHTML = '<option value="">Select item type</option>';
        if (!categoryValue) return;
        (foundItemTypes[categoryValue] || [categoryValue]).forEach(type => {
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

    const foundPhone = document.getElementById('phone_number');
    function enforceDigitsOnly(input) {
        const cleaned = input.value.replace(/\D+/g, '').slice(0, 15);
        if (input.value !== cleaned) input.value = cleaned;
    }
    foundPhone.addEventListener('input', () => enforceDigitsOnly(foundPhone));
    foundPhone.addEventListener('paste', (e) => {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text') || '';
        const cleaned = text.replace(/\D+/g, '').slice(0, 15 - foundPhone.value.length);
        foundPhone.value = (foundPhone.value + cleaned).slice(0, 15);
    });

    const photoInput = document.getElementById('item_photo');
    const photoLabel = document.getElementById('found-register-label');
    const dropzone   = document.getElementById('found-register-dropzone');

    if (dropzone && photoInput) {
        dropzone.addEventListener('click', function (e) {
            if (e.target === photoInput) return;
            if (photoLabel && (e.target === photoLabel || photoLabel.contains(e.target))) {
                e.preventDefault();
            }
            photoInput.click();
        });
    }

    photoInput.addEventListener('change', function () {
        const file = this.files && this.files[0];
        const fileName = document.getElementById('found-file-name');
        if (!file) { fileName.textContent = 'No file selected'; return; }
        if (file.size > 5 * 1024 * 1024) { alert('Photo must be less than 5 MB'); this.value = ''; fileName.textContent = 'No file selected'; return; }
        fileName.textContent = 'Selected: ' + file.name;
    });
</script>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
