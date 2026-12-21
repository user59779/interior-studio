<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register custom taxonomies.
 */
function interior_studio_register_taxonomies(): void
{

    /*
     * PROJECT TYPE
     *
     * Hierarchical taxonomy.
     * Similar to WordPress Categories.
     */

    $project_type_labels = [
        'name'              => __('Project Types', 'interior-studio'),
        'singular_name'     => __('Project Type', 'interior-studio'),
        'search_items'      => __('Search Project Types', 'interior-studio'),
        'all_items'         => __('All Project Types', 'interior-studio'),
        'parent_item'       => __('Parent Project Type', 'interior-studio'),
        'edit_item'         => __('Edit Project Type', 'interior-studio'),
        'update_item'       => __('Update Project Type', 'interior-studio'),
        'add_new_item'      => __('Add New Project Type', 'interior-studio'),
        'new_item_name'     => __('New Project Type Name', 'interior-studio'),
        'menu_name'         => __('Project Types', 'interior-studio'),
    ];

    register_taxonomy('project_type', ['project'], [
        'labels'            => $project_type_labels,
        'public'            => true,
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => [
            'slug'         => 'project-type',
            'with_front'   => false,
            'hierarchical' => true,
        ],
    ]);


    /*
     * PROJECT STYLE
     *
     * Non-hierarchical taxonomy.
     * Similar to WordPress Tags.
     */

    $project_style_labels = [
        'name'          => __('Project Styles', 'interior-studio'),
        'singular_name' => __('Project Style', 'interior-studio'),
        'search_items'  => __('Search Project Styles', 'interior-studio'),
        'all_items'     => __('All Project Styles', 'interior-studio'),
        'edit_item'     => __('Edit Project Style', 'interior-studio'),
        'update_item'   => __('Update Project Style', 'interior-studio'),
        'add_new_item'  => __('Add New Project Style', 'interior-studio'),
        'new_item_name' => __('New Project Style Name', 'interior-studio'),
        'menu_name'     => __('Project Styles', 'interior-studio'),
    ];

    register_taxonomy('project_style', ['project'], [
        'labels'            => $project_style_labels,
        'public'            => true,
        'hierarchical'      => false,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => [
            'slug'       => 'project-style',
            'with_front' => false,
        ],
    ]);
}

add_action('init', 'interior_studio_register_taxonomies');
