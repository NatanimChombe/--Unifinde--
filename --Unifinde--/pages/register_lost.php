<?php
// Start session and check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get student info from session
$studentName = $_SESSION['student_name'] ?? '';
$studentId   = $_SESSION['student_id'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Lost Item | UniFind</title>

    <!-- Fonts and Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #1e293b; }

        /* Header */
        .header { background: #0B2545; padding: 14px 0; }
        .header-inner { max-width: 1200px; margin: 0 auto; padding: 0 24px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.6rem; font-weight: 700; color: #fff; text-decoration: none; }
        .nav { display: flex; gap: 10px; flex-wrap: wrap; }
        .nav a { background: #F97316; color: #fff; padding: 9px 18px; border-radius: 8px; font-size: .9rem; font-weight: 500; text-decoration: none; transition: .2s; }
        .nav a:hover, .nav a.active { background: #ea580c; }
        .header-line { height: 6px; background: #061a33; }

        /* Page */
        .page { max-width: 860px; margin: 48px auto; padding: 0 16px; }
        .title { text-align: center; margin-bottom: 32px; }
        .title h1 { font-size: 1.9rem; color: #0B2545; margin-bottom: 6px; }
        .title p { color: #64748b; }

        /* Form Card */
        .card { background: #fff; border-radius: 16px; padding: 32px; box-shadow: 0 4px 20px rgba(0,0,0,.05); border: 1px solid #e2e8f0; }
        .section { margin-bottom: 28px; }
        .section-title { font-size: 1.1rem; font-weight: 600; color: #0B2545; margin-bottom: 16px; padding-bottom: 5px; border-bottom: 2.5px solid #F97316; display: inline-block; }

        /* Form Inputs */
        .grid { display: grid; gap: 16px; }
        .grid-3 { grid-template-columns: 1fr 1fr 1fr; }
        .grid-2 { grid-template-columns: 1fr 1fr; }
        label { display: block; font-weight: 500; margin-bottom: 6px; font-size: .9rem; color: #334155; }
        input, select { width: 100%; padding: 11px 14px; border: 1.5px solid #e2e8f0; border-radius: 9px; font-size: .95rem; background: #f8fafc; }
        input:focus, select:focus { outline: none; border-color: #F97316; box-shadow: 0 0 0 3px rgba(249,115,22,.12); }

        /* Category Buttons */
        .cats { display: flex; flex-wrap: wrap; gap: 10px; }
        .cat { display: inline-flex; align-items: center; gap: 8px; background: #0B2545; color: #fff; padding: 10px 16px; border-radius: 8px; cursor: pointer; font-size: .9rem; font-weight: 500; border: 2px solid transparent; transition: .2s; }
        .cat:hover { background: #143a66; }
        .cat input { display: none; }
        .cat:has(input:checked) { background: #F97316; border-color: #F97316; }
        .cat i { font-size: 1rem; }

        /* Upload Box */
        .upload { border: 2px dashed #cbd5e1; border-radius: 12px; padding: 26px; text-align: center; background: #f8fafc; }
        .upload:hover { border-color: #F97316; background: #fff7ed; }
        .upload label { display: inline-block; background: #F97316; color: #fff; padding: 9px 20px; border-radius: 8px; cursor: pointer; font-weight: 500; margin: 8px 0; }
        .upload input { display: none; }
        .upload p { font-size: .84rem; color: #64748b; }
        #file-name { display: block; margin-top: 8px; font-size: .9rem; font-weight: 500; }

        /* Buttons */
        .actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px; padding-top: 20px; border-top: 1px solid #e2e8f0; }
        .btn-cancel { padding: 11px 22px; border-radius: 9px; background: #f1f5f9; color: #64748b; font-weight: 500; text-decoration: none; }
        .btn-submit { background: #F97316; color: #fff; border: none; padding: 11px 26px; border-radius: 9px; font-weight: 600; cursor: pointer; }
        .btn-submit:hover { background: #ea580c; }

        /* Footer */
        .footer { background: #0B2545; color: #e2e8f0; margin-top: 70px; padding: 36px 0 18px; }
        .footer-inner { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .footer-top { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 24px; margin-bottom: 20px; }
        .footer-info h3 { color: #fff; font-size: 1.15rem; margin-bottom: 6px; }
        .footer-info p { font-size: .9rem; color: #94a3b8; margin-bottom: 5px; }
        .social { display: flex; gap: 10px; }
        .social a { width: 36px; height: 36px; background: rgba(255,255,255,.12); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; text-decoration: none; }
        .social a:hover { background: #F97316; }
        .copyright { text-align: center; padding-top: 16px; border-top: 1px solid rgba(255,255,255,.12); font-size: .85rem; color: #94a3b8; }

        /* Mobile */
        @media (max-width: 700px) {
            .grid-3, .grid-2 { grid-template-columns: 1fr; }
            .header-inner { flex-direction: column; gap: 14px; }
            .nav { justify-content: center; }
            .actions { flex-direction: column; }
            .btn-cancel, .btn-submit { width: 100%; text-align: center; }
            .footer-top { flex-direction: column; text-align: center; }
            .social { justify-content: center; }
        }
    </style>
</head>
<body>

<!-- Header -->
<header class="header">
    <div class="header-inner">
        <a href="../index.php" class="logo">UniFind</a>
        <nav class="nav">
            <a href="../index.php">Home</a>
            <a href="lost_item.php">Lost Items</a>
            <a href="found_item.php">Found Items</a>
            <a href="register_lost.php" class="active">Register Lost Item</a>
            <a href="register_found.php">Register Found Item</a>
        </nav>
    </div>
</header>
<div class="header-line"></div>

<!-- Main Content -->
<main class="page">
    <div class="title">
        <h1>Register Lost Item</h1>
        <p>Provide accurate details of your lost item</p>
    </div>

    <form action="../actions/process_lost.php" method="POST" enctype="multipart/form-data" class="card">

        <!-- Student Info -->
        <div class="section">
            <h2 class="section-title">Student Information</h2>
            <div class="grid grid-3">
                <div>
                    <label>Student Name</label>
                    <input type="text" name="student_name" value="<?= htmlspecialchars($studentName) ?>" required>
                </div>
                <div>
                    <label>Student ID</label>
                    <input type="text" name="student_id" value="<?= htmlspecialchars($studentId) ?>" required>
                </div>
                <div>
                    <label>Phone Number</label>
                    <input type="tel" name="phone_number" placeholder="+251 9XX XXX XXX" required>
                </div>
            </div>
        </div>

        <!-- Category -->
        <div class="section">
            <h2 class="section-title">Item Category</h2>
            <div class="cats">
                <label class="cat">
                    <input type="radio" name="category" value="Student ID" required>
                    <i class="fa-solid fa-id-card"></i> Student ID
                </label>
                <label class="cat">
                    <input type="radio" name="category" value="Meal Card">
                    <i class="fa-solid fa-utensils"></i> Meal Card
                </label>
                <label class="cat">
                    <input type="radio" name="category" value="National ID">
                    <i class="fa-solid fa-id-card"></i> National ID
                </label>
                <label class="cat">
                    <input type="radio" name="category" value="ATM Card">
                    <i class="fa-solid fa-credit-card"></i> ATM Card
                </label>
                <label class="cat">
                    <input type="radio" name="category" value="Driver License">
                    <i class="fa-solid fa-car"></i> Driver License
                </label>
                <label class="cat">
                    <input type="radio" name="category" value="Bank Book">
                    <i class="fa-solid fa-book"></i> Bank Book
                </label>
                <label class="cat">
                    <input type="radio" name="category" value="PC">
                    <i class="fa-solid fa-laptop"></i> PC
                </label>
            </div>
        </div>

        <!-- Item Details -->
        <div class="section">
            <h2 class="section-title">Item Details</h2>
            <div class="grid grid-2">
                <div>
                    <label>Item Type</label>
                    <select name="item_name" id="item_name" required>
                        <option value="">Select item type</option>
                    </select>
                </div>
                <div>
                    <label>Special Description</label>
                    <input type="text" name="special_sign" placeholder="Unique marks or details" required>
                </div>
            </div>
        </div>

        <!-- Place & Date -->
        <div class="section">
            <h2 class="section-title">Place & Date Lost</h2>
            <div class="grid grid-2">
                <div>
                    <label>Place Lost</label>
                    <select name="place_lost" required>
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
                <div>
                    <label>Date Lost</label>
                    <input type="date" name="date_lost" required>
                </div>
            </div>
        </div>

        <!-- Photo Upload -->
        <div class="section">
            <h2 class="section-title">Item Photo <small style="color:#94a3b8;font-weight:400">(Optional)</small></h2>
            <div class="upload">
                <div style="font-size:1.8rem;margin-bottom:6px"><i class="fa-solid fa-camera"></i></div>
                <label for="item_photo">Choose Photo</label>
                <input type="file" name="item_photo" id="item_photo" accept=".jpg,.jpeg,.png,.webp">
                <p>JPG, PNG or WEBP • Max 5MB</p>
                <span id="file-name">No file selected</span>
            </div>
        </div>

        <!-- Buttons -->
        <div class="actions">
            <a href="../index.php" class="btn-cancel">Cancel</a>
            <button type="submit" name="submit_lost" class="btn-submit">Submit Lost Item</button>
        </div>
    </form>
</main>

<!-- Footer -->
<footer class="footer">
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-info">
                <h3>Wachamo University Student Union</h3>
                <p>Wachamo University · Lost & Found System</p>
                <p>📧 studentunion@wcu.edu.et</p>
                <p>📞 +251 46 555 0000</p>
            </div>
            <div>
                <p style="margin-bottom:10px;font-size:.92rem">Follow the Student Union</p>
                <div class="social">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-telegram"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <p class="copyright">© <?= date('Y') ?> UniFind - Campus Property Recovery System. All rights reserved.</p>
    </div>
</footer>

<script>
    // Item types for each category
    const types = {
        "Student ID": ["Student ID Card"],
        "Meal Card": ["Meal Card"],
        "National ID": ["National ID Card"],
        "ATM Card": ["CBE", "Dashen Bank", "Awash Bank", "Abay Bank", "Bunna Bank", "Other Bank"],
        "Driver License": ["Driving License"],
        "Bank Book": ["Bank Book"],
        "PC": ["Laptop", "Desktop Computer", "All-in-One Computer", "Tablet Computer"]
    };

    // Update item type when category is selected
    document.querySelectorAll('input[name="category"]').forEach(radio => {
        radio.addEventListener("change", function () {
            const select = document.getElementById("item_name");
            select.innerHTML = '<option value="">Select item type</option>';
            (types[this.value] || []).forEach(type => {
                const option = document.createElement("option");
                option.value = option.textContent = type;
                select.appendChild(option);
            });
        });
    });

    // Show selected file name and check size
    document.getElementById("item_photo").addEventListener("change", function () {
        const file = this.files[0];
        const fileName = document.getElementById("file-name");
        if (!file) {
            fileName.textContent = "No file selected";
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            alert("Photo must be less than 5 MB");
            this.value = "";
            fileName.textContent = "No file selected";
            return;
        }
        fileName.textContent = "✅ " + file.name;
    });
</script>
</body>
</html>