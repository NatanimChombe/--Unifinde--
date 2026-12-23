/**
 * Shared category filtering logic for pages/lost_item.php and pages/found_item.php.
 * Filters rendered .item-card elements by category button selection,
 * updates the visible result counter, and toggles the empty-state message.
 */

/**
 * Normalize a category label to lowercase alphanumeric characters
 * to match the PHP normalizeCategory() helper output.
 *
 * @param {string} value - Raw category string.
 * @returns {string} Normalized category string.
 */
function normalizeLostCategory(value) {
    return value.toLowerCase().replace(/[^a-z0-9]/g, '');
}

/**
 * Determine whether an item card matches the selected category filter.
 * Checks normalized category, server-matched category, and whole-word fallback
 * (e.g., when category falls back to item_name such as "My Student ID").
 *
 * @param {HTMLElement} card - The .item-card element to evaluate.
 * @param {string} category - Selected category name (or 'All Items').
 * @returns {boolean} True if the card should be visible.
 */
function matchesLostCategory(card, category) {
    if (category === 'All Items') {
        return true;
    }

    const itemCategory = card.dataset.category || '';
    const matchedCategory = card.dataset.matchedCategory || '';
    const itemCategoryRaw = card.dataset.categoryRaw || '';
    const normalizedTarget = normalizeLostCategory(category);

    // Direct match against the item's normalized category or detected category
    if (itemCategory === normalizedTarget || matchedCategory === normalizedTarget) {
        return true;
    }

    // Fallback: match the category phrase on word boundaries inside raw category text
    const escapedWords = category
        .trim()
        .toLowerCase()
        .replace(/[.*+?^${}()|[\]\\]/g, '\\$&')
        .replace(/\s+/g, '\\s+');
    const wordPattern = new RegExp('(?:^|\\b)' + escapedWords + '(?:\\b|$)', 'i');

    return wordPattern.test(itemCategoryRaw);
}

/**
 * Filter all item cards by category, update the result count,
 * toggle the empty-state banner, and mark the clicked button active.
 *
 * @param {string} category - Category label to filter by.
 * @param {HTMLButtonElement} button - Clicked category filter button.
 */
function filterLostItems(category, button) {
    const cards = document.querySelectorAll('.item-card');
    const noItems = document.getElementById('no-items');
    const resultCount = document.getElementById('result-count');
    let visibleCount = 0;

    cards.forEach(function(card) {
        if (matchesLostCategory(card, category)) {
            card.classList.remove('hidden');
            visibleCount++;
        } else {
            card.classList.add('hidden');
        }
    });

    // Show the empty-state message only when zero cards match
    if (visibleCount === 0) {
        noItems.classList.remove('hidden');
    } else {
        noItems.classList.add('hidden');
    }

    resultCount.textContent = visibleCount + ' item(s) found';

    // Update active button state
    document.querySelectorAll('.category-buttons button')
        .forEach(function(btn) {
            btn.classList.remove('active');
        });

    button.classList.add('active');
}

// Aliases so found_item.php (which calls filterItems) shares this exact logic
const normalizeCategory = normalizeLostCategory;
const matchesCategory = matchesLostCategory;
const filterItems = filterLostItems;

// Show all items and initialize the counter when the page finishes loading
document.addEventListener('DOMContentLoaded', function() {
    const firstButton = document.querySelector('.category-buttons button');
    if (firstButton) {
        filterLostItems('All Items', firstButton);
    }
});
// Share Lost Item Information
async function shareLostItem(button) {

    const title = button.dataset.title;
    const description = button.dataset.description;

    const shareData = {
        title: title,
        text: title + "\nDescription: " + description,
        url: window.location.href
    };

    try {
        if (navigator.share) {
            await navigator.share(shareData);
        } else {
            await navigator.clipboard.writeText(
                shareData.text + "\n" + shareData.url
            );

            alert("Item information copied successfully!");
        }
    } catch (error) {
        console.log("Sharing cancelled or unavailable.");
    }
}
