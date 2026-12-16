<?php
/**
 * Display Order engine — admin-controlled custom sort for listable content.
 *
 * Numbered items appear first (1, 2, 3…). Blank values fall back to title
 * (directories) or date (media, research, study materials, posts). Faculty
 * keeps HODs first via mvc_sort_faculty_posts(). Notices, events, and tenders
 * are intentionally excluded so they always follow chronological/editorial order.
 */

if (!defined('ABSPATH')) {
    exit;
}

function mvc_display_order_excluded_post_types() {
    return array('notice', 'notices', 'event', 'events', 'tender', 'grievance');
}

function mvc_display_order_post_types() {
    return array(
        'slider',
        'leadership',
        'calendar_milestone',
        'calendar_gazette',
        'staff_member',
        'faculty',
        'department',
        'committee',
        'gallery-cat',
        'video',
        'testimonial',
        'press-media',
        'press_release',
        'research',
        'study_material',
        'syllabus',
        'outcome',
        'post',
        'page',
    );
}

function mvc_display_order_is_supported_post_type($post_type) {
    $excluded = mvc_display_order_excluded_post_types();
    $supported = mvc_display_order_post_types();

    if (is_array($post_type)) {
        if (empty($post_type)) {
            return false;
        }
        foreach ($post_type as $type) {
            if (in_array($type, $excluded, true) || !in_array($type, $supported, true)) {
                return false;
            }
        }
        return true;
    }

    if (!is_string($post_type) || $post_type === '') {
        return false;
    }

    if (in_array($post_type, $excluded, true)) {
        return false;
    }

    return in_array($post_type, $supported, true);
}

function mvc_display_order_acf_post_types() {
    return array_values(array_diff(mvc_display_order_post_types(), array('faculty')));
}

function mvc_display_order_term_taxonomies() {
    return array('faculty-group', 'staff_cadre', 'research_type', 'dept_link');
}

function mvc_display_order_is_chrono_type($post_type) {
    $chrono = array(
        'press-media',
        'press_release',
        'gallery-cat',
        'video',
        'research',
        'study_material',
        'syllabus',
        'outcome',
        'post',
    );
    if (is_array($post_type)) {
        foreach ($post_type as $type) {
            if (in_array($type, $chrono, true)) {
                return true;
            }
        }
        return false;
    }
    return in_array($post_type, $chrono, true);
}

function mvc_get_post_display_order($post_id) {
    $post_id = (int) $post_id;
    if ($post_id <= 0) {
        return PHP_INT_MAX;
    }

    foreach (array('mvc_display_order', 'faculty_display_order') as $meta_key) {
        $value = get_post_meta($post_id, $meta_key, true);
        if (is_numeric($value) && (int) $value > 0) {
            return (int) $value;
        }
    }

    $post = get_post($post_id);
    if ($post && (int) $post->menu_order > 0) {
        return (int) $post->menu_order;
    }

    return PHP_INT_MAX;
}

function mvc_get_post_display_order_value($post_id) {
    $order = mvc_get_post_display_order($post_id);
    return $order !== PHP_INT_MAX ? $order : null;
}

function mvc_get_term_display_order($term_id) {
    $term_id = (int) $term_id;
    if ($term_id <= 0) {
        return PHP_INT_MAX;
    }
    $value = get_term_meta($term_id, 'mvc_display_order', true);
    if (is_numeric($value) && (int) $value > 0) {
        return (int) $value;
    }
    return PHP_INT_MAX;
}

function mvc_get_term_display_order_value($term_id) {
    $order = mvc_get_term_display_order($term_id);
    return $order !== PHP_INT_MAX ? $order : null;
}

function mvc_set_post_display_order($post_id, $raw_order) {
    $post_id = (int) $post_id;
    $post = get_post($post_id);
    if (!$post || !mvc_display_order_is_supported_post_type($post->post_type)) {
        return new WP_Error('unsupported_post_type', __('Display order is not supported for this content type.', 'mvc-child'));
    }

    $is_blank = ($raw_order === null || $raw_order === '' || (is_numeric($raw_order) && (int) $raw_order <= 0));
    $order = $is_blank ? 0 : absint($raw_order);

    if ($order > 0) {
        update_post_meta($post_id, 'mvc_display_order', $order);
        if ($post->post_type === 'faculty') {
            update_post_meta($post_id, 'faculty_display_order', $order);
        }
    } else {
        delete_post_meta($post_id, 'mvc_display_order');
        if ($post->post_type === 'faculty') {
            delete_post_meta($post_id, 'faculty_display_order');
        }
        if ((int) $post->menu_order > 0) {
            global $wpdb;
            $wpdb->update(
                $wpdb->posts,
                array('menu_order' => 0),
                array('ID' => $post_id),
                array('%d'),
                array('%d')
            );
            clean_post_cache($post_id);
        }
    }

    if ($post->post_type === 'department') {
        mvc_sync_department_order_to_term($post_id, $order);
    }

    if (function_exists('mvc_flush_all_performance_caches')) {
        mvc_flush_all_performance_caches();
    }

    return $order > 0 ? $order : null;
}

function mvc_set_term_display_order($term_id, $raw_order) {
    $term_id = (int) $term_id;
    $term = get_term($term_id);
    if (!$term || is_wp_error($term) || !in_array($term->taxonomy, mvc_display_order_term_taxonomies(), true)) {
        return new WP_Error('unsupported_taxonomy', __('Display order is not supported for this taxonomy.', 'mvc-child'));
    }

    $is_blank = ($raw_order === null || $raw_order === '' || (is_numeric($raw_order) && (int) $raw_order <= 0));
    $order = $is_blank ? 0 : absint($raw_order);

    if ($order > 0) {
        update_term_meta($term_id, 'mvc_display_order', $order);
    } else {
        delete_term_meta($term_id, 'mvc_display_order');
    }

    if ($term->taxonomy === 'dept_link') {
        $dept_post_id = (int) get_term_meta($term_id, 'mvc_department_post_id', true);
        if ($dept_post_id > 0) {
            if ($order > 0) {
                update_post_meta($dept_post_id, 'mvc_display_order', $order);
            } else {
                delete_post_meta($dept_post_id, 'mvc_display_order');
            }
        }
    }

    if (function_exists('mvc_flush_all_performance_caches')) {
        mvc_flush_all_performance_caches();
    }

    return $order > 0 ? $order : null;
}

function mvc_sync_department_order_to_term($dept_post_id, $order = null) {
    $dept_post_id = (int) $dept_post_id;
    if ($dept_post_id <= 0) {
        return;
    }

    if ($order === null) {
        $resolved = mvc_get_post_display_order($dept_post_id);
        $order = $resolved !== PHP_INT_MAX ? $resolved : 0;
    }

    $term_id = (int) get_post_meta($dept_post_id, 'mvc_dept_term_id', true);
    if ($term_id <= 0) {
        $slug = get_post_field('post_name', $dept_post_id);
        if ($slug) {
            $term = get_term_by('slug', $slug, 'dept_link');
            if ($term && !is_wp_error($term)) {
                $term_id = (int) $term->term_id;
            }
        }
    }

    if ($term_id > 0) {
        if ((int) $order > 0) {
            update_term_meta($term_id, 'mvc_display_order', (int) $order);
        } else {
            delete_term_meta($term_id, 'mvc_display_order');
        }
    }
}

/**
 * Merge display-order sorting into get_posts() / WP_Query args.
 *
 * @param array       $args     Query arguments.
 * @param string|null $fallback title|date|modified. Null = infer from post_type.
 * @return array
 */
function mvc_with_display_order($args, $fallback = null) {
    if (!is_array($args)) {
        return $args;
    }
    $post_type = isset($args['post_type']) ? $args['post_type'] : '';
    if (!mvc_display_order_is_supported_post_type($post_type)) {
        return $args;
    }
    if ($fallback === null) {
        $fallback = mvc_display_order_is_chrono_type($post_type) ? 'date' : 'title';
    }
    $args['mvc_use_display_order'] = true;
    $args['mvc_display_order_fallback'] = $fallback;
    return $args;
}

function mvc_sort_posts_by_display_order($posts, $fallback = 'title') {
    if (!is_array($posts) || count($posts) < 2) {
        return $posts;
    }

    $sort_values = array();
    foreach ($posts as $post) {
        if (!is_object($post) || empty($post->ID)) {
            return $posts;
        }
        $sort_values[(int) $post->ID] = array(
            'order'    => mvc_get_post_display_order($post->ID),
            'title'    => (string) $post->post_title,
            'date'     => isset($post->post_date) ? (string) $post->post_date : '',
            'modified' => isset($post->post_modified) ? (string) $post->post_modified : '',
        );
    }

    usort($posts, function ($a, $b) use ($sort_values, $fallback) {
        $a_values = $sort_values[(int) $a->ID];
        $b_values = $sort_values[(int) $b->ID];
        if ($a_values['order'] !== $b_values['order']) {
            return $a_values['order'] <=> $b_values['order'];
        }
        if ($fallback === 'modified') {
            $cmp = strcmp($b_values['modified'], $a_values['modified']);
            if ($cmp !== 0) {
                return $cmp;
            }
        } elseif ($fallback === 'date') {
            $cmp = strcmp($b_values['date'], $a_values['date']);
            if ($cmp !== 0) {
                return $cmp;
            }
        }
        $title_order = strcasecmp($a_values['title'], $b_values['title']);
        return $title_order !== 0 ? $title_order : ((int) $a->ID <=> (int) $b->ID);
    });

    return $posts;
}

add_filter('posts_clauses', 'mvc_display_order_posts_clauses', 20, 2);
function mvc_display_order_posts_clauses($clauses, $query) {
    if (!($query instanceof WP_Query) || !$query->get('mvc_use_display_order')) {
        return $clauses;
    }

    global $wpdb;
    if (strpos($clauses['join'], 'mvc_do_meta') === false) {
        $clauses['join'] .= " LEFT JOIN {$wpdb->postmeta} AS mvc_do_meta ON (mvc_do_meta.post_id = {$wpdb->posts}.ID AND mvc_do_meta.meta_key = 'mvc_display_order') ";
        $clauses['join'] .= " LEFT JOIN {$wpdb->postmeta} AS mvc_fac_do_meta ON (mvc_fac_do_meta.post_id = {$wpdb->posts}.ID AND mvc_fac_do_meta.meta_key = 'faculty_display_order') ";
    }

    $fallback = $query->get('mvc_display_order_fallback');
    if (!in_array($fallback, array('title', 'date', 'modified'), true)) {
        $fallback = 'title';
    }

    if ($fallback === 'date') {
        $fallback_sql = "{$wpdb->posts}.post_date DESC";
    } elseif ($fallback === 'modified') {
        $fallback_sql = "{$wpdb->posts}.post_modified DESC";
    } else {
        $fallback_sql = "{$wpdb->posts}.post_title ASC";
    }

    $direction = strtoupper((string) $query->get('mvc_display_order_direction')) === 'DESC' ? 'DESC' : 'ASC';

    $has_order_sql = "CASE
        WHEN (mvc_do_meta.meta_value REGEXP '^[0-9]+$' AND CAST(mvc_do_meta.meta_value AS UNSIGNED) > 0)
          OR (mvc_fac_do_meta.meta_value REGEXP '^[0-9]+$' AND CAST(mvc_fac_do_meta.meta_value AS UNSIGNED) > 0)
          OR {$wpdb->posts}.menu_order > 0 THEN 0
        ELSE 1
    END ASC";

    $order_num_sql = "CASE
        WHEN mvc_do_meta.meta_value REGEXP '^[0-9]+$' AND CAST(mvc_do_meta.meta_value AS UNSIGNED) > 0 THEN CAST(mvc_do_meta.meta_value AS UNSIGNED)
        WHEN mvc_fac_do_meta.meta_value REGEXP '^[0-9]+$' AND CAST(mvc_fac_do_meta.meta_value AS UNSIGNED) > 0 THEN CAST(mvc_fac_do_meta.meta_value AS UNSIGNED)
        WHEN {$wpdb->posts}.menu_order > 0 THEN {$wpdb->posts}.menu_order
        ELSE 999999
    END {$direction}";

    $clauses['orderby'] = "{$has_order_sql}, {$order_num_sql}, {$fallback_sql}, {$wpdb->posts}.ID ASC";
    return $clauses;
}

add_action('acf/init', 'mvc_register_display_order_acf_fields', 20);
function mvc_register_display_order_acf_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    $post_locations = array();
    foreach (mvc_display_order_acf_post_types() as $post_type) {
        $post_locations[] = array(
            array(
                'param'    => 'post_type',
                'operator' => '==',
                'value'    => $post_type,
            ),
        );
    }

    acf_add_local_field_group(array(
        'key'    => 'group_mvc_display_order',
        'title'  => 'Display Order',
        'fields' => array(
            array(
                'key'          => 'field_mvc_display_order',
                'label'        => 'Display Order',
                'name'         => 'mvc_display_order',
                'type'         => 'number',
                'min'          => 1,
                'step'         => 1,
                'instructions' => 'Lower numbers appear first on public lists. Leave blank to use the default (title or newest-first).',
            ),
        ),
        'location' => $post_locations,
        'position' => 'side',
        'menu_order' => 0,
    ));

    $term_locations = array();
    foreach (mvc_display_order_term_taxonomies() as $taxonomy) {
        $term_locations[] = array(
            array(
                'param'    => 'taxonomy',
                'operator' => '==',
                'value'    => $taxonomy,
            ),
        );
    }

    acf_add_local_field_group(array(
        'key'    => 'group_mvc_term_display_order',
        'title'  => 'Display Order',
        'fields' => array(
            array(
                'key'          => 'field_mvc_term_display_order',
                'label'        => 'Display Order',
                'name'         => 'mvc_display_order',
                'type'         => 'number',
                'min'          => 1,
                'step'         => 1,
                'instructions' => 'Lower numbers appear first in group/category lists. Leave blank for alphabetical order.',
            ),
        ),
        'location' => $term_locations,
    ));
}

add_action('updated_post_meta', 'mvc_sync_display_order_post_meta', 10, 4);
add_action('added_post_meta', 'mvc_sync_display_order_post_meta', 10, 4);
add_action('deleted_post_meta', 'mvc_sync_display_order_post_meta', 10, 4);
function mvc_sync_display_order_post_meta($meta_id, $post_id, $meta_key, $meta_value) {
    static $syncing = false;
    if ($syncing) {
        return;
    }

    if (!in_array($meta_key, array('faculty_display_order', 'mvc_display_order'), true)) {
        return;
    }

    $post_id = (int) $post_id;
    $post = get_post($post_id);
    if (!$post) {
        return;
    }

    $syncing = true;
    $is_deleted = current_filter() === 'deleted_post_meta';
    $order = (!$is_deleted && is_numeric($meta_value) && (int) $meta_value > 0) ? (int) $meta_value : 0;

    if ($meta_key === 'faculty_display_order') {
        if ($order > 0) {
            update_post_meta($post_id, 'mvc_display_order', $order);
        } else {
            delete_post_meta($post_id, 'mvc_display_order');
        }
    } elseif ($meta_key === 'mvc_display_order') {
        if ($post->post_type === 'faculty') {
            if ($order > 0) {
                update_post_meta($post_id, 'faculty_display_order', $order);
            } else {
                delete_post_meta($post_id, 'faculty_display_order');
            }
        } elseif ($post->post_type === 'department') {
            mvc_sync_department_order_to_term($post_id, $order);
        }
    }

    $syncing = false;

    if (function_exists('mvc_flush_all_performance_caches')) {
        mvc_flush_all_performance_caches();
    }
}

add_action('updated_term_meta', 'mvc_sync_display_order_term_meta', 10, 4);
add_action('added_term_meta', 'mvc_sync_display_order_term_meta', 10, 4);
add_action('deleted_term_meta', 'mvc_sync_display_order_term_meta', 10, 4);
function mvc_sync_display_order_term_meta($meta_id, $term_id, $meta_key, $meta_value) {
    static $syncing = false;
    if ($syncing || $meta_key !== 'mvc_display_order') {
        return;
    }

    $term_id = (int) $term_id;
    $term = get_term($term_id);
    if (!$term || is_wp_error($term)) {
        return;
    }

    $syncing = true;
    if ($term->taxonomy === 'dept_link') {
        $dept_post_id = (int) get_term_meta($term_id, 'mvc_department_post_id', true);
        if ($dept_post_id > 0) {
            $is_deleted = current_filter() === 'deleted_term_meta';
            $order = (!$is_deleted && is_numeric($meta_value) && (int) $meta_value > 0) ? (int) $meta_value : 0;
            if ($order > 0) {
                update_post_meta($dept_post_id, 'mvc_display_order', $order);
            } else {
                delete_post_meta($dept_post_id, 'mvc_display_order');
            }
        }
    }
    $syncing = false;

    if (function_exists('mvc_flush_all_performance_caches')) {
        mvc_flush_all_performance_caches();
    }
}

foreach (mvc_display_order_post_types() as $mvc_do_pt) {
    add_filter("manage_{$mvc_do_pt}_posts_columns", 'mvc_add_display_order_column', 20);
    add_action("manage_{$mvc_do_pt}_posts_custom_column", 'mvc_render_display_order_column', 10, 2);
    add_filter("manage_edit-{$mvc_do_pt}_sortable_columns", 'mvc_display_order_sortable_column', 20);
}

function mvc_add_display_order_column($columns) {
    if (isset($columns['mvc_faculty_display_order'])) {
        return $columns;
    }
    $ordered_columns = array();
    foreach ($columns as $key => $label) {
        $ordered_columns[$key] = $label;
        if ($key === 'title') {
            $ordered_columns['mvc_display_order'] = __('Display Order', 'mvc-child');
        }
    }
    if (!isset($ordered_columns['mvc_display_order'])) {
        $ordered_columns['mvc_display_order'] = __('Display Order', 'mvc-child');
    }
    return $ordered_columns;
}

function mvc_render_inline_display_order_input($object_type, $object_id, $current_value) {
    $val_attr = $current_value !== null ? (string) $current_value : '';
    ?>
    <div class="mvc-inline-do-wrap" data-object-type="<?php echo esc_attr($object_type); ?>" data-object-id="<?php echo esc_attr((string) $object_id); ?>">
        <input
            type="number"
            min="1"
            step="1"
            class="mvc-inline-do-input small-text"
            value="<?php echo esc_attr($val_attr); ?>"
            data-original-value="<?php echo esc_attr($val_attr); ?>"
            placeholder="&mdash;"
            aria-label="<?php esc_attr_e('Display Order', 'mvc-child'); ?>"
        >
        <span class="mvc-inline-do-status" aria-live="polite"></span>
    </div>
    <?php
}

function mvc_render_display_order_column($column, $post_id) {
    if ($column !== 'mvc_display_order') {
        return;
    }
    $val = mvc_get_post_display_order_value($post_id);
    mvc_render_inline_display_order_input('post', (int) $post_id, $val);
}

function mvc_display_order_sortable_column($columns) {
    $columns['mvc_display_order'] = 'mvc_display_order';
    if (isset($columns['mvc_faculty_display_order'])) {
        $columns['mvc_faculty_display_order'] = 'mvc_display_order';
    }
    return $columns;
}

add_action('pre_get_posts', 'mvc_admin_display_order_pre_get_posts');
function mvc_admin_display_order_pre_get_posts($query) {
    if (!is_admin() || !($query instanceof WP_Query) || !$query->is_main_query()) {
        return;
    }
    if ($query->get('orderby') !== 'mvc_display_order') {
        return;
    }
    $post_type = $query->get('post_type') ?: 'post';
    $fallback = mvc_display_order_is_chrono_type($post_type) ? 'date' : 'title';
    $direction = strtoupper((string) $query->get('order')) === 'DESC' ? 'DESC' : 'ASC';
    $query->set('mvc_use_display_order', true);
    $query->set('mvc_display_order_fallback', $fallback);
    $query->set('mvc_display_order_direction', $direction);
}

foreach (mvc_display_order_term_taxonomies() as $mvc_do_tax) {
    add_filter("manage_edit-{$mvc_do_tax}_columns", 'mvc_add_term_display_order_column');
    add_filter("manage_{$mvc_do_tax}_custom_column", 'mvc_render_term_display_order_column', 10, 3);
}

function mvc_add_term_display_order_column($columns) {
    $ordered_columns = array();
    foreach ($columns as $key => $label) {
        $ordered_columns[$key] = $label;
        if ($key === 'name') {
            $ordered_columns['mvc_display_order'] = __('Display Order', 'mvc-child');
        }
    }
    if (!isset($ordered_columns['mvc_display_order'])) {
        $ordered_columns['mvc_display_order'] = __('Display Order', 'mvc-child');
    }
    return $ordered_columns;
}

function mvc_render_term_display_order_column($content, $column, $term_id) {
    if ($column !== 'mvc_display_order') {
        return $content;
    }
    ob_start();
    mvc_render_inline_display_order_input('term', (int) $term_id, mvc_get_term_display_order_value($term_id));
    return ob_get_clean();
}

add_action('quick_edit_custom_box', 'mvc_display_order_quick_edit_box', 10, 2);
function mvc_display_order_quick_edit_box($column_name, $post_type) {
    if (!in_array($column_name, array('mvc_display_order', 'mvc_faculty_display_order'), true)) {
        return;
    }
    if (!mvc_display_order_is_supported_post_type($post_type)) {
        return;
    }
    ?>
    <fieldset class="inline-edit-col-right">
        <div class="inline-edit-col">
            <label>
                <span class="title"><?php esc_html_e('Display Order', 'mvc-child'); ?></span>
                <span class="input-text-wrap">
                    <input type="number" min="1" step="1" name="mvc_quick_display_order" class="mvc-quick-display-order" value="">
                </span>
            </label>
        </div>
    </fieldset>
    <?php
}

add_action('save_post', 'mvc_save_quick_edit_display_order', 20, 2);
function mvc_save_quick_edit_display_order($post_id, $post) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (wp_is_post_revision($post_id) || !is_object($post)) {
        return;
    }
    if (!isset($_POST['_inline_edit']) || !isset($_POST['mvc_quick_display_order'])) {
        return;
    }
    if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_inline_edit'])), 'inlineeditnonce')) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (!mvc_display_order_is_supported_post_type($post->post_type)) {
        return;
    }

    $raw = sanitize_text_field(wp_unslash($_POST['mvc_quick_display_order']));
    mvc_set_post_display_order($post_id, $raw);
}

add_action('wp_ajax_mvc_save_inline_display_order', 'mvc_ajax_save_inline_display_order');
function mvc_ajax_save_inline_display_order() {
    check_ajax_referer('mvc_inline_display_order', 'nonce');

    $object_type = isset($_POST['object_type']) ? sanitize_key(wp_unslash($_POST['object_type'])) : '';
    $object_id = isset($_POST['object_id']) ? (int) $_POST['object_id'] : 0;
    $raw_order = isset($_POST['display_order']) ? sanitize_text_field(wp_unslash($_POST['display_order'])) : '';

    if ($object_id <= 0 || !in_array($object_type, array('post', 'term'), true)) {
        wp_send_json_error(array('message' => __('Invalid target.', 'mvc-child')), 400);
    }

    if ($object_type === 'post') {
        if (!current_user_can('edit_post', $object_id)) {
            wp_send_json_error(array('message' => __('Permission denied.', 'mvc-child')), 403);
        }
        $result = mvc_set_post_display_order($object_id, $raw_order);
    } else {
        $term = get_term($object_id);
        if (!$term || is_wp_error($term) || !current_user_can('edit_term', $object_id)) {
            wp_send_json_error(array('message' => __('Permission denied.', 'mvc-child')), 403);
        }
        $result = mvc_set_term_display_order($object_id, $raw_order);
    }

    if (is_wp_error($result)) {
        wp_send_json_error(array('message' => $result->get_error_message()), 400);
    }

    wp_send_json_success(array(
        'display_order' => $result,
    ));
}

add_action('admin_footer-edit.php', 'mvc_print_inline_display_order_admin_assets');
add_action('admin_footer-edit-tags.php', 'mvc_print_inline_display_order_admin_assets');
function mvc_print_inline_display_order_admin_assets() {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen) {
        return;
    }

    $allowed = false;
    if ($screen->base === 'edit' && mvc_display_order_is_supported_post_type($screen->post_type)) {
        $allowed = true;
    } elseif ($screen->base === 'edit-tags' && in_array($screen->taxonomy, mvc_display_order_term_taxonomies(), true)) {
        $allowed = true;
    }

    if (!$allowed) {
        return;
    }

    $nonce = wp_create_nonce('mvc_inline_display_order');
    ?>
    <style>
        .column-mvc_display_order,
        .column-mvc_faculty_display_order {
            width: 118px;
        }
        .mvc-inline-do-wrap {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .mvc-inline-do-input {
            width: 68px !important;
            text-align: center;
            padding: 3px 6px;
            border-radius: 4px;
        }
        .mvc-inline-do-status {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            min-width: 16px;
        }
        .mvc-inline-do-status.is-saved {
            color: #059669;
        }
        .mvc-inline-do-status.is-error {
            color: #dc2626;
        }
    </style>
    <script>
        (function($) {
            var ajaxUrl = <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>;
            var nonce = <?php echo wp_json_encode($nonce); ?>;

            function saveInlineOrder($input) {
                var $wrap = $input.closest('.mvc-inline-do-wrap');
                var $status = $wrap.find('.mvc-inline-do-status');
                var nextVal = $.trim($input.val());
                var origVal = $input.attr('data-original-value') || '';

                if (nextVal === origVal) {
                    return;
                }

                $input.prop('disabled', true);
                $status.removeClass('is-saved is-error').text('...');

                $.post(ajaxUrl, {
                    action: 'mvc_save_inline_display_order',
                    nonce: nonce,
                    object_type: $wrap.data('object-type'),
                    object_id: $wrap.data('object-id'),
                    display_order: nextVal
                }).done(function(res) {
                    if (res && res.success) {
                        var saved = res.data && res.data.display_order ? String(res.data.display_order) : '';
                        $input.val(saved).attr('data-original-value', saved);
                        $status.addClass('is-saved').text('✓');
                        setTimeout(function() { $status.text(''); }, 1800);
                    } else {
                        $input.val(origVal);
                        $status.addClass('is-error').text('!');
                    }
                }).fail(function() {
                    $input.val(origVal);
                    $status.addClass('is-error').text('!');
                }).always(function() {
                    $input.prop('disabled', false);
                });
            }

            $(document).on('change', '.mvc-inline-do-input', function() {
                saveInlineOrder($(this));
            });

            $(document).on('keydown', '.mvc-inline-do-input', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    $(this).trigger('blur');
                }
            });

            if (typeof inlineEditPost !== 'undefined' && inlineEditPost.edit) {
                var origEdit = inlineEditPost.edit;
                inlineEditPost.edit = function(id) {
                    origEdit.apply(this, arguments);
                    var postId = typeof id === 'object' ? parseInt(this.getId(id), 10) : parseInt(id, 10);
                    if (!postId) {
                        return;
                    }
                    var $row = $('#post-' + postId);
                    var $editRow = $('#edit-' + postId);
                    var val = $row.find('.mvc-inline-do-input').val() || '';
                    $editRow.find('.mvc-quick-display-order').val(val);
                };
            }
        })(jQuery);
    </script>
    <?php
}

function mvc_sort_terms_by_display_order($terms) {
    if (!is_array($terms) || count($terms) < 2) {
        return $terms;
    }
    usort($terms, function ($a, $b) {
        if (!is_object($a) || !is_object($b)) {
            return 0;
        }
        $order_cmp = mvc_get_term_display_order($a->term_id) <=> mvc_get_term_display_order($b->term_id);
        if ($order_cmp !== 0) {
            return $order_cmp;
        }
        $name_cmp = strcasecmp((string) $a->name, (string) $b->name);
        return $name_cmp !== 0 ? $name_cmp : ((int) $a->term_id <=> (int) $b->term_id);
    });
    return $terms;
}

function mvc_sort_named_departments($map) {
    if (!is_array($map) || count($map) < 2) {
        return $map;
    }

    $departments = get_posts(array(
        'post_type'      => 'department',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'fields'         => 'ids',
    ));
    $order_index = array();
    foreach ($departments as $dept_id) {
        $title = strtolower((string) get_the_title($dept_id));
        $order_index[$title] = mvc_get_post_display_order($dept_id);
        $clean = strtolower(trim(preg_replace('/^(p\.g\.\s+)?department of\s+/i', '', get_the_title($dept_id))));
        if ($clean !== '') {
            $order_index[$clean] = mvc_get_post_display_order($dept_id);
        }
    }

    uksort($map, function ($a, $b) use ($order_index) {
        if ($a === 'General Administration') {
            return 1;
        }
        if ($b === 'General Administration') {
            return -1;
        }
        $oa = isset($order_index[strtolower($a)]) ? $order_index[strtolower($a)] : PHP_INT_MAX;
        $ob = isset($order_index[strtolower($b)]) ? $order_index[strtolower($b)] : PHP_INT_MAX;
        if ($oa !== $ob) {
            return $oa <=> $ob;
        }
        return strcasecmp((string) $a, (string) $b);
    });

    return $map;
}
