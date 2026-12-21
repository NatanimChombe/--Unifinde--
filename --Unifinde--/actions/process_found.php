<?php
// Found items can be registered by anyone, including guests.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register Found Item | UniFind</title>

    <!-- Font Awesome icons -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Shared registration page design -->
    <link rel="stylesheet" href="../asset/css/register_lost.css">
</head>

<body>

<!-- ================= HEADER ================= -->
<header class="site-header">
    <div class="header-inner">

        <a href="../index.php" class="brand">
            <i class="fa-solid fa-magnifying-glass-location"></i>
            UniFind
        </a>

        <nav class="main-nav">
            <a href="../index.php">Home</a>
            <a href="lost_item.php">Lost Items</a>
            <a href="found_item.php">Found Items</a>
            <a href="register_lost.php">Register Lost</a>
            <a href="register_found.php" class="active">Register Found</a>
        </nav>

    </div>
</header>


<!-- ================= PAGE INTRODUCTION ================= -->
<main class="page-container">

    <section class="page-heading">

        <span class="heading-icon">
            <i class="fa-solid fa-hand-holding-heart"></i>
        </span>

        <p class="eyebrow">CAMPUS PROPERTY RECOVERY SYSTEM</p>

        <h1>Register Found Item</h1>

        <p>
            Found something on campus?
            Register it here and help return it to its owner.
        </p>

    </section>


    <!-- ================= REGISTRATION FORM ================= -->
    <section class="form-card">

        <form action="../actions/process_found.php"
              method="POST"
              enctype="multipart/form-data"
              id="foundForm">


            <!-- 01: Finder contact details -->
            <section class="form-section">

                <div class="section-heading">
                    <span class="step-number">01</span>

                    <div>
                        <h2>Finder Information</h2>
                        <p>Provide your contact information.</p>
                    </div>
                </div>

                <div class="form-grid two-columns">

                    <div class="form-group">
                        <label for="finder_name">Your Name <b>*</b></label>

                        <input type="text"
                               id="finder_name"
                               name="finder_name"
                               placeholder="Enter your full name"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="phone_number">Phone Number <b>*</b></label>

                        <input type="tel"
                               id="phone_number"
                               name="phone_number"
                               placeholder="Enter your phone number"
                               required>
                    </div>

                </div>

            </section>


            <!-- 02: Found item category and details -->
            <section class="form-section">

                <div class="section-heading">
                    <span class="step-number">02</span>

                    <div>
                        <h2>Found Item Information</h2>
                        <p>Select the category of the item you found.</p>
                    </div>
                </div>

                <div class="form-group">

                    <label>Item Category <b>*</b></label>

                    <div class="category-grid">

                        <label class="category-card">
                            <input type="radio" name="category"
                                   value="Student ID" required>
                            <span class="category-icon">
                                <i class="fa-solid fa-id-badge"></i>
                            </span>
                            <span>Student ID</span>
                        </label>

                        <label class="category-card">
                            <input type="radio" name="category"
                                   value="Meal Card">
                            <span class="category-icon">
                                <i class="fa-solid fa-utensils"></i>
                            </span>
                            <span>Meal Card</span>
                        </label>

                        <label class="category-card">
                            <input type="radio" name="category"
                                   value="National ID">
                            <span class="category-icon">
                                <i class="fa-solid fa-address-card"></i>
                            </span>
                            <span>National ID</span>
                        </label>

                        <label class="category-card">
                            <input type="radio" name="category"
                                   value="ATM Card">
                            <span class="category-icon">
                                <i class="fa-solid fa-credit-card"></i>
                            </span>
                            <span>ATM Card</span>
                        </label>

                        <label class="category-card">
                            <input type="radio" name="category"
                                   value="Passport">
                            <span class="category-icon">
                                <i class="fa-solid fa-passport"></i>
                            </span>
                            <span>Passport</span>
                        </label>

                        <label class="category-card">
                            <input type="radio" name="category"
                                   value="Driving License">
                            <span class="category-icon">
                                <i class="fa-solid fa-car-side"></i>
                            </span>
                            <span>Driving License</span>
                        </label>

                        <label class="category-card">
                            <input type="radio" name="category"
                                   value="PC">
                            <span class="category-icon">
                                <i class="fa-solid fa-laptop"></i>
                            </span>
                            <span>PC</span>
                        </label>

                    </div>
                </div>


                <!-- Item type changes according to selected category -->
                <div class="form-group">

                    <label for="item_name">Item Type <b>*</b></label>

                    <select name="item_name"
                            id="item_name"
                            required
                            disabled>

                        <option value="">Select a category first</option>

                    </select>

                </div>


                <!-- Description of the found item -->
                <div class="form-group">

                    <label for="description">
                        Special Sign / Description <b>*</b>
                    </label>

                    <textarea name="description"
                              id="description"
                              rows="4"
                              placeholder="Describe the colour, brand or identifying details."
                              required></textarea>

                </div>

            </section>


            <!-- 03: Location and date -->
            <section class="form-section">

                <div class="section-heading">
                    <span class="step-number">03</span>

                    <div>
                        <h2>Found Location and Date</h2>
                        <p>Tell us where and when you found the item.</p>
                    </div>
                </div>

                <div class="form-grid two-columns">

                    <div class="form-group">
                        <label for="place_found">Place Found <b>*</b></label>

                        <select name="place_found"
                                id="place_found"
                                required>

                            <option value="">Select location</option>
                            <option value="Library">Library</option>
                            <option value="Cafeteria">Cafeteria</option>
                            <option value="Classroom">Classroom</option>
                            <option value="Dormitory">Dormitory</option>
                            <option value="Laboratory">Laboratory</option>
                            <option value="Computer Lab">Computer Lab</option>
                            <option value="Administration Building">
                                Administration Building
                            </option>
                            <option value="Other">Other</option>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="date_found">Date Found <b>*</b></label>

                        <input type="date"
                               name="date_found"
                               id="date_found"
                               required>
                    </div>

                </div>

            </section>


            <!-- 04: Optional item photo -->
            <section class="form-section">

                <div class="section-heading">
                    <span class="step-number">04</span>

                    <div>
                        <h2>Item Photo <span class="optional-label">Optional</span></h2>
                        <p>A photo can help identify the found item.</p>
                    </div>
                </div>

                <label class="upload-box" for="item_photo">

                    <i class="fa-solid fa-cloud-arrow-up"></i>

                    <span class="upload-title">Choose an item photo</span>

                    <span class="upload-help">
                        JPG, PNG or WEBP · Maximum 5 MB
                    </span>

                    <input type="file"
                           name="item_photo"
                           id="item_photo"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                </label>

                <p class="file-name" id="fileName">No file selected</p>

            </section>


            <!-- Submit and cancel buttons -->
            <div class="form-actions">

                <a href="found_item.php" class="cancel-button">
                    <i class="fa-solid fa-arrow-left"></i>
                    Cancel
                </a>

                <button type="submit"
                        name="submit_found"
                        class="submit-button">

                    <i class="fa-solid fa-paper-plane"></i>
                    Submit Found Item

                </button>

            </div>

        </form>

    </section>

</main>


<!-- ================= STUDENT UNION FOOTER ================= -->
<footer class="site-footer">

    <div class="footer-inner">

        <div class="footer-details">

            <h2>Wachamo University Student Union</h2>
            <p>Wachamo University · Lost &amp; Found System</p>

            <p>
                <i class="fa-regular fa-envelope"></i>
                <a href="mailto:studentunion@wcu.edu.et">
                    studentunion@wcu.edu.et
                </a>
            </p>

            <p>
                <i class="fa-solid fa-phone"></i>
                <a href="tel:+251465550000">+251 46 555 0000</a>
            </p>

        </div>

        <div class="footer-social">
            <p>Follow the Student Union</p>

            <div class="social-links">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="Telegram"><i class="fa-brands fa-telegram"></i></a>
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>

    </div>

    <div class="copyright">
        &copy; <?php echo date("Y"); ?>
        UniFind - Campus Property Recovery System. All rights reserved.
    </div>

</footer>


<!-- ================= JAVASCRIPT ================= -->
<script>

// Available item types for each category.
const itemTypes = {
    "Student ID": ["Student ID Card"],
    "Meal Card": ["Meal Card"],
    "National ID": ["National ID Card"],
    "ATM Card": [
        "CBE", "Dashen Bank", "Awash Bank",
        "Abay Bank", "Bunna Bank", "Other Bank"
    ],
    "Passport": ["Passport"],
    "Driving License": ["Driving License"],
    "PC": [
        "Laptop", "Desktop Computer",
        "All-in-One Computer", "Tablet Computer"
    ]
};

// Update item types when the category changes.
const categoryRadios =
    document.querySelectorAll('input[name="category"]');

const itemSelect = document.getElementById("item_name");

categoryRadios.forEach(function(radio) {

    radio.addEventListener("change", function() {

        // Highlight the selected category.
        document.querySelectorAll(".category-card").forEach(function(card) {
            card.classList.remove("selected");
        });

        this.closest(".category-card").classList.add("selected");

        // Fill the dropdown with matching item types.
        itemSelect.innerHTML =
            '<option value="">Select item type</option>';

        itemTypes[this.value].forEach(function(type) {
            const option = document.createElement("option");
            option.value = type;
            option.textContent = type;
            itemSelect.appendChild(option);
        });

        itemSelect.disabled = false;
    });
});


// Show the selected photo filename.
const photoInput = document.getElementById("item_photo");

photoInput.addEventListener("change", function() {
    document.getElementById("fileName").textContent =
        this.files.length ? this.files[0].name : "No file selected";
});


// Check the optional photo size before submission.
document.getElementById("foundForm").addEventListener("submit", function(event) {

    if (photoInput.files.length > 0 &&
        photoInput.files[0].size > 5 * 1024 * 1024) {

        event.preventDefault();
        alert("The photo must not be larger than 5 MB.");
    }
});

</script>

</body>
</html>
