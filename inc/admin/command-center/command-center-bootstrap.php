<?php
/**
 * MV College Staff Command Center Bootstrap
 * 
 * Registers the Command Center menu, enqueues self-contained assets,
 * and renders the authenticated shell.
 * 
 * @package MVC_College
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', 'mvc_register_command_center_menu');
function mvc_register_command_center_menu() {
    // Hidden from sidebar menu (parent_slug = null) while fully accessible via topbar toggle
    add_submenu_page(
        null,
        __('Command Center • M.V. College', 'mvc-college'),
        __('Command Center', 'mvc-college'),
        'mvc_access_admin',
        'mvc-command-center',
        'mvc_render_command_center_shell'
    );
    // Classic WP Admin menus for Sanctioned Seats Hub & Pages/Campus Data Hub
    add_menu_page(
        __('Sanctioned Seats & Staff Posts', 'mvc-college'),
        __('Sanctioned Seats', 'mvc-college'),
        'edit_pages',
        'mvc-sanctioned-hub',
        'mvc_render_classic_sanctioned_hub_page',
        'dashicons-clipboard',
        26
    );
    add_menu_page(
        __('Pages & Campus Data Hub', 'mvc-college'),
        __('Pages & Campus Data', 'mvc-college'),
        'edit_pages',
        'mvc-institutional-data',
        'mvc_render_classic_institutional_data_page',
        'dashicons-admin-generic',
        27
    );
}

function mvc_render_sanctioned_hub_inner($classic = false) {
    ?>
    <div class="mvc-cc-header">
        <div>
            <h2 class="mvc-cc-heading">🏛️ Sanctioned Seats &amp; Staff Strength Hub</h2>
            <div class="mvc-cc-desc">Unified control for Department Intake Seats (synced with all Department pages), Sanctioned Faculty Posts, and Sanctioned Non-Teaching Cadres.</div>
        </div>
        <?php if ($classic) : ?>
            <div>
                <a href="<?php echo esc_url(admin_url('admin.php?page=mvc-command-center&section=sanctioned-hub')); ?>" class="mvc-btn mvc-btn-outline" style="text-decoration:none;">Open in Command Center &rarr;</a>
            </div>
        <?php endif; ?>
    </div>

    <div id="mvcSanctionedHubTabs" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px;">
        <button type="button" class="mvc-btn mvc-btn-primary" data-sh-tab="seats">1. Department Intake Seats (UG / PG)</button>
        <button type="button" class="mvc-btn mvc-btn-outline" data-sh-tab="teachers">2. Sanctioned Faculty Posts</button>
        <button type="button" class="mvc-btn mvc-btn-outline" data-sh-tab="non_teachers">3. Sanctioned Non-Teaching Posts</button>
    </div>

    <div id="mvcSanctionedHubBody">
        <div style="padding:32px; text-align:center; color:#64748B;">Loading Sanctioned Seats &amp; Strength Rosters...</div>
    </div>
    <?php
}

function mvc_render_institutional_data_inner($classic = false) {
    ?>
    <div class="mvc-cc-header">
        <div>
            <h2 class="mvc-cc-heading">⚙️ Pages &amp; Campus Data Configuration Hub</h2>
            <div class="mvc-cc-desc">Edit published tables, document links, calendar matrices, university leadership, and campus facility/activity lists without touching code.</div>
        </div>
        <?php if ($classic) : ?>
            <div>
                <a href="<?php echo esc_url(admin_url('admin.php?page=mvc-command-center&section=institutional-data')); ?>" class="mvc-btn mvc-btn-outline" style="text-decoration:none;">Open in Command Center &rarr;</a>
            </div>
        <?php endif; ?>
    </div>

    <div id="mvcInstDataTabs" style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:20px;">
        <button type="button" class="mvc-btn mvc-btn-primary" data-inst-tab="enrollment">Enrollment Position</button>
        <button type="button" class="mvc-btn mvc-btn-outline" data-inst-tab="prospectus">College Prospectus</button>
        <button type="button" class="mvc-btn mvc-btn-outline" data-inst-tab="holidays">Holidays &amp; Calendar</button>
        <button type="button" class="mvc-btn mvc-btn-outline" data-inst-tab="library">Library &amp; e-Resources</button>
        <button type="button" class="mvc-btn mvc-btn-outline" data-inst-tab="vksu">University Admin &amp; Succession</button>
        <button type="button" class="mvc-btn mvc-btn-outline" data-inst-tab="campus">Campus Lists &amp; Student Zone</button>
    </div>

    <div id="mvcInstitutionalDataBody">
        <div style="padding:32px; text-align:center; color:#64748B;">Loading Campus &amp; Page Configurations...</div>
    </div>
    <?php
}

function mvc_render_classic_sanctioned_hub_page() {
    echo '<div id="mvcClassicSanctionedApp" class="wrap mvc-classic-hub-wrap" style="max-width:1400px; margin-top:16px;">';
    mvc_render_sanctioned_hub_inner(true);
    echo '</div>';
}

function mvc_render_classic_institutional_data_page() {
    echo '<div id="mvcClassicInstDataApp" class="wrap mvc-classic-hub-wrap" style="max-width:1400px; margin-top:16px;">';
    mvc_render_institutional_data_inner(true);
    echo '</div>';
}

/**
 * Enforce clean application body class for fullscreen takeover.
 */
add_filter('admin_body_class', 'mvc_command_center_admin_body_class');
function mvc_command_center_admin_body_class($classes) {
    if (isset($_GET['page']) && in_array($_GET['page'], array('mvc-command-center', 'mvcollege-command-center'), true)) {
        $classes .= ' mvc-command-center-active toplevel_page_mvc-command-center admin_page_mvc-command-center';
    }
    return $classes;
}

add_action('admin_enqueue_scripts', 'mvc_enqueue_command_center_assets');
function mvc_enqueue_command_center_assets($hook) {
    $is_cc = (strpos($hook, 'mvc-command-center') !== false || strpos($hook, 'mvcollege-command-center') !== false);
    $is_classic_hub = (strpos($hook, 'mvc-sanctioned-hub') !== false || strpos($hook, 'mvc-institutional-data') !== false);
    if (!$is_cc && !$is_classic_hub) {
        return;
    }

    // Enqueue native WP media modal for document & file attachments
    wp_enqueue_media();

    $assets_dir = dirname(__FILE__) . '/assets';
    $ver_css = file_exists($assets_dir . '/command-center.css') ? (string) filemtime($assets_dir . '/command-center.css') : '2.4.1';
    $ver_js  = file_exists($assets_dir . '/command-center.js') ? (string) filemtime($assets_dir . '/command-center.js') : '2.4.1';
    $ver_hub = file_exists($assets_dir . '/institutional-hubs.js') ? (string) filemtime($assets_dir . '/institutional-hubs.js') : '2.4.1';
    $base_url = get_stylesheet_directory_uri() . '/inc/admin/command-center/assets';

    // Google Fonts for 10/10 Executive Typography
    wp_enqueue_style(
        'mvc-cc-fonts',
        'https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );

    if ($is_cc) {
        wp_enqueue_style('mvc-command-center-css', $base_url . '/command-center.css', array('dashicons', 'mvc-cc-fonts'), $ver_css);
        wp_enqueue_script('mvc-command-center-js', $base_url . '/command-center.js', array('wp-api-fetch'), $ver_js, true);
        wp_enqueue_script('mvc-institutional-hubs-js', $base_url . '/institutional-hubs.js', array('wp-api-fetch', 'mvc-command-center-js'), $ver_hub, true);
        $localize_handle = 'mvc-command-center-js';
    } else {
        wp_enqueue_script('mvc-institutional-hubs-js', $base_url . '/institutional-hubs.js', array('wp-api-fetch'), $ver_hub, true);
        wp_register_style('mvc-classic-hub-style', false);
        wp_enqueue_style('mvc-classic-hub-style');
        wp_add_inline_style('mvc-classic-hub-style', '
            .mvc-classic-hub-wrap { --mvc-navy:#002147; --mvc-text:#0F172A; --mvc-text-muted:#64748B; font-family:"Plus Jakarta Sans",sans-serif; }
            .mvc-classic-hub-wrap .mvc-cc-header { display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px; margin-bottom:18px; background:#fff; padding:18px 22px; border:1px solid #E2E8F0; border-radius:12px; }
            .mvc-classic-hub-wrap .mvc-cc-heading { margin:0 0 4px; font-size:20px; font-weight:800; color:#002147; }
            .mvc-classic-hub-wrap .mvc-cc-desc { font-size:13px; color:#64748B; }
            .mvc-classic-hub-wrap .mvc-card { background:#fff; border:1px solid #E2E8F0; border-radius:12px; box-shadow:0 2px 8px rgba(15,23,42,0.04); }
            .mvc-classic-hub-wrap .mvc-metric-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:14px; }
            .mvc-classic-hub-wrap .mvc-metric-card { background:#fff; border:1px solid #E2E8F0; border-top:3px solid #002147; border-radius:10px; padding:14px 16px; }
            .mvc-classic-hub-wrap .mvc-metric-top { display:flex; justify-content:space-between; align-items:center; font-size:12px; font-weight:700; color:#64748B; margin-bottom:6px; }
            .mvc-classic-hub-wrap .mvc-metric-val { font-size:24px; font-weight:800; color:#002147; }
            .mvc-classic-hub-wrap .mvc-metric-foot { margin-top:6px; font-size:11.5px; color:#64748B; }
            .mvc-classic-hub-wrap .mvc-table { border-collapse:collapse; width:100%; font-size:12.5px; }
            .mvc-classic-hub-wrap .mvc-table th { background:#F8FAFC; color:#002147; font-weight:700; text-align:left; padding:9px 8px; border-bottom:1px solid #CBD5E1; }
            .mvc-classic-hub-wrap .mvc-table td { padding:7px 6px; border-bottom:1px solid #F1F5F9; vertical-align:middle; }
            .mvc-classic-hub-wrap .mvc-input { width:100%; box-sizing:border-box; border:1px solid #CBD5E1; border-radius:6px; padding:6px 8px; font-size:12.5px; background:#fff; }
            .mvc-classic-hub-wrap .mvc-btn { display:inline-flex; align-items:center; gap:5px; padding:8px 14px; border-radius:8px; font-size:12.5px; font-weight:700; cursor:pointer; border:1px solid transparent; }
            .mvc-classic-hub-wrap .mvc-btn-primary { background:#002147; color:#fff; border-color:#002147; }
            .mvc-classic-hub-wrap .mvc-btn-outline { background:#fff; color:#002147; border-color:#CBD5E1; }
            .mvc-classic-hub-wrap .mvc-btn-danger { background:#FEF2F2; color:#B91C1C; border-color:#FECACA; }
            .mvc-classic-hub-wrap .mvc-badge { display:inline-block; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700; background:#EFF6FF; color:#1D4ED8; }
        ');
        $localize_handle = 'mvc-institutional-hubs-js';
    }

    $current_user = wp_get_current_user();
    $user_role = !empty($current_user->roles) ? reset($current_user->roles) : 'staff';
    $dept_id = (int) get_user_meta($current_user->ID, 'mvc_dept_term_id', true);
    $dept_term = $dept_id ? get_term($dept_id, 'dept_link') : null;

    // Real-time CPT Counts for All CMS Options
    $post_counts = array(
        'notice'             => (int) (wp_count_posts('notice')->publish ?? 0),
        'tender'             => (int) (wp_count_posts('tender')->publish ?? 0),
        'slider'             => (int) (wp_count_posts('slider')->publish ?? 0),
        'leadership'         => (int) (wp_count_posts('leadership')->publish ?? 0),
        'calendar_milestone' => (int) (wp_count_posts('calendar_milestone')->publish ?? 0),
        'calendar_gazette'   => (int) (wp_count_posts('calendar_gazette')->publish ?? 0),
        'faculty'            => (int) (wp_count_posts('faculty')->publish ?? 0),
        'department'         => (int) (wp_count_posts('department')->publish ?? 0),
        'event'              => (int) (wp_count_posts('event')->publish ?? 0),
        'press_media'        => (int) ((wp_count_posts('press-media')->publish ?? 0) ?: (wp_count_posts('press_media')->publish ?? 0)),
        'press-media'        => (int) ((wp_count_posts('press-media')->publish ?? 0) ?: (wp_count_posts('press_media')->publish ?? 0)),
        'gallery-cat'        => (int) (wp_count_posts('gallery-cat')->publish ?? 0),
        'video'              => (int) (wp_count_posts('video')->publish ?? 0),
        'testimonial'        => (int) (wp_count_posts('testimonial')->publish ?? 0),
        'study_material'     => (int) (wp_count_posts('study_material')->publish ?? 0),
        'syllabus'           => (int) (wp_count_posts('syllabus')->publish ?? 0),
        'outcome'            => (int) (wp_count_posts('outcome')->publish ?? 0),
        'research'           => (int) (wp_count_posts('research')->publish ?? 0),
        'committee'          => (int) (wp_count_posts('committee')->publish ?? 0),
        'staff_member'       => (int) (wp_count_posts('staff_member')->publish ?? 0),
        'page'               => (int) (wp_count_posts('page')->publish ?? 0),
        'post'               => (int) (wp_count_posts('post')->publish ?? 0),
    );

    // Pending review count
    $pending_query = new WP_Query(array(
        'post_status'    => 'pending',
        'post_type'      => array('notice', 'event', 'tender', 'faculty', 'study_material', 'syllabus', 'outcome', 'research', 'department'),
        'posts_per_page' => 1,
        'fields'         => 'ids'
    ));
    $pending_reviews_count = (int) $pending_query->found_posts;

    // Active grievances
    $grievance_query = new WP_Query(array(
        'post_type'      => 'grievance',
        'post_status'    => array('logged', 'in-review', 'publish', 'draft'),
        'posts_per_page' => 1,
        'fields'         => 'ids'
    ));
    $active_grievances_count = (int) $grievance_query->found_posts;

    // Pending scholar accounts
    $pending_users = get_users(array(
        'meta_key'   => 'mvc_account_status',
        'meta_value' => 'pending',
        'fields'     => 'ID'
    ));
    $pending_accounts_count = is_array($pending_users) ? count($pending_users) : 0;

    wp_localize_script($localize_handle, 'MVC_DATA', array(
        'root'        => esc_url_raw(rest_url()),
        'nonce'       => wp_create_nonce('wp_rest'),
        'user'        => array(
            'id'           => $current_user->ID,
            'name'         => $current_user->display_name,
            'login'        => $current_user->user_login,
            'role'         => $user_role,
            'dept_name'    => $dept_term ? $dept_term->name : '',
            'dept_term_id' => $dept_id,
        ),
        'counts'      => $post_counts,
        'notifications' => function_exists('mvc_get_role_notifications') ? mvc_get_role_notifications($current_user->ID) : array(),
        'metrics'     => array(
            'pending_reviews'   => $pending_reviews_count,
            'active_grievances' => $active_grievances_count,
            'pending_accounts'  => $pending_accounts_count,
        ),
        'urls'        => array(
            'notices_all'       => admin_url('edit.php?post_type=notice'),
            'notices_add'       => admin_url('post-new.php?post_type=notice'),
            'notices_cats'      => admin_url('edit-tags.php?taxonomy=notice_category&post_type=notice'),
            'sliders_all'       => admin_url('edit.php?post_type=slider'),
            'sliders_add'       => admin_url('post-new.php?post_type=slider'),
            'leadership_all'    => admin_url('edit.php?post_type=leadership'),
            'leadership_add'    => admin_url('post-new.php?post_type=leadership'),
            'milestones_all'    => admin_url('edit.php?post_type=calendar_milestone'),
            'milestones_add'    => admin_url('post-new.php?post_type=calendar_milestone'),
            'gazettes_all'      => admin_url('edit.php?post_type=calendar_gazette'),
            'gazettes_add'      => admin_url('post-new.php?post_type=calendar_gazette'),
            'faculty_all'       => admin_url('edit.php?post_type=faculty'),
            'faculty_add'       => admin_url('post-new.php?post_type=faculty'),
            'departments_all'   => admin_url('edit.php?post_type=department'),
            'departments_add'   => admin_url('post-new.php?post_type=department'),
            'events_all'        => admin_url('edit.php?post_type=event'),
            'events_add'        => admin_url('post-new.php?post_type=event'),
            'tenders_all'       => admin_url('edit.php?post_type=tender'),
            'tenders_add'       => admin_url('post-new.php?post_type=tender'),
            'tenders_cats'      => admin_url('edit-tags.php?taxonomy=tender_category&post_type=tender'),
            'press_all'         => admin_url('edit.php?post_type=press-media'),
            'press_add'         => admin_url('post-new.php?post_type=press-media'),
            'pages_all'         => admin_url('edit.php?post_type=page'),
            'pages_add'         => admin_url('post-new.php?post_type=page'),
            'posts_all'         => admin_url('edit.php'),
            'posts_add'         => admin_url('post-new.php'),
            'media_all'         => admin_url('upload.php'),
            'media_add'         => admin_url('media-new.php'),
            'galleries_all'     => admin_url('edit.php?post_type=gallery-cat'),
            'videos_all'        => admin_url('edit.php?post_type=video'),
            'testimonials_all'  => admin_url('edit.php?post_type=testimonial'),
            'study_all'         => admin_url('edit.php?post_type=study_material'),
            'study_add'         => admin_url('post-new.php?post_type=study_material'),
            'syllabi_all'       => admin_url('edit.php?post_type=syllabus'),
            'syllabi_add'       => admin_url('post-new.php?post_type=syllabus'),
            'outcomes_all'      => admin_url('edit.php?post_type=outcome'),
            'outcomes_add'      => admin_url('post-new.php?post_type=outcome'),
            'research_all'      => admin_url('edit.php?post_type=research'),
            'research_add'      => admin_url('post-new.php?post_type=research'),
            'committees_all'    => admin_url('edit.php?post_type=committee'),
            'committees_add'    => admin_url('post-new.php?post_type=committee'),
            'staff_all'         => admin_url('edit.php?post_type=staff_member'),
            'staff_add'         => admin_url('post-new.php?post_type=staff_member'),
            'users_all'         => admin_url('users.php'),
            'users_add'         => admin_url('user-new.php'),
            'global_settings'   => admin_url('admin.php?page=college-global-settings'),
            'naac_suite'        => admin_url('admin.php?page=mvc-naac-suite'),
            'profile'           => admin_url('profile.php'),
            'portal'            => home_url('/portal/'),
            'site'              => home_url('/'),
            'logout'            => wp_logout_url(home_url('/login/')),
            'legacy'            => wp_nonce_url(admin_url('index.php?mvc_toggle_mode=legacy'), 'mvc_toggle_mode_nonce'),
        ),
        'admin_url'   => admin_url(),
        'site_url'    => home_url(),
        'ajax_url'    => admin_url('admin-ajax.php'),
        'admin_nonce' => wp_create_nonce('mvc_admin_nonce'),
        'smtp_preset' => array(
            'host'       => function_exists('mvc_get_global_setting') ? mvc_get_global_setting('smtp_host') : 'smtp.zoho.in',
            'port'       => function_exists('mvc_get_global_setting') ? (string) mvc_get_global_setting('smtp_port') : '587',
            'encryption' => function_exists('mvc_get_global_setting') ? mvc_get_global_setting('smtp_encryption') : 'tls',
            'email'      => function_exists('mvc_get_global_setting') ? mvc_get_global_setting('principal_email') : get_option('admin_email'),
            'name'       => function_exists('mvc_get_global_setting') ? mvc_get_global_setting('college_short_name') : get_bloginfo('name'),
        ),
    ));
}

function mvc_render_command_center_shell() {
    require_once dirname(__FILE__) . '/shell.php';
}

/**
 * Live SMTP Deliverability Test Dispatcher
 */
add_action('wp_ajax_mvc_admin_send_test_email', 'mvc_ajax_handle_admin_test_email');
function mvc_ajax_handle_admin_test_email() {
    check_ajax_referer('mvc_admin_nonce', 'security');

    if (!current_user_can('manage_options') && !current_user_can('mvc_access_admin')) {
        wp_send_json_error(array('message' => 'Unauthorized request.'));
    }

    $email = isset($_POST['recipient']) ? sanitize_email($_POST['recipient']) : '';
    if (!is_email($email)) {
        wp_send_json_error(array('message' => 'Please enter a valid recipient email address.'));
    }

    $college_name = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('college_name') : get_bloginfo('name');
    $short_name   = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('college_short_name', $college_name) : $college_name;
    $estd_year    = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('estd_year') : '';
    $smtp_cfg     = function_exists('mvc_get_centralized_smtp_config') ? mvc_get_centralized_smtp_config() : array();
    $from_email   = !empty($smtp_cfg['from_email']) ? $smtp_cfg['from_email'] : get_option('admin_email');
    $smtp_host    = !empty($smtp_cfg['host']) ? $smtp_cfg['host'] . ':' . ($smtp_cfg['port'] ?? 587) : '';
    $subject      = sprintf('⚡ [%s] Outgoing SMTP Deliverability Test Successful', $short_name);

    $message = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <style>
            body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background-color: #F8FAFC; margin: 0; padding: 24px; color: #1E293B; }
            .box { max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 10px; border: 1px solid #E2E8F0; overflow: hidden; box-shadow: 0 4px 14px rgba(0,33,71,0.06); }
            .hdr { background: linear-gradient(135deg, #002147 0%, #800000 100%); padding: 24px; text-align: center; color: #ffffff; }
            .cnt { padding: 28px 24px; }
            .badge { display: inline-block; background: #DCFCE7; color: #166534; font-weight: 800; font-size: 13px; padding: 6px 14px; border-radius: 20px; margin-bottom: 16px; border: 1px solid #86EFAC; }
            .meta { background: #F1F5F9; border-radius: 6px; padding: 14px; font-size: 12.5px; color: #475569; line-height: 1.6; margin-top: 20px; }
            .ftr { background: #F8FAFC; padding: 14px; text-align: center; font-size: 12px; color: #94A3B8; border-top: 1px solid #E2E8F0; }
        </style>
    </head>
    <body>
        <div class="box">
            <div class="hdr">
                <h2 style="margin:0; font-size:20px; font-weight:800;">🏛️ ' . esc_html($college_name) . '</h2>
                <p style="margin:4px 0 0; font-size:12px; color:#D4AF37;">Institutional Operations Command Center</p>
            </div>
            <div class="cnt">
                <div class="badge">✓ OUTGOING SMTP PIPELINE OPERATIONAL</div>
                <h3 style="margin:0 0 10px 0; color:#002147; font-size:17px;">Email Transport Verification Confirmed</h3>
                <p style="font-size:14px; color:#475569; line-height:1.5; margin:0 0 16px 0;">
                    This transmission confirms that your collegiate Zoho SMTP gateway is communicating properly with the mail server.
                    Transactional messages (One-Time Password codes, student grievance resolution notices, backup alerts, and admissions alerts) are delivering normally.
                </p>
                <div class="meta">
                    <strong>Transmission Details:</strong><br>
                    &bull; Sender Identity: <code>' . esc_html($from_email) . '</code><br>
                    &bull; Recipient Destination: <code>' . esc_html($email) . '</code><br>
                    &bull; Outgoing SMTP Gateway: <code>' . esc_html($smtp_host) . '</code><br>
                    &bull; Timestamp: <code>' . current_time('mysql') . ' (IST)</code>
                </div>
            </div>
            <div class="ftr">
                ' . esc_html($college_name) . ($estd_year ? ' &bull; Estd. ' . esc_html($estd_year) : '') . '
            </div>
        </div>
    </body>
    </html>';

    $headers = array('Content-Type: text/html; charset=UTF-8');
    $via_fallback = false;
    $sent = false;

    while (ob_get_level() > 0) {
        @ob_end_clean();
    }
    ob_start();
    try {
        $sent = wp_mail($email, $subject, $message, $headers);
    } catch (\Throwable $e) {
        $sent = false;
    }

    if (!$sent && function_exists('mvc_send_smtp_fallback_email')) {
        $sent = mvc_send_smtp_fallback_email($email, $subject, $message);
        $via_fallback = true;
    }
    @ob_end_clean();

    if ($sent) {
        if (function_exists('mvc_record_wp_mail_succeeded')) {
            mvc_record_wp_mail_succeeded(array('to' => array($email), 'subject' => $subject));
        }
        $provider_label = $via_fallback ? ' via Zoho SMTP Fallback (' . esc_html($from_email) . ')' : ' via ' . esc_html($from_email) . ' (' . esc_html($smtp_host) . ')';
        wp_send_json_success(array(
            'message' => '✓ Live test email dispatched successfully to ' . esc_html($email) . $provider_label . '!'
        ));
    } else {
        $last_err = get_option('mvc_last_smtp_error', '');
        wp_send_json_error(array(
            'message' => 'Failed to dispatch email.' . ($last_err ? ' Detail: ' . esc_html($last_err) : ' Please verify Zoho SMTP host, port, username, and App Password above.')
        ));
    }
}

