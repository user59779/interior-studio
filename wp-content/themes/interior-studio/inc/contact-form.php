<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get contact page URL.
 */
function interior_studio_get_contact_url(): string {

    $contact_page = get_page_by_path('contact');

    if ($contact_page) {
        return get_permalink($contact_page);
    }

    return home_url('/contact/');
}


/**
 * Render contact form.
 */
function interior_studio_contact_form_shortcode(): string {

    $status = isset($_GET['contact_status'])
        ? sanitize_key(wp_unslash($_GET['contact_status']))
        : '';

    $allowed_statuses = [
        'success',
        'invalid',
        'error',
    ];

    if (!in_array($status, $allowed_statuses, true)) {
        $status = '';
    }

    ob_start();
    ?>

    <div class="contact-form-wrapper">

        <?php if ($status === 'success') : ?>

            <div class="contact-form-message contact-form-message--success" role="status">
                Дякуємо! Ваше повідомлення успішно надіслано. Ми зв'яжемося з вами найближчим часом.
            </div>

        <?php elseif ($status === 'invalid') : ?>

            <div class="contact-form-message contact-form-message--error" role="alert">
                Перевірте правильність заповнення полів і спробуйте ще раз.
            </div>

        <?php elseif ($status === 'error') : ?>

            <div class="contact-form-message contact-form-message--error" role="alert">
                Не вдалося надіслати повідомлення. Спробуйте пізніше.
            </div>

        <?php endif; ?>


        <form
            class="contact-form"
            method="post"
            action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
        >

            <input
                type="hidden"
                name="action"
                value="interior_studio_contact"
            >

            <?php
            wp_nonce_field(
                'interior_studio_contact_action',
                'interior_studio_contact_nonce'
            );
            ?>


            <div class="contact-form__field">

                <label for="contact-name">
                    Ваше ім'я
                </label>

                <input
                    type="text"
                    id="contact-name"
                    name="contact_name"
                    placeholder="Наприклад, Андрій"
                    maxlength="100"
                    autocomplete="name"
                    required
                >

            </div>


            <div class="contact-form__field">

                <label for="contact-email">
                    Електронна пошта
                </label>

                <input
                    type="email"
                    id="contact-email"
                    name="contact_email"
                    placeholder="example@email.com"
                    maxlength="254"
                    autocomplete="email"
                    required
                >

            </div>


            <div class="contact-form__field">

                <label for="contact-message">
                    Ваше повідомлення
                </label>

                <textarea
                    id="contact-message"
                    name="contact_message"
                    placeholder="Розкажіть трохи про ваш майбутній проєкт..."
                    rows="6"
                    maxlength="5000"
                    required
                ></textarea>

            </div>


            <!-- Honeypot anti-spam field -->
            <div class="contact-form__honeypot" aria-hidden="true">

                <label for="contact-website">
                    Не заповнюйте це поле
                </label>

                <input
                    type="text"
                    id="contact-website"
                    name="contact_website"
                    tabindex="-1"
                    autocomplete="off"
                >

            </div>


            <button
                class="contact-form__submit"
                type="submit"
            >
                Надіслати повідомлення
            </button>

        </form>

    </div>

    <?php

    return (string) ob_get_clean();
}

add_shortcode(
    'interior_contact_form',
    'interior_studio_contact_form_shortcode'
);


/**
 * Handle contact form submission.
 */
function interior_studio_handle_contact_form(): void {

    // Verify request method.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        wp_die('Invalid request method.');
    }

    // Verify nonce.
    if (
        !isset($_POST['interior_studio_contact_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['interior_studio_contact_nonce'])
            ),
            'interior_studio_contact_action'
        )
    ) {
        wp_die('Security verification failed.');
    }


    // Honeypot: bots often fill every field.
    $honeypot = isset($_POST['contact_website'])
        ? sanitize_text_field(wp_unslash($_POST['contact_website']))
        : '';

    if ($honeypot !== '') {

        // Do not reveal that the honeypot was triggered.
        wp_safe_redirect(
            add_query_arg(
                'contact_status',
                'success',
                interior_studio_get_contact_url()
            )
        );

        exit;
    }


    // Get and sanitize submitted data.
    $name = isset($_POST['contact_name'])
        ? sanitize_text_field(wp_unslash($_POST['contact_name']))
        : '';

    $email = isset($_POST['contact_email'])
        ? sanitize_email(wp_unslash($_POST['contact_email']))
        : '';

    $message = isset($_POST['contact_message'])
        ? sanitize_textarea_field(wp_unslash($_POST['contact_message']))
        : '';


    // Validate submitted data.
    if (
        $name === '' ||
        $email === '' ||
        $message === '' ||
        !is_email($email) ||
        strlen($name) > 100 ||
        strlen($email) > 254 ||
        strlen($message) > 5000
    ) {
        wp_safe_redirect(
            add_query_arg(
                'contact_status',
                'invalid',
                interior_studio_get_contact_url()
            )
        );

        exit;
    }


    // Prepare email.
    $recipient = get_option('admin_email');

    $subject = sprintf(
        'Нове повідомлення з сайту Interior Studio від %s',
        $name
    );

    $email_body = [
        "Ім'я: " . $name,
        'Email: ' . $email,
        'Повідомлення:',
        $message,
    ];

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    ];


    // Send email.
    $sent = wp_mail(
        $recipient,
        $subject,
        $email_body,
        $headers
    );


    // Redirect according to the result.
    $status = $sent ? 'success' : 'error';

    wp_safe_redirect(
        add_query_arg(
            'contact_status',
            $status,
            interior_studio_get_contact_url()
        )
    );

    exit;
}


// Handle submissions from visitors and logged-in users.
add_action(
    'admin_post_nopriv_interior_studio_contact',
    'interior_studio_handle_contact_form'
);

add_action(
    'admin_post_interior_studio_contact',
    'interior_studio_handle_contact_form'
);