<?php

/**
 * Return the supported item categories mapped to their Font Awesome icon classes.
 */
function getItemCategories() {
    return [
        'Student ID'     => 'fa-solid fa-id-badge',
        'Meal Card'      => 'fa-solid fa-utensils',
        'National ID'    => 'fa-solid fa-id-card',
        'ATM Card'       => 'fa-solid fa-credit-card',
        'Driver License' => 'fa-solid fa-car',
        'Bank Book'      => 'fa-solid fa-book',
        'PC'             => 'fa-solid fa-laptop',
    ];
}

/**
 * Normalize a category name to lowercase alphanumeric characters for comparison.
 */
function normalizeCategory($value) {
    return strtolower(preg_replace('/[^a-zA-Z0-9]/', '', trim((string)($value ?? ''))));
}

/**
 * Detect which known category an item belongs to using its category/name and description.
 */
function detectMatchedCategory($itemCategory, $description = '') {
    $categoryPatterns = [
        'Student ID'     => ['student id', 'studentid', 'university id', 'campus id'],
        'Meal Card'      => ['meal card', 'mealcard', 'cafeteria card', 'cafe card'],
        'National ID'    => ['national id', 'nationalid', 'kebele id', 'fayda'],
        'ATM Card'       => ['atm card', 'atmcard', 'atm', 'debit card', 'credit card', 'visa card', 'bank card'],
        'Driver License' => ['driver license', 'driving license', 'driver licence', 'driving licence', 'license', 'licence'],
        'Bank Book'      => ['bank book', 'bankbook', 'passbook', 'saving book'],
        'PC'             => ['pc', 'laptop', 'computer', 'notebook', 'macbook'],
    ];

    $normalizedInput = normalizeCategory($itemCategory);
    foreach ($categoryPatterns as $categoryName => $keywords) {
        if ($normalizedInput === normalizeCategory($categoryName)) {
            return $categoryName;
        }
    }

    $searchFields = [
        strtolower(trim((string)($itemCategory ?? ''))),
        strtolower(trim((string)($description ?? ''))),
    ];

    foreach ($searchFields as $text) {
        if ($text === '') {
            continue;
        }
        foreach ($categoryPatterns as $categoryName => $keywords) {
            foreach ($keywords as $keyword) {
                if (preg_match('/\b' . preg_quote($keyword, '/') . '\b/i', $text)) {
                    return $categoryName;
                }
            }
        }
    }

    return '';
}

/**
 * Return the default SVG photo path for a matched category.
 */
function getDefaultPhotoForCategory($matchedCategory) {

    $defaultPhotos = [
        'Student ID'     => '../includes/default/student-id.svg',
        'Meal Card'      => '../includes/default/meal-card.svg',
        'National ID'    => '../asset/defaults/national-id.svg',
        'ATM Card'       => '../asset/defaults/atm-card.svg',
        'Driver License' => '../asset/defaults/driver-license.svg',
        'Bank Book'      => '../asset/defaults/bank-book.svg',
        'PC'             => '../asset/defaults/pc.svg',
    ];

    return $defaultPhotos[$matchedCategory] ?? '../asset/defaults/default-item.svg';
}


/**
 * Resolve an uploaded item photo path if it exists, or return '' to trigger the default photo.
 */
function resolveItemPhotoPath($photo) {
    $photo = trim((string)($photo ?? ''));
    if ($photo === '') {
        return '';
    }

    if (preg_match('#^https?://#i', $photo)) {
        return $photo;
    }

    $clean = ltrim(str_replace('\\', '/', $photo), '/');
    if (strpos($clean, '..') === false && file_exists(__DIR__ . '/../' . $clean)) {
        return '../' . $clean;
    }

    $filename = basename($clean);
    if (file_exists(__DIR__ . '/../asset/upload/' . $filename)) {
        return '../asset/upload/' . $filename;
    }
    if (file_exists(__DIR__ . '/../uploads/' . $filename)) {
        return '../uploads/' . $filename;
    }

    return '';
}
