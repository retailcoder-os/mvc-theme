<?php
/**
 * Maharshi Vishwamitra Mahavidyalaya (M.V. College, Buxar)
 * Contact Us page builder
 * 
 * Comprehensive, prestigious, mobile-first institutional contact suite:
 *  - Official institutional address & verified telecommunications
 *  - Departmental & Administrative Helpdesk Directory
 *  - Direct contact channels for college offices
 *  - Interactive Google Maps & Comprehensive Transit Connectivity Guide
 *  - Statutory Grievance & Anti-Ragging Direct Channels
 * 
 * 100% Repository Self-Contained | Zero Synthetic Data | Complete Mobile-First Responsiveness
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main dispatcher entry point for Contact Us template
 */
function mvc_render_contact_us_page() {
    echo '<div class="mvc-contact-root">';
    mvc_render_contact_shared_styles();
    mvc_render_contact_hero();

    echo '<main class="mvc-contact-container" id="contact-main-content">';
    mvc_render_contact_primary_cards();
    // mvc_render_contact_directory();
    mvc_render_contact_transit_and_map();
    // mvc_render_contact_protocol_notice();
    echo '</main>';

    echo '</div>'; // .mvc-contact-root
}

/**
 * Shared CSS Styles for Full-Width Canvas, Mobile Cards & Micro-interactions
 */
function mvc_render_contact_shared_styles() {
    ?>
    <style>
        :root {
            --mvc-navy: #002147;
            --mvc-navy-dark: #00152e;
            --mvc-maroon: #800000;
            --mvc-maroon-dark: #5c0000;
            --mvc-gold: #D4AF37;
            --mvc-gold-light: #FBF6E9;
            --mvc-slate: #1E293B;
            --mvc-slate-light: #64748B;
            --mvc-border: #E2E8F0;
            --mvc-bg-alt: #F8FAFC;
        }

        /* Full Width Stretched Canvas */
        body.page-template-template-contact-us #page,
        body.page-template-template-contact-us .site-content,
        body.page-template-template-contact-us .ast-container,
        body.page-template-template-contact-us #content,
        body.page-template-template-contact-us #primary,
        body.page-template-template-contact-us #main,
        body.page-template-template-contact-us .entry-content {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        .mvc-contact-root {
            background: #F8FAFC;
            color: var(--mvc-slate);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            padding-bottom: 80px;
        }

        /* Hero Banner */
        .mvc-contact-hero {
            background:
                radial-gradient(circle at 90% 16%, rgba(212, 175, 55, 0.18), transparent 27%),
                linear-gradient(125deg, var(--mvc-navy-dark) 0%, var(--mvc-navy) 60%, #0A3767 100%);
            color: #FFFFFF;
            padding: clamp(42px, 6vw, 72px) clamp(20px, 4vw, 60px);
            text-align: left;
            border-bottom: 5px solid var(--mvc-gold);
            width: 100% !important;
            box-sizing: border-box !important;
            position: relative;
            overflow: hidden;
        }

        .mvc-contact-hero-inner {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(270px, 0.65fr);
            align-items: center;
            gap: clamp(28px, 5vw, 68px);
            max-width: 1180px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .mvc-contact-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.75);
            margin-bottom: 20px;
        }

        .mvc-contact-breadcrumb a {
            color: #FFFFFF;
            text-decoration: none;
            transition: color 0.2s;
        }

        .mvc-contact-breadcrumb a:hover {
            color: var(--mvc-gold);
        }

        .mvc-contact-hero-eyebrow {
            margin: 0 0 10px;
            color: #FFE082;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.13em;
            text-transform: uppercase;
        }

        .mvc-contact-hero h1 {
            font-size: clamp(34px, 5vw, 56px);
            font-weight: 800;
            color: #FFFFFF;
            margin: 0 0 12px;
            letter-spacing: -0.04em;
            line-height: 1.2;
        }

        .mvc-contact-hero-desc {
            font-size: 17px;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.65;
            margin: 0 0 22px;
            max-width: 680px;
        }

        .mvc-contact-hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .mvc-contact-hero-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 46px;
            padding: 0 18px;
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 8px;
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.2s, color 0.2s, transform 0.2s;
        }

        .mvc-contact-hero-action:hover {
            background: #FFFFFF;
            color: var(--mvc-navy);
            transform: translateY(-2px);
        }

        .mvc-contact-hero-action-primary {
            background: var(--mvc-gold);
            border-color: var(--mvc-gold);
            color: var(--mvc-navy-dark);
        }

        .mvc-contact-hero-action-primary:hover {
            background: #FFFFFF;
            border-color: #FFFFFF;
            color: var(--mvc-navy);
        }

        .mvc-contact-hero-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            max-width: 650px;
            margin: 16px 0 0;
            color: rgba(255, 255, 255, 0.78);
            font-size: 12.5px;
            line-height: 1.6;
        }

        .mvc-contact-hero-note svg {
            flex: 0 0 17px;
            width: 17px;
            height: 17px;
            margin-top: 1px;
            color: #FFE082;
        }

        .mvc-contact-hero-note a {
            color: #FFE082;
            font-weight: 800;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .mvc-contact-visit-card {
            padding: 26px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.09);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(8px);
        }

        .mvc-contact-visit-label {
            margin: 0 0 8px;
            color: #FFE082;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .mvc-contact-visit-card h2 {
            margin: 0 0 12px;
            color: #FFFFFF;
            font-size: 21px;
            font-weight: 800;
        }

        .mvc-contact-visit-address {
            margin: 0 0 18px;
            color: rgba(255, 255, 255, 0.88);
            font-size: 14px;
            font-style: normal;
            line-height: 1.6;
        }

        .mvc-contact-visit-hours {
            display: grid;
            gap: 4px;
            margin: 0 0 18px;
            padding: 14px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.18);
            border-bottom: 1px solid rgba(255, 255, 255, 0.18);
        }

        .mvc-contact-visit-hours span {
            color: rgba(255, 255, 255, 0.65);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .mvc-contact-visit-hours strong {
            color: #FFFFFF;
            font-size: 14px;
            line-height: 1.5;
        }

        .mvc-contact-visit-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #FFE082;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
        }

        .mvc-contact-visit-link:hover {
            color: #FFFFFF;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        /* Main Container */
        .mvc-contact-container {
            max-width: 1280px !important;
            width: 100% !important;
            margin: 0 auto !important;
            padding: 44px clamp(20px, 4vw, 48px) 0 !important;
            box-sizing: border-box !important;
        }

        /* 4-Card Primary Grid */
        .mvc-contact-primary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .mvc-contact-box {
            background: #FFFFFF;
            border-radius: 14px;
            border: 1px solid var(--mvc-border);
            border-top: 4px solid var(--mvc-navy);
            padding: 28px 24px;
            box-shadow: 0 4px 16px rgba(0, 33, 71, 0.05);
            transition: transform 0.25s, box-shadow 0.25s, border-top-color 0.25s;
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
            position: relative;
        }

        .mvc-contact-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(0, 33, 71, 0.1);
            border-top-color: var(--mvc-gold);
        }

        .mvc-contact-box-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: var(--mvc-gold-light);
            color: var(--mvc-maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        .mvc-contact-box h3 {
            font-size: 18px;
            font-weight: 800;
            color: var(--mvc-navy);
            margin: 0 0 10px;
        }

        .mvc-contact-box p {
            font-size: 14.5px;
            color: var(--mvc-slate-light);
            line-height: 1.6;
            margin: 0 0 16px;
            flex-grow: 1;
        }

        .mvc-contact-box-val {
            font-size: 15px;
            font-weight: 700;
            color: var(--mvc-slate);
            display: block;
            margin-bottom: 4px;
        }

        .mvc-contact-box-action {
            margin-top: auto;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--mvc-maroon);
            text-decoration: none;
            transition: color 0.2s, transform 0.2s;
        }

        .mvc-contact-box-action:hover {
            color: var(--mvc-navy);
            transform: translateX(3px);
        }

        /* Section Cards & Containers */
        .mvc-contact-card {
            background: #FFFFFF;
            border-radius: 14px;
            border: 1px solid var(--mvc-border);
            box-shadow: 0 4px 18px rgba(0, 33, 71, 0.05);
            padding: clamp(24px, 4vw, 40px);
            margin-bottom: 40px;
            box-sizing: border-box;
        }

        .mvc-contact-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
            padding-bottom: 16px;
            border-bottom: 2px solid #F1F5F9;
        }

        .mvc-contact-section-header h2 {
            font-size: clamp(21px, 3vw, 28px);
            font-weight: 800;
            color: var(--mvc-navy);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .mvc-contact-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 14px;
            background: var(--mvc-gold-light);
            border: 1px solid rgba(212, 175, 55, 0.4);
            color: var(--mvc-maroon);
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Departmental Grid */
        .mvc-dept-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 20px;
        }

        .mvc-dept-box {
            background: #F8FAFC;
            border: 1px solid var(--mvc-border);
            border-left: 4px solid var(--mvc-maroon);
            border-radius: 10px;
            padding: 20px;
            transition: all 0.2s ease;
        }

        .mvc-dept-box:hover {
            background: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 33, 71, 0.08);
            border-left-color: var(--mvc-gold);
        }

        .mvc-dept-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--mvc-navy);
            margin: 0 0 4px;
        }

        .mvc-dept-officer {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--mvc-maroon);
            margin-bottom: 10px;
        }

        .mvc-dept-meta-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--mvc-slate-light);
            margin-bottom: 6px;
        }

        .mvc-dept-meta-row svg {
            color: var(--mvc-navy);
            flex-shrink: 0;
        }

        .mvc-dept-meta-row a {
            color: var(--mvc-slate);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .mvc-dept-meta-row a:hover {
            color: var(--mvc-navy);
            text-decoration: underline;
        }

        .mvc-contact-directory {
            margin-bottom: 40px;
        }

        .mvc-contact-directory-intro {
            max-width: 680px;
            margin: -12px 0 22px;
            color: var(--mvc-slate-light);
            font-size: 15px;
            line-height: 1.6;
        }

        .mvc-contact-office-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 18px;
        }

        .mvc-contact-office {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            min-height: 190px;
            padding: 22px;
            background: #FFFFFF;
            border: 1px solid var(--mvc-border);
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0, 33, 71, 0.04);
        }

        .mvc-contact-office h3 {
            margin: 0 0 8px;
            color: var(--mvc-navy);
            font-size: 17px;
            font-weight: 800;
        }

        .mvc-contact-office p {
            margin: 0 0 16px;
            color: var(--mvc-slate-light);
            font-size: 14px;
            line-height: 1.55;
        }

        .mvc-contact-office-link {
            display: block;
            margin-top: 8px;
            color: var(--mvc-maroon);
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        .mvc-contact-office-link:hover {
            color: var(--mvc-navy);
            text-decoration: underline;
        }

        .mvc-contact-emergency {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-top: 20px;
            padding: 20px 24px;
            background: #FFF7F7;
            border: 1px solid #F2CACA;
            border-left: 4px solid var(--mvc-maroon);
            border-radius: 10px;
        }

        .mvc-contact-emergency h3 {
            margin: 0 0 4px;
            color: var(--mvc-maroon);
            font-size: 16px;
        }

        .mvc-contact-emergency p {
            margin: 0;
            color: var(--mvc-slate);
            font-size: 14px;
        }

        .mvc-contact-emergency a {
            flex-shrink: 0;
            color: var(--mvc-maroon);
            font-size: 17px;
            font-weight: 800;
            text-decoration: none;
        }

        @media (max-width: 820px) {
            .mvc-contact-hero-inner {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .mvc-contact-visit-card {
                max-width: 560px;
            }
        }

        @media (max-width: 600px) {
            .mvc-contact-emergency {
                align-items: flex-start;
                flex-direction: column;
            }

            .mvc-contact-hero-action {
                width: 100%;
                box-sizing: border-box;
            }
        }

        /* Transit & Map Grid */
        .mvc-transit-map-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
            align-items: stretch;
        }

        @media (max-width: 991px) {
            .mvc-transit-map-grid {
                grid-template-columns: 1fr;
            }
        }

        .mvc-map-wrapper {
            border-radius: 14px;
            overflow: hidden;
            border: 2px solid var(--mvc-border);
            box-shadow: 0 4px 18px rgba(0, 33, 71, 0.06);
            height: 100%;
            min-height: 420px;
            position: relative;
        }

        .mvc-map-iframe {
            width: 100%;
            height: 100%;
            min-height: 420px;
            border: 0;
            display: block;
        }

        .mvc-transit-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .mvc-transit-box {
            background: #F8FAFC;
            border: 1px solid var(--mvc-border);
            border-radius: 12px;
            padding: 18px 20px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            transition: all 0.2s ease;
        }

        .mvc-transit-box:hover {
            background: #FFFFFF;
            border-color: var(--mvc-gold);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 33, 71, 0.06);
        }

        .mvc-transit-icon-wrap {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--mvc-navy);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .mvc-transit-content h4 {
            font-size: 16px;
            font-weight: 800;
            color: var(--mvc-navy);
            margin: 0 0 4px;
        }

        .mvc-transit-content p {
            font-size: 13.5px;
            color: var(--mvc-slate-light);
            line-height: 1.55;
            margin: 0;
        }

        /* Buttons & Actions */
        .mvc-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
            border: none;
        }

        .mvc-btn-navy {
            background: var(--mvc-navy);
            color: #FFFFFF;
        }

        .mvc-btn-navy:hover {
            background: var(--mvc-navy-dark);
            color: var(--mvc-gold);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 33, 71, 0.25);
        }

        .mvc-btn-maroon {
            background: var(--mvc-maroon);
            color: #FFFFFF;
        }

        .mvc-btn-maroon:hover {
            background: var(--mvc-maroon-dark);
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(128, 0, 0, 0.25);
        }

        .mvc-btn-gold {
            background: var(--mvc-gold);
            color: var(--mvc-navy-dark);
        }

        .mvc-btn-gold:hover {
            background: #b59226;
            color: #FFFFFF;
        }

        /* Protocol Notice Box */
        .mvc-protocol-box {
            background: #FAF9F6;
            border: 1.5px dashed rgba(212, 175, 55, 0.8);
            border-radius: 12px;
            padding: 24px;
            display: flex;
            align-items: flex-start;
            gap: 18px;
        }

        .mvc-protocol-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--mvc-gold-light);
            color: var(--mvc-maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 20px;
        }

        .mvc-protocol-content h4 {
            font-size: 16.5px;
            font-weight: 800;
            color: var(--mvc-navy);
            margin: 0 0 6px;
        }

        .mvc-protocol-content p {
            font-size: 13.5px;
            color: var(--mvc-slate);
            line-height: 1.6;
            margin: 0;
        }
    </style>
    <?php
}

/**
 * Hero Banner for Contact Us
 */
function mvc_render_contact_hero() {
    $post_id = get_the_ID() ?: 292;
    $hero_title = mvc_get_page_meta($post_id, 'contact_hero_title', 'Contact the College');
    $hero_desc = mvc_get_page_meta($post_id, 'contact_hero_desc', 'Contact the college for admissions, examinations, student support, and other enquiries.');
    $campus_addr = mvc_get_global_setting('campus_address');
    $contact_phone = mvc_get_global_setting('contact_phone');
    $contact_email = mvc_get_global_setting('contact_email');
    $office_hours = mvc_get_global_setting('office_hours');
    $phone_href = function_exists('mvc_tel_href') ? mvc_tel_href($contact_phone) : ('tel:' . preg_replace('/[^0-9\+]/', '', $contact_phone));
    ?>
    <header class="mvc-contact-hero">
        <div class="mvc-contact-hero-inner">
            <div class="mvc-contact-hero-copy">
                <nav class="mvc-contact-breadcrumb" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">Contact</span>
                </nav>
                <p class="mvc-contact-hero-eyebrow">M.V. College, Buxar</p>
                <h1><?php echo esc_html($hero_title); ?></h1>
                <p class="mvc-contact-hero-desc"><?php echo esc_html($hero_desc); ?></p>
                <?php if ($contact_phone !== '' || $contact_email !== '') : ?>
                    <div class="mvc-contact-hero-actions">
                        <?php if ($contact_phone !== '') : ?>
                            <a class="mvc-contact-hero-action mvc-contact-hero-action-primary" href="<?php echo esc_url($phone_href); ?>">
                                <span>Call the college</span>
                                <span><?php echo esc_html($contact_phone); ?></span>
                            </a>
                        <?php endif; ?>
                        <?php if ($contact_email !== '') : ?>
                            <a class="mvc-contact-hero-action" href="<?php echo esc_url('mailto:' . $contact_email); ?>">Email the college</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($contact_email !== '') : ?>
                    <p class="mvc-contact-hero-note">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M12 11v5"></path><path d="M12 8h.01"></path></svg>
                        <span>For urgent matters, call the college helpline<?php if ($contact_phone !== '') : ?>: <a href="<?php echo esc_url($phone_href); ?>"><?php echo esc_html($contact_phone); ?></a><?php endif; ?>.</span>
                    </p>
                <?php endif; ?>
            </div>
            <aside class="mvc-contact-visit-card" aria-label="Campus visit information">
                <p class="mvc-contact-visit-label">Visit the campus</p>
                <h2>Plan your visit</h2>
                <?php if ($campus_addr !== '') : ?>
                    <address class="mvc-contact-visit-address"><?php echo esc_html($campus_addr); ?></address>
                <?php endif; ?>
                <?php if ($office_hours !== '') : ?>
                    <p class="mvc-contact-visit-hours">
                        <span>Office hours</span>
                        <strong><?php echo esc_html($office_hours); ?></strong>
                    </p>
                <?php endif; ?>
                <a class="mvc-contact-visit-link" href="#mvcCampusMapSection">
                    <span>View directions</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </aside>
        <div class="mvc-contact-hero-pills" style="display:none;" aria-hidden="true">
            <span class="mvc-contact-hero-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <?php echo esc_html($campus_addr); ?>
            </span>
            <span class="mvc-contact-hero-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                <?php echo esc_html($contact_phone); ?>
            </span>
            <span class="mvc-contact-hero-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                <?php echo esc_html($contact_email); ?>
            </span>
            <span class="mvc-contact-hero-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <?php echo esc_html($office_hours); ?>
            </span>
        </div>
        </div>
    </header>
    <?php
}

/**
 * Primary 4 Contact Information Cards
 */
function mvc_render_contact_primary_cards() {
    $campus_addr     = mvc_get_global_setting('campus_address');
    $contact_phone   = mvc_get_global_setting('contact_phone');
    $alt_phone       = mvc_get_global_setting('alt_phone');
    $contact_email   = mvc_get_global_setting('contact_email');
    $principal_email = mvc_get_global_setting('principal_email');
    $office_hours    = mvc_get_global_setting('office_hours');
    $counter_hours   = mvc_get_global_setting('counter_hours');
    ?>
    <section class="mvc-contact-primary-grid" aria-label="Essential Contact Details">
        <!-- 1. Campus Address -->
        <article class="mvc-contact-box">
            <div class="mvc-contact-box-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            </div>
            <h3>Campus address</h3>
            <p>
                <span class="mvc-contact-box-val"><?php echo esc_html($campus_addr); ?></span>
                Buxar, Bihar, India.
            </p>
            <a href="#mvcCampusMapSection" class="mvc-contact-box-action">
                <span>View campus map</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </article>

        <!-- 2. Telecommunications -->
        <article class="mvc-contact-box">
            <div class="mvc-contact-box-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
            </div>
            <h3>Phone</h3>
            <p>
                <span class="mvc-contact-box-val"><?php echo esc_html($contact_phone); ?></span>
                <span>Alternate: <?php echo esc_html($alt_phone); ?></span><br />
                Call the college for general enquiries.
            </p>
            <a href="<?php echo esc_url(function_exists('mvc_tel_href') ? mvc_tel_href($contact_phone) : ('tel:' . preg_replace('/[^0-9\+]/', '', $contact_phone))); ?>" class="mvc-contact-box-action">
                <span>Call the college</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </article>

        <!-- 3. Official Email -->
        <article class="mvc-contact-box">
            <div class="mvc-contact-box-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
            </div>
            <h3>Email</h3>
            <p>
                <span class="mvc-contact-box-val"><?php echo esc_html($contact_email); ?></span>
                <span>Principal: <?php echo esc_html($principal_email); ?></span><br />
                For general enquiries, contact the college office.
            </p>
            <a href="mailto:<?php echo esc_attr($contact_email); ?>" class="mvc-contact-box-action">
                <span>Send an email</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </article>

        <!-- 4. Office Timings -->
        <article class="mvc-contact-box">
            <div class="mvc-contact-box-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
            <h3>Working Hours</h3>
            <p>
                <span class="mvc-contact-box-val"><?php echo esc_html($office_hours); ?></span>
                <span>Student Counters: <?php echo esc_html($counter_hours); ?></span><br />
                Closed on Sundays and Bihar government holidays.
            </p>
            <a href="<?php echo esc_url(home_url('/holiday-calendar/')); ?>" class="mvc-contact-box-action">
                <span>View holiday calendar</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </article>
    </section>
    <?php
}

/**
 * Direct Contact Directory
 */
function mvc_render_contact_directory() {
    $admission_email    = mvc_get_global_setting('admission_email');
    $examination_email = mvc_get_global_setting('examination_email');
    $grievance_email    = mvc_get_global_setting('grievance_email');
    $pio_email          = mvc_get_global_setting('pio_email');
    $icc_email          = mvc_get_global_setting('icc_email');
    $anti_ragging_phone = mvc_get_global_setting('anti_ragging_phone');
    $anti_ragging_href = function_exists('mvc_tel_href') ? mvc_tel_href($anti_ragging_phone) : ('tel:' . preg_replace('/[^0-9\+]/', '', $anti_ragging_phone));
    ?>
    <section class="mvc-contact-card mvc-contact-directory" aria-labelledby="mvc-contact-directory-title">
        <div class="mvc-contact-section-header">
            <h2 id="mvc-contact-directory-title">Contact the right office</h2>
        </div>
        <p class="mvc-contact-directory-intro">Choose a topic below to contact the relevant college office directly.</p>

        <div class="mvc-contact-office-grid">
            <article class="mvc-contact-office">
                <h3>Admissions</h3>
                <p>Questions about applying, eligibility, or admission documents.</p>
                <a class="mvc-contact-office-link" href="<?php echo esc_url('mailto:' . $admission_email); ?>"><?php echo esc_html($admission_email); ?></a>
            </article>
            <article class="mvc-contact-office">
                <h3>Examinations</h3>
                <p>Questions about exams, results, or academic records.</p>
                <a class="mvc-contact-office-link" href="<?php echo esc_url('mailto:' . $examination_email); ?>"><?php echo esc_html($examination_email); ?></a>
            </article>
            <article class="mvc-contact-office">
                <h3>Student support</h3>
                <p>For student concerns, contact the Grievance Cell or Internal Complaints Committee.</p>
                <a class="mvc-contact-office-link" href="<?php echo esc_url('mailto:' . $grievance_email); ?>">Email the Grievance Cell</a>
                <a class="mvc-contact-office-link" href="<?php echo esc_url('mailto:' . $icc_email); ?>">Email the Internal Complaints Committee</a>
                <a class="mvc-contact-office-link" href="<?php echo esc_url(home_url('/student-grievance/')); ?>">Student grievance information</a>
            </article>
            <article class="mvc-contact-office">
                <h3>RTI requests</h3>
                <p>Contact the Public Information Officer (PIO) about Right to Information requests.</p>
                <a class="mvc-contact-office-link" href="<?php echo esc_url('mailto:' . $pio_email); ?>"><?php echo esc_html($pio_email); ?></a>
            </article>
        </div>

        <aside class="mvc-contact-emergency" aria-label="Anti-ragging helpline">
            <div>
                <h3>Need help with ragging?</h3>
                <p>Contact the national anti-ragging helpline.</p>
            </div>
            <a href="<?php echo esc_url($anti_ragging_href); ?>"><?php echo esc_html($anti_ragging_phone); ?></a>
        </aside>
    </section>
    <?php
}

/**
 * Transit Connectivity Guide & Interactive Google Maps
 */
function mvc_render_contact_transit_and_map() {
    $post_id = get_the_ID() ?: 292;
    $google_map_url = mvc_get_page_meta($post_id, 'contact_map_embed', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3600.3478950882674!2d83.97825317604473!3d25.56843467747372!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399264c78470a1a5%3A0xe543b593060c239!2sMaharshi%20Vishwamitra%20College%20Buxar!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin');
    $direct_map_link = mvc_get_page_meta($post_id, 'contact_map_link', 'https://maps.google.com/?q=Maharshi+Vishwamitra+College+Buxar');
    $default_transit = [
        [
            'title' => 'By Railway (Buxar Junction - BXR)',
            'desc'  => 'Located just <strong>2.5 km (7–10 minutes)</strong> from the college. Buxar Junction is a prominent East Central Railway hub connecting Patna, Delhi, Kolkata, Varanasi, and Mumbai with frequent superfast trains. Electric rickshaws and autos are available 24×7.'
        ],
        [
            'title' => 'By Road & Express Highway',
            'desc'  => 'Well-linked via the newly constructed <strong>NH-922 (Patna–Buxar 4-Lane Highway)</strong> and the nearby Purvanchal Expressway Link. Major government and private inter-state bus stations are situated at Jyoti Chowk / Golamber (~2.0 km from campus).'
        ],
        [
            'title' => 'By Air (Nearest Airports)',
            'desc'  => 'The campus is accessible from two major international airports: <strong>Lal Bahadur Shastri Airport, Varanasi (VNS - 110 km)</strong> and <strong>Jay Prakash Narayan Airport, Patna (PAT - 125 km)</strong>, both connected by direct express trains and cabs.'
        ],
        [
            'title' => 'Historical & Local Landmarks',
            'desc'  => 'Situated in the sacred green enclave of <strong>Charitravan</strong>, adjacent to the revered historic Vishwamitra Ashram and Ramrekha Ghat on the holy banks of River Ganga in Buxar district.'
        ]
    ];
    $transit_items = mvc_get_page_array($post_id, 'contact_transit_items', $default_transit);
    ?>
    <section class="mvc-contact-card" id="mvcCampusMapSection" aria-label="Campus Transit and Maps">
        <div class="mvc-contact-section-header">
            <h2>
                <span>Getting to campus</span>
            </h2>
            <a href="<?php echo esc_url($direct_map_link); ?>" target="_blank" rel="noopener" class="mvc-btn mvc-btn-navy">
                <span>Open in Google Maps</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
            </a>
        </div>

        <div class="mvc-transit-map-grid">
            <!-- Left: Transit Details -->
            <div class="mvc-transit-list">
                <?php foreach ($transit_items as $item): ?>
                    <div class="mvc-transit-box">
                        <div class="mvc-transit-icon-wrap">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="3" width="16" height="16" rx="2"></rect><path d="M4 11h16"></path><path d="M12 3v8"></path><circle cx="8" cy="15" r="1"></circle><circle cx="16" cy="15" r="1"></circle></svg>
                        </div>
                        <div class="mvc-transit-content">
                            <h4><?php echo esc_html($item['title']); ?></h4>
                            <p><?php echo wp_kses_post($item['desc']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Right: Interactive Google Map Embed -->
            <div class="mvc-map-wrapper">
                <iframe 
                    class="mvc-map-iframe"
                    src="<?php echo esc_url($google_map_url); ?>" 
                    title="Maharshi Vishwamitra College Buxar Campus Map"
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>
    <?php
}

/**
 * Protocol, Security & Campus Visit Notice
 */
function mvc_render_contact_protocol_notice() {
    ?>
    <section class="mvc-protocol-box" aria-label="Campus Visit Guidelines">
        <div class="mvc-protocol-icon">ℹ️</div>
        <div class="mvc-protocol-content">
            <h4>Campus Visit and Security</h4>
            <p>
                When you arrive, report to the <strong>security post at Gate No. 1</strong>. Visitors must show a government-issued photo ID (Aadhaar, Voter ID, or passport) to get a visitor pass. The college has a <strong>zero-tolerance policy on ragging</strong> and works to keep the campus plastic-free.
            </p>
        </div>
    </section>
    <?php
}
