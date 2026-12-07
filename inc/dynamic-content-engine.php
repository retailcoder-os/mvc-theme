<?php
/**
 * Maharshi Vishwamitra Mahavidyalaya (M.V. College, Buxar)
 * Master Dynamic Content Engine (Universal 10/10 Standard)
 * 
 * Provides centralized, fail-safe dynamic data access for all 63 pages.
 * Resolution Hierarchy:
 *   1. Custom Post Meta (`get_post_meta()`)
 *   2. Custom Options API (`get_option()`)
 *   3. Native ACF Free Fields (`get_field()`)
 *   4. Authentic Institutional Benchmark Fallback (Zero live dependency, zero crashes)
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Universal Getter for Principal Official Email
 *
 * @return string
 */
function mvc_get_principal_email() {
    // 1. Global Settings Option (Admin UI)
    $opt = get_option('mvc_principal_email');
    if (!empty($opt) && is_email($opt)) {
        return $opt;
    }
    $global_opts = get_option('mvc_global_settings', array());
    if (is_array($global_opts) && !empty($global_opts['principal_email']) && is_email($global_opts['principal_email'])) {
        return $global_opts['principal_email'];
    }
    // 2. Direct Page Meta from Principal Desk (Page ID 256)
    $email = get_post_meta(256, 'principal_email', true);
    if (!empty($email) && is_email($email)) {
        return $email;
    }
    // 3. Fallback to official institutional principal address
    return 'mvcollegebuxar@gmail.com';
}

/**
 * Universal Getter for Scalar Page Metadata (Strings, Numbers, URLs)
 *
 * @param int    $post_id  The WordPress Page / Post ID
 * @param string $key      The meta key
 * @param mixed  $fallback The authentic institutional default fallback
 * @return mixed
 */
function mvc_get_page_meta($post_id, $key, $fallback = '') {
    $post_id = (int) $post_id;
    if ($post_id <= 0) {
        return $fallback;
    }

    // 1. Direct Post Meta
    $val = get_post_meta($post_id, $key, true);
    if ($val !== '' && $val !== false && $val !== null) {
        return $val;
    }

    // 2. Page-Scoped Option Storage (mvc_page_{id}_{key})
    $opt_key = 'mvc_page_' . $post_id . '_' . $key;
    $opt_val = get_option($opt_key, null);
    if ($opt_val !== null && $opt_val !== '') {
        return $opt_val;
    }

    // 3. Global Option Storage (mvc_global_settings)
    $global_opts = get_option('mvc_global_settings', array());
    if (is_array($global_opts) && isset($global_opts[$key]) && $global_opts[$key] !== '') {
        return $global_opts[$key];
    }

    // 4. ACF Free field check if available
    if (function_exists('get_field')) {
        $acf_val = get_field($key, $post_id);
        if ($acf_val !== '' && $acf_val !== false && $acf_val !== null) {
            return $acf_val;
        }
    }

    // 5. Authentic Benchmark Fallback
    return $fallback;
}

/**
 * Universal Getter for Structured Data Arrays (Rosters, Lists, Repeater Cards)
 *
 * @param int    $post_id        The WordPress Page / Post ID
 * @param string $key            The meta key
 * @param array  $fallback_array The authentic institutional default array
 * @return array
 */
function mvc_get_page_array($post_id, $key, $fallback_array = array()) {
    $post_id = (int) $post_id;
    if ($post_id <= 0) {
        return $fallback_array;
    }

    $val = get_post_meta($post_id, $key, true);
    if (!empty($val)) {
        if (is_array($val)) {
            return $val;
        }
        if (is_string($val)) {
            $decoded = json_decode($val, true);
            if (is_array($decoded) && !empty($decoded)) {
                return $decoded;
            }
        }
    }

    // Option fallback
    $opt_val = get_option('mvc_page_' . $post_id . '_' . $key, null);
    if (!empty($opt_val)) {
        if (is_array($opt_val)) {
            return $opt_val;
        }
        if (is_string($opt_val)) {
            $decoded = json_decode($opt_val, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
    }

    return $fallback_array;
}

/**
 * Universal Getter for Global Settings
 *
 * @param string $key      The setting key
 * @param mixed  $fallback The default fallback
 * @return mixed
 */
function mvc_get_global_setting($key, $fallback = '') {
    // 1. Check ACF Options page first (e.g. college-global-settings)
    if (function_exists('get_field')) {
        $acf_val = get_field($key, 'option');
        if (!empty($acf_val)) {
            return $acf_val;
        }
    }

    // 2. Check dedicated global settings array
    $options = get_option('mvc_global_settings', array());
    if (is_array($options) && isset($options[$key]) && $options[$key] !== '') {
        return $options[$key];
    }

    // 3. Check direct individual option
    $direct_opt = get_option('mvc_' . $key, null);
    if ($direct_opt !== null && $direct_opt !== '') {
        return $direct_opt;
    }

    // 4. If fallback explicitly provided and non-empty, return it
    if (!empty($fallback)) {
        return $fallback;
    }

    // 5. Dynamic fallback for email keys: use Principal email
    if (strpos($key, 'email') !== false) {
        if ($key === 'principal_email') {
            return mvc_get_principal_email();
        }
        $p_email = mvc_get_principal_email();
        if (!empty($p_email)) {
            return $p_email;
        }
    }

    // Standard Authentic Benchmarks
    $benchmarks = array(
        'college_name'       => get_option('blogname') ?: 'Maharshi Vishwamitra Mahavidyalaya, Buxar',
        'college_name_hi'    => 'महर्षि विश्वामित्र महाविद्यालय, बक्सर',
        'aishe_code'          => 'C-27158',
        'college_phone'      => '06183-222035',
        'college_email'      => 'mvcollegebuxar@gmail.com',
        'principal_email'    => mvc_get_principal_email(),
        'college_address'    => 'Charitravan, Buxar – 802101, Bihar (India)',
        'anti_ragging_phone' => '1800-180-5522',
        'designed_by_name'   => 'RetailCoder™',
        'designed_by_url'    => 'https://retailcoder.com',
        'managed_by_name'    => 'Swadeshi Store',
        'managed_by_url'     => 'https://swadeshihost.com',
        'total_visitors'     => (int) get_option('mvc_total_visitors', 166150),
        'fb_url'             => 'https://www.facebook.com/mvcollegebuxar',
        'tw_url'             => 'https://twitter.com/mvcollegebuxar',
        'ig_url'             => 'https://www.instagram.com/mvcollegebuxar',
        'yt_url'             => 'https://www.youtube.com/channel/UChAoUFiLfqO61Q22MTWd0ag',
        'li_url'             => 'https://www.linkedin.com/school/mvcollegebuxar'
    );

    return $benchmarks[$key] ?? $fallback;
}

/**
 * Universal Setter for Page Metadata
 */
function mvc_set_page_meta($post_id, $key, $value) {
    $post_id = (int) $post_id;
    if ($post_id <= 0) {
        return false;
    }

    if (is_array($value)) {
        return update_post_meta($post_id, $key, $value);
    }

    $sanitized = wp_kses_post($value);
    return update_post_meta($post_id, $key, $sanitized);
}

/**
 * Universal Setter for Global Settings
 */
function mvc_set_global_setting($key, $value) {
    $options = get_option('mvc_global_settings', array());
    if (!is_array($options)) {
        $options = array();
    }
    $options[$key] = is_array($value) ? $value : sanitize_text_field($value);
    return update_option('mvc_global_settings', $options);
}

/**
 * Determine whether a stored HOD flag value is truthy.
 */
function mvc_is_hod_truthy($val) {
    if ($val === true || $val === 1 || $val === '1') {
        return true;
    }
    if (is_string($val)) {
        return in_array(strtolower(trim($val)), array('1', 'true', 'yes', 'on', 'hod'), true);
    }
    return false;
}

/**
 * Determine whether a faculty designation string indicates HOD status.
 */
function mvc_is_designation_hod($designation) {
    if (empty($designation) || !is_string($designation)) {
        return false;
    }
    return preg_match('/\bH\.?O\.?D\.?\b|Head\s+of\s+(?:the\s+)?Department|Department\s+Head/i', $designation) === 1;
}

/**
 * Resolve WP User assigned as HOD for a department term ID.
 *
 * @param int $term_id
 * @param int $dept_post_id
 * @return WP_User|null
 */
function mvc_get_department_hod_user($term_id = 0, $dept_post_id = 0) {
    $term_id      = (int) $term_id;
    $dept_post_id = (int) $dept_post_id;

    if ($term_id > 0) {
        foreach (array('mvc_dept_term_id', 'mvc_department_term_id') as $meta_key) {
            $users = get_users(array(
                'meta_key'   => $meta_key,
                'meta_value' => $term_id,
                'orderby'    => 'ID',
                'order'      => 'ASC',
                'number'     => 1,
            ));
            if (!empty($users) && $users[0] instanceof WP_User) {
                return $users[0];
            }
        }
    }

    if ($dept_post_id > 0) {
        $hod_uid = (int) get_post_meta($dept_post_id, 'department_hod_user_id', true);
        if ($hod_uid > 0) {
            $u = get_userdata($hod_uid);
            if ($u instanceof WP_User && $u->exists()) {
                return $u;
            }
        }
    }

    return null;
}

/**
 * Check whether a Faculty CPT post is the Head of Department (HOD).
 */
function mvc_is_faculty_post_hod($faculty_id, $dept_term_id = 0) {
    $faculty_id = (int) $faculty_id;
    if ($faculty_id <= 0) {
        return false;
    }

    if (function_exists('get_field')) {
        if (mvc_is_hod_truthy(get_field('is_department_head', $faculty_id))) {
            return true;
        }
        if (mvc_is_designation_hod(get_field('designation', $faculty_id))) {
            return true;
        }
    }

    foreach (array('is_department_head', 'is_hod') as $key) {
        if (mvc_is_hod_truthy(get_post_meta($faculty_id, $key, true))) {
            return true;
        }
    }

    foreach (array('designation', 'faculty_designation') as $dkey) {
        if (mvc_is_designation_hod(get_post_meta($faculty_id, $dkey, true))) {
            return true;
        }
    }

    // Match assigned department_head WP user if no explicit flag was set on the faculty card
    if ($dept_term_id <= 0) {
        $terms = wp_get_object_terms($faculty_id, 'dept_link');
        if (!empty($terms) && !is_wp_error($terms)) {
            $dept_term_id = (int) $terms[0]->term_id;
        }
    }

    if ($dept_term_id > 0) {
        $hod_user = mvc_get_department_hod_user($dept_term_id);
        if ($hod_user) {
            $fac_email = strtolower(trim((string) (get_post_meta($faculty_id, 'email', true) ?: get_post_meta($faculty_id, 'faculty_email', true))));
            $usr_email = strtolower(trim((string) $hod_user->user_email));
            if ($fac_email && $usr_email && $fac_email === $usr_email) {
                return true;
            }
            $fac_title = strtolower(trim((string) get_the_title($faculty_id)));
            $usr_name  = strtolower(trim((string) $hod_user->display_name));
            if ($fac_title && $usr_name && $fac_title === $usr_name) {
                return true;
            }
        }
    }

    return false;
}

/**
 * Resolve complete HOD details for any department (Faculty CPT + WP User fallback).
 *
 * @param int|WP_Term $term_or_dept_id Either dept_link term ID/object or department CPT post ID.
 * @param string      $slug_fallback   Optional department slug fallback.
 * @return array|null
 */
function mvc_get_department_hod_data($term_or_dept_id, $slug_fallback = '') {
    $term_id      = 0;
    $term_slug    = sanitize_title($slug_fallback);
    $dept_post_id = 0;

    if ($term_or_dept_id instanceof WP_Term) {
        $term_id   = (int) $term_or_dept_id->term_id;
        $term_slug = $term_or_dept_id->slug;
    } else {
        $num = (int) $term_or_dept_id;
        if ($num > 0) {
            $post_obj = get_post($num);
            if ($post_obj && $post_obj->post_type === 'department') {
                $dept_post_id = $post_obj->ID;
                $term_slug    = $term_slug ?: $post_obj->post_name;
                $terms        = wp_get_object_terms($dept_post_id, 'dept_link');
                if (empty($terms) || is_wp_error($terms)) {
                    $terms = wp_get_object_terms($dept_post_id, 'department');
                }
                if (!empty($terms) && !is_wp_error($terms)) {
                    $term_id   = (int) $terms[0]->term_id;
                    $term_slug = $terms[0]->slug;
                } else {
                    $term_id = (int) get_post_meta($dept_post_id, 'mvc_dept_term_id', true);
                }
            } else {
                $term_obj = get_term($num, 'dept_link');
                if ($term_obj && !is_wp_error($term_obj)) {
                    $term_id   = (int) $term_obj->term_id;
                    $term_slug = $term_obj->slug;
                } else {
                    $term_id = $num;
                }
            }
        }
    }

    if ($dept_post_id <= 0 && $term_slug) {
        $dept_post = get_page_by_path($term_slug, OBJECT, 'department');
        if ($dept_post) {
            $dept_post_id = (int) $dept_post->ID;
        }
    }

    // 1. Look up matching Faculty CPT post marked as HOD
    $tax_queries = array();
    if ($term_id > 0 && taxonomy_exists('dept_link')) {
        $tax_queries[] = array('taxonomy' => 'dept_link', 'field' => 'term_id', 'terms' => $term_id);
    }
    if ($term_slug) {
        if (taxonomy_exists('dept_link')) {
            $tax_queries[] = array('taxonomy' => 'dept_link', 'field' => 'slug', 'terms' => $term_slug);
        }
        if (taxonomy_exists('department')) {
            $tax_queries[] = array('taxonomy' => 'department', 'field' => 'slug', 'terms' => $term_slug);
        }
    }

    $faculty_posts = array();
    if (!empty($tax_queries)) {
        if (count($tax_queries) > 1) {
            $tax_queries['relation'] = 'OR';
        }
        $faculty_posts = get_posts(array(
            'post_type'      => 'faculty',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'tax_query'      => $tax_queries,
        ));
    }

    foreach ($faculty_posts as $fp) {
        if (mvc_is_faculty_post_hod($fp->ID, $term_id)) {
            $desig = (function_exists('get_field') ? get_field('designation', $fp->ID) : '') ?: get_post_meta($fp->ID, 'designation', true) ?: get_post_meta($fp->ID, 'faculty_designation', true) ?: 'Head of Department';
            $qual  = (function_exists('get_field') ? get_field('qualification', $fp->ID) : '') ?: get_post_meta($fp->ID, 'qualification', true) ?: '';
            $email = (function_exists('get_field') ? get_field('email', $fp->ID) : '') ?: get_post_meta($fp->ID, 'email', true) ?: get_post_meta($fp->ID, 'faculty_email', true) ?: '';
            $photo = get_the_post_thumbnail_url($fp->ID, 'thumbnail') ?: '';
            $parts = preg_split('/\s+/', trim(str_replace(array('Dr.', 'Prof.', 'Sri', 'Smt.', 'Mr.', 'Mrs.', 'Ms.'), '', $fp->post_title)));
            $mono  = strtoupper(substr($parts[0] ?? 'H', 0, 1) . substr($parts[1] ?? '', 0, 1));

            return array(
                'name'          => $fp->post_title,
                'designation'   => $desig,
                'qualification' => $qual,
                'email'         => $email,
                'photo'         => $photo,
                'monogram'      => $mono ?: 'HD',
                'faculty_id'    => (int) $fp->ID,
                'user_id'       => 0,
                'faculty_count' => count($faculty_posts),
                'source'        => 'faculty_post',
                'post'          => $fp,
            );
        }
    }

    // 2. Fall back to assigned WP User (department_head role / mvc_dept_term_id / department_hod_user_id)
    $hod_user = mvc_get_department_hod_user($term_id, $dept_post_id);
    if ($hod_user) {
        $parts = preg_split('/\s+/', trim(str_replace(array('Dr.', 'Prof.', 'Sri', 'Smt.', 'Mr.', 'Mrs.', 'Ms.'), '', $hod_user->display_name)));
        $mono  = strtoupper(substr($parts[0] ?? 'H', 0, 1) . substr($parts[1] ?? '', 0, 1));

        return array(
            'name'          => $hod_user->display_name,
            'designation'   => 'Head of Department (HOD)',
            'qualification' => '',
            'email'         => $hod_user->user_email,
            'photo'         => '',
            'monogram'      => $mono ?: 'HD',
            'faculty_id'    => 0,
            'user_id'       => (int) $hod_user->ID,
            'faculty_count' => count($faculty_posts),
            'source'        => 'wp_user',
            'user'          => $hod_user,
        );
    }

    return null;
}
