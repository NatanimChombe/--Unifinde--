<?php
/**
 * UniFind - Website Footer
 */
?>

</div> <!-- Close container opened in header.php -->

<!-- Font Awesome Icons -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<footer class="site-footer">

    <div class="footer-container">

        <!-- LEFT SECTION: UNIVERSITY INFORMATION -->
        <div class="footer-section footer-left">

            <h3>Wachemo University Students' Union</h3>

            <p class="university-name">
                Wachemo University · Lost &amp; Found System
            </p>

            <!-- <h3>Contact Information</h3>

            <p>
                <i class="fas fa-phone"></i>
                <a href="tel:0976543212">0976543212</a>
            </p>

            <p>
                <i class="fas fa-envelope"></i>
                <a href="mailto:wachemosu@gmail.com">
                    wachemosu@gmail.com
                </a>
            </p>

            <p>
                <i class="fas fa-envelope"></i>
                <a href="mailto:wcusu@wcu.edu.et">
                    wcusu@wcu.edu.et
                </a>
            </p>

            <p>
                <i class="fas fa-file-alt"></i>
                <a href="https://forms.gle/naYWGLaQwjf6K7VKA"
                   target="_blank"
                   rel="noopener noreferrer">
                    Google Form
                </a>
            </p> -->

        </div>


        <!-- RIGHT SECTION: SOCIAL MEDIA -->
        <div class="footer-section footer-right">

            <h3>Follow the Student Union</h3>

            <div class="social-links">

                <!-- FACEBOOK -->
                <a href="https://www.facebook.com/wcusu2010"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Facebook"
                   title="Facebook">

                    <i class="fab fa-facebook-f"></i>

                </a>

                <!-- TELEGRAM -->
                <a href="https://t.me/WCUSU"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Telegram"
                   title="Telegram">

                    <i class="fab fa-telegram-plane"></i>

                </a>

                <!-- YOUTUBE -->
                <a href="https://youtube.com/@wachemosu2026"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="YouTube"
                   title="YouTube">

                    <i class="fab fa-youtube"></i>

                </a>

            </div>


            <!-- SOCIAL MEDIA TEXT LINKS -->

           
            <p>
                <i class="fas fa-comments"></i>
                <a href="https://t.me/WCUSU_Chat"
                   target="_blank"
                   rel="noopener noreferrer">
                    Telegram Chat (@WCUSU_Chat)
                </a>
            </p>

          
        </div>

    </div>


    <!-- COPYRIGHT SECTION -->
    <div class="footer-bottom">

        &copy; <?php echo date('Y'); ?>

        UniFind - Campus Property Recovery System.

        All Rights Reserved.

    </div>

</footer>


<style>

/* MAIN FOOTER */

footer.site-footer {

    width: 100%;
    background-color: #004080;
    color: #ffffff;

    padding: 35px 40px 20px;
    margin-top: 30px;

    box-sizing: border-box;

    font-family: Arial, sans-serif;

}


/* FOOTER CONTAINER */

.footer-container {

    display: flex;
    justify-content: space-between;
    align-items: flex-start;

    gap: 30px;
    width: 100%;

}


/* FOOTER SECTIONS */

.footer-section {

    flex: 1;
    min-width: 250px;

}


/* HEADINGS */

.site-footer h3 {

    color: #ffffff;
    font-size: 17px;

    margin: 0 0 15px;

}


/* PARAGRAPHS */

.site-footer p {

    color: #ffffff;
    font-size: 14px;

    line-height: 1.7;
    margin: 8px 0;

}


/* UNIVERSITY NAME */

.university-name {

    font-size: 15px;
    margin-bottom: 20px;

}


/* CONTACT ICONS */

.site-footer p i {

    width: 22px;
    margin-right: 5px;

}


/* LINKS */

.site-footer a {

    color: #ffffff;
    text-decoration: none;

    transition: 0.3s;

}

.site-footer a:hover {

    color: #add8ff;
    text-decoration: underline;

}


/* SOCIAL MEDIA SECTION */

.footer-right {

    text-align: right;

}


/* SOCIAL MEDIA BUTTONS */

.social-links {

    display: flex;
    justify-content: flex-end;
    align-items: center;

    gap: 12px;
    margin: 18px 0 20px;

}


/* ROUNDED SQUARE ICONS */

.social-links a {

    width: 55px;
    height: 55px;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 2px solid rgba(255,255,255,0.35);

    border-radius: 13px;

    color: #ffffff;
    font-size: 23px;

    text-decoration: none;

    transition: all 0.3s ease;

}


/* ICON HOVER EFFECT */

.social-links a:hover {

    background-color: #ffffff;
    color: #004080;

    border-color: #ffffff;

    transform: translateY(-4px);

}


/* COPYRIGHT */

.footer-bottom {

    border-top: 1px solid rgba(255,255,255,0.3);

    margin-top: 30px;
    padding-top: 18px;

    text-align: center;

    color: #ffffff;
    font-size: 13px;

}


/* RESPONSIVE DESIGN */

@media (max-width: 700px) {

    footer.site-footer {

        padding: 25px 18px 18px;

    }

    .footer-container {

        flex-direction: column;
        gap: 25px;

    }

    .footer-section {

        width: 100%;
        min-width: 0;

    }

    .footer-right {

        text-align: left;

    }
     .footer-left {

        text-align: left;

    }

    .social-links {

        justify-content: flex-start;

    }

    .social-links a {

        width: 48px;
        height: 48px;
        font-size: 20px;

    }

    .footer-bottom {

        margin-top: 20px;

    }

}

</style>


</body>
</html>