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

function mvc_render_static_information_notice() {
    $notice_enabled = function_exists('mvc_get_global_setting')
        ? mvc_get_global_setting('static_information_notice_enabled', false)
        : false;

    if (empty($notice_enabled)) {
        return;
    }

    $notices_url = esc_url(home_url('/notice/'));
    $contact_url = esc_url(home_url('/contact-us/'));
    ?>
    <aside role="note" style="margin:0 0 20px; padding:12px 16px; border:1px solid #BFDBFE; border-left:4px solid #1D4ED8; border-radius:8px; background:#EFF6FF; color:#1E3A8A; font-size:13.5px; line-height:1.6;">
        <strong>Information may change.</strong> Please verify these details against the <a href="<?php echo $notices_url; ?>" style="color:#002147; font-weight:700; text-decoration:underline;">latest official college notices</a> or <a href="<?php echo $contact_url; ?>" style="color:#002147; font-weight:700; text-decoration:underline;">contact Maharshi Vishwamitra Mahavidyalaya</a>.
    </aside>
    <?php
}

function mvc_render_email_response_notice() {
    $phone = function_exists('mvc_get_global_setting')
        ? trim((string) mvc_get_global_setting('contact_phone'))
        : '';

    if ($phone === '') {
        return;
    }

    $phone_href = function_exists('mvc_tel_href')
        ? mvc_tel_href($phone)
        : 'tel:' . preg_replace('/[^0-9\+]/', '', $phone);
    ?>
    <aside class="mvc-email-response-note" role="note">
        For urgent matters or a quick response, call the college helpline:
        <a href="<?php echo esc_url($phone_href); ?>"><?php echo esc_html($phone); ?></a>.
    </aside>
    <?php
}

/**
 * Central Default Configuration Registry
 *
 * Every fallback, parameter, institutional constant, and portal setting lives
 * in this single filterable registry. Individual keys can be overridden via:
 *   1. College Global Settings UI (`mvc_global_settings` / `mvc_{key}` option)
 *   2. Defined PHP constants (`MVC_DEFAULT_{UPPER_KEY}`)
 *   3. `mvc_default_config` WordPress filter
 *
 * @return array
 */
function mvc_get_default_config() {
    $wp_admin_email = get_option('admin_email');
    $wp_blogname    = get_option('blogname');
    $site_host      = wp_parse_url(home_url(), PHP_URL_HOST) ?: 'localhost';

    $defaults = array(
        // Institution Identity & Accreditation
        'college_name'           => $wp_blogname ?: 'Maharshi Vishwamitra Mahavidyalaya (M.V. College, Buxar)',
        'college_short_name'     => 'M.V. College, Buxar',
        'college_name_hi'        => 'महर्षि विश्वामित्र महाविद्यालय, बक्सर',
        'college_tagline'        => 'A Premier Constituent Unit of Veer Kunwar Singh University, Ara • Estd. 1958',
        'estd_year'              => '1958',
        'founding_date'          => '1958-06-11',
        'aishe_code'             => 'C-27158',
        'accreditation_text'     => 'UGC 2(f) & 12(B) Recognized • AICTE Approved',
        'parent_university'      => 'Veer Kunwar Singh University (VKSU), Ara',
        'parent_university_url'  => 'https://vksu.ac.in/',
        'exam_portal_url'        => 'https://vksuexams.com/',
        'college_logo_url'       => '',
        'front_page_id'          => (int) get_option('page_on_front') ?: 209,
        'principal_desk_page_id' => 256,

        // Campus Location & Hours
        'campus_address'         => 'Charitravan, Buxar – 802101 (Bihar)',
        'college_address'        => 'Charitravan, Buxar – 802101, Bihar (India)',
        'street_address'         => 'Charitravan, River Ganga Front',
        'city'                   => 'Buxar',
        'state'                  => 'Bihar',
        'postal_code'            => '802101',
        'geo_lat'                => '25.5684',
        'geo_lng'                => '83.9777',
        'office_hours'           => 'Mon – Sat: 10:00 AM – 05:30 PM',
        'counter_hours'          => '10:30 AM – 03:30 PM',
        'default_event_venue'    => 'Maharshi Vishwamitra Mahavidyalaya Campus, Charitravan, Buxar',

        // Telecommunications
        'contact_phone'          => '06183-796317',
        'college_phone'          => '06183-222035',
        'alt_phone'              => '+91 6183 796317',
        'principal_phone'        => '06183-295055',
        'anti_ragging_phone'     => '1800-180-5522',

        // Official Email Directory (falls back to WP admin_email if unset)
        'college_email'          => $wp_admin_email ?: 'principal@mvcollege.ac.in',
        'contact_email'          => $wp_admin_email ?: 'principal@mvcollege.ac.in',
        'principal_email'        => 'principal@mvcollege.ac.in',
        'admission_email'        => $wp_admin_email ?: 'principal@mvcollege.ac.in',
        'examination_email'      => $wp_admin_email ?: 'principal@mvcollege.ac.in',
        'library_email'          => $wp_admin_email ?: 'principal@mvcollege.ac.in',
        'accounts_email'         => $wp_admin_email ?: 'principal@mvcollege.ac.in',
        'grievance_email'        => $wp_admin_email ?: 'principal@mvcollege.ac.in',
        'antiragging_email'      => 'antiraggingmvcbuxar@gmail.com',
        'icc_email'              => $wp_admin_email ?: 'principal@mvcollege.ac.in',
        'pio_email'              => $wp_admin_email ?: 'principal@mvcollege.ac.in',
        'proctor_email'          => $wp_admin_email ?: 'principal@mvcollege.ac.in',
        'studentrep_email'       => 'principal@mvcollege.ac.in',
        'alumni_email'           => $wp_admin_email ?: 'principal@mvcollege.ac.in',

        // Mail & SMTP Defaults
        'smtp_host'              => 'smtp.zoho.in',
        'smtp_port'              => 587,
        'smtp_encryption'        => 'tls',
        'smtp_default_user'      => $wp_admin_email ?: 'principal@mvcollege.ac.in',
        'smtp_default_from_name' => 'M.V. College, Buxar',

        // Domain & Canonical SEO Routing
        'production_site_url'    => 'https://www.mvcollegebuxar.ac.in',
        'canonical_site_url'     => '',
        'site_host'              => $site_host,

        // Social Media & Partner Credits
        'fb_url'                 => 'https://www.facebook.com/mvcollegebuxar',
        'tw_url'                 => 'https://twitter.com/mvcollegebuxar',
        'ig_url'                 => 'https://www.instagram.com/mvcollegebuxar',
        'yt_url'                 => 'https://www.youtube.com/channel/UChAoUFiLfqO61Q22MTWd0ag',
        'li_url'                 => 'https://www.linkedin.com/school/mvcollegebuxar',
        'designed_by_name'       => 'RetailCoder™',
        'designed_by_url'        => 'https://retailcoder.com',
        'managed_by_name'        => 'Swadeshi Store',
        'managed_by_url'         => 'https://swadeshihost.com',

        // Operational Parameters
        'grievance_form_id'      => 823,
        'alumni_form_id'         => 821,
        'grievance_sla_days'     => 15,
        'total_visitors'         => (int) get_option('mvc_total_visitors', 166150),
    );

    foreach ($defaults as $k => $v) {
        $const = 'MVC_DEFAULT_' . strtoupper($k);
        if (defined($const)) {
            $defaults[$k] = constant($const);
        }
    }

    return apply_filters('mvc_default_config', $defaults);
}

/**
 * Resolve Homepage / Front Page ID dynamically without hardcoded magic numbers.
 */
function mvc_get_front_page_id() {
    $front_id = (int) get_option('page_on_front');
    if ($front_id > 0) {
        return $front_id;
    }
    $cfg_id = (int) mvc_get_global_setting('front_page_id');
    return $cfg_id > 0 ? $cfg_id : 0;
}

function mvc_get_published_department_count() {
    $counts = wp_count_posts('department');
    return is_object($counts) && isset($counts->publish) ? (int) $counts->publish : 0;
}

function mvc_get_department_group_index($department_posts) {
    $terms = get_terms(array(
        'taxonomy'   => 'faculty-group',
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ));
    if (is_wp_error($terms) || empty($terms)) {
        return array();
    }
    if (function_exists('mvc_sort_terms_by_display_order')) {
        $terms = mvc_sort_terms_by_display_order($terms);
    }

    $groups = array();
    foreach ($terms as $term) {
        $term_url = get_term_link($term);
        $groups[$term->slug] = array(
            'term'             => $term,
            'url'              => is_wp_error($term_url) ? '' : $term_url,
            'department_count' => 0,
            'department_names' => array(),
        );
    }

    foreach ($department_posts as $department) {
        $department_terms = wp_get_object_terms($department->ID, 'faculty-group', array('fields' => 'slugs'));
        if (is_wp_error($department_terms) || empty($department_terms)) {
            continue;
        }

        foreach ($department_terms as $slug) {
            if (!isset($groups[$slug])) {
                continue;
            }
            $groups[$slug]['department_count']++;
            $groups[$slug]['department_names'][] = $department->post_title;
        }
    }

    return array_filter($groups, function($group) {
        return $group['department_count'] > 0;
    });
}

/**
 * Resolve Principal Desk Page ID dynamically by template or slug.
 */
function mvc_get_principal_desk_page_id() {
    $cached = wp_cache_get('mvc_principal_desk_page_id', 'mvc');
    if ($cached !== false) {
        return (int) $cached;
    }
    $pages = get_posts(array(
        'post_type'      => 'page',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'meta_key'       => '_wp_page_template',
        'meta_value'     => 'template-principal-desk.php',
        'fields'         => 'ids',
    ));
    if (!empty($pages)) {
        wp_cache_set('mvc_principal_desk_page_id', (int) $pages[0], 'mvc', 300);
        return (int) $pages[0];
    }
    $by_slug = get_page_by_path('principal-desk');
    if ($by_slug) {
        wp_cache_set('mvc_principal_desk_page_id', (int) $by_slug->ID, 'mvc', 300);
        return (int) $by_slug->ID;
    }
    return (int) mvc_get_global_setting('principal_desk_page_id');
}

/**
 * Resolve Institutional Logo URL dynamically across Global Settings, Customizer, Front Page ACF, or theme asset.
 */
function mvc_get_college_logo() {
    $global_logo = mvc_get_global_setting('college_logo_url');
    if (!empty($global_logo)) {
        return $global_logo;
    }
    $front_id = mvc_get_front_page_id();
    if ($front_id > 0 && function_exists('get_field')) {
        $acf_logo = get_field('college_logo', $front_id);
        if (is_array($acf_logo) && !empty($acf_logo['url'])) {
            return $acf_logo['url'];
        }
        if (is_string($acf_logo) && $acf_logo !== '') {
            return $acf_logo;
        }
        if (is_numeric($acf_logo) && (int) $acf_logo > 0) {
            $att = wp_get_attachment_image_url((int) $acf_logo, 'full');
            if ($att) {
                return $att;
            }
        }
    }
    $custom_logo_id = get_theme_mod('custom_logo');
    if ($custom_logo_id) {
        $src = wp_get_attachment_image_url($custom_logo_id, 'full');
        if ($src) {
            return $src;
        }
    }
    $uploads_logo_path = trailingslashit(WP_CONTENT_DIR) . 'uploads/settings/website-logo.png';
    if (file_exists($uploads_logo_path)) {
        return content_url('/uploads/settings/website-logo.png');
    }
    $fallback_path = get_stylesheet_directory() . '/assets/images/mv-college-logo.png';
    if (file_exists($fallback_path)) {
        return get_stylesheet_directory_uri() . '/assets/images/mv-college-logo.png';
    }
    return '';
}

/**
 * Sanitize phone number into a tel: URI value.
 */
function mvc_tel_href($phone) {
    $clean = preg_replace('/[^0-9\+]/', '', (string) $phone);
    return 'tel:' . $clean;
}

/**
 * Universal Getter for Principal Official Email
 *
 * @return string
 */
function mvc_get_principal_email() {
    $opt = get_option('mvc_principal_email');
    if (!empty($opt) && is_email($opt)) {
        return $opt;
    }
    $global_opts = get_option('mvc_global_settings', array());
    if (is_array($global_opts) && !empty($global_opts['principal_email']) && is_email($global_opts['principal_email'])) {
        return $global_opts['principal_email'];
    }
    $p_page_id = mvc_get_principal_desk_page_id();
    if ($p_page_id > 0) {
        $email = get_post_meta($p_page_id, 'principal_email', true);
        if (!empty($email) && is_email($email)) {
            return $email;
        }
    }
    $defaults = mvc_get_default_config();
    return $defaults['principal_email'] ?? (get_option('admin_email') ?: '');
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

    // 4. Lookup in centralized configurable defaults registry first, then explicit caller fallback
    $defaults = function_exists('mvc_get_default_config') ? mvc_get_default_config() : array();
    if (array_key_exists($key, $defaults) && $defaults[$key] !== '') {
        return ($fallback !== '' && !empty($fallback) && empty($options[$key]) && $direct_opt === null)
            ? $defaults[$key]
            : $defaults[$key];
    }

    if ($fallback !== '') {
        return $fallback;
    }

    if (strpos($key, 'email') !== false) {
        return mvc_get_principal_email();
    }

    return $fallback;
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
 * Put department heads first, then order faculty by their configured display order.
 */
function mvc_sort_faculty_posts($faculty_posts, $dept_term_id = 0) {
    if (!is_array($faculty_posts) || count($faculty_posts) < 2) {
        return $faculty_posts;
    }

    $sort_values = array();
    foreach ($faculty_posts as $faculty_post) {
        if (!is_object($faculty_post) || empty($faculty_post->ID)) {
            return $faculty_posts;
        }

        $faculty_id = (int) $faculty_post->ID;
        $display_order = function_exists('mvc_get_post_display_order')
            ? mvc_get_post_display_order($faculty_id)
            : get_post_meta($faculty_id, 'faculty_display_order', true);
        $sort_values[$faculty_id] = array(
            'is_hod' => mvc_is_faculty_post_hod($faculty_id, $dept_term_id),
            'order'  => is_numeric($display_order) && (int) $display_order > 0 && (int) $display_order !== PHP_INT_MAX
                ? (int) $display_order
                : PHP_INT_MAX,
            'title'  => (string) $faculty_post->post_title,
        );
    }

    usort($faculty_posts, function ($a, $b) use ($sort_values) {
        $a_values = $sort_values[(int) $a->ID];
        $b_values = $sort_values[(int) $b->ID];

        if ($a_values['is_hod'] !== $b_values['is_hod']) {
            return $b_values['is_hod'] <=> $a_values['is_hod'];
        }
        if ($a_values['order'] !== $b_values['order']) {
            return $a_values['order'] <=> $b_values['order'];
        }

        $title_order = strcasecmp($a_values['title'], $b_values['title']);
        return $title_order !== 0 ? $title_order : ((int) $a->ID <=> (int) $b->ID);
    });

    return $faculty_posts;
}

function mvc_get_faculty_cv_url($faculty_id) {
    $faculty_id = (int) $faculty_id;
    if ($faculty_id <= 0) {
        return '';
    }

    $values = array();
    if (function_exists('get_field')) {
        $values[] = get_field('cv_pdf', $faculty_id);
        $values[] = get_field('faculty_cv', $faculty_id);
    }
    $values[] = get_post_meta($faculty_id, 'cv_pdf', true);
    $values[] = get_post_meta($faculty_id, 'faculty_cv', true);

    foreach ($values as $value) {
        if (is_array($value)) {
            $value = !empty($value['url'])
                ? $value['url']
                : (!empty($value['ID']) ? wp_get_attachment_url((int) $value['ID']) : '');
        } elseif (is_numeric($value)) {
            $value = wp_get_attachment_url((int) $value);
        }

        if (is_string($value) && trim($value) !== '') {
            return esc_url_raw(trim($value));
        }
    }

    return '';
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
