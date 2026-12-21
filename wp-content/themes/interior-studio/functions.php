<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup.
 */
function interior_studio_setup(): void
{
    add_theme_support('post-thumbnails');

    add_theme_support('title-tag');

    add_theme_support('responsive-embeds');

    add_theme_support('editor-styles');

    add_editor_style('assets/css/main.css');
}

add_action('after_setup_theme', 'interior_studio_setup');


/**
 * Enqueue theme assets.
 */
function interior_studio_enqueue_assets(): void
{
    $css_file = get_theme_file_path('/assets/css/main.css');

    wp_enqueue_style(
        'interior-studio-main',
        get_theme_file_uri('/assets/css/main.css'),
        [],
        file_exists($css_file) ? filemtime($css_file) : '1.0.0'
    );
}

add_action('wp_enqueue_scripts', 'interior_studio_enqueue_assets');


/**
 * Load theme functionality.
 */
require_once get_theme_file_path('/inc/setup.php');

require_once get_theme_file_path('/inc/post-types.php');

require_once get_theme_file_path('/inc/taxonomies.php');

require_once get_theme_file_path('/inc/project-filters.php');

require_once get_theme_file_path('/inc/contact-form.php');