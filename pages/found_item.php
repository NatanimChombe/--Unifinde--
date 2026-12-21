<?php
/**
 * Found Items Registry Page (pages/found_item.php)
 *
 * Displays all reported found items from the database with category filter
 * buttons, automatic category matching, uploaded or default item photos,
 * and client-side filtering via external CSS and shared JS assets.
 */

// Start a session only if one is not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Flag used by shared layout includes to identify page context
$is_page = true;

// Database connection ($pdo) and shared item category/photo helpers
require_once '../includes/db.php';
require_once '../includes/item_helpers.php';

// Fetch all reported found items, newest first
$stmt = $pdo->query("SELECT * FROM found_items ORDER BY id DESC");
$found_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Supported categories mapped to Font Awesome icon classes
$categories = getItemCategories();

// Render shared header and navigation bar
include '../includes/header.php';
?>

<!-- External Font Awesome icons and shared Lost & Found stylesheet -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="../asset/css/lost_item.css">
<link rel="stylesheet" href="../asset/css/lost_item.css">



<!-- FOUND ITEMS CONTENT -->

<div class="found-container">

    <h2 class="found-title">Found Items</h2>

    <p class="found-subtitle">
        Browse found items by selecting a category.
    </p>

    <?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>
        <div class="success-banner">
            Found item submitted successfully!
        </div>
    <?php endif; ?>


    <!-- CATEGORY BUTTONS -->

    <div class="category-buttons">

        <button
            type="button"
            class="active"
            onclick="filterItems('All Items', this)">
            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
            All Items
        </button>

        <?php foreach ($categories as $category => $iconClass): ?>

            <button
                type="button"
                onclick="filterItems(
                    <?php echo htmlspecialchars(json_encode($category), ENT_QUOTES); ?>,
                    this
                )">

                <i class="<?php echo htmlspecialchars($iconClass, ENT_QUOTES); ?>" aria-hidden="true"></i>
                <?php echo htmlspecialchars($category); ?>

            </button>

        <?php endforeach; ?>

    </div>


    <p id="result-count"></p>


    <!-- DISPLAY FOUND ITEMS -->

    <div class="items-grid">

        <?php foreach ($found_items as $item): ?>

            <?php

            // Use category first, then item name if category is empty
            $itemCategory = trim($item['category'] ?? '');

            if ($itemCategory === '') {
                $itemCategory = trim($item['item_name'] ?? '');
            }

            $matchedCategory = detectMatchedCategory($itemCategory, $item['description'] ?? '');
            $uploadedPhotoUrl = resolveItemPhotoPath($item['item_photo'] ?? '');
            $isDefaultPhoto = ($uploadedPhotoUrl === '');
            $displayPhotoUrl = $isDefaultPhoto
                ? getDefaultPhotoForCategory($matchedCategory)
                : $uploadedPhotoUrl;
            $photoAlt = $isDefaultPhoto
                ? (($matchedCategory !== '' ? $matchedCategory : 'Found Item') . ' Default Photo')
                : 'Found Item Photo';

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
                    <?php echo htmlspecialchars($item['item_name'] ?? 'Unnamed Item'); ?>
                </h3>

                <p class="item-description">
                    <strong>Description:</strong>
                    <?php echo nl2br(htmlspecialchars($item['description'] ?? '')); ?>
                </p>

                <p>
                    <strong>Date Found:</strong>
                    <?php echo htmlspecialchars($item['date_found'] ?? 'Not provided'); ?>
                </p>

                <p>
                    <strong>Place Found:</strong>
                    <?php echo htmlspecialchars($item['place_found'] ?? 'Not provided'); ?>
                </p>

                <p>
                    <strong>Finder Name:</strong>
                    <?php echo htmlspecialchars($item['finder_name'] ?? 'Not provided'); ?>
                </p>

                <div class="item-actions">

    <!-- Contact Finder Button -->
    <a href="tel:<?php echo htmlspecialchars($item['phone_number']); ?>"
       class="contact-btn">
        <i class="fas fa-phone"></i> Contact Finder
    </a>

    <!-- Share Button -->
    <button class="share-btn"
            onclick="shareItem(this)"
            data-title="<?php echo htmlspecialchars($item['item_name']); ?>"
            data-url="<?php echo htmlspecialchars('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>">
        <i class="fas fa-share-alt"></i> Share
    </button>

</div>
            </div>

        <?php endforeach; ?>


        <!-- EMPTY CATEGORY MESSAGE -->

        <div class="no-items hidden" id="no-items">

            <h3>No Found Items Available</h3>

            <p>
                There are currently no items in this category.
            </p>

        </div>

    </div>

</div>


<!-- Shared JavaScript for category filtering and item count (merged with lost_item.js) -->
<script src="../asset/js/lost_item.js"></script>


</div> <!-- Closes .container opened in header.php -->

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
