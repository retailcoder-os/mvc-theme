<?php
/**
 * Dynamic Department & Faculty Taxonomy Synchronization Engine
 * 
 * - Eliminates duplicate/confusing taxonomy submenus in WP-Admin.
 * - Under "Departments": All Departments, Add New Department, Department Groups.
 * - Under "Faculty": All Faculty, Add New Faculty.
 * - Dynamic 1-to-1 Sync: Department posts automatically sync with dept_link terms.
 * - Dynamic Inheritance: Faculty members dynamically inherit their Department Group from their assigned Department.
 * - 100% Dynamic & Configurable • Zero Hardcoded mappings.
 * 
 * @package MVC_College
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('init', function() {
    $taxonomy = get_taxonomy('faculty-group');
    if (!$taxonomy) {
        return;
    }

    $taxonomy->labels->name = __('Department Groups', 'mvc-child');
    $taxonomy->labels->singular_name = __('Department Group', 'mvc-child');
    $taxonomy->labels->menu_name = __('Department Groups', 'mvc-child');
    $taxonomy->labels->all_items = __('All Department Groups', 'mvc-child');
    $taxonomy->labels->edit_item = __('Edit Department Group', 'mvc-child');
    $taxonomy->labels->add_new_item = __('Add New Department Group', 'mvc-child');
    $taxonomy->labels->search_items = __('Search Department Groups', 'mvc-child');
}, 999);

/**
 * 1. Ensure clean, uncluttered admin menus for Departments and Faculty.
 */
add_action('admin_menu', 'mvc_streamline_dept_faculty_menus', 999);
function mvc_streamline_dept_faculty_menus() {
    // Remove duplicate/confusing taxonomy submenus from Faculty menu
    remove_submenu_page('edit.php?post_type=faculty', 'edit-tags.php?taxonomy=faculty-group&amp;post_type=faculty');
    remove_submenu_page('edit.php?post_type=faculty', 'edit-tags.php?taxonomy=dept_link&amp;post_type=faculty');
    remove_submenu_page('edit.php?post_type=faculty', 'edit-tags.php?taxonomy=faculty-group');
    remove_submenu_page('edit.php?post_type=faculty', 'edit-tags.php?taxonomy=dept_link');

    // Remove duplicate "Departments" taxonomy submenu from Departments menu
    remove_submenu_page('edit.php?post_type=department', 'edit-tags.php?taxonomy=dept_link&amp;post_type=department');
    remove_submenu_page('edit.php?post_type=department', 'edit-tags.php?taxonomy=dept_link');
    // Display Order column for faculty is owned centrally by inc/display-order-engine.php.
}

/**
 * Department Hindi Title meta box & guidance on superseded legacy ACF fields.
 */
add_action('add_meta_boxes_department', 'mvc_register_department_hindi_metabox');
function mvc_register_department_hindi_metabox($post) {
    add_meta_box(
        'mvc-dept-hindi-meta',
        __('Department Hindi Name & Central Hubs', 'mvc-child'),
        'mvc_render_department_hindi_metabox',
        'department',
        'side',
        'default'
    );
}

function mvc_render_department_hindi_metabox($post) {
    wp_nonce_field('mvc_save_dept_hindi_meta', 'mvc_dept_hindi_meta_nonce');
    $val = get_post_meta($post->ID, 'department_hindi_name', true);
    ?>
    <p>
        <label for="mvc_department_hindi_name"><strong><?php esc_html_e('Hindi Name (Devanagari)', 'mvc-child'); ?></strong></label><br>
        <input type="text" id="mvc_department_hindi_name" name="department_hindi_name" class="widefat" value="<?php echo esc_attr((string) $val); ?>" placeholder="उदा. भौतिकी विभाग">
    </p>
    <p class="description" style="margin-top:8px;">
        <?php esc_html_e('Intake seats are managed centrally via Sanctioned Seats Hub. Syllabi, Study Materials, and Outcomes are managed via their own CPTs.', 'mvc-child'); ?>
    </p>
    <p style="margin-bottom:0; display:flex; flex-direction:column; gap:6px;">
        <a class="button button-small" href="<?php echo esc_url(admin_url('admin.php?page=mvc-sanctioned-hub')); ?>"><?php esc_html_e('Open Sanctioned Seats Hub →', 'mvc-child'); ?></a>
        <a class="button button-small" href="<?php echo esc_url(admin_url('edit.php?post_type=syllabus')); ?>"><?php esc_html_e('Manage Syllabi CPT →', 'mvc-child'); ?></a>
        <a class="button button-small" href="<?php echo esc_url(admin_url('edit.php?post_type=study_material')); ?>"><?php esc_html_e('Manage Study Materials CPT →', 'mvc-child'); ?></a>
        <a class="button button-small" href="<?php echo esc_url(admin_url('edit.php?post_type=outcome')); ?>"><?php esc_html_e('Manage Outcomes CPT →', 'mvc-child'); ?></a>
    </p>
    <?php
}

add_filter('acf/prepare_field', 'mvc_annotate_legacy_department_acf_fields');
function mvc_annotate_legacy_department_acf_fields($field) {
    if (!is_admin() || empty($field['name'])) {
        return $field;
    }
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->post_type !== 'department') {
        return $field;
    }

    // Hide superseded legacy HTML boxes on Department edit screen (rendered 100% via dedicated CPTs).
    if (in_array($field['name'], array('syllabus', 'study_material', 'outcomes'), true)) {
        return false;
    }

    if ($field['name'] === 'sanctioned_seats') {
        $existing = !empty($field['instructions']) ? $field['instructions'] . ' — ' : '';
        $field['instructions'] = $existing . __('Synced automatically from Sanctioned Seats & Staff Strength Hub. Edit intake seats in the central Hub so Department pages and Student Zone stay in sync.', 'mvc-child');
        $field['readonly'] = 1;
    }
    return $field;
}

/**
 * Clean legacy HTML dumps, broken line breaks, obsolete meta keys, and duplicate empty terms for department records.
 *
 * @return array Summary counts of cleaned items.
 */
function mvc_clean_department_db_records() {
    $summary = array(
        'departments_processed' => 0,
        'legacy_meta_deleted'   => 0,
        'about_cleaned'         => 0,
        'est_cleaned'           => 0,
        'orphan_terms_deleted'  => 0,
    );

    $depts = get_posts(array(
        'post_type'      => 'department',
        'post_status'    => 'any',
        'posts_per_page' => -1,
    ));

    $obsolete_keys = array('syllabus', '_syllabus', 'study_material', '_study_material', 'outcomes', '_outcomes');

    foreach ($depts as $dp) {
        $did = (int) $dp->ID;
        $summary['departments_processed']++;

        foreach ($obsolete_keys as $mk) {
            if (metadata_exists('post', $did, $mk)) {
                delete_post_meta($did, $mk);
                $summary['legacy_meta_deleted']++;
            }
        }

        // Clean legacy scraped HTML wrapper / inline <br> / trailing table metadata from about_text
        $raw_about = (string) get_post_meta($did, 'about_text', true);
        if ($raw_about !== '') {
            $cleaned_about = $raw_about;
            $cleaned_about = preg_replace('#^\s*<div\b[^>]*class=["\'][^"\']*mvc-dept-prose-extracted[^"\']*["\'][^>]*>\s*#i', '', $cleaned_about);
            $cleaned_about = preg_replace('#\s*</div>\s*$#i', '', $cleaned_about);
            $cleaned_about = preg_replace('#(Course\s+Establishment\s+Year|Teacher\s+Sanctioned\s+Seat|Student\s+Sanctioned\s+Seat).*$#is', '', $cleaned_about);
            $cleaned_about = preg_replace('#(पाठ्यक्रम\s+स्थापना\s+वर्ष|शिक्षक\s+स्वीकृत\s+सीट|छात्र\s+स्वीकृत\s+सीट).*$#is', '', $cleaned_about);
            $cleaned_about = preg_replace('#<br\s*/?>\s*#i', ' ', $cleaned_about);
            $parts = preg_split('#</p>\s*<p[^>]*>|\n\s*\n#i', $cleaned_about);
            $clean_paras = array();
            foreach ((array) $parts as $p) {
                $txt = trim(preg_replace('/\s+/u', ' ', html_entity_decode(wp_strip_all_tags((string) $p), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                if ($txt !== '') {
                    $clean_paras[] = '<p>' . esc_html($txt) . '</p>';
                }
            }
            $new_about = implode("\n", $clean_paras);
            if ($new_about !== '' && $new_about !== $raw_about) {
                update_post_meta($did, 'about_text', $new_about);
                $summary['about_cleaned']++;
            }
        }

        // Normalize establishment_year trailing dots and stray whitespace
        $raw_est = (string) get_post_meta($did, 'establishment_year', true);
        if ($raw_est !== '') {
            $norm_est = trim(preg_replace('/\s+/', ' ', $raw_est), " .\t\n\r\0\x0B");
            if ($norm_est !== $raw_est) {
                update_post_meta($did, 'establishment_year', $norm_est);
                $summary['est_cleaned']++;
            }
        }
    }

    // Remove empty duplicate dept_link terms when canonical department terms exist
    if (taxonomy_exists('dept_link')) {
        $duplicate_map = array(
            'bba' => 'business-management',
            'bca' => 'computer-applications',
        );
        foreach ($duplicate_map as $old_slug => $canonical_slug) {
            $old_term = get_term_by('slug', $old_slug, 'dept_link');
            $can_term = get_term_by('slug', $canonical_slug, 'dept_link');
            if ($old_term && !is_wp_error($old_term) && $can_term && !is_wp_error($can_term) && (int) $old_term->count === 0) {
                $res = wp_delete_term((int) $old_term->term_id, 'dept_link');
                if ($res && !is_wp_error($res)) {
                    $summary['orphan_terms_deleted']++;
                }
            }
        }
    }

    if (function_exists('mvc_flush_all_performance_caches')) {
        mvc_flush_all_performance_caches();
    }

    return $summary;
}

add_action('init', 'mvc_maybe_clean_department_db_records', 112);
function mvc_maybe_clean_department_db_records() {
    if (get_option('mvc_dept_db_cleaned_v1') || !post_type_exists('department')) {
        return;
    }
    mvc_clean_department_db_records();
    update_option('mvc_dept_db_cleaned_v1', 1);
}

/**
 * 2. Dynamic Synchronization: When a Department post is saved, sync with dept_link term.
 */
add_action('save_post_department', 'mvc_sync_department_post_to_taxonomy', 20, 2);
function mvc_sync_department_post_to_taxonomy($post_id, $post) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;
    if (!is_object($post) || $post->post_status === 'trash' || $post->post_status === 'auto-draft') return;

    if (isset($_POST['mvc_dept_hindi_meta_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['mvc_dept_hindi_meta_nonce'])), 'mvc_save_dept_hindi_meta')) {
        if (isset($_POST['department_hindi_name'])) {
            $hi_name = sanitize_text_field(wp_unslash($_POST['department_hindi_name']));
            if ($hi_name !== '') {
                update_post_meta($post_id, 'department_hindi_name', $hi_name);
            } else {
                delete_post_meta($post_id, 'department_hindi_name');
            }
        }
    }

    $dept_slug = $post->post_name;
    if (empty($dept_slug)) {
        $dept_slug = sanitize_title($post->post_title);
    }
    $dept_title = $post->post_title;
    $clean_name = preg_replace('/^Department of\s+/i', '', $dept_title);

    // Check if dept_link term exists by slug
    $existing_term = get_term_by('slug', $dept_slug, 'dept_link');
    $term_id = 0;
    if (!$existing_term) {
        $insert = wp_insert_term($clean_name, 'dept_link', array(
            'slug'        => $dept_slug,
            'description' => sprintf(__('Academic Department: %s', 'mvc-college'), $dept_title),
        ));
        if (!is_wp_error($insert)) {
            $term_id = (int) $insert['term_id'];
        }
    } else {
        $term_id = (int) $existing_term->term_id;
    }

    if ($term_id > 0) {
        update_term_meta($term_id, 'mvc_department_post_id', $post_id);
        update_post_meta($post_id, 'mvc_dept_term_id', $term_id);
        update_post_meta($post_id, 'dept_term_id', $term_id);
        $saved_hi = get_post_meta($post_id, 'department_hindi_name', true);
        if (!empty($saved_hi)) {
            update_term_meta($term_id, 'department_hindi_name', $saved_hi);
        }
    }

    if (!empty($term_id) && function_exists('mvc_sync_department_order_to_term')) {
        mvc_sync_department_order_to_term($post_id);
    }

    // Dynamic cascade: If department's faculty-group changed, update all faculty members under this department
    $fg_terms = wp_get_object_terms($post_id, 'faculty-group', array('fields' => 'ids'));
    if (!empty($fg_terms) && !is_wp_error($fg_terms) && !empty($term_id)) {
        $faculty_posts = get_posts(array(
            'post_type'      => 'faculty',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'tax_query'      => array(
                array(
                    'taxonomy' => 'dept_link',
                    'field'    => 'term_id',
                    'terms'    => $term_id,
                ),
            ),
        ));
        foreach ($faculty_posts as $f_id) {
            wp_set_object_terms($f_id, $fg_terms, 'faculty-group', false);
        }
    }
}

/**
 * 3. Dynamic Inheritance: When a faculty member is saved, inherit the Department Group from their Department.
 */
add_action('save_post_faculty', 'mvc_inherit_faculty_group_from_dept', 20, 2);
function mvc_inherit_faculty_group_from_dept($post_id, $post) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;
    if (!is_object($post) || $post->post_status === 'trash' || $post->post_status === 'auto-draft') return;

    // Get assigned department term(s)
    $dept_terms = wp_get_object_terms($post_id, 'dept_link');
    if (empty($dept_terms) || is_wp_error($dept_terms)) {
        return;
    }

    $assigned_dept_term = $dept_terms[0];
    
    // Find matching department post dynamically
    $dept_post_id = (int) get_term_meta($assigned_dept_term->term_id, 'mvc_department_post_id', true);
    if (!$dept_post_id) {
        $dept_post = get_page_by_path($assigned_dept_term->slug, OBJECT, 'department');
        if ($dept_post) {
            $dept_post_id = $dept_post->ID;
            update_term_meta($assigned_dept_term->term_id, 'mvc_department_post_id', $dept_post_id);
        }
    }

    if ($dept_post_id) {
        // Query the faculty-group of the department dynamically
        $dept_fg_ids = wp_get_object_terms($dept_post_id, 'faculty-group', array('fields' => 'ids'));
        if (!empty($dept_fg_ids) && !is_wp_error($dept_fg_ids)) {
            // Automatically set faculty-group on faculty scholar
            wp_set_object_terms($post_id, $dept_fg_ids, 'faculty-group', false);
        }
    }
}
