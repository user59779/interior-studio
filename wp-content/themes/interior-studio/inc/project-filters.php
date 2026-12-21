<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Render project filters.
 */
function interior_studio_project_filters_shortcode(): string
{
    $project_types = get_terms([
        'taxonomy'   => 'project_type',
        'hide_empty' => false,
    ]);

    $project_styles = get_terms([
        'taxonomy'   => 'project_style',
        'hide_empty' => false,
    ]);

    if (is_wp_error($project_types) || is_wp_error($project_styles)) {
        return '';
    }

    $selected_type = isset($_GET['filter_project_type'])
        ? sanitize_title(wp_unslash($_GET['filter_project_type']))
        : '';

    $selected_style = isset($_GET['filter_project_style'])
        ? sanitize_title(wp_unslash($_GET['filter_project_style']))
        : '';

    $archive_url = get_post_type_archive_link('project');

    ob_start();
?>

    <form class="project-filters" method="get" action="<?php echo esc_url($archive_url); ?>">

        <div class="project-filters__field">
            <label for="filter-project-type">
                Тип приміщення
            </label>

            <select id="filter-project-type" name="filter_project_type">
                <option value="">Усі типи</option>

                <?php foreach ($project_types as $term) : ?>
                    <option
                        value="<?php echo esc_attr($term->slug); ?>"
                        <?php selected($selected_type, $term->slug); ?>>
                        <?php echo esc_html($term->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="project-filters__field">
            <label for="filter-project-style">
                Стиль інтер'єру
            </label>

            <select id="filter-project-style" name="filter_project_style">
                <option value="">Усі стилі</option>

                <?php foreach ($project_styles as $term) : ?>
                    <option
                        value="<?php echo esc_attr($term->slug); ?>"
                        <?php selected($selected_style, $term->slug); ?>>
                        <?php echo esc_html($term->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="project-filters__actions">
            <button
                class="project-filters__submit"
                type="submit">
                Застосувати
            </button>

            <?php if ($selected_type || $selected_style) : ?>
                <a
                    class="project-filters__reset"
                    href="<?php echo esc_url($archive_url); ?>">
                    Скинути фільтри
                </a>
            <?php endif; ?>
        </div>

    </form>

<?php

    $html = ob_get_clean();

    // Remove unnecessary whitespace between HTML tags.
    $html = preg_replace('/>\s+</', '><', $html);

    return trim($html);
}

add_shortcode(
    'interior_project_filters',
    'interior_studio_project_filters_shortcode'
);


/**
 * Filter the main project archive query.
 */
function interior_studio_filter_projects_query(WP_Query $query): void
{
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    if (!$query->is_post_type_archive('project')) {
        return;
    }

    $tax_query = [];

    // Filter by project type.
    if (!empty($_GET['filter_project_type'])) {
        $type_slug = sanitize_title(
            wp_unslash($_GET['filter_project_type'])
        );

        $type_term = get_term_by(
            'slug',
            $type_slug,
            'project_type'
        );

        if ($type_term && !is_wp_error($type_term)) {
            $tax_query[] = [
                'taxonomy' => 'project_type',
                'field'    => 'term_id',
                'terms'    => [(int) $type_term->term_id],
            ];
        }
    }

    // Filter by project style.
    if (!empty($_GET['filter_project_style'])) {
        $style_slug = sanitize_title(
            wp_unslash($_GET['filter_project_style'])
        );

        $style_term = get_term_by(
            'slug',
            $style_slug,
            'project_style'
        );

        if ($style_term && !is_wp_error($style_term)) {
            $tax_query[] = [
                'taxonomy' => 'project_style',
                'field'    => 'term_id',
                'terms'    => [(int) $style_term->term_id],
            ];
        }
    }

    // Both selected filters must match.
    if (!empty($tax_query)) {
        $tax_query['relation'] = 'AND';

        $query->set('tax_query', $tax_query);
    }
}

add_action(
    'pre_get_posts',
    'interior_studio_filter_projects_query'
);
