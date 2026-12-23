<?php
/**
 * Lost Items Registry Page (pages/lost_item.php)
 *
 * Displays all reported lost items from the database with category filter
 * buttons, automatic category/icon matching, uploaded or default item photos,
 * and client-side filtering via external CSS/JS assets.
 */

// Start a session only if one is not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Flag used by shared layout includes to identify page context
$is_page = true;

// Database connection ($pdo)
require_once '../includes/db.php';
// Provides getItemCategories(), normalizeCategory(), detectMatchedCategory(), resolveItemPhotoPath(), and getDefaultPhotoForCategory()
require_once '../includes/item_helpers.php';

// Fetch all reported lost items, newest first
$stmt = $pdo->query("SELECT * FROM lost_items ORDER BY id DESC");
$lost_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Supported categories mapped to Font Awesome icon classes
$categories = getItemCategories();

/**
 * Return the first non-empty value from a list of candidate column names.
 *
 * @param array  $item    Associative row from lost_items.
 * @param array  $columns Ordered list of column keys to check.
 * @param string $default Fallback value when no column is populated.
 * @return mixed
 */
function getItemValue($item, $columns, $default = 'Not provided') {
    foreach ($columns as $column) {
        if (isset($item[$column]) && trim((string)$item[$column]) !== '') {
            return $item[$column];
        }
    }

    return $default;
}

// Render shared header and navigation bar
include '../includes/header.php';
?>

<!-- External Font Awesome icons and page-specific stylesheet -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="../asset/css/lost_item.css">
<link rel="stylesheet" href="../asset/css/lost_item.css">


<!-- LOST ITEMS CONTENT -->

<div class="lost-container">

    <h2 class="lost-title">Lost Items</h2>

    <p class="lost-subtitle">
        Browse items reported lost at Wachamo University.
    </p>

    <!-- Confirmation banner displayed after submitting a new lost item -->
    <?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>
        <div class="success-banner">
            Lost item reported successfully!
        </div>
    <?php endif; ?>


    <!-- CATEGORY FILTER BUTTONS -->

    <div class="category-buttons">

        <button
            type="button"
            class="active"
            onclick="filterLostItems('All Items', this)">
            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
            All Items
        </button>

        <?php foreach ($categories as $category => $iconClass): ?>

            <button
                type="button"
                onclick="filterLostItems(
                    <?php echo htmlspecialchars(json_encode($category), ENT_QUOTES); ?>,
                    this
                )">

                <i class="<?php echo htmlspecialchars($iconClass, ENT_QUOTES); ?>" aria-hidden="true"></i>
                <?php echo htmlspecialchars($category); ?>

            </button>

        <?php endforeach; ?>

    </div>


    <!-- Live count of visible lost items (populated by asset/js/lost_item.js) -->
    <p id="result-count"></p>


    <!-- LOST ITEMS GRID -->

    <div class="items-grid">

        <?php foreach ($lost_items as $item): ?>

            <?php

            // Determine the item's raw category, falling back to its name/title when missing
            $itemCategory = trim(
                getItemValue($item, ['category', 'item_category'], '')
            );

            if ($itemCategory === '') {
                $itemCategory = trim(
                    getItemValue($item, ['item_name', 'name', 'title'], '')
                );
            }

            // Match the item to a canonical category for icons and default photos
            $descriptionText = getItemValue($item, ['description', 'item_description', 'special_sign']);
            $matchedCategory = detectMatchedCategory(
                $itemCategory,
                $descriptionText !== 'Not provided' ? $descriptionText : ''
            );

            // Resolve uploaded photo or fall back to matching category default photo
            $rawPhoto = getItemValue(
                $item,
                ['item_photo', 'lost_photo', 'photo', 'image'],
                ''
            );
            $uploadedPhotoUrl = resolveItemPhotoPath($rawPhoto);
            $isDefaultPhoto = ($uploadedPhotoUrl === '');
            $displayPhotoUrl = $isDefaultPhoto
                ? getDefaultPhotoForCategory($matchedCategory)
                : $uploadedPhotoUrl;
            $photoAlt = $isDefaultPhoto
                ? (($matchedCategory !== '' ? $matchedCategory : 'Lost Item') . ' Default Photo')
                : 'Lost Item Photo';
            $categoryIcon = $categories[$matchedCategory] ?? 'fa-solid fa-tag';

            ?>

            <div
                class="item-card"
                data-category="<?php echo htmlspecialchars(normalizeCategory($itemCategory), ENT_QUOTES); ?>"
                data-matched-category="<?php echo htmlspecialchars(normalizeCategory($matchedCategory), ENT_QUOTES); ?>"
                data-category-raw="<?php echo htmlspecialchars(strtolower($itemCategory), ENT_QUOTES); ?>"
            >

                <!-- ITEM PHOTO -->

                <img
                    src="<?php echo htmlspecialchars($displayPhotoUrl, ENT_QUOTES); ?>"
                    alt="<?php echo htmlspecialchars($photoAlt, ENT_QUOTES); ?>"
                >


                <!-- ITEM INFORMATION -->

                <h3>
                    <?php echo htmlspecialchars(
                        getItemValue($item, ['item_name', 'name', 'title'], 'Unnamed Item')
                    ); ?>
                </h3>

                <p class="item-description">
                    <strong>Description:</strong>
                    <?php echo nl2br(htmlspecialchars($descriptionText)); ?>
                </p>

                <p>
                    <strong>Last Seen:</strong>
                    <?php echo htmlspecialchars(
                        getItemValue($item, ['last_seen', 'place_lost', 'location', 'lost_location'])
                    ); ?>
                </p>

                <p>
                    <strong>Date Lost:</strong>
                    <?php echo htmlspecialchars(
                        getItemValue($item, ['date_lost', 'lost_date', 'created_at'])
                    ); ?>
                </p>

                <p>
                    <strong>Reported By:</strong>
                    <?php echo htmlspecialchars(
                        getItemValue($item, ['fullname', 'username', 'reported_by', 'student_name'])
                    ); ?>
                </p>

               <?php
$phoneNumber = getItemValue(
    $item,
    ['phone_number', 'phone', 'contact_number'],
    ''
);

$cleanPhone = preg_replace('/[^0-9+]/', '', $phoneNumber);

$itemName = getItemValue($item, ['item_name', 'name', 'title'], 'Lost Item');
?>

<div class="card-actions">

    <!-- Contact Finder Button -->
    <?php if ($cleanPhone !== ''): ?>
        <a href="tel:<?php echo htmlspecialchars($cleanPhone); ?>"
           class="contact-btn">
            <i class="fa-solid fa-phone"></i> Contact Finder
        </a>
    <?php else: ?>
        <button type="button" disabled>
            Contact Unavailable
        </button>
    <?php endif; ?>

    <!-- Share Button -->
    <button type="button"
            class="share-btn"
            onclick="shareLostItem(this)"
            data-title="<?php echo htmlspecialchars($itemName, ENT_QUOTES); ?>"
            data-description="<?php echo htmlspecialchars($descriptionText, ENT_QUOTES); ?>">

        <i class="fa-solid fa-share-nodes"></i> Share

    </button>

</div>
            </div>

        <?php endforeach; ?>


        <!-- NO ITEMS MESSAGE -->

        <div class="no-items hidden" id="no-items">

            <h3>No Lost Items Available</h3>

            <p>
                There are currently no lost items in this category.
            </p>

        </div>

    </div>

</div>


<!-- External JavaScript for category filtering and item count -->
<script src="../asset/js/lost_item.js"></script>


</div> <!-- Closes .container opened in header.php -->

<!-- WACHAMO UNIVERSITY STUDENT UNION FOOTER -->


       <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>