<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/header.php';

$isLoggedIn  = isset($_SESSION['user_id']) || isset($_SESSION['admin_id']);
$isAdmin     = (($_SESSION['role'] ?? '') === 'admin') || isset($_SESSION['admin_id']);
$displayName = htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['email'] ?? 'Member', ENT_QUOTES);
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    /* Prevent horizontal scrollbar when breaking out of header.php's .container */
    html, body {
        overflow-x: hidden;
    }

    /* Override any narrow wrapper opened by includes/header.php */
    .container:has(.unifind-home) {
        max-width: none !important;
        width: 100% !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    .unifind-home {
        position: relative;
        left: 50%;
        right: 50%;
        width: 100vw;
        max-width: 100vw;
        margin: 0 0 0 -50vw;
        padding: 12px 50px 16px;
        box-sizing: border-box;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        background: #fcfcfc;
    }

    /* Bold Hero Banner */
    /* the dot indicate the accessed line of code have a class. the background color is navy,the text color is white,
    the border radius have 18px,inside space have 52px 48px  these is new to as*/
    .home-hero  { 
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #061a33 0%, #0B2545 55%, #163d6e 100%);
        color: #ffffff;
        border-radius: 18px;
        padding: 52px 48px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 18px 40px rgba(11, 37, 69, 0.18);
    }

    .home-hero::after {
        content: "";
        position: absolute;
        right: -90px;
        top: -90px;
        width: 320px;
        height: 320px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(249, 115, 22, 0.28) 0%, rgba(249, 115, 22, 0) 70%);
        pointer-events: none;
    }

    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(249, 115, 22, 0.18);
        color: #fdba74;
        border: 1px solid rgba(249, 115, 22, 0.45);
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 16px;
    }

    .home-hero h1 {
        font-size: clamp(2.1rem, 4vw, 3.15rem);
        line-height: 1.12;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 14px;
        color: #ffffff;
    }

    .home-hero h1 span {
        color: #F97316;
    }

    .home-hero p.hero-lead {
        max-width: 100%;
        font-size: 1.12rem;
        line-height: 1.65;
        color: #dbeafe;
        margin: 0;
    }

    /* Session Bar */
    .session-bar {
        margin-top: 26px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        padding: 14px 20px;
    }

    .session-welcome {
        font-weight: 700;
        font-size: 1rem;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .session-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .pill-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.92rem;
        text-decoration: none;
        transition: transform 0.15s ease, background-color 0.15s ease;
    }

    .pill-btn:hover { transform: translateY(-1px); }
    .pill-admin { background: #F97316; color: #ffffff; }
    .pill-admin:hover { background: #ea580c; }
    .pill-logout { background: #dc2626; color: #ffffff; }
    .pill-logout:hover { background: #b91c1c; }
    .pill-login { background: #ffffff; color: #0B2545; }
    .pill-register { background: #F97316; color: #ffffff; }
    .pill-register:hover { background: #ea580c; }

    /* Primary Cards Grid */
    .registry-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
        margin-top: 28px;
    }

    .registry-card {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 16px;
        padding: 34px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    .registry-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 34px rgba(11, 37, 69, 0.12);
    }

    .registry-card.lost-card { border-top: 6px solid #0B2545; }
    .registry-card.found-card { border-top: 6px solid #F97316; }

    .card-badge {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        margin-bottom: 18px;
    }

    .lost-card .card-badge { background: #e0e7ff; color: #0B2545; }
    .found-card .card-badge { background: #ffedd5; color: #ea580c; }

    .registry-card h3 {
        margin: 0 0 10px;
        font-size: 1.5rem;
        font-weight: 800;
        color: #0B2545;
    }

    .registry-card p {
        margin: 0 0 24px;
        color: #475569;
        font-size: 1rem;
        line-height: 1.6;
    }

    .card-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: fit-content;
        padding: 13px 24px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.98rem;
        text-decoration: none;
        color: #ffffff;
        transition: background-color 0.15s ease;
    }

    .lost-card .card-cta { background: #0B2545; }
    .lost-card .card-cta:hover { background: #143a66; }
    .found-card .card-cta { background: #F97316; }
    .found-card .card-cta:hover { background: #ea580c; }

    /* Accepted / Recovered Strip */
    .accepted-banner {
        margin-top: 26px;
        background: linear-gradient(90deg, #14532d 0%, #16a34a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 28px 36px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        box-shadow: 0 12px 28px rgba(22, 163, 74, 0.22);
    }

    .accepted-banner h3 {
        margin: 0 0 4px;
        font-size: 1.35rem;
        font-weight: 800;
    }

    .accepted-banner p {
        margin: 0;
        color: #dcfce7;
        font-size: 0.98rem;
    }

    .accepted-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        color: #14532d;
        padding: 13px 26px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 1rem;
        text-decoration: none;
        white-space: nowrap;
        transition: transform 0.15s ease;
    }

    .accepted-btn:hover { transform: translateY(-2px); }

    @media (max-width: 860px) {
        .unifind-home { padding: 0 50px; }
        .home-hero { padding: 34px 24px; }
        .registry-grid { grid-template-columns: 1fr; }
        .accepted-banner { padding: 24px 24px; }
        .accepted-btn { width: 100%; justify-content: center; }
    }

    @media (max-width: 560px) {
        .unifind-home { padding: 0 20px; }
    }
</style>

<main class="unifind-home">
    <section class="home-hero">
        <div class="hero-eyebrow">
            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
            Wachemo University &middot; UniFind
        </div>
        <h1>Campus Property <span>Recovery System</span></h1>
        <p class="hero-lead">
            A centralized digital hub for Wachemo University students, staff, and finders to register,
            trace, and recover lost or found credentials and personal devices quickly and securely.
        </p>

        <?php if ($isLoggedIn): ?>
            <div class="session-bar">
                <div class="session-welcome">
                    <i class="fa-solid fa-circle-user" style="color:#fdba74;font-size:1.25rem;" aria-hidden="true"></i>
                    Welcome, <?php echo $displayName; ?>!
                </div>
                <div class="session-actions">
                    <?php if ($isAdmin): ?>
                        <a href="/Admin/dashboard.php" class="pill-btn pill-admin">
                            <i class="fa-solid fa-gauge-high" aria-hidden="true"></i> Admin Dashboard
                        </a>
                    <?php endif; ?>
                    <a href="/pages/logout.php" class="pill-btn pill-logout">
                        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Logout
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="session-bar">
                <div class="session-welcome">
                    <i class="fa-solid fa-key" style="color:#fdba74;" aria-hidden="true"></i>
                    Sign in to access full recovery actions, or post found items as a guest.
                </div>
                <div class="session-actions">
                    <a href="/pages/login.php" class="pill-btn pill-login">
                        <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Login
                    </a>
                    <a href="/pages/register.php" class="pill-btn pill-register">
                        <i class="fa-solid fa-user-plus" aria-hidden="true"></i> Register Account
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <section class="registry-grid">
        <article class="registry-card lost-card">
            <div>
                <div class="card-badge">
                    <i class="fa-solid fa-magnifying-glass-location" aria-hidden="true"></i>
                </div>
                <h3>Lost Items</h3>
                <p>
                    Misplaced your Student ID, Meal Card, National ID, ATM card, Passport, Driving Licence,
                    bank book, or PC? Browse reported lost items or submit a report.
                </p>
            </div>
            <a href="/pages/lost_item.php" class="card-cta">
                View Lost Registry <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </article>

        <article class="registry-card found-card">
            <div>
                <div class="card-badge">
                    <i class="fa-solid fa-hand-holding-heart" aria-hidden="true"></i>
                </div>
                <h3>Found Items</h3>
                <p>
                    Found a stray credential or PC on campus? Register it here—no account required—to help
                    return it to its rightful owner.
                </p>
            </div>
            <a href="/pages/found_item.php" class="card-cta">
                View Found Registry <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </article>
    </section>

    <section class="accepted-banner">
        <div>
            <h3><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i> Accepted / Recovered Items Registry</h3>
            <p>Review all claimed and verified items that have been successfully migrated out of active registries.</p>
        </div>
        <a href="/pages/accepted_items.php" class="accepted-btn">
            View Accepted Items <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
