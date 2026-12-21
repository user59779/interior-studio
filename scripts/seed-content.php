<?php

/**
 * Automatically creates demo content for Interior Studio.
 *
 * Creates:
 * - 3 projects
 * - 3 services
 * - Project types
 * - Project styles
 * - Featured images downloaded from Unsplash
 */

if (!defined('ABSPATH')) {
    exit('This script must be executed through WP-CLI.');
}


// --------------------------------------------------
// Load WordPress media functions
// --------------------------------------------------

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';


// --------------------------------------------------
// Helper: create taxonomy term if it does not exist
// --------------------------------------------------

function interior_studio_seed_term(
    string $name,
    string $taxonomy
): int {

    $existing_term = term_exists($name, $taxonomy);

    if ($existing_term) {
        return (int) $existing_term['term_id'];
    }

    $result = wp_insert_term($name, $taxonomy);

    if (is_wp_error($result)) {
        WP_CLI::warning(
            "Could not create term {$name}: " . $result->get_error_message()
        );

        return 0;
    }

    WP_CLI::log("Created term: {$name}");

    return (int) $result['term_id'];
}


// --------------------------------------------------
// Helper: create or update a post
// --------------------------------------------------

function interior_studio_seed_post(array $data): int
{

    $existing_post = get_page_by_path(
        $data['slug'],
        OBJECT,
        $data['post_type']
    );

    $post_data = [
        'post_type'    => $data['post_type'],
        'post_title'   => $data['title'],
        'post_name'    => $data['slug'],
        'post_content' => $data['content'],
        'post_excerpt' => $data['excerpt'],
        'post_status'  => 'publish',
    ];

    // Update an existing post instead of creating a duplicate.
    if ($existing_post) {

        $post_data['ID'] = $existing_post->ID;

        $post_id = wp_update_post($post_data, true);

        WP_CLI::log("Updated: {$data['title']}");
    } else {

        $post_id = wp_insert_post($post_data, true);

        WP_CLI::log("Created: {$data['title']}");
    }

    if (is_wp_error($post_id)) {
        WP_CLI::warning(
            "Could not save {$data['title']}: " .
                $post_id->get_error_message()
        );

        return 0;
    }

    return (int) $post_id;
}


// --------------------------------------------------
// Helper: download and set featured image
// --------------------------------------------------

/**
 * Download and set featured image.
 */
function interior_studio_seed_image(
    int $post_id,
    string $image_url,
    string $alt_text
): void {

    // Do not download the image again if one is already assigned.
    if (has_post_thumbnail($post_id)) {
        WP_CLI::log("Featured image already exists for post {$post_id}");

        return;
    }

    // Download the image to a temporary file.
    $temporary_file = download_url($image_url, 30);

    if (is_wp_error($temporary_file)) {

        WP_CLI::warning(
            "Image download failed: " .
                $temporary_file->get_error_message()
        );

        return;
    }

    // Prepare the file for WordPress Media Library.
    $file_array = [
        'name'     => sanitize_file_name($alt_text . '.jpg'),
        'tmp_name' => $temporary_file,
    ];

    // Import the downloaded image into WordPress.
    $attachment_id = media_handle_sideload(
        $file_array,
        $post_id,
        $alt_text
    );

    // Remove the temporary file if importing failed.
    if (is_wp_error($attachment_id)) {

        @unlink($temporary_file);

        WP_CLI::warning(
            "Image import failed: " .
                $attachment_id->get_error_message()
        );

        return;
    }

    // Set Featured Image.
    set_post_thumbnail($post_id, $attachment_id);

    // Set alternative text.
    update_post_meta(
        $attachment_id,
        '_wp_attachment_image_alt',
        $alt_text
    );

    WP_CLI::log("Featured image added to post {$post_id}");
}


// --------------------------------------------------
// 1. Create project taxonomy terms
// --------------------------------------------------

WP_CLI::log('');
WP_CLI::log('Creating project taxonomy terms...');

$project_types = [
    'apartment' => interior_studio_seed_term(
        'Квартири',
        'project_type'
    ),

    'house' => interior_studio_seed_term(
        'Будинки',
        'project_type'
    ),

    'office' => interior_studio_seed_term(
        'Офіси',
        'project_type'
    ),
];


$project_styles = [
    'minimalism' => interior_studio_seed_term(
        'Minimalism',
        'project_style'
    ),

    'japandi' => interior_studio_seed_term(
        'Japandi',
        'project_style'
    ),

    'contemporary' => interior_studio_seed_term(
        'Contemporary',
        'project_style'
    ),
];


// --------------------------------------------------
// 2. Projects
// --------------------------------------------------

WP_CLI::log('');
WP_CLI::log('Creating projects...');

$projects = [

    [
        'title' => 'Quiet Residence',

        'slug' => 'quiet-residence',

        'excerpt' => 'Мінімалістичний інтер’єр квартири, у якому простота поєднується з комфортом.',

        'content' => '
            <h2>Про проєкт</h2>

            <p>
                Quiet Residence — це проєкт сучасної квартири,
                створений навколо ідеї спокою, простору та природної гармонії.
            </p>

            <p>
                Основою інтер’єру стали натуральні матеріали,
                теплі відтінки та прості геометричні форми.
                Кожна деталь має своє призначення і не перевантажує простір.
            </p>

            <h2>Дизайнерське рішення</h2>

            <p>
                Ми використали світлу палітру, натуральне дерево,
                камінь та м’яке освітлення.
                Це дозволило створити затишний інтер’єр,
                який залишається актуальним незалежно від модних тенденцій.
            </p>

            <h2>Результат</h2>

            <p>
                Простір став функціональним, світлим і комфортним
                для щоденного життя.
            </p>
        ',

        'type' => $project_types['apartment'],

        'style' => $project_styles['minimalism'],

        'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1400&q=85',

        'alt' => 'Мінімалістична сучасна вітальня'
    ],


    [
        'title' => 'Natural Balance',

        'slug' => 'natural-balance',

        'excerpt' => 'Приватний будинок у стилі Japandi з акцентом на натуральні матеріали.',

        'content' => '
            <h2>Про проєкт</h2>

            <p>
                Natural Balance — це інтер’єр приватного будинку,
                у якому поєднуються японська естетика та скандинавський комфорт.
            </p>

            <p>
                Головною ідеєю стала гармонія між архітектурою,
                природними матеріалами та повсякденним життям мешканців.
            </p>

            <h2>Матеріали та кольори</h2>

            <p>
                У проєкті використано натуральне дерево,
                фактурну штукатурку, камінь і текстиль.
                Колірна палітра побудована на бежевих,
                коричневих та природних відтінках.
            </p>

            <h2>Результат</h2>

            <p>
                Ми отримали спокійний та функціональний простір,
                який створює відчуття близькості до природи.
            </p>
        ',

        'type' => $project_types['house'],

        'style' => $project_styles['japandi'],

        'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1400&q=85',

        'alt' => 'Сучасний інтер’єр будинку з натуральними матеріалами'
    ],


    [
        'title' => 'Urban Harmony',

        'slug' => 'urban-harmony',

        'excerpt' => 'Сучасний офіс, що поєднує функціональність, естетику та комфорт.',

        'content' => '
            <h2>Про проєкт</h2>

            <p>
                Urban Harmony — це дизайн офісного простору
                для сучасної компанії, яка цінує комфорт
                та ефективність роботи.
            </p>

            <p>
                Ми прагнули створити середовище,
                яке сприяє концентрації, спілкуванню
                та творчій взаємодії команди.
            </p>

            <h2>Організація простору</h2>

            <p>
                Офіс поєднує відкриті робочі зони,
                переговорні кімнати та місця для відпочинку.
                Для зонування використано освітлення,
                меблі та різні матеріали оздоблення.
            </p>

            <h2>Результат</h2>

            <p>
                Простір став сучасним, ергономічним
                і водночас затишним для співробітників та гостей.
            </p>
        ',

        'type' => $project_types['office'],

        'style' => $project_styles['contemporary'],

        'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1400&q=85',

        'alt' => 'Сучасний офісний інтер’єр'
    ],

];


// --------------------------------------------------
// Create projects
// --------------------------------------------------

foreach ($projects as $project) {

    $post_id = interior_studio_seed_post([
        'post_type' => 'project',
        'title'     => $project['title'],
        'slug'      => $project['slug'],
        'excerpt'   => $project['excerpt'],
        'content'   => $project['content'],
    ]);

    if (!$post_id) {
        continue;
    }

    // Assign project type.
    if ($project['type']) {
        wp_set_object_terms(
            $post_id,
            [$project['type']],
            'project_type'
        );
    }

    // Assign project style.
    if ($project['style']) {
        wp_set_object_terms(
            $post_id,
            [$project['style']],
            'project_style'
        );
    }

    // Download featured image.
    interior_studio_seed_image(
        $post_id,
        $project['image'],
        $project['alt']
    );
}


// --------------------------------------------------
// 3. Services
// --------------------------------------------------

WP_CLI::log('');
WP_CLI::log('Creating services...');

$services = [

    [
        'title' => 'Дизайн інтер’єру',

        'slug' => 'interior-design',

        'excerpt' => 'Розробка повного дизайн-проєкту для вашого майбутнього простору.',

        'content' => '
            <h2>Повний дизайн-проєкт</h2>

            <p>
                Ми створюємо індивідуальні інтер’єри,
                які відповідають стилю життя, потребам
                та побажанням наших клієнтів.
            </p>

            <p>
                Робота починається з аналізу приміщення,
                обговорення концепції та створення планувальних рішень.
            </p>

            <h2>Що входить у послугу</h2>

            <ul>
                <li>Аналіз потреб та побажань клієнта.</li>
                <li>Планувальні рішення.</li>
                <li>Розробка стилістичної концепції.</li>
                <li>Підбір матеріалів та меблів.</li>
                <li>Візуалізації майбутнього інтер’єру.</li>
                <li>Робоча документація.</li>
            </ul>
        ',

        'image' => 'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?w=1400&q=85',

        'alt' => 'Дизайн сучасного житлового інтер’єру'
    ],


    [
        'title' => 'Авторський нагляд',

        'slug' => 'design-supervision',

        'excerpt' => 'Контроль реалізації дизайн-проєкту на кожному важливому етапі.',

        'content' => '
            <h2>Контроль реалізації</h2>

            <p>
                Авторський нагляд допомагає забезпечити
                відповідність реалізованого інтер’єру
                затвердженому дизайн-проєкту.
            </p>

            <p>
                Ми координуємо роботу з підрядниками,
                перевіряємо важливі дизайнерські рішення
                та допомагаємо уникати помилок під час ремонту.
            </p>

            <h2>Що входить у послугу</h2>

            <ul>
                <li>Контроль відповідності проєкту.</li>
                <li>Консультації з підрядниками.</li>
                <li>Перевірка матеріалів та оздоблення.</li>
                <li>Вирішення дизайнерських питань.</li>
            </ul>
        ',

        'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=1400&q=85',

        'alt' => 'Архітектурне проєктування та робота над інтер’єром'
    ],


    [
        'title' => 'Комплектація',

        'slug' => 'interior-furnishing',

        'excerpt' => 'Підбір меблів, освітлення, декору та матеріалів для вашого інтер’єру.',

        'content' => '
            <h2>Комплектація інтер’єру</h2>

            <p>
                Ми допомагаємо підібрати меблі,
                освітлення, сантехніку, текстиль,
                декоративні елементи та оздоблювальні матеріали.
            </p>

            <p>
                Кожен предмет підбирається відповідно
                до загальної концепції інтер’єру,
                бюджету та функціональних потреб.
            </p>

            <h2>Що входить у послугу</h2>

            <ul>
                <li>Підбір меблів.</li>
                <li>Підбір освітлення.</li>
                <li>Підбір оздоблювальних матеріалів.</li>
                <li>Підбір декору та текстилю.</li>
                <li>Підготовка специфікацій.</li>
            </ul>
        ',

        'image' => 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=1400&q=85',

        'alt' => 'Сучасні меблі та предмети інтер’єру'
    ],

];


// --------------------------------------------------
// Create services
// --------------------------------------------------

foreach ($services as $service) {

    $post_id = interior_studio_seed_post([
        'post_type' => 'service',
        'title'     => $service['title'],
        'slug'      => $service['slug'],
        'excerpt'   => $service['excerpt'],
        'content'   => $service['content'],
    ]);

    if (!$post_id) {
        continue;
    }

    interior_studio_seed_image(
        $post_id,
        $service['image'],
        $service['alt']
    );
}


// --------------------------------------------------
// Finished
// --------------------------------------------------

WP_CLI::success(
    'Interior Studio demo content has been created successfully!'
);
