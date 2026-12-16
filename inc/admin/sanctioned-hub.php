<?php
/**
 * Central 3-Tab Sanctioned Seats & Posts Engine
 *
 * Single source of truth for:
 *   1. Department Intake Seats (/sanctioned-seat/ + department CPT sync)
 *   2. Sanctioned Faculty Posts (/sanctioned-teachers/ + live faculty counts)
 *   3. Sanctioned Non-Teaching Posts (/sanctioned-non-teachers/ + live staff counts)
 *
 * @package MVC_College
 */

if (!defined('ABSPATH')) {
    exit;
}

function mvc_sanctioned_hub_page_id($slug, $fallback_id) {
    $page = get_page_by_path($slug, OBJECT, 'page');
    if ($page && !empty($page->ID)) {
        return (int) $page->ID;
    }
    return (int) $fallback_id;
}

function mvc_sort_ordered_rows_stable($rows) {
    if (!is_array($rows) || count($rows) < 2) {
        return is_array($rows) ? array_values($rows) : array();
    }
    $indexed = array();
    foreach (array_values($rows) as $pos => $row) {
        if (!is_array($row)) {
            continue;
        }
        $ord = (isset($row['display_order']) && is_numeric($row['display_order']) && (int) $row['display_order'] > 0)
            ? (int) $row['display_order']
            : PHP_INT_MAX;
        $indexed[] = array('pos' => $pos, 'ord' => $ord, 'row' => $row);
    }
    usort($indexed, function($a, $b) {
        if ($a['ord'] !== $b['ord']) {
            return $a['ord'] <=> $b['ord'];
        }
        return $a['pos'] <=> $b['pos'];
    });
    $sorted = array();
    foreach ($indexed as $idx => $entry) {
        $entry['row']['sr'] = (string) ($idx + 1);
        $sorted[] = $entry['row'];
    }
    return $sorted;
}

function mvc_get_default_sanctioned_seat_matrix() {
    $ug = array(
        array('stream' => 'Science',        'dept' => 'Physics',           'dept_slug' => 'physics',           'seats' => 200, 'body' => 'Veer Kunwar Singh University, Ara', 'display_order' => 1),
        array('stream' => 'Science',        'dept' => 'Botany',            'dept_slug' => 'botany',            'seats' => 60,  'body' => 'Veer Kunwar Singh University, Ara', 'display_order' => 2),
        array('stream' => 'Science',        'dept' => 'Chemistry',         'dept_slug' => 'chemistry',         'seats' => 175, 'body' => 'Veer Kunwar Singh University, Ara', 'display_order' => 3),
        array('stream' => 'Science',        'dept' => 'Mathematics',       'dept_slug' => 'mathematics',       'seats' => 200, 'body' => 'Veer Kunwar Singh University, Ara', 'display_order' => 4),
        array('stream' => 'Science',        'dept' => 'Zoology',           'dept_slug' => 'zoology',           'seats' => 60,  'body' => 'Veer Kunwar Singh University, Ara', 'display_order' => 5),
        array('stream' => 'Social Science', 'dept' => 'Political Science', 'dept_slug' => 'political-science', 'seats' => 60,  'body' => 'Veer Kunwar Singh University, Ara', 'display_order' => 6),
        array('stream' => 'Social Science', 'dept' => 'Psychology',        'dept_slug' => 'psychology',        'seats' => 105, 'body' => 'Veer Kunwar Singh University, Ara', 'display_order' => 7),
        array('stream' => 'Social Science', 'dept' => 'History',           'dept_slug' => 'history',           'seats' => 105, 'body' => 'Veer Kunwar Singh University, Ara', 'display_order' => 8),
        array('stream' => 'Humanities',     'dept' => 'Hindi',             'dept_slug' => 'hindi',             'seats' => 60,  'body' => 'Veer Kunwar Singh University, Ara', 'display_order' => 9),
        array('stream' => 'Humanities',     'dept' => 'English',           'dept_slug' => 'english',           'seats' => 60,  'body' => 'Veer Kunwar Singh University, Ara', 'display_order' => 10),
        array('stream' => 'Humanities',     'dept' => 'Philosophy',        'dept_slug' => 'philosophy',        'seats' => 60,  'body' => 'Veer Kunwar Singh University, Ara', 'display_order' => 11),
        array('stream' => 'Humanities',     'dept' => 'Sanskrit',          'dept_slug' => 'sanskrit',          'seats' => 60,  'body' => 'Veer Kunwar Singh University, Ara', 'display_order' => 12),
        array('stream' => 'Social Science', 'dept' => 'Economics',         'dept_slug' => 'economics',         'seats' => 60,  'body' => 'Veer Kunwar Singh University, Ara', 'display_order' => 13),
    );

    $pg = array(
        array('program' => 'Master of Arts (M.A.)', 'dept' => 'History',                              'dept_slug' => 'history',               'seats' => 105, 'body' => 'VKSU Ara / Govt. of Bihar', 'display_order' => 1),
        array('program' => 'Master of Arts (M.A.)', 'dept' => 'Psychology',                           'dept_slug' => 'psychology',            'seats' => 105, 'body' => 'VKSU Ara / Govt. of Bihar', 'display_order' => 2),
        array('program' => 'Master of Arts (M.A.)', 'dept' => 'Political Science',                    'dept_slug' => 'political-science',     'seats' => 60,  'body' => 'VKSU Ara / Govt. of Bihar', 'display_order' => 3),
        array('program' => 'Master of Arts (M.A.)', 'dept' => 'Hindi',                                'dept_slug' => 'hindi',                 'seats' => 60,  'body' => 'VKSU Ara / Govt. of Bihar', 'display_order' => 4),
        array('program' => 'Vocational Degree',     'dept' => 'BCA (Bachelor of Computer Applications)', 'dept_slug' => 'computer-applications', 'seats' => 60,  'body' => 'VKSU Ara Approved',         'display_order' => 5),
        array('program' => 'Vocational Degree',     'dept' => 'BBA (Bachelor of Business Administration)', 'dept_slug' => 'business-management', 'seats' => 60,  'body' => 'VKSU Ara Approved',         'display_order' => 6),
    );

    return array('ug' => $ug, 'pg' => $pg);
}

function mvc_resolve_dept_slug_from_seat_label($label) {
    $clean = strtolower(trim((string) $label));
    if ($clean === '') {
        return '';
    }
    if (strpos($clean, 'bca') !== false || strpos($clean, 'computer application') !== false) {
        return 'computer-applications';
    }
    if (strpos($clean, 'bba') !== false || strpos($clean, 'business management') !== false || strpos($clean, 'business administration') !== false) {
        return 'business-management';
    }
    $slug = sanitize_title($clean);
    $dept = get_page_by_path($slug, OBJECT, 'department');
    return ($dept && !empty($dept->post_name)) ? $dept->post_name : $slug;
}

function mvc_get_sanctioned_seat_matrix() {
    $page_id  = mvc_sanctioned_hub_page_id('sanctioned-seat', 274);
    $defaults = mvc_get_default_sanctioned_seat_matrix();

    $ug = metadata_exists('post', $page_id, 'mvc_ug_sanctioned_seats')
        ? get_post_meta($page_id, 'mvc_ug_sanctioned_seats', true)
        : $defaults['ug'];
    $pg = metadata_exists('post', $page_id, 'mvc_pg_sanctioned_seats')
        ? get_post_meta($page_id, 'mvc_pg_sanctioned_seats', true)
        : $defaults['pg'];

    $ug = is_array($ug) ? mvc_sort_ordered_rows_stable($ug) : $defaults['ug'];
    $pg = is_array($pg) ? mvc_sort_ordered_rows_stable($pg) : $defaults['pg'];

    foreach ($ug as &$row) {
        if (empty($row['dept_slug']) && !empty($row['dept'])) {
            $row['dept_slug'] = mvc_resolve_dept_slug_from_seat_label($row['dept']);
        }
    }
    unset($row);
    foreach ($pg as &$row) {
        if (empty($row['dept_slug']) && !empty($row['dept'])) {
            $row['dept_slug'] = mvc_resolve_dept_slug_from_seat_label($row['dept']);
        }
    }
    unset($row);

    return array('ug' => $ug, 'pg' => $pg);
}

function mvc_sync_sanctioned_seats_to_departments($ug_rows, $pg_rows) {
    $by_slug = array();

    foreach ((array) $ug_rows as $row) {
        $slug = !empty($row['dept_slug']) ? sanitize_title($row['dept_slug']) : mvc_resolve_dept_slug_from_seat_label($row['dept'] ?? '');
        $seats = isset($row['seats']) ? absint(preg_replace('/[^0-9]/', '', (string) $row['seats'])) : 0;
        if ($slug === '' || $seats <= 0) {
            continue;
        }
        if (!isset($by_slug[$slug])) {
            $by_slug[$slug] = array('ug' => 0, 'pg' => 0);
        }
        $by_slug[$slug]['ug'] += $seats;
    }

    foreach ((array) $pg_rows as $row) {
        $slug = !empty($row['dept_slug']) ? sanitize_title($row['dept_slug']) : mvc_resolve_dept_slug_from_seat_label($row['dept'] ?? '');
        $seats = isset($row['seats']) ? absint(preg_replace('/[^0-9]/', '', (string) $row['seats'])) : 0;
        if ($slug === '' || $seats <= 0) {
            continue;
        }
        if (!isset($by_slug[$slug])) {
            $by_slug[$slug] = array('ug' => 0, 'pg' => 0);
        }
        $is_vocational = stripos((string) ($row['program'] ?? ''), 'vocational') !== false
            || in_array($slug, array('computer-applications', 'business-management'), true);
        if ($is_vocational) {
            $by_slug[$slug]['ug'] += $seats;
        } else {
            $by_slug[$slug]['pg'] += $seats;
        }
    }

    $updated = 0;
    foreach ($by_slug as $dept_slug => $totals) {
        $dept_post = get_page_by_path($dept_slug, OBJECT, 'department');
        if (!$dept_post) {
            continue;
        }
        $parts = array();
        if ($totals['ug'] > 0) {
            $parts[] = 'UG' . $totals['ug'];
        }
        if ($totals['pg'] > 0) {
            $parts[] = 'PG' . $totals['pg'];
        }
        if (!empty($parts)) {
            update_post_meta($dept_post->ID, 'sanctioned_seats', implode(' &', $parts));
            $updated++;
        }
    }

    return $updated;
}

function mvc_seed_sanctioned_hub_defaults($force = false) {
    $seat_page_id       = mvc_sanctioned_hub_page_id('sanctioned-seat', 274);
    $teachers_page_id   = mvc_sanctioned_hub_page_id('sanctioned-teachers', 258);
    $nonteach_page_id   = mvc_sanctioned_hub_page_id('sanctioned-non-teachers', 259);
    $defaults           = mvc_get_default_sanctioned_seat_matrix();

    if ($force || !metadata_exists('post', $seat_page_id, 'mvc_ug_sanctioned_seats')) {
        update_post_meta($seat_page_id, 'mvc_ug_sanctioned_seats', $defaults['ug']);
    }
    if ($force || !metadata_exists('post', $seat_page_id, 'mvc_pg_sanctioned_seats')) {
        update_post_meta($seat_page_id, 'mvc_pg_sanctioned_seats', $defaults['pg']);
    }
    $matrix = mvc_get_sanctioned_seat_matrix();
    mvc_sync_sanctioned_seats_to_departments($matrix['ug'], $matrix['pg']);

    if (($force || !metadata_exists('post', $teachers_page_id, 'mvc_sanctioned_teachers_custom_data')) && function_exists('mvc_get_sanctioned_teachers_data')) {
        $teachers = mvc_get_sanctioned_teachers_data();
        foreach ($teachers as $idx => &$t) {
            if (empty($t['display_order'])) {
                $t['display_order'] = $idx + 1;
            }
        }
        unset($t);
        update_post_meta($teachers_page_id, 'mvc_sanctioned_teachers_custom_data', $teachers);
    }

    if (($force || !metadata_exists('post', $nonteach_page_id, 'mvc_sanctioned_non_teachers_custom_data')) && function_exists('mvc_get_sanctioned_non_teachers_data')) {
        $nonteach = mvc_get_sanctioned_non_teachers_data();
        foreach ($nonteach as $idx => &$nt) {
            if (empty($nt['display_order'])) {
                $nt['display_order'] = $idx + 1;
            }
        }
        unset($nt);
        update_post_meta($nonteach_page_id, 'mvc_sanctioned_non_teachers_custom_data', $nonteach);
    }

    update_option('mvc_sanctioned_hub_seeded_v1', 1);
}

add_action('init', 'mvc_maybe_seed_sanctioned_hub', 109);
function mvc_maybe_seed_sanctioned_hub() {
    if (get_option('mvc_sanctioned_hub_seeded_v1') || !post_type_exists('department')) {
        return;
    }
    mvc_seed_sanctioned_hub_defaults(false);
}

function mvc_get_sanctioned_hub_payload() {
    $matrix       = mvc_get_sanctioned_seat_matrix();
    $teacher_rows = function_exists('mvc_get_sanctioned_teachers_data') ? mvc_sort_ordered_rows_stable(mvc_get_sanctioned_teachers_data()) : array();
    $nt_rows      = function_exists('mvc_get_sanctioned_non_teachers_data') ? mvc_sort_ordered_rows_stable(mvc_get_sanctioned_non_teachers_data()) : array();

    $live_faculty_by_slug = array();
    $faculty_posts = get_posts(array(
        'post_type'      => 'faculty',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
    ));
    $faculty_total = count($faculty_posts);
    foreach ($faculty_posts as $fid) {
        $terms = taxonomy_exists('dept_link') ? wp_get_object_terms($fid, 'dept_link') : array();
        if (!empty($terms) && !is_wp_error($terms)) {
            foreach ($terms as $t) {
                $live_faculty_by_slug[$t->slug] = ($live_faculty_by_slug[$t->slug] ?? 0) + 1;
            }
        }
    }

    foreach ($teacher_rows as $idx => &$tr) {
        if (empty($tr['display_order'])) {
            $tr['display_order'] = $idx + 1;
        }
        $slug = sanitize_title((string) ($tr['dept_slug'] ?? ''));
        $tr['live_faculty_count'] = $slug !== '' ? (int) ($live_faculty_by_slug[$slug] ?? 0) : 0;
    }
    unset($tr);

    foreach ($nt_rows as $idx => &$ntr) {
        if (empty($ntr['display_order'])) {
            $ntr['display_order'] = $idx + 1;
        }
    }
    unset($ntr);

    $staff_posts = get_posts(array(
        'post_type'      => 'staff_member',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
    ));
    $staff_perm = 0;
    $staff_cont = 0;
    foreach ($staff_posts as $sid) {
        if (get_post_meta($sid, 'staff_nature', true) === 'contractual') {
            $staff_cont++;
        } else {
            $staff_perm++;
        }
    }

    $dept_posts = get_posts(array(
        'post_type'      => 'department',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ));
    $departments = array();
    foreach ($dept_posts as $dp) {
        $departments[] = array(
            'id'    => (int) $dp->ID,
            'slug'  => $dp->post_name,
            'title' => $dp->post_title,
            'raw_seats' => (string) get_post_meta($dp->ID, 'sanctioned_seats', true),
        );
    }

    return array(
        'ug_rows'               => $matrix['ug'],
        'pg_rows'               => $matrix['pg'],
        'teacher_rows'          => $teacher_rows,
        'non_teacher_rows'      => $nt_rows,
        'departments'           => $departments,
        'live_faculty_total'    => $faculty_total,
        'live_faculty_by_slug'  => $live_faculty_by_slug,
        'live_staff_summary'    => array(
            'total'       => count($staff_posts),
            'permanent'   => $staff_perm,
            'contractual' => $staff_cont,
        ),
        'urls' => array(
            'seats'        => home_url('/sanctioned-seat/'),
            'teachers'     => home_url('/sanctioned-teachers/'),
            'non_teachers' => home_url('/sanctioned-non-teachers/'),
        ),
    );
}

add_action('rest_api_init', function() {
    register_rest_route('mvc/v1', '/sanctioned-hub', array(
        array(
            'methods'             => 'GET',
            'callback'            => 'mvc_rest_get_sanctioned_hub',
            'permission_callback' => function() {
                return current_user_can('manage_options') || current_user_can('mvc_review_content');
            },
        ),
        array(
            'methods'             => 'POST',
            'callback'            => 'mvc_rest_save_sanctioned_hub',
            'permission_callback' => function() {
                return current_user_can('manage_options') || current_user_can('mvc_review_content');
            },
        ),
    ));
});

function mvc_rest_get_sanctioned_hub($request) {
    return rest_ensure_response(mvc_get_sanctioned_hub_payload());
}

function mvc_rest_save_sanctioned_hub($request) {
    $params = $request->get_json_params();
    if (!is_array($params)) {
        $params = $request->get_params();
    }
    $tab = sanitize_key($params['tab'] ?? 'seats');

    if ($tab === 'seats') {
        $seat_page_id = mvc_sanctioned_hub_page_id('sanctioned-seat', 274);
        $raw_ug = isset($params['ug_rows']) && is_array($params['ug_rows']) ? $params['ug_rows'] : array();
        $raw_pg = isset($params['pg_rows']) && is_array($params['pg_rows']) ? $params['pg_rows'] : array();

        $clean_ug = array();
        foreach ($raw_ug as $r) {
            if (!is_array($r)) {
                continue;
            }
            $dept = sanitize_text_field((string) ($r['dept'] ?? ''));
            $stream = sanitize_text_field((string) ($r['stream'] ?? 'Science'));
            if ($dept === '') {
                continue;
            }
            $slug = !empty($r['dept_slug']) ? sanitize_title((string) $r['dept_slug']) : mvc_resolve_dept_slug_from_seat_label($dept);
            $ord = (isset($r['display_order']) && is_numeric($r['display_order']) && (int) $r['display_order'] > 0) ? absint($r['display_order']) : '';
            $clean_ug[] = array(
                'stream'        => $stream ?: 'Academic',
                'dept'          => $dept,
                'dept_slug'     => $slug,
                'seats'         => max(0, (int) ($r['seats'] ?? 0)),
                'body'          => sanitize_text_field((string) ($r['body'] ?? 'Veer Kunwar Singh University, Ara')),
                'display_order' => $ord,
            );
        }
        $clean_ug = mvc_sort_ordered_rows_stable($clean_ug);

        $clean_pg = array();
        foreach ($raw_pg as $r) {
            if (!is_array($r)) {
                continue;
            }
            $dept = sanitize_text_field((string) ($r['dept'] ?? ''));
            $program = sanitize_text_field((string) ($r['program'] ?? 'Master of Arts (M.A.)'));
            if ($dept === '') {
                continue;
            }
            $slug = !empty($r['dept_slug']) ? sanitize_title((string) $r['dept_slug']) : mvc_resolve_dept_slug_from_seat_label($dept);
            $ord = (isset($r['display_order']) && is_numeric($r['display_order']) && (int) $r['display_order'] > 0) ? absint($r['display_order']) : '';
            $clean_pg[] = array(
                'program'       => $program ?: 'Postgraduate',
                'dept'          => $dept,
                'dept_slug'     => $slug,
                'seats'         => max(0, (int) ($r['seats'] ?? 0)),
                'body'          => sanitize_text_field((string) ($r['body'] ?? 'VKSU Ara / Govt. of Bihar')),
                'display_order' => $ord,
            );
        }
        $clean_pg = mvc_sort_ordered_rows_stable($clean_pg);

        update_post_meta($seat_page_id, 'mvc_ug_sanctioned_seats', $clean_ug);
        update_post_meta($seat_page_id, 'mvc_pg_sanctioned_seats', $clean_pg);
        $synced_depts = mvc_sync_sanctioned_seats_to_departments($clean_ug, $clean_pg);
        $message = sprintf('Department intake seats saved (%d UG, %d PG/Vocational) and synced to %d Department profiles.', count($clean_ug), count($clean_pg), $synced_depts);
    } elseif ($tab === 'teachers') {
        $teachers_page_id = mvc_sanctioned_hub_page_id('sanctioned-teachers', 258);
        $raw_rows = isset($params['rows']) && is_array($params['rows']) ? $params['rows'] : array();
        $clean = array();
        foreach ($raw_rows as $r) {
            if (!is_array($r)) {
                continue;
            }
            $dept = sanitize_text_field((string) ($r['dept'] ?? ''));
            if ($dept === '') {
                continue;
            }
            $group = sanitize_text_field((string) ($r['faculty_group'] ?? 'Academic'));
            $dept_slug = sanitize_title((string) ($r['dept_slug'] ?? $dept));
            $f_slug = sanitize_title((string) ($r['faculty_slug'] ?? ''));
            if ($f_slug === '') {
                if (stripos($group, 'Science') !== false && stripos($group, 'Social') === false) {
                    $f_slug = 'science';
                } elseif (stripos($group, 'Social') !== false) {
                    $f_slug = 'social-science';
                } elseif (stripos($group, 'Vocational') !== false) {
                    $f_slug = 'vocational';
                } elseif (stripos($group, 'Apex') !== false || stripos($dept, 'Principal') !== false) {
                    $f_slug = 'apex';
                } else {
                    $f_slug = 'humanities';
                }
            }
            $ord = (isset($r['display_order']) && is_numeric($r['display_order']) && (int) $r['display_order'] > 0) ? absint($r['display_order']) : '';
            $clean[] = array(
                'dept'          => $dept,
                'hindi'         => sanitize_text_field((string) ($r['hindi'] ?? '')),
                'faculty_group' => $group,
                'faculty_slug'  => $f_slug,
                'dept_slug'     => $dept_slug,
                'sanctioned'    => max(0, (int) ($r['sanctioned'] ?? 0)),
                'working'       => max(0, (int) ($r['working'] ?? 0)),
                'guest'         => max(0, (int) ($r['guest'] ?? 0)),
                'note'          => sanitize_text_field((string) ($r['note'] ?? '')),
                'display_order' => $ord,
            );
        }
        $clean = mvc_sort_ordered_rows_stable($clean);
        update_post_meta($teachers_page_id, 'mvc_sanctioned_teachers_custom_data', $clean);
        $message = sprintf('Sanctioned Faculty roster updated (%d departments/posts).', count($clean));
    } else {
        $nonteach_page_id = mvc_sanctioned_hub_page_id('sanctioned-non-teachers', 259);
        $raw_rows = isset($params['rows']) && is_array($params['rows']) ? $params['rows'] : array();
        $clean = array();
        foreach ($raw_rows as $r) {
            if (!is_array($r)) {
                continue;
            }
            $desig = sanitize_text_field((string) ($r['designation'] ?? ''));
            if ($desig === '') {
                continue;
            }
            $cadre = sanitize_text_field((string) ($r['cadre'] ?? 'Ministerial & Clerical'));
            $cadre_slug = sanitize_title((string) ($r['cadre_slug'] ?? ''));
            if ($cadre_slug === '') {
                if (stripos($cadre, 'Tech') !== false || stripos($cadre, 'Lab') !== false || stripos($cadre, 'Lib') !== false) {
                    $cadre_slug = 'technical';
                } elseif (stripos($cadre, 'Support') !== false || stripos($cadre, 'Grade IV') !== false) {
                    $cadre_slug = 'support';
                } else {
                    $cadre_slug = 'ministerial';
                }
            }
            $ord = (isset($r['display_order']) && is_numeric($r['display_order']) && (int) $r['display_order'] > 0) ? absint($r['display_order']) : '';
            $clean[] = array(
                'designation'   => $desig,
                'hindi'         => sanitize_text_field((string) ($r['hindi'] ?? '')),
                'cadre'         => $cadre,
                'cadre_slug'    => $cadre_slug,
                'pay_level'     => sanitize_text_field((string) ($r['pay_level'] ?? '')),
                'sanctioned'    => max(0, (int) ($r['sanctioned'] ?? 0)),
                'working'       => max(0, (int) ($r['working'] ?? 0)),
                'contractual'   => max(0, (int) ($r['contractual'] ?? 0)),
                'note'          => sanitize_text_field((string) ($r['note'] ?? '')),
                'display_order' => $ord,
            );
        }
        $clean = mvc_sort_ordered_rows_stable($clean);
        update_post_meta($nonteach_page_id, 'mvc_sanctioned_non_teachers_custom_data', $clean);
        $message = sprintf('Sanctioned Non-Teaching cadre roster updated (%d designations).', count($clean));
    }

    if (function_exists('mvc_flush_all_performance_caches')) {
        mvc_flush_all_performance_caches();
    }
    if (function_exists('mvc_audit')) {
        mvc_audit('sanctioned_hub_updated', 'sanctioned_' . $tab, 0);
    }

    return rest_ensure_response(array(
        'success' => true,
        'message' => $message,
        'data'    => mvc_get_sanctioned_hub_payload(),
    ));
}
