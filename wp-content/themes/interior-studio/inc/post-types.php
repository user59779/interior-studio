<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register custom post types.
 */
function interior_studio_register_post_types(): void
{

    /*
     * SERVICES
     */

    $service_labels = [
        'name'                  => __('Services', 'interior-studio'),
        'singular_name'         => __('Service', 'interior-studio'),
        'menu_name'             => __('Services', 'interior-studio'),
        'add_new'               => __('Add New', 'interior-studio'),
        'add_new_item'          => __('Add New Service', 'interior-studio'),
        'edit_item'             => __('Edit Service', 'interior-studio'),
        'new_item'              => __('New Service', 'interior-studio'),
        'view_item'             => __('View Service', 'interior-studio'),
        'view_items'            => __('View Services', 'interior-studio'),
        'search_items'          => __('Search Services', 'interior-studio'),
        'not_found'             => __('No services found.', 'interior-studio'),
        'not_found_in_trash'    => __('No services found in Trash.', 'interior-studio'),
        'all_items'             => __('All Services', 'interior-studio'),
        'featured_image'        => __('Service Image', 'interior-studio'),
        'set_featured_image'    => __('Set service image', 'interior-studio'),
        'remove_featured_image' => __('Remove service image', 'interior-studio'),
    ];

    register_post_type('service', [
        'labels'              => $service_labels,
        'public'              => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-admin-tools',
        'menu_position'       => 20,
        'has_archive'         => true,
        'rewrite'             => [
            'slug'       => 'services',
            'with_front' => false,
        ],
        'supports'            => [
            'title',
            'editor',
            'excerpt',
            'thumbnail',
            'revisions',
        ],
        'publicly_queryable'  => true,
        'exclude_from_search' => false,
    ]);


    /*
     * PROJECTS
     */

    $project_labels = [
        'name'                  => __('Projects', 'interior-studio'),
        'singular_name'         => __('Project', 'interior-studio'),
        'menu_name'             => __('Projects', 'interior-studio'),
        'add_new'               => __('Add New', 'interior-studio'),
        'add_new_item'          => __('Add New Project', 'interior-studio'),
        'edit_item'             => __('Edit Project', 'interior-studio'),
        'new_item'              => __('New Project', 'interior-studio'),
        'view_item'             => __('View Project', 'interior-studio'),
        'view_items'            => __('View Projects', 'interior-studio'),
        'search_items'          => __('Search Projects', 'interior-studio'),
        'not_found'             => __('No projects found.', 'interior-studio'),
        'not_found_in_trash'    => __('No projects found in Trash.', 'interior-studio'),
        'all_items'             => __('All Projects', 'interior-studio'),
        'featured_image'        => __('Project Cover', 'interior-studio'),
        'set_featured_image'    => __('Set project cover', 'interior-studio'),
        'remove_featured_image' => __('Remove project cover', 'interior-studio'),
    ];

    register_post_type('project', [
        'labels'              => $project_labels,
        'public'              => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-format-gallery',
        'menu_position'       => 21,
        'has_archive'         => true,
        'rewrite'             => [
            'slug'       => 'projects',
            'with_front' => false,
        ],
        'supports'            => [
            'title',
            'editor',
            'excerpt',
            'thumbnail',
            'revisions',
        ],
        'publicly_queryable'  => true,
        'exclude_from_search' => false,
    ]);
}

add_action('init', 'interior_studio_register_post_types');
