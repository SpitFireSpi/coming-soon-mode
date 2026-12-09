
<?php
/**
 * Plugin Name: Coming Soon Mode
 * Description: A maintenance mode plugin that displays a Coming Soon message to site visitors.
 * Version: 0.2.0
 * Author: Charlie Vazquez
 * Requires at least: 6.3
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Display the Coming Soon page to website visitors.
 */
function csm_display_coming_soon_page() {

    // Allow administrators to access the normal website.
    if ( is_admin() || current_user_can( 'manage_options' ) ) {
        return;
    }

    // Do not interfere with WordPress background requests.
    if ( wp_doing_ajax() || wp_doing_cron() || is_feed() ) {
        return;
    }

    ?>
    <!DOCTYPE html>
    <html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo( 'charset' ); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Coming Soon</title>

        <style>
            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 25px;
                font-family: Arial, sans-serif;
                color: white;
                text-align: center;
                background:
                    linear-gradient(rgba(12, 12, 25, 0.82),
                    rgba(12, 12, 25, 0.92)),
                    linear-gradient(135deg, #171923, #49306b, #171923);
                background-size: cover;
            }

            .coming-soon-container {
                width: 100%;
                max-width: 600px;
                padding: 40px 25px;
                background: rgba(20, 20, 35, 0.85);
                border: 1px solid rgba(255,255,255,0.15);
                border-radius: 16px;
                box-shadow: 0 10px 35px rgba(0,0,0,0.4);
            }

            h1 {
                font-size: 2.5rem;
                margin-bottom: 15px;
            }

            .description {
                color: #dddddd;
                line-height: 1.6;
            }

            .timer {
                margin: 30px 0;
                font-size: 2rem;
                font-weight: bold;
            }

            input {
                width: 100%;
                padding: 14px;
                margin: 10px 0;
                border: none;
                border-radius: 6px;
                font-size: 1rem;
            }

            button, .contact-button {
                display: block;
                width: 100%;
                padding: 14px;
                margin-top: 12px;
                border: none;
                border-radius: 6px;
                background: #7045a5;
                color: white;
                font-size: 1rem;
                font-weight: bold;
                text-decoration: none;
                cursor: pointer;
            }

            button:hover, .contact-button:hover {
                background: #865ac0;
            }

            .contact-button {
                background: transparent;
                border: 1px solid white;
            }

            .footer {
                margin-top: 30px;
                color: #aaaaaa;
                font-size: 0.85rem;
            }
        </style>
    </head>

    <body>
        <main class="coming-soon-container">

            <h1>Something Great Is Coming!</h1>

            <p class="description">
                We're working behind the scenes to bring you
                something new. Stay tuned!
            </p>

            <div class="timer" id="csm-timer">
                00:00:00
            </div>

            <h2>Get notified when we're back!</h2>

            <form id="csm-notification-form">
                <input type="email" placeholder="Enter your email address"
                    aria-label="Email address" required>
                <button type="submit">Notify Me</button>
</form>

<p id="csm-form-message" aria-live="polite"></p>

            <a class="contact-button" href="mailto:hello@example.com">
                Contact Us
            </a>

            <p class="footer">
                Coming Soon Mode | Alpha Version
            </p>

        </main>
    </body>

    <script>
    let elapsedSeconds = 0;

    const timerDisplay = document.getElementById("csm-timer");

    function updateTimer() {
        elapsedSeconds++;

        const hours = Math.floor(elapsedSeconds / 3600);
        const minutes = Math.floor((elapsedSeconds % 3600) / 60);
        const seconds = elapsedSeconds % 60;

        timerDisplay.textContent =
            String(hours).padStart(2, "0") + ":" +
            String(minutes).padStart(2, "0") + ":" +
            String(seconds).padStart(2, "0");
    }

    setInterval(updateTimer, 1000);

    // Handle the notification form.
        const notificationForm = document.getElementById("csm-notification-form");
        const formMessage = document.getElementById("csm-form-message");

            notificationForm.addEventListener("submit", function(event) {
                event.preventDefault();

            formMessage.textContent =
                "Thank you! We'll notify you when we're back.";

    notificationForm.reset();
});

</script>

    </html>
    <?php

    exit;
}

add_action( 'template_redirect', 'csm_display_coming_soon_page' );
