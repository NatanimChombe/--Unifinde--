<?php
$scriptName = $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '';
$inSubdir   = (strpos($scriptName, '/pages/') !== false) || (strpos($scriptName, '/Admin/') !== false);
$root_path  = $inSubdir ? '/' : '/';
$pages_path = '/pages/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniFind - Campus Property Recovery System</title>
    <link rel="icon" type="image/png" sizes="16x16" href="/asset/favicon/favicon-16x16.png?v=3">
    <link rel="icon" type="image/png" sizes="32x32" href="/asset/favicon/favicon-32x32.png?v=3">
    <link rel="apple-touch-icon" sizes="180x180" href="/asset/favicon/apple-touch-icon.png?v=3">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f6f9;
            color: #333;
        }
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            box-sizing: border-box;
            z-index: 1000;
            background: #004080;
            color: white;
            padding: 28px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        }
        #header-spacer {
            width: 100%;
            height: 110px;
        }
        header h2 {
            margin: 0;
            font-size: 22px;
            letter-spacing: 0.5px;
        }
        .menu-toggle {
            display: none;
            background: #ff6600;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            padding: 9px 13px;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
            font-weight: bold;
        }
        .menu-toggle:hover {
            background: #e65c00;
        }
        nav {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        nav a {
            background: #ff6600;
            color: white;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
            transition: background 0.2s;
        }
        nav a:hover {
            background: #e65c00;
        }
        .btn-register {
            background: #ff6600 !important;
        }
        .btn-register:hover {
            background: #e65c00 !important;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        footer {
            background-color: #004080;
            text-align: center;
            padding: 60px;
            color: #ffffff;
            font-size: 13px;
            margin-top: 40px;
            border-top: 1px solid #ddd;
            width: 100%;
            box-sizing: border-box;
        }

        @media (max-width: 768px) {
            header {
                padding: 18px 20px;
            }
            .menu-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            nav {
                display: none;
                width: 100%;
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
                padding-top: 10px;
                border-top: 1px solid rgba(255, 255, 255, 0.2);
            }
            nav.is-open {
                display: flex;
            }
            nav a {
                width: auto;
                max-width: 220px;
                text-align: left;
                padding: 8px 14px;
                font-size: 12.5px;
            }
        }
    </style>
</head>
<body>

    <header id="site-header">
        <h2>UniFind</h2>
        <button
            type="button"
            class="menu-toggle"
            id="nav-toggle"
            aria-label="Toggle navigation menu"
            aria-expanded="false"
            aria-controls="site-nav"
        >
            &#9776;
        </button>
        <nav id="site-nav">
            <a href="<?php echo $root_path; ?>index.php">Home</a>
            <a href="<?php echo $pages_path; ?>lost_item.php">Lost Items</a>
            <a href="<?php echo $pages_path; ?>found_item.php">Found Items</a>
            <a href="<?php echo $pages_path; ?>register_lost.php" class="btn-register">Register Lost Item</a>
            <a href="<?php echo $pages_path; ?>register_found.php" class="btn-register">Register Found Item</a>
        </nav>
    </header>
    <div id="header-spacer" aria-hidden="true"></div>
    <script>
        (function () {
            var hdr = document.getElementById('site-header');
            var spc = document.getElementById('header-spacer');
            var btn = document.getElementById('nav-toggle');
            var nav = document.getElementById('site-nav');

            function syncHeaderSpacer() {
                if (hdr && spc) {
                    spc.style.height = hdr.offsetHeight + 'px';
                }
            }

            if (btn && nav) {
                btn.addEventListener('click', function () {
                    var isOpen = nav.classList.toggle('is-open');
                    btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    syncHeaderSpacer();
                });

                nav.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        nav.classList.remove('is-open');
                        btn.setAttribute('aria-expanded', 'false');
                        syncHeaderSpacer();
                    });
                });
            }

            syncHeaderSpacer();
            window.addEventListener('resize', function () {
                if (window.innerWidth > 768 && nav && btn) {
                    nav.classList.remove('is-open');
                    btn.setAttribute('aria-expanded', 'false');
                }
                syncHeaderSpacer();
            });
        })();
    </script>

    <div class="container">
