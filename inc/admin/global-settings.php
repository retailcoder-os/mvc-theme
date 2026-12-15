<?php
/**
 * Maharshi Vishwamitra Mahavidyalaya (M.V. College, Buxar)
 * Institutional Global Settings & Configuration Suite
 *
 * Manages institutional identity, campus directory contacts, outgoing Zoho SMTP,
 * canonical domain routing, and site availability / maintenance controls across
 * /wp-admin/admin.php?page=college-global-settings.
 *
 * Synchronizes values across mvc_global_settings, mvc_{key}, and options_{key}.
 *
 * @package Astra_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. Register Global Settings Admin Menu
 */
function mvc_register_global_settings_menu() {
    global $admin_page_hooks;

    if (empty($admin_page_hooks['college-global-settings'])) {
        add_menu_page(
            __('College Global Settings', 'mvc-child'),
            __('Global Settings', 'mvc-child'),
            'edit_posts',
            'college-global-settings',
            'mvc_render_global_settings_page',
            'dashicons-admin-site-alt3',
            30
        );

        add_submenu_page(
            'college-global-settings',
            __('College Global Settings', 'mvc-child'),
            __('Institutional Settings', 'mvc-child'),
            'edit_posts',
            'college-global-settings',
            'mvc_render_global_settings_page'
        );
    }
}
add_action('admin_menu', 'mvc_register_global_settings_menu', 10);

/**
 * 2. Handle Settings Save Action
 */
function mvc_handle_global_settings_save() {
    if (!isset($_POST['mvc_save_global_settings'])) {
        return;
    }

    if (!current_user_can('edit_posts') && !current_user_can('manage_options')) {
        wp_die(__('You do not have permission to modify college settings.', 'mvc-child'));
    }

    check_admin_referer('mvc_save_global_settings_action', 'mvc_global_settings_nonce');
    $can_manage_infra = current_user_can('manage_options') || current_user_can('mvc_manage_settings');
    $infrastructure_fields = array(
        'canonical_site_url',
        'production_site_url',
        'maintenance_notice_title',
        'maintenance_notice_message',
    );

    $text_fields = array(
        'college_name'               => 'sanitize_text_field',
        'college_short_name'         => 'sanitize_text_field',
        'college_name_hi'            => 'sanitize_text_field',
        'college_tagline'            => 'sanitize_text_field',
        'estd_year'                  => 'sanitize_text_field',
        'founding_date'              => 'sanitize_text_field',
        'aishe_code'                 => 'sanitize_text_field',
        'accreditation_text'         => 'sanitize_text_field',
        'parent_university'          => 'sanitize_text_field',
        'parent_university_url'      => 'esc_url_raw',
        'college_logo_url'           => 'esc_url_raw',
        'campus_address'             => 'sanitize_textarea_field',
        'street_address'             => 'sanitize_text_field',
        'city'                       => 'sanitize_text_field',
        'state'                      => 'sanitize_text_field',
        'postal_code'                => 'sanitize_text_field',
        'geo_lat'                    => 'sanitize_text_field',
        'geo_lng'                    => 'sanitize_text_field',
        'office_hours'               => 'sanitize_text_field',
        'counter_hours'              => 'sanitize_text_field',
        'default_event_venue'        => 'sanitize_text_field',
        'contact_phone'              => 'sanitize_text_field',
        'college_phone'              => 'sanitize_text_field',
        'alt_phone'                  => 'sanitize_text_field',
        'principal_phone'            => 'sanitize_text_field',
        'anti_ragging_phone'         => 'sanitize_text_field',
        'college_email'              => 'sanitize_email',
        'contact_email'              => 'sanitize_email',
        'principal_email'            => 'sanitize_email',
        'admission_email'            => 'sanitize_email',
        'examination_email'          => 'sanitize_email',
        'library_email'              => 'sanitize_email',
        'accounts_email'             => 'sanitize_email',
        'grievance_email'            => 'sanitize_email',
        'antiragging_email'          => 'sanitize_email',
        'icc_email'                  => 'sanitize_email',
        'pio_email'                  => 'sanitize_email',
        'proctor_email'              => 'sanitize_email',
        'studentrep_email'           => 'sanitize_email',
        'alumni_email'               => 'sanitize_email',
        'fb_url'                     => 'esc_url_raw',
        'tw_url'                     => 'esc_url_raw',
        'ig_url'                     => 'esc_url_raw',
        'yt_url'                     => 'esc_url_raw',
        'li_url'                     => 'esc_url_raw',
        'designed_by_name'           => 'sanitize_text_field',
        'designed_by_url'            => 'esc_url_raw',
        'managed_by_name'            => 'sanitize_text_field',
        'managed_by_url'             => 'esc_url_raw',
        'grievance_form_id'          => 'absint',
        'alumni_form_id'             => 'absint',
        'grievance_sla_days'         => 'absint',
        'canonical_site_url'         => 'esc_url_raw',
        'production_site_url'        => 'esc_url_raw',
        'maintenance_notice_title'   => 'sanitize_text_field',
        'maintenance_notice_message' => 'sanitize_textarea_field',
    );

    $settings = get_option('mvc_global_settings', array());
    if (!is_array($settings)) {
        $settings = array();
    }

    foreach ($text_fields as $field_key => $sanitizer) {
        if (!$can_manage_infra && in_array($field_key, $infrastructure_fields, true)) {
            continue;
        }

        if (isset($_POST[$field_key])) {
            $raw_val   = wp_unslash($_POST[$field_key]);
            $clean_val = call_user_func($sanitizer, $raw_val);
            if ($field_key === 'grievance_sla_days') {
                $clean_val = min(365, max(1, (int) $clean_val));
            }
            $settings[$field_key] = $clean_val;

            update_option('options_' . $field_key, $clean_val);
            update_option('mvc_' . $field_key, $clean_val);
        }
    }

    if (isset($settings['grievance_sla_days'])) {
        $workflow_settings = get_option('mvc_settings', array());
        if (!is_array($workflow_settings)) {
            $workflow_settings = array();
        }
        $workflow_settings['sla_days'] = min(365, max(1, (int) $settings['grievance_sla_days']));
        update_option('mvc_settings', $workflow_settings);

        if (function_exists('update_field')) {
            update_field('grievance_sla_days', $workflow_settings['sla_days'], 'option');
        }
    }

    $notice_enabled = !empty($_POST['static_information_notice_enabled']) ? 1 : 0;
    $settings['static_information_notice_enabled'] = $notice_enabled;
    update_option('options_static_information_notice_enabled', $notice_enabled);
    update_option('mvc_static_information_notice_enabled', $notice_enabled);

    if (isset($settings['campus_address'])) {
        $settings['college_address'] = $settings['campus_address'];
        update_option('mvc_college_address', $settings['campus_address']);
    }

    // Maintenance Mode & Zoho SMTP are infrastructure controls (manage_options / mvc_manage_settings)
    if (current_user_can('manage_options') || current_user_can('mvc_manage_settings')) {
        $maint_enabled = !empty($_POST['maintenance_mode_enabled']) ? 1 : 0;
        $settings['maintenance_mode_enabled'] = $maint_enabled;
        update_option('options_maintenance_mode_enabled', $maint_enabled);
        update_option('mvc_maintenance_mode_enabled', $maint_enabled);

        if (function_exists('mvc_set_maintenance_mode')) {
            mvc_set_maintenance_mode((bool) $maint_enabled, array(
                'notice_title'   => $settings['maintenance_notice_title'] ?? '',
                'notice_message' => $settings['maintenance_notice_message'] ?? '',
            ));
        }

        if (function_exists('mvc_save_smtp_settings') && isset($_POST['mvc_smtp_host'])) {
            mvc_save_smtp_settings(array(
                'enabled'    => !empty($_POST['mvc_smtp_enabled']),
                'mode'       => isset($_POST['mvc_smtp_mode']) ? wp_unslash($_POST['mvc_smtp_mode']) : 'smtp',
                'host'       => wp_unslash($_POST['mvc_smtp_host']),
                'port'       => isset($_POST['mvc_smtp_port']) ? (int) $_POST['mvc_smtp_port'] : 587,
                'encryption' => isset($_POST['mvc_smtp_encryption']) ? wp_unslash($_POST['mvc_smtp_encryption']) : 'tls',
                'username'   => isset($_POST['mvc_smtp_username']) ? wp_unslash($_POST['mvc_smtp_username']) : '',
                'password'   => isset($_POST['mvc_smtp_password']) ? wp_unslash($_POST['mvc_smtp_password']) : '',
                'from_email' => isset($_POST['mvc_smtp_from_email']) ? wp_unslash($_POST['mvc_smtp_from_email']) : '',
                'from_name'  => isset($_POST['mvc_smtp_from_name']) ? wp_unslash($_POST['mvc_smtp_from_name']) : '',
                'reply_to'   => isset($_POST['mvc_smtp_reply_to']) ? wp_unslash($_POST['mvc_smtp_reply_to']) : '',
                'force_from' => !empty($_POST['mvc_smtp_force_from']),
            ));
        }
    }

    update_option('mvc_global_settings', $settings);

    if (function_exists('mvc_audit')) {
        mvc_audit('global_settings_updated', 'settings', 0, array(
            'updated_by' => wp_get_current_user()->user_login,
            'time'       => current_time('mysql'),
        ));
    }

    $redirect_url = add_query_arg(array('page' => 'college-global-settings', 'updated' => '1'), admin_url('admin.php'));
    wp_safe_redirect($redirect_url);
    exit;
}
add_action('admin_init', 'mvc_handle_global_settings_save');

/**
 * 2B. Inline AJAX Test Email Dispatch for Outgoing Mail Gateway
 */
function mvc_ajax_gs_test_smtp() {
    if (!current_user_can('manage_options') && !current_user_can('mvc_manage_settings')) {
        wp_send_json_error(array('message' => __('Insufficient permissions to run mail diagnostics.', 'mvc-child')), 403);
    }

    check_ajax_referer('mvc_gs_test_smtp_nonce', 'nonce');

    $to = isset($_POST['to']) ? sanitize_email(wp_unslash($_POST['to'])) : '';
    if (empty($to) || !is_email($to)) {
        wp_send_json_error(array('message' => __('Please enter a valid recipient email address.', 'mvc-child')), 400);
    }

    $site_name = function_exists('mvc_get_global_setting')
        ? mvc_get_global_setting('college_name', get_bloginfo('name'))
        : get_bloginfo('name');

    $subject = sprintf('[%s] SMTP Mail Gateway Verification', $site_name);
    $body    = sprintf(
        "This is an automated verification email from the College Global Settings portal (%s).\n\nTimestamp (UTC): %s\nStatus: Outgoing SMTP transport is active and accepting messages.",
        home_url('/'),
        gmdate('Y-m-d H:i:s')
    );

    $captured_error = '';
    $capture_cb = function($wp_error) use (&$captured_error) {
        if (is_wp_error($wp_error)) {
            $captured_error = $wp_error->get_error_message();
        }
    };

    // Guard against stray PHP warnings or PHPMailer debug output corrupting JSON
    while (ob_get_level() > 0) {
        @ob_end_clean();
    }
    ob_start();
    add_action('wp_mail_failed', $capture_cb);
    $sent = wp_mail($to, $subject, $body);
    remove_action('wp_mail_failed', $capture_cb);
    @ob_end_clean();

    if (!$sent) {
        $fallback_err = get_option('mvc_last_smtp_error', '');
        $err_msg      = $captured_error ?: ($fallback_err ?: __('Mail delivery failed. Verify SMTP host, port, and App Password.', 'mvc-child'));
        wp_send_json_error(array('message' => $err_msg), 500);
    }

    if (function_exists('mvc_record_wp_mail_succeeded')) {
        mvc_record_wp_mail_succeeded(array('to' => array($to), 'subject' => $subject));
    }

    wp_send_json_success(array(
        'message'      => sprintf(__('Verification email dispatched to %s.', 'mvc-child'), $to),
        'last_success' => get_option('mvc_last_smtp_success', ''),
    ));
}
add_action('wp_ajax_mvc_gs_test_smtp', 'mvc_ajax_gs_test_smtp');

/**
 * 3. Render Institutional Global Settings Page
 */
function mvc_render_global_settings_page() {
    if (!current_user_can('edit_posts') && !current_user_can('manage_options')) {
        wp_die(__('You do not have permission to access College Global Settings.', 'mvc-child'));
    }

    $is_saved        = !empty($_GET['updated']) && $_GET['updated'] === '1';
    $can_manage_infra = current_user_can('manage_options') || current_user_can('mvc_manage_settings');

    $val = function($key, $default = '') {
        if (function_exists('mvc_get_global_setting')) {
            return mvc_get_global_setting($key, $default);
        }
        $settings = get_option('mvc_global_settings', array());
        if (is_array($settings) && isset($settings[$key])) {
            return $settings[$key];
        }
        return get_option('mvc_' . $key, get_option('options_' . $key, $default));
    };

    $maint_enabled = (bool) $val('maintenance_mode_enabled', false);
    $information_notice_enabled = (bool) $val('static_information_notice_enabled', false);

    $smtp_diag = function_exists('mvc_get_smtp_diagnostics') ? mvc_get_smtp_diagnostics() : array(
        'enabled'         => true,
        'mode'            => 'smtp',
        'host'            => 'smtp.zoho.in',
        'port'            => 587,
        'encryption'      => 'tls',
        'username'        => '',
        'has_password'    => false,
        'password_source' => 'missing',
        'from_email'      => '',
        'from_name'       => 'M.V. College, Buxar',
        'reply_to'        => get_option('admin_email'),
        'force_from'      => true,
        'last_error'      => '',
        'last_success'    => '',
    );

    $smtp_active = !empty($smtp_diag['enabled']);
    $test_nonce  = wp_create_nonce('mvc_gs_test_smtp_nonce');
    $current_user_email = wp_get_current_user() ? wp_get_current_user()->user_email : '';
    ?>
    <div class="wrap mvc-gs-wrap">
        <style>
            :root {
                --mvc-gs-navy: #002147;
                --mvc-gs-navy-dark: #001229;
                --mvc-gs-gold: #d4af37;
                --mvc-gs-maroon: #800000;
                --mvc-gs-bg: #f8fafc;
                --mvc-gs-border: #e2e8f0;
                --mvc-gs-text: #0f172a;
                --mvc-gs-muted: #475569;
                --mvc-gs-subtle: #64748b;
            }

            .mvc-gs-wrap {
                font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                margin: 20px 20px 48px 2px;
                color: var(--mvc-gs-text);
                max-width: 1220px;
            }

            .mvc-gs-header {
                background: linear-gradient(135deg, var(--mvc-gs-navy-dark) 0%, var(--mvc-gs-navy) 70%, #0a3466 100%);
                color: #ffffff;
                padding: 24px 28px;
                border-radius: 12px;
                margin-bottom: 16px;
                box-shadow: 0 8px 24px rgba(0, 33, 71, 0.12);
                border-left: 5px solid var(--mvc-gs-gold);
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 16px;
            }

            .mvc-gs-title-area h1 {
                color: #ffffff;
                font-size: 22px;
                font-weight: 800;
                margin: 0 0 4px;
                letter-spacing: -0.25px;
            }

            .mvc-gs-title-area p {
                color: #cbd5e1;
                font-size: 13px;
                margin: 0;
                line-height: 1.5;
            }

            .mvc-gs-quick-links {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }

            .mvc-gs-quick-btn {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 8px 13px;
                border-radius: 6px;
                font-size: 12px;
                font-weight: 600;
                text-decoration: none;
                transition: all 0.15s ease;
                border: 1px solid rgba(255, 255, 255, 0.22);
                color: #ffffff;
                background: rgba(255, 255, 255, 0.08);
            }

            .mvc-gs-quick-btn:hover,
            .mvc-gs-quick-btn:focus {
                background: var(--mvc-gs-gold);
                color: var(--mvc-gs-navy-dark);
                border-color: var(--mvc-gs-gold);
                box-shadow: none;
            }

            .mvc-gs-nav {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
                padding: 10px 14px;
                background: #ffffff;
                border: 1px solid var(--mvc-gs-border);
                border-radius: 10px;
                margin-bottom: 20px;
                box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            }

            .mvc-gs-nav a {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 6px 12px;
                border-radius: 6px;
                font-size: 12.5px;
                font-weight: 600;
                color: var(--mvc-gs-muted);
                text-decoration: none;
                background: var(--mvc-gs-bg);
                border: 1px solid transparent;
                transition: all 0.15s ease;
            }

            .mvc-gs-nav a:hover {
                color: var(--mvc-gs-navy);
                border-color: #cbd5e1;
                background: #f1f5f9;
            }

            .mvc-gs-nav-num {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 18px;
                height: 18px;
                border-radius: 4px;
                background: var(--mvc-gs-navy);
                color: #ffffff;
                font-size: 10.5px;
                font-weight: 700;
            }

            .mvc-gs-alert-success {
                background: #f0fdf4;
                border: 1px solid #86efac;
                color: #166534;
                padding: 12px 18px;
                border-radius: 8px;
                margin-bottom: 20px;
                font-size: 13.5px;
                font-weight: 600;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .mvc-gs-card {
                background: #ffffff;
                border: 1px solid var(--mvc-gs-border);
                border-radius: 12px;
                box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
                margin-bottom: 22px;
                overflow: hidden;
                scroll-margin-top: 48px;
            }

            .mvc-gs-card-header {
                padding: 15px 24px;
                background: #f8fafc;
                border-bottom: 1px solid var(--mvc-gs-border);
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 12px;
            }

            .mvc-gs-card-title-group {
                display: flex;
                flex-direction: column;
                gap: 2px;
            }

            .mvc-gs-card-header h2 {
                margin: 0;
                font-size: 15.5px;
                font-weight: 700;
                color: var(--mvc-gs-navy);
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .mvc-gs-sec-badge {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 2px 8px;
                border-radius: 5px;
                background: var(--mvc-gs-navy);
                color: #ffffff;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 0.4px;
            }

            .mvc-gs-card-subtitle {
                margin: 0;
                font-size: 12.5px;
                color: var(--mvc-gs-muted);
            }

            .mvc-gs-card-body {
                padding: 22px 24px;
            }

            .mvc-gs-subhead {
                font-size: 11.5px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.65px;
                color: var(--mvc-gs-subtle);
                margin: 0 0 14px;
                padding-bottom: 6px;
                border-bottom: 1px dashed var(--mvc-gs-border);
            }

            .mvc-gs-section-spacer {
                margin-top: 24px;
            }

            .mvc-gs-grid-2 {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
                gap: 16px 22px;
            }

            .mvc-gs-grid-3 {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                gap: 16px 20px;
            }

            .mvc-gs-field-group {
                margin-bottom: 0;
            }

            .mvc-gs-label {
                display: block;
                font-size: 13px;
                font-weight: 600;
                color: var(--mvc-gs-text);
                margin-bottom: 5px;
            }

            .mvc-gs-label .desc {
                display: block;
                font-weight: 400;
                color: var(--mvc-gs-subtle);
                font-size: 11.5px;
                margin-top: 2px;
                line-height: 1.4;
            }

            .mvc-gs-input,
            .mvc-gs-textarea,
            select.mvc-gs-input {
                width: 100%;
                max-width: 100%;
                box-sizing: border-box;
                padding: 9px 12px;
                font-size: 13.5px;
                line-height: 1.4;
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                background: #ffffff;
                color: var(--mvc-gs-text);
                outline: none;
                transition: border-color 0.15s, box-shadow 0.15s;
            }

            select.mvc-gs-input {
                height: 39px;
            }

            .mvc-gs-input:focus,
            .mvc-gs-textarea:focus,
            select.mvc-gs-input:focus {
                border-color: var(--mvc-gs-navy);
                box-shadow: 0 0 0 3px rgba(0, 33, 71, 0.1);
            }

            .mvc-gs-textarea {
                min-height: 92px;
                resize: vertical;
            }

            .mvc-gs-pill {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 4px 10px;
                border-radius: 999px;
                font-size: 11.5px;
                font-weight: 700;
            }

            .mvc-gs-pill-ok {
                background: #dcfce7;
                color: #166534;
                border: 1px solid #bbf7d0;
            }

            .mvc-gs-pill-muted {
                background: #f1f5f9;
                color: #475569;
                border: 1px solid #cbd5e1;
            }

            .mvc-gs-pill-warn {
                background: #fee2e2;
                color: #991b1b;
                border: 1px solid #fecaca;
            }

            .mvc-gs-switch-box {
                display: flex;
                align-items: flex-start;
                gap: 12px;
                background: #f8fafc;
                border: 1px solid var(--mvc-gs-border);
                padding: 15px 18px;
                border-radius: 8px;
                margin-bottom: 18px;
            }

            .mvc-gs-switch-box.is-enabled {
                background: #f0fdf4;
                border-color: #86efac;
            }

            .mvc-gs-switch-box.is-danger {
                background: #fef2f2;
                border-color: #fca5a5;
            }

            .mvc-gs-switch-box input[type="checkbox"] {
                width: 18px;
                height: 18px;
                margin-top: 2px;
                cursor: pointer;
                flex-shrink: 0;
            }

            .mvc-gs-switch-label {
                font-size: 13.5px;
                font-weight: 700;
                color: var(--mvc-gs-text);
                cursor: pointer;
                display: block;
            }

            .mvc-gs-switch-box.is-enabled .mvc-gs-switch-label {
                color: #166534;
            }

            .mvc-gs-switch-box.is-danger .mvc-gs-switch-label {
                color: #991b1b;
            }

            .mvc-gs-switch-desc {
                font-size: 12px;
                color: var(--mvc-gs-muted);
                margin-top: 3px;
                line-height: 1.45;
            }

            .mvc-gs-diag-bar {
                margin-top: 18px;
                padding: 14px 16px;
                border-radius: 8px;
                background: #f8fafc;
                border: 1px solid var(--mvc-gs-border);
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 14px;
            }

            .mvc-gs-test-row {
                display: flex;
                align-items: center;
                gap: 8px;
                flex-wrap: wrap;
            }

            .mvc-gs-footer-bar {
                position: sticky;
                bottom: 18px;
                background: #ffffff;
                border: 1px solid var(--mvc-gs-border);
                padding: 14px 22px;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 12px;
                box-shadow: 0 10px 28px rgba(0, 33, 71, 0.12);
                z-index: 99;
                margin-top: 24px;
            }

            .mvc-gs-save-btn {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: linear-gradient(135deg, var(--mvc-gs-navy) 0%, #0d3868 100%);
                color: #ffffff;
                font-size: 13.5px;
                font-weight: 700;
                padding: 11px 24px;
                border-radius: 6px;
                border: 1px solid var(--mvc-gs-gold);
                cursor: pointer;
                transition: all 0.15s ease;
                box-shadow: 0 4px 12px rgba(0, 33, 71, 0.18);
            }

            .mvc-gs-save-btn:hover {
                background: linear-gradient(135deg, var(--mvc-gs-maroon) 0%, #991b1b 100%);
                transform: translateY(-1px);
            }
        </style>

        <!-- Page Header -->
        <div class="mvc-gs-header">
            <div class="mvc-gs-title-area">
                <h1>College Global Settings</h1>
                <p>Manage the college’s details, contact information, email, domain, and site availability.</p>
            </div>
            <div class="mvc-gs-quick-links">
                <a href="<?php echo esc_url(admin_url('admin.php?page=mvc-command-center')); ?>" class="mvc-gs-quick-btn">Command Center</a>
                <?php if ($can_manage_infra): ?>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=mvc-command-center&section=backups')); ?>" class="mvc-gs-quick-btn">Backups &amp; Recovery</a>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=mvc-maintenance-mode')); ?>" class="mvc-gs-quick-btn">Maintenance Desk</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Section Jump Navigation -->
        <nav class="mvc-gs-nav" aria-label="<?php esc_attr_e('Settings Sections', 'mvc-child'); ?>">
            <a href="#sec-identity"><span class="mvc-gs-nav-num">1</span> Institution &amp; Campus</a>
            <a href="#sec-communications"><span class="mvc-gs-nav-num">2</span> Helplines &amp; Email Directory</a>
            <?php if ($can_manage_infra): ?>
                <a href="#mvc-smtp-settings"><span class="mvc-gs-nav-num">3</span> Outgoing Mail (Zoho SMTP)</a>
            <?php endif; ?>
            <a href="#sec-domains"><span class="mvc-gs-nav-num"><?php echo $can_manage_infra ? '4' : '3'; ?></span> Domain &amp; SEO Routing</a>
            <?php if ($can_manage_infra): ?>
                <a href="#sec-maintenance"><span class="mvc-gs-nav-num">5</span> Site Availability</a>
            <?php endif; ?>
        </nav>

        <?php if ($is_saved): ?>
            <div class="mvc-gs-alert-success">
                <span>All Global Settings have been saved and synchronized across the website.</span>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <?php wp_nonce_field('mvc_save_global_settings_action', 'mvc_global_settings_nonce'); ?>
            <input type="hidden" name="mvc_save_global_settings" value="1">

            <!-- SECTION 1: INSTITUTIONAL IDENTITY & CAMPUS OPERATIONS -->
            <div class="mvc-gs-card" id="sec-identity">
                <div class="mvc-gs-card-header">
                    <div class="mvc-gs-card-title-group">
                        <h2><span class="mvc-gs-sec-badge">01</span> Institutional Identity &amp; Campus Operations</h2>
                        <p class="mvc-gs-card-subtitle">Core college name, university affiliation, campus address, and office timings displayed in headers, footers, and public portals.</p>
                    </div>
                </div>
                <div class="mvc-gs-card-body">
                    <h3 class="mvc-gs-subhead">Official Institution Details</h3>
                    <div class="mvc-gs-grid-2">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="college_name">
                                Institution Name (English)
                                <span class="desc">Shown in site mastheads, circulars, and SEO title metadata.</span>
                            </label>
                            <input type="text" id="college_name" name="college_name" class="mvc-gs-input" value="<?php echo esc_attr($val('college_name')); ?>" required>
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="college_short_name">
                                Short / Header Display Name
                                <span class="desc">Compact name used in email subject lines and mobile headers.</span>
                            </label>
                            <input type="text" id="college_short_name" name="college_short_name" class="mvc-gs-input" value="<?php echo esc_attr($val('college_short_name')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="college_name_hi">
                                Institution Name (Hindi / Devanagari)
                                <span class="desc">Used in bilingual headers and statutory documents.</span>
                            </label>
                            <input type="text" id="college_name_hi" name="college_name_hi" class="mvc-gs-input" value="<?php echo esc_attr($val('college_name_hi')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="college_logo_url">
                                Institutional Logo URL (Override)
                                <span class="desc">Optional override URL for portal header, footer, and print banners.</span>
                            </label>
                            <input type="url" id="college_logo_url" name="college_logo_url" class="mvc-gs-input" value="<?php echo esc_attr($val('college_logo_url')); ?>" placeholder="Leave blank to use Front Page / Customizer logo">
                        </div>
                    </div>

                    <div class="mvc-gs-grid-2" style="margin-top: 16px;">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="college_tagline">
                                Affiliation &amp; Establishment Subtitle
                                <span class="desc">Constituent university status and founding year line.</span>
                            </label>
                            <input type="text" id="college_tagline" name="college_tagline" class="mvc-gs-input" value="<?php echo esc_attr($val('college_tagline')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="accreditation_text">
                                Accreditation &amp; Statutory Recognition Line
                                <span class="desc">Published in hero trust bar and Schema.org credentials.</span>
                            </label>
                            <input type="text" id="accreditation_text" name="accreditation_text" class="mvc-gs-input" value="<?php echo esc_attr($val('accreditation_text')); ?>">
                        </div>
                    </div>

                    <div class="mvc-gs-grid-3" style="margin-top: 16px;">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="aishe_code">AISHE Code</label>
                            <input type="text" id="aishe_code" name="aishe_code" class="mvc-gs-input" value="<?php echo esc_attr($val('aishe_code')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="estd_year">Establishment Year</label>
                            <input type="text" id="estd_year" name="estd_year" class="mvc-gs-input" value="<?php echo esc_attr($val('estd_year')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="founding_date">Founding Date (YYYY-MM-DD)</label>
                            <input type="text" id="founding_date" name="founding_date" class="mvc-gs-input" value="<?php echo esc_attr($val('founding_date')); ?>">
                        </div>
                    </div>

                    <div class="mvc-gs-grid-2" style="margin-top: 16px;">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="parent_university">Affiliating / Parent University</label>
                            <input type="text" id="parent_university" name="parent_university" class="mvc-gs-input" value="<?php echo esc_attr($val('parent_university')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="parent_university_url">Parent University Website URL</label>
                            <input type="url" id="parent_university_url" name="parent_university_url" class="mvc-gs-input" value="<?php echo esc_attr($val('parent_university_url')); ?>">
                        </div>
                    </div>

                    <h3 class="mvc-gs-subhead mvc-gs-section-spacer">Campus Location &amp; Working Hours</h3>
                    <div class="mvc-gs-grid-2">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="campus_address">
                                Campus Postal Address
                                <span class="desc">Official street address with district, state, and PIN code.</span>
                            </label>
                            <textarea id="campus_address" name="campus_address" class="mvc-gs-textarea"><?php echo esc_textarea($val('campus_address')); ?></textarea>
                        </div>

                        <div style="display:flex; flex-direction:column; gap:16px;">
                            <div class="mvc-gs-field-group">
                                <label class="mvc-gs-label" for="office_hours">
                                    Administrative Office Hours
                                    <span class="desc">Standard working hours for general college administration.</span>
                                </label>
                                <input type="text" id="office_hours" name="office_hours" class="mvc-gs-input" value="<?php echo esc_attr($val('office_hours')); ?>">
                            </div>

                            <div class="mvc-gs-field-group">
                                <label class="mvc-gs-label" for="counter_hours">
                                    Student Fee &amp; Certificate Counter Hours
                                    <span class="desc">Window for student fee collection, marksheets, and forms.</span>
                                </label>
                                <input type="text" id="counter_hours" name="counter_hours" class="mvc-gs-input" value="<?php echo esc_attr($val('counter_hours')); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="mvc-gs-grid-3" style="margin-top: 16px;">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="street_address">Street / Campus Locality (Schema)</label>
                            <input type="text" id="street_address" name="street_address" class="mvc-gs-input" value="<?php echo esc_attr($val('street_address')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="city">City / District</label>
                            <input type="text" id="city" name="city" class="mvc-gs-input" value="<?php echo esc_attr($val('city')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="state">State</label>
                            <input type="text" id="state" name="state" class="mvc-gs-input" value="<?php echo esc_attr($val('state')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="postal_code">Postal PIN Code</label>
                            <input type="text" id="postal_code" name="postal_code" class="mvc-gs-input" value="<?php echo esc_attr($val('postal_code')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="geo_lat">Campus Latitude</label>
                            <input type="text" id="geo_lat" name="geo_lat" class="mvc-gs-input" value="<?php echo esc_attr($val('geo_lat')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="geo_lng">Campus Longitude</label>
                            <input type="text" id="geo_lng" name="geo_lng" class="mvc-gs-input" value="<?php echo esc_attr($val('geo_lng')); ?>">
                        </div>
                    </div>

                    <div class="mvc-gs-field-group" style="margin-top: 16px;">
                        <label class="mvc-gs-label" for="default_event_venue">
                            Default Campus Event Venue
                            <span class="desc">Pre-filled default venue for campus events &amp; seminars when none is specified.</span>
                        </label>
                        <input type="text" id="default_event_venue" name="default_event_venue" class="mvc-gs-input" value="<?php echo esc_attr($val('default_event_venue')); ?>">
                    </div>
                </div>
            </div>

            <!-- SECTION 2: TELECOMMUNICATIONS & OFFICIAL EMAIL DIRECTORY -->
            <div class="mvc-gs-card" id="sec-communications">
                <div class="mvc-gs-card-header">
                    <div class="mvc-gs-card-title-group">
                        <h2><span class="mvc-gs-sec-badge">02</span> Campus Helplines &amp; Official Email Directory</h2>
                        <p class="mvc-gs-card-subtitle">Phone numbers and department email addresses published on the Contact Us page, Helpdesk Directory, and Statutory Cells.</p>
                    </div>
                </div>
                <div class="mvc-gs-card-body">
                    <h3 class="mvc-gs-subhead">Telephone &amp; Helpline Numbers</h3>
                    <div class="mvc-gs-grid-3">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="contact_phone">
                                Public Enquiry Helpline
                                <span class="desc">Primary phone number displayed on Contact Us and helpline widgets.</span>
                            </label>
                            <input type="text" id="contact_phone" name="contact_phone" class="mvc-gs-input" value="<?php echo esc_attr($val('contact_phone')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="college_phone">
                                Administrative Office Landline
                                <span class="desc">Main campus telephone listed in directory metadata and footer.</span>
                            </label>
                            <input type="text" id="college_phone" name="college_phone" class="mvc-gs-input" value="<?php echo esc_attr($val('college_phone')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="alt_phone">
                                Alternate / Urgent Helpline
                                <span class="desc">Secondary telephone number for urgent student assistance.</span>
                            </label>
                            <input type="text" id="alt_phone" name="alt_phone" class="mvc-gs-input" value="<?php echo esc_attr($val('alt_phone')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="principal_phone">
                                Principal's Secretariat Telephone
                                <span class="desc">Default telephone number displayed on the Principal's Desk.</span>
                            </label>
                            <input type="text" id="principal_phone" name="principal_phone" class="mvc-gs-input" value="<?php echo esc_attr($val('principal_phone')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="anti_ragging_phone">
                                Anti-Ragging Toll-Free Helpline
                                <span class="desc">National / UGC toll-free anti-ragging telephone number.</span>
                            </label>
                            <input type="text" id="anti_ragging_phone" name="anti_ragging_phone" class="mvc-gs-input" value="<?php echo esc_attr($val('anti_ragging_phone')); ?>">
                        </div>
                    </div>

                    <h3 class="mvc-gs-subhead mvc-gs-section-spacer">General, Academic &amp; Administrative Desks</h3>
                    <div class="mvc-gs-grid-2">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="college_email">
                                General Information Email
                                <span class="desc">Primary institutional address used across departments, committees, and structured metadata.</span>
                            </label>
                            <input type="email" id="college_email" name="college_email" class="mvc-gs-input" value="<?php echo esc_attr($val('college_email')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="contact_email">
                                Public Contact Us Email
                                <span class="desc">Displayed prominently on the Contact Us action card and campus inquiry links.</span>
                            </label>
                            <input type="email" id="contact_email" name="contact_email" class="mvc-gs-input" value="<?php echo esc_attr($val('contact_email')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="principal_email">
                                Principal's Secretariat Email
                                <span class="desc">Published on the Principal's Desk and administrative escalation notices.</span>
                            </label>
                            <input type="email" id="principal_email" name="principal_email" class="mvc-gs-input" value="<?php echo esc_attr($val('principal_email')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="admission_email">
                                Admission Cell (UG / PG Counselling)
                                <span class="desc">Listed on Admissions Helpdesk and prospective student portals.</span>
                            </label>
                            <input type="email" id="admission_email" name="admission_email" class="mvc-gs-input" value="<?php echo esc_attr($val('admission_email')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="examination_email">
                                Examination &amp; Marksheet Desk
                                <span class="desc">Student queries regarding exam forms, admit cards, and results.</span>
                            </label>
                            <input type="email" id="examination_email" name="examination_email" class="mvc-gs-input" value="<?php echo esc_attr($val('examination_email')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="accounts_email">
                                Accounts, Bursar &amp; Finance Wing
                                <span class="desc">Fee receipts, scholarships, and institutional accounts desk.</span>
                            </label>
                            <input type="email" id="accounts_email" name="accounts_email" class="mvc-gs-input" value="<?php echo esc_attr($val('accounts_email')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="library_email">
                                Central Library &amp; ONOS Desk
                                <span class="desc">Book bank, digital library access, and institutional journal support.</span>
                            </label>
                            <input type="email" id="library_email" name="library_email" class="mvc-gs-input" value="<?php echo esc_attr($val('library_email')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="alumni_email">
                                Alumni Relations Email
                                <span class="desc">Alumni association registration and outreach desk.</span>
                            </label>
                            <input type="email" id="alumni_email" name="alumni_email" class="mvc-gs-input" value="<?php echo esc_attr($val('alumni_email')); ?>">
                        </div>
                    </div>

                    <h3 class="mvc-gs-subhead mvc-gs-section-spacer">Statutory Cells &amp; Campus Vigilance Desks</h3>
                    <div class="mvc-gs-grid-2">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="grievance_email">
                                Student Grievance Redressal Cell
                                <span class="desc">Displayed on the Grievance Portal &amp; Helpdesk Directory.</span>
                            </label>
                            <input type="email" id="grievance_email" name="grievance_email" class="mvc-gs-input" value="<?php echo esc_attr($val('grievance_email')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="antiragging_email">
                                Anti-Ragging Committee &amp; Squad
                                <span class="desc">Primary convener email listed on the Anti-Ragging page.</span>
                            </label>
                            <input type="email" id="antiragging_email" name="antiragging_email" class="mvc-gs-input" value="<?php echo esc_attr($val('antiragging_email')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="icc_email">
                                Internal Complaints Committee (ICC / Women Cell)
                                <span class="desc">Statutory women's cell contact listed in Helpdesk Directory.</span>
                            </label>
                            <input type="email" id="icc_email" name="icc_email" class="mvc-gs-input" value="<?php echo esc_attr($val('icc_email')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="pio_email">
                                Right to Information (RTI / PIO Desk)
                                <span class="desc">Public Information Officer statutory desk email.</span>
                            </label>
                            <input type="email" id="pio_email" name="pio_email" class="mvc-gs-input" value="<?php echo esc_attr($val('pio_email')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="proctor_email">
                                Proctorial Board (Campus Vigilance)
                                <span class="desc">Vigilance squad email shown in Anti-Ragging roster.</span>
                            </label>
                            <input type="email" id="proctor_email" name="proctor_email" class="mvc-gs-input" value="<?php echo esc_attr($val('proctor_email')); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="studentrep_email">
                                Student Representative Monitor Desk
                                <span class="desc">Contact published for student monitors on the Anti-Ragging committee.</span>
                            </label>
                            <input type="email" id="studentrep_email" name="studentrep_email" class="mvc-gs-input" value="<?php echo esc_attr($val('studentrep_email')); ?>">
                        </div>
                    </div>

                    <h3 class="mvc-gs-subhead mvc-gs-section-spacer">Official Social Channels &amp; Portal Workflow Parameters</h3>
                    <div class="mvc-gs-grid-3">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="fb_url">Facebook Page URL</label>
                            <input type="url" id="fb_url" name="fb_url" class="mvc-gs-input" value="<?php echo esc_attr($val('fb_url')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="tw_url">X / Twitter Profile URL</label>
                            <input type="url" id="tw_url" name="tw_url" class="mvc-gs-input" value="<?php echo esc_attr($val('tw_url')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="ig_url">Instagram Profile URL</label>
                            <input type="url" id="ig_url" name="ig_url" class="mvc-gs-input" value="<?php echo esc_attr($val('ig_url')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="yt_url">YouTube Channel URL</label>
                            <input type="url" id="yt_url" name="yt_url" class="mvc-gs-input" value="<?php echo esc_attr($val('yt_url')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="li_url">LinkedIn Institution URL</label>
                            <input type="url" id="li_url" name="li_url" class="mvc-gs-input" value="<?php echo esc_attr($val('li_url')); ?>">
                        </div>
                    </div>

                    <div class="mvc-gs-grid-3" style="margin-top: 16px;">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="grievance_form_id">WPForms Grievance Form ID</label>
                            <input type="number" id="grievance_form_id" name="grievance_form_id" class="mvc-gs-input" value="<?php echo esc_attr($val('grievance_form_id')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="alumni_form_id">WPForms Alumni Form ID</label>
                            <input type="number" id="alumni_form_id" name="alumni_form_id" class="mvc-gs-input" value="<?php echo esc_attr($val('alumni_form_id')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="grievance_sla_days">Grievance SLA Window (Days)</label>
                            <input type="number" id="grievance_sla_days" name="grievance_sla_days" class="mvc-gs-input" value="<?php echo esc_attr($val('grievance_sla_days')); ?>" min="1" max="365">
                        </div>
                    </div>

                    <div class="mvc-gs-grid-2" style="margin-top: 16px;">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="designed_by_name">Footer Technical Partner Name</label>
                            <input type="text" id="designed_by_name" name="designed_by_name" class="mvc-gs-input" value="<?php echo esc_attr($val('designed_by_name')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="designed_by_url">Footer Technical Partner URL</label>
                            <input type="url" id="designed_by_url" name="designed_by_url" class="mvc-gs-input" value="<?php echo esc_attr($val('designed_by_url')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="managed_by_name">Hosting / Operations Partner Name</label>
                            <input type="text" id="managed_by_name" name="managed_by_name" class="mvc-gs-input" value="<?php echo esc_attr($val('managed_by_name')); ?>">
                        </div>
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="managed_by_url">Hosting / Operations Partner URL</label>
                            <input type="url" id="managed_by_url" name="managed_by_url" class="mvc-gs-input" value="<?php echo esc_attr($val('managed_by_url')); ?>">
                        </div>
                    </div>

                    <h3 class="mvc-gs-subhead mvc-gs-section-spacer">Public Information Notice</h3>
                    <div class="mvc-gs-switch-box <?php echo $information_notice_enabled ? 'is-enabled' : ''; ?>">
                        <input type="hidden" name="static_information_notice_enabled" value="0">
                        <input type="checkbox" id="static_information_notice_enabled" name="static_information_notice_enabled" value="1" <?php checked($information_notice_enabled); ?>>
                        <div>
                            <label for="static_information_notice_enabled" class="mvc-gs-switch-label">Show the “Information may change” notice on public pages</label>
                            <div style="font-size:12px; color:var(--mvc-gs-subtle); margin-top:4px;">Disabled by default. Enable this to show the verification notice across pages that include it.</div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($can_manage_infra): ?>
            <!-- SECTION 3: OUTGOING EMAIL GATEWAY (ZOHO MAIL SMTP) -->
            <div class="mvc-gs-card" id="mvc-smtp-settings">
                <div class="mvc-gs-card-header">
                    <div class="mvc-gs-card-title-group">
                        <h2>
                            <span class="mvc-gs-sec-badge">03</span>
                            Outgoing Email Gateway (Zoho Mail SMTP)
                            <?php if ($smtp_active): ?>
                                <span class="mvc-gs-pill mvc-gs-pill-ok">Active &bull; <?php echo esc_html($smtp_diag['from_email'] ?: $smtp_diag['username']); ?></span>
                            <?php else: ?>
                                <span class="mvc-gs-pill mvc-gs-pill-muted">Inactive</span>
                            <?php endif; ?>
                        </h2>
                        <p class="mvc-gs-card-subtitle">Controls authenticated delivery for OTP verifications, form acknowledgements, grievance notifications, and backup alerts.</p>
                    </div>
                    <button type="button" id="mvcGsApplyZohoPresetBtn" class="button">Apply Zoho Preset (<?php echo esc_html($val('principal_email')); ?>)</button>
                </div>
                <div class="mvc-gs-card-body">
                    <div class="mvc-gs-switch-box <?php echo $smtp_active ? 'is-enabled' : ''; ?>">
                        <input type="checkbox" id="mvc_smtp_enabled" name="mvc_smtp_enabled" value="1" <?php checked($smtp_active); ?>>
                        <div>
                            <label for="mvc_smtp_enabled" class="mvc-gs-switch-label">
                                Route All Outgoing Website Emails Through Zoho SMTP
                            </label>
                            <div class="mvc-gs-switch-desc">
                                Recommended for production delivery. Authenticates every system and form notification through your Zoho Mail account instead of unauthenticated server PHP mail.
                            </div>
                        </div>
                    </div>

                    <h3 class="mvc-gs-subhead">Mail Server Connection</h3>
                    <div class="mvc-gs-grid-3">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="mvc_smtp_mode">
                                Transport Strategy
                                <span class="desc">Choose direct Zoho SMTP or plugin OAuth mode.</span>
                            </label>
                            <select id="mvc_smtp_mode" name="mvc_smtp_mode" class="mvc-gs-input">
                                <option value="smtp" <?php selected($smtp_diag['mode'], 'smtp'); ?>>Direct Zoho SMTP (Recommended)</option>
                                <option value="zoho_api" <?php selected($smtp_diag['mode'], 'zoho_api'); ?>>Zoho Mail Plugin (OAuth API)</option>
                                <option value="fallback_only" <?php selected($smtp_diag['mode'], 'fallback_only'); ?>>Failover Only (If Default Mailer Fails)</option>
                            </select>
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="mvc_smtp_host">
                                SMTP Server Host
                                <span class="desc">Zoho India: <code>smtp.zoho.in</code> &bull; Pro: <code>smtppro.zoho.in</code></span>
                            </label>
                            <input type="text" id="mvc_smtp_host" name="mvc_smtp_host" class="mvc-gs-input" value="<?php echo esc_attr($smtp_diag['host']); ?>" placeholder="smtp.zoho.in">
                        </div>

                        <div class="mvc-gs-grid-2" style="gap: 12px;">
                            <div class="mvc-gs-field-group">
                                <label class="mvc-gs-label" for="mvc_smtp_encryption">
                                    Security
                                    <span class="desc">TLS recommended</span>
                                </label>
                                <select id="mvc_smtp_encryption" name="mvc_smtp_encryption" class="mvc-gs-input">
                                    <option value="tls" <?php selected($smtp_diag['encryption'], 'tls'); ?>>STARTTLS (587)</option>
                                    <option value="ssl" <?php selected($smtp_diag['encryption'], 'ssl'); ?>>SSL/TLS (465)</option>
                                    <option value="none" <?php selected($smtp_diag['encryption'], 'none'); ?>>None (25)</option>
                                </select>
                            </div>

                            <div class="mvc-gs-field-group">
                                <label class="mvc-gs-label" for="mvc_smtp_port">
                                    Port
                                    <span class="desc">587 or 465</span>
                                </label>
                                <input type="number" id="mvc_smtp_port" name="mvc_smtp_port" class="mvc-gs-input" value="<?php echo esc_attr((string) $smtp_diag['port']); ?>" min="1" max="65535">
                            </div>
                        </div>
                    </div>

                    <h3 class="mvc-gs-subhead mvc-gs-section-spacer">Authentication &amp; Sender Identity</h3>
                    <div class="mvc-gs-grid-2">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="mvc_smtp_username">
                                SMTP Account Username
                                <span class="desc">Full Zoho mailbox address (e.g. <code>principal@mvcollege.ac.in</code>).</span>
                            </label>
                            <input type="text" id="mvc_smtp_username" name="mvc_smtp_username" class="mvc-gs-input" value="<?php echo esc_attr($smtp_diag['username']); ?>" placeholder="principal@mvcollege.ac.in">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="mvc_smtp_password">
                                Zoho App Password
                                <span class="desc">
                                    <?php if (!empty($smtp_diag['has_password'])): ?>
                                        Password saved (source: <?php echo esc_html($smtp_diag['password_source']); ?>). Leave blank to keep current password.
                                    <?php else: ?>
                                        Generate an Application-Specific Password in Zoho Mail Security settings.
                                    <?php endif; ?>
                                </span>
                            </label>
                            <input type="password" id="mvc_smtp_password" name="mvc_smtp_password" class="mvc-gs-input" value="" autocomplete="new-password" placeholder="Leave blank to keep existing App Password">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="mvc_smtp_from_email">
                                Default "From" Email Address
                                <span class="desc">Must match the authenticated Zoho account or a verified alias.</span>
                            </label>
                            <input type="email" id="mvc_smtp_from_email" name="mvc_smtp_from_email" class="mvc-gs-input" value="<?php echo esc_attr($smtp_diag['from_email']); ?>" placeholder="principal@mvcollege.ac.in">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="mvc_smtp_from_name">
                                Default "From" Display Name
                                <span class="desc">Shown to students and staff as the email sender name.</span>
                            </label>
                            <input type="text" id="mvc_smtp_from_name" name="mvc_smtp_from_name" class="mvc-gs-input" value="<?php echo esc_attr($smtp_diag['from_name']); ?>" placeholder="M.V. College, Buxar">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="mvc_smtp_reply_to">
                                Default "Reply-To" Email
                                <span class="desc">Destination inbox when recipients reply to automated notices.</span>
                            </label>
                            <input type="email" id="mvc_smtp_reply_to" name="mvc_smtp_reply_to" class="mvc-gs-input" value="<?php echo esc_attr($smtp_diag['reply_to']); ?>" placeholder="principal@mvcollege.ac.in">
                        </div>

                        <div class="mvc-gs-field-group" style="display:flex; align-items:center; padding-top:18px;">
                            <label style="display:flex; align-items:flex-start; gap:8px; font-weight:600; font-size:13px; cursor:pointer;">
                                <input type="checkbox" id="mvc_smtp_force_from" name="mvc_smtp_force_from" value="1" <?php checked(!empty($smtp_diag['force_from'])); ?> style="margin-top:2px;">
                                <span>
                                    Enforce Sender Address Across All Forms &amp; Plugins
                                    <span style="display:block; font-weight:400; color:var(--mvc-gs-subtle); font-size:11.5px; margin-top:2px;">Prevents Zoho 553 Relay Denied errors when third-party plugins specify an unverified From email.</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Delivery Health & Live Test Dispatch -->
                    <div class="mvc-gs-diag-bar">
                        <div style="font-size:12.5px; line-height:1.5;">
                            <div><strong>Mail Delivery Telemetry</strong></div>
                            <?php if (!empty($smtp_diag['last_success'])): ?>
                                <div id="mvc_gs_telemetry_status" style="color:#166534; font-weight:600;">Last Successful Send: <?php echo esc_html($smtp_diag['last_success']); ?></div>
                            <?php else: ?>
                                <div id="mvc_gs_telemetry_status" style="color:var(--mvc-gs-subtle);">No outgoing email recorded yet on this configuration.</div>
                            <?php endif; ?>
                            <?php if (!empty($smtp_diag['last_error'])): ?>
                                <div id="mvc_gs_telemetry_error" style="color:#b91c1c; font-weight:600;">Last Error: <?php echo esc_html($smtp_diag['last_error']); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mvc-gs-test-row">
                            <input type="email" id="mvc_gs_test_email_to" class="mvc-gs-input" style="width:240px;" value="<?php echo esc_attr($current_user_email); ?>" placeholder="recipient@domain.com">
                            <button type="button" id="mvc_gs_send_test_btn" class="button button-secondary">Send Test Email</button>
                            <span id="mvc_gs_test_status" style="font-size:12.5px; font-weight:600;"></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- SECTION 4: PRODUCTION DOMAIN & CANONICAL SEO ROUTING -->
            <div class="mvc-gs-card" id="sec-domains">
                <div class="mvc-gs-card-header">
                    <div class="mvc-gs-card-title-group">
                        <h2><span class="mvc-gs-sec-badge"><?php echo $can_manage_infra ? '04' : '03'; ?></span> Production Domain &amp; Canonical SEO Routing</h2>
                        <p class="mvc-gs-card-subtitle">Controls authoritative production domain references used in canonical tags, sitemaps, and search engine schemas.</p>
                    </div>
                </div>
                <div class="mvc-gs-card-body">
                    <div class="mvc-gs-grid-2">
                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="production_site_url">
                                Primary Live Website URL
                                <span class="desc">Authoritative HTTPS URL for the live college domain (e.g. <code>https://mvcollege.ac.in</code>).</span>
                            </label>
                            <input type="url" id="production_site_url" name="production_site_url" class="mvc-gs-input" value="<?php echo esc_attr($val('production_site_url', home_url())); ?>">
                        </div>

                        <div class="mvc-gs-field-group">
                            <label class="mvc-gs-label" for="canonical_site_url">
                                Canonical Base URL for SEO &amp; Schemas
                                <span class="desc">Preferred base URL used in XML sitemaps, JSON-LD graphs, and canonical headers.</span>
                            </label>
                            <input type="url" id="canonical_site_url" name="canonical_site_url" class="mvc-gs-input" value="<?php echo esc_attr($val('canonical_site_url', home_url())); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($can_manage_infra): ?>
            <!-- SECTION 5: SITE AVAILABILITY & MAINTENANCE MODE -->
            <div class="mvc-gs-card" id="sec-maintenance">
                <div class="mvc-gs-card-header">
                    <div class="mvc-gs-card-title-group">
                        <h2>
                            <span class="mvc-gs-sec-badge">05</span>
                            Site Availability &amp; Maintenance Mode
                            <?php if ($maint_enabled): ?>
                                <span class="mvc-gs-pill mvc-gs-pill-warn">Maintenance Active</span>
                            <?php else: ?>
                                <span class="mvc-gs-pill mvc-gs-pill-ok">Website Live</span>
                            <?php endif; ?>
                        </h2>
                        <p class="mvc-gs-card-subtitle">Temporarily restrict public browsing to the homepage notice during major portal upgrades while staff retain full backend access.</p>
                    </div>
                </div>
                <div class="mvc-gs-card-body">
                    <div class="mvc-gs-switch-box <?php echo $maint_enabled ? 'is-danger' : ''; ?>">
                        <input type="checkbox" id="maintenance_mode_enabled" name="maintenance_mode_enabled" value="1" <?php checked($maint_enabled); ?>>
                        <div>
                            <label for="maintenance_mode_enabled" class="mvc-gs-switch-label">
                                <?php echo $maint_enabled ? 'Maintenance Mode is ACTIVE (Public Restricted to Homepage)' : 'Enable Scheduled Maintenance Mode'; ?>
                            </label>
                            <div class="mvc-gs-switch-desc">
                                When enabled, public visitors attempting to open inner pages see the maintenance notice below and stay on the homepage. Signed-in administrators and staff retain full access.
                            </div>
                        </div>
                    </div>

                    <div class="mvc-gs-field-group" style="margin-bottom: 16px;">
                        <label class="mvc-gs-label" for="maintenance_notice_title">
                            Maintenance Banner Heading
                            <span class="desc">Short headline shown above the maintenance notice on the homepage.</span>
                        </label>
                        <input type="text" id="maintenance_notice_title" name="maintenance_notice_title" class="mvc-gs-input" value="<?php echo esc_attr($val('maintenance_notice_title', 'Scheduled Website Maintenance in Progress')); ?>">
                    </div>

                    <div class="mvc-gs-field-group">
                        <label class="mvc-gs-label" for="maintenance_notice_message">
                            Public Maintenance Notice Text
                            <span class="desc">Informational message explaining service resumption timelines to students and visitors.</span>
                        </label>
                        <textarea id="maintenance_notice_message" name="maintenance_notice_message" class="mvc-gs-textarea"><?php echo esc_textarea($val('maintenance_notice_message', 'Maharshi Vishwamitra Mahavidyalaya portal is currently undergoing scheduled system updates and maintenance. During this window, only the home page is available for public viewing. All academic departments, notices, student portal, and online services will resume shortly. We apologize for any inconvenience caused.')); ?></textarea>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Sticky Save Action Bar -->
            <div class="mvc-gs-footer-bar">
                <div style="font-size: 13px; color: var(--mvc-gs-muted); font-weight: 600;">
                    Maharshi Vishwamitra Mahavidyalaya &bull; Changes sync across headers, directory pages, and site mailers upon saving.
                </div>
                <button type="submit" class="mvc-gs-save-btn">Save All Global Settings</button>
            </div>
        </form>

        <script>
        (function() {
            var presetBtn = document.getElementById('mvcGsApplyZohoPresetBtn');
            var encSel    = document.getElementById('mvc_smtp_encryption');
            var portInput = document.getElementById('mvc_smtp_port');

            if (encSel && portInput) {
                encSel.addEventListener('change', function() {
                    if (this.value === 'ssl' && (portInput.value === '587' || portInput.value === '25' || !portInput.value)) {
                        portInput.value = '465';
                    } else if (this.value === 'tls' && (portInput.value === '465' || portInput.value === '25' || !portInput.value)) {
                        portInput.value = '587';
                    }
                });
            }

            if (presetBtn) {
                presetBtn.addEventListener('click', function() {
                    var setVal = function(id, val) {
                        var el = document.getElementById(id);
                        if (el) el.value = val;
                    };
                    var enabledCb = document.getElementById('mvc_smtp_enabled');
                    if (enabledCb) enabledCb.checked = true;
                    var forceCb = document.getElementById('mvc_smtp_force_from');
                    if (forceCb) forceCb.checked = true;

                    setVal('mvc_smtp_mode', 'smtp');
                    setVal('mvc_smtp_host', <?php echo wp_json_encode($val('smtp_host')); ?>);
                    setVal('mvc_smtp_encryption', <?php echo wp_json_encode($val('smtp_encryption')); ?>);
                    setVal('mvc_smtp_port', <?php echo wp_json_encode((string) $val('smtp_port')); ?>);
                    setVal('mvc_smtp_username', <?php echo wp_json_encode($val('principal_email')); ?>);
                    setVal('mvc_smtp_from_email', <?php echo wp_json_encode($val('principal_email')); ?>);
                    setVal('mvc_smtp_from_name', <?php echo wp_json_encode($val('college_short_name')); ?>);
                    setVal('mvc_smtp_reply_to', <?php echo wp_json_encode($val('principal_email')); ?>);

                    var passEl = document.getElementById('mvc_smtp_password');
                    if (passEl) passEl.focus();
                });
            }

            var testBtn    = document.getElementById('mvc_gs_send_test_btn');
            var testTo     = document.getElementById('mvc_gs_test_email_to');
            var testStatus = document.getElementById('mvc_gs_test_status');

            if (testBtn && testTo && testStatus) {
                testBtn.addEventListener('click', function() {
                    var recipient = (testTo.value || '').trim();
                    if (!recipient) {
                        testStatus.style.color = '#b91c1c';
                        testStatus.textContent = 'Enter a recipient email first.';
                        return;
                    }

                    testBtn.disabled = true;
                    testStatus.style.color = '#475569';
                    testStatus.textContent = 'Sending test email using currently saved SMTP settings...';

                    var body = new URLSearchParams();
                    body.append('action', 'mvc_gs_test_smtp');
                    body.append('nonce', <?php echo wp_json_encode($test_nonce); ?>);
                    body.append('to', recipient);

                    fetch(<?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                        body: body.toString()
                    })
                    .then(function(res) {
                        return res.text().then(function(raw) {
                            var parsed = null;
                            try {
                                parsed = JSON.parse(raw);
                            } catch (e) {
                                // Recover JSON object if a third-party plugin emitted leading notices before wp_send_json
                                var start = raw.indexOf('{');
                                var end   = raw.lastIndexOf('}');
                                if (start !== -1 && end > start) {
                                    try {
                                        parsed = JSON.parse(raw.slice(start, end + 1));
                                    } catch (e2) {}
                                }
                            }
                            return { ok: res.ok, status: res.status, raw: raw, data: parsed };
                        });
                    })
                    .then(function(result) {
                        var data = result.data;
                        if (data && data.success) {
                            testStatus.style.color = '#166534';
                            testStatus.textContent = (data.data && data.data.message) ? data.data.message : 'Test email dispatched.';
                            var tel = document.getElementById('mvc_gs_telemetry_status');
                            if (tel && data.data && data.data.last_success) {
                                tel.style.color = '#166534';
                                tel.style.fontWeight = '600';
                                tel.textContent = 'Last Successful Send: ' + data.data.last_success;
                            }
                            var telErr = document.getElementById('mvc_gs_telemetry_error');
                            if (telErr) telErr.style.display = 'none';
                        } else if (data && data.data && data.data.message) {
                            testStatus.style.color = '#b91c1c';
                            testStatus.textContent = data.data.message;
                        } else if (!result.ok) {
                            testStatus.style.color = '#b91c1c';
                            testStatus.textContent = 'HTTP ' + result.status + ': Unable to complete test mail request.';
                        } else {
                            testStatus.style.color = '#b91c1c';
                            testStatus.textContent = 'Unexpected server response (' + (result.raw ? result.raw.slice(0, 100) : 'empty') + ').';
                        }
                    })
                    .catch(function(err) {
                        testStatus.style.color = '#b91c1c';
                        testStatus.textContent = 'Network error: ' + ((err && err.message) ? err.message : 'Check connectivity or admin session.');
                    })
                    .finally(function() {
                        testBtn.disabled = false;
                    });
                });
            }
        })();
        </script>
    </div>
    <?php
}
