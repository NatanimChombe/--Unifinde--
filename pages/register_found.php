<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_page = true;

require_once '../includes/db.php';
require_once '../includes/item_helpers.php';

$categories = getItemCategories();

$finderName  = $_SESSION['fullname'] ?? '';
$finderPhone = preg_replace('/\D+/', '', (string)($_SESSION['phone_number'] ?? ''));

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

$errorCode = $_GET['error'] ?? '';
$errorMessages = [
    'invalid_phone'  => 'Phone number must contain 7 to 15 digits only.',
    'missing_fields' => 'Please fill in all required found-item fields.',
    'db'             => 'Database error while saving the found item. Please try again.',
];

include '../includes/header.php';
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
    .upload-dropzone { border: 1.5px dashed #0B2545; border-radius: 10px; padding: 24px; text-align: center; background: #f8fafc; }
    .upload-dropzone label { display: inline-block; background: #0B2545; color: #fff; padding: 9px 20px; border-radius: 8px; cursor: pointer; font-weight: 500; margin: 8px 0; }
    .upload-dropzone input { display: none; }
    .form-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px; padding-top: 20px; border-top: 1.5px solid #cbd5e1; }
    .btn-cancel-link { padding: 11px 22px; border-radius: 8px; background: #f1f5f9; color: #0B2545; border: 1.5px solid #cbd5e1; text-decoration: none; font-weight: 500; }
    .btn-submit-orange { background: #F97316; color: #fff; border: 1.5px solid #F97316; padding: 11px 26px; border-radius: 8px; font-weight: 600; cursor: pointer; }
    @media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } .form-actions { flex-direction: column; } }
</style>

<main class="found-register-container">
    <h2 class="found-register-title">Register Found Item</h2>
    <p class="found-register-subtitle">
        Login is optional &mdash; you can register a found item as a guest, but completing the item details below is required.
    </p>

    <?php if ($errorCode !== ''): ?>
        <div class="error-banner">
            <?php echo htmlspecialchars($errorMessages[$errorCode] ?? 'Unable to submit found item. Please try again.', ENT_QUOTES); ?>
        </div>
    <?php endif; ?>

    <form action="../actions/process_found.php" method="POST" enctype="multipart/form-data" class="found-register-card">
        <div class="form-section">
            <h3 class="form-section-title">Item Category</h3>
            <div class="category-buttons">
                <?php $firstCat = true; ?>
                <?php foreach ($categories as $category => $iconClass): ?>
                    <label class="cat-pill">
                        <input type="radio" name="category" value="<?php echo htmlspecialchars($category, ENT_QUOTES); ?>" <?php echo $firstCat ? 'required' : ''; ?>>
                        <i class="<?php echo htmlspecialchars($iconClass, ENT_QUOTES); ?>" aria-hidden="true"></i>
                        <?php echo htmlspecialchars($category); ?>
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
                    <input type="text" id="finder_name" name="finder_name" value="<?php echo htmlspecialchars($finderName); ?>" placeholder="Enter your full name" required>
                </div>
                <div class="form-card-group">
                    <label for="phone_number">Phone Number (Digits Only)</label>
                    <input
                        type="tel"
                        id="phone_number"
                        name="phone_number"
                        value="<?php echo htmlspecialchars($finderPhone); ?>"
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
            <div class="upload-dropzone">
                <div style="font-size:1.8rem;margin-bottom:6px;color:#0B2545"><i class="fa-solid fa-camera" aria-hidden="true"></i></div>
                <label for="item_photo">Choose Photo</label>
                <input type="file" name="item_photo" id="item_photo" accept=".jpg,.jpeg,.png,.webp">
                <p>JPG, PNG or WEBP &bull; Max 5MB</p>
                <span id="found-file-name">No file selected</span>
            </div>
        </div>

        <div class="form-actions">
            <a href="../index.php" class="btn-cancel-link">Cancel</a>
            <button type="submit" name="submit_found" class="btn-submit-orange">Submit Found Item</button>
        </div>
    </form>
</main>

<script>
    const foundItemTypes = <?php echo json_encode($categoryItemTypes, JSON_UNESCAPED_UNICODE); ?>;
    document.querySelectorAll('input[name="category"]').forEach(radio => {
        radio.addEventListener('change', function () {
            const select = document.getElementById('item_name');
            select.innerHTML = '<option value="">Select item type</option>';
            (foundItemTypes[this.value] || [this.value]).forEach(type => {
                const option = document.createElement('option');
                option.value = option.textContent = type;
                select.appendChild(option);
            });
        });
    });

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

    document.getElementById('item_photo').addEventListener('change', function () {
        const file = this.files[0];
        const fileName = document.getElementById('found-file-name');
        if (!file) { fileName.textContent = 'No file selected'; return; }
        if (file.size > 5 * 1024 * 1024) { alert('Photo must be less than 5 MB'); this.value = ''; fileName.textContent = 'No file selected'; return; }
        fileName.textContent = 'Selected: ' + file.name;
    });
</script>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
