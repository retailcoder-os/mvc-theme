<?php
/**
 * Single Template for 'tender' Custom Post Type
 * Official Public Tenders, Quotations & E-Procurement Dossier Portal
 */

if (!defined('ABSPATH')) {
    exit;
}

$current_post_id = get_the_ID() ?: get_queried_object_id();
$tender_post     = get_post($current_post_id);
if ($tender_post) {
    setup_postdata($tender_post);
}

get_header();

$title    = get_the_title($current_post_id);
$raw_date = (function_exists('get_field') ? get_field('tender_date', $current_post_id) : '')
    ?: get_post_meta($current_post_id, 'tender_date', true);

if (!empty($raw_date)) {
    $ts = strtotime($raw_date);
    $disp_date = $ts ? date('d F Y', $ts) : $raw_date;
} else {
    $disp_date = get_the_date('d F Y', $current_post_id);
}

$raw_deadline = (function_exists('get_field') ? get_field('tender_deadline', $current_post_id) : '')
    ?: get_post_meta($current_post_id, 'tender_deadline', true);
$disp_deadline = '';
if (!empty($raw_deadline)) {
    $dl_ts = strtotime($raw_deadline);
    $disp_deadline = $dl_ts ? date('d F Y', $dl_ts) : $raw_deadline;
}

// Robust PDF URL Resolution
$pdf     = function_exists('get_field') ? get_field('pdf_file', $current_post_id) : '';
$pdf_url = '';
if (is_array($pdf) && !empty($pdf['url'])) {
    $pdf_url = $pdf['url'];
} elseif (is_numeric($pdf) && (int) $pdf > 0) {
    $pdf_url = wp_get_attachment_url((int) $pdf);
} elseif (is_string($pdf) && !empty($pdf) && $pdf !== '0') {
    $pdf_url = $pdf;
}
if (empty($pdf_url)) {
    $att_id = get_post_meta($current_post_id, '_pdf_attachment_id', true);
    if ($att_id) {
        $pdf_url = wp_get_attachment_url((int) $att_id);
    }
}
if (empty($pdf_url)) {
    $pdf_url = get_post_meta($current_post_id, '_pdf_url', true);
}
if (empty($pdf_url)) {
    $fname = get_post_meta($current_post_id, 'tender_file_name', true);
    if (!empty($fname)) {
        $pdf_url = home_url('/wp-content/uploads/tender/' . ltrim($fname, '/'));
    }
}

$cat_terms = wp_get_object_terms($current_post_id, 'tender_category');
$cat_name  = (!empty($cat_terms) && !is_wp_error($cat_terms))
    ? $cat_terms[0]->name
    : (get_post_meta($current_post_id, 'tender_category_label', true) ?: 'General Procurement');

$tender_status = (function_exists('get_field') ? get_field('tender_status', $current_post_id) : '')
    ?: get_post_meta($current_post_id, 'tender_status', true)
    ?: 'Open / Active';

$ref_no = (function_exists('get_field') ? get_field('tender_ref', $current_post_id) : '')
    ?: get_post_meta($current_post_id, 'tender_ref', true)
    ?: get_post_meta($current_post_id, 'memo_number', true)
    ?: ('MVC/TEND/' . get_the_date('Y', $current_post_id) . '/' . str_pad($current_post_id, 4, '0', STR_PAD_LEFT));

$file_size = (function_exists('get_field') ? get_field('tender_file_size', $current_post_id) : '')
    ?: get_post_meta($current_post_id, 'tender_file_size', true);

$content = get_the_content(null, false, $current_post_id);

// College Logo
$college_logo = function_exists('get_field') ? get_field('college_logo', 209) : null;
$logo_url     = '';
if (is_array($college_logo) && !empty($college_logo['url'])) {
    $logo_url = $college_logo['url'];
} elseif (is_string($college_logo) && !empty($college_logo)) {
    $logo_url = $college_logo;
} else {
    $logo_url = '/wp-content/uploads/2026/10/mv-college-website-logo.png';
}

$is_open_status = (stripos($tender_status, 'open') !== false || stripos($tender_status, 'active') !== false);
?>

<div class="mvc-notice-portal-wrapper">
    <style>
    :root {
        --mvc-navy: #002147;
        --mvc-maroon: #800000;
        --mvc-maroon-dark: #580000;
        --mvc-gold: #D4AF37;
        --mvc-gold-dark: #B48200;
        --mvc-cream: #FAF9F6;
        --mvc-border: #E2E8F0;
        --mvc-shadow: 0 10px 30px rgba(0, 33, 71, 0.08);
    }

    .mvc-notice-portal-wrapper {
        background: #F1F5F9;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #1E293B;
        padding: 36px 0 80px;
        min-height: 100vh;
        width: 100% !important;
        overflow-x: hidden;
    }
    .mvc-notice-container {
        max-width: 1080px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .mvc-portal-breadcrumbs {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #64748B;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .mvc-portal-breadcrumbs a {
        color: var(--mvc-navy);
        font-weight: 600;
        text-decoration: none;
    }
    .mvc-portal-breadcrumbs a:hover {
        color: var(--mvc-maroon);
        text-decoration: underline;
    }
    .mvc-notice-hero-card {
        background: linear-gradient(135deg, #00152e 0%, #002147 65%, #4a0000 100%);
        color: #ffffff;
        padding: 30px 32px;
        border-radius: 14px;
        border-bottom: 4px solid var(--mvc-gold);
        box-shadow: var(--mvc-shadow);
        margin-bottom: 28px;
    }
    .mvc-notice-meta-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }
    .mvc-pill-audience, .mvc-pill-ref, .mvc-pill-date, .mvc-pill-active {
        font-size: 11.5px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .mvc-pill-audience { background: rgba(212, 175, 55, 0.2); color: #FFE082; border: 1px solid rgba(212, 175, 55, 0.45); }
    .mvc-pill-ref { background: rgba(255, 255, 255, 0.14); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.25); font-family: monospace; }
    .mvc-pill-date { background: rgba(255, 255, 255, 0.12); color: #E2E8F0; }
    .mvc-pill-active { background: <?php echo $is_open_status ? '#059669' : '#334155'; ?>; color: #ffffff; }
    .mvc-portal-title {
        font-size: clamp(22px, 2.5vw, 30px);
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 20px;
        line-height: 1.35;
    }
    .mvc-actions-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .mvc-btn-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: none;
        transition: all 0.2s ease;
    }
    .mvc-btn-primary-pdf { background: var(--mvc-gold); color: #00152e; }
    .mvc-btn-primary-pdf:hover { background: #eab308; color: #00152e; }
    .mvc-btn-secondary { background: rgba(255, 255, 255, 0.14); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.28); }
    .mvc-btn-secondary:hover { background: rgba(255, 255, 255, 0.24); color: #ffffff; }
    .mvc-btn-print { background: var(--mvc-maroon); color: #ffffff; }
    .mvc-btn-print:hover { background: var(--mvc-maroon-dark); }

    .mvc-pdf-viewer-section {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid var(--mvc-border);
        box-shadow: var(--mvc-shadow);
        overflow: hidden;
        margin-bottom: 28px;
    }
    .mvc-pdf-viewer-bar {
        background: var(--mvc-navy);
        color: #ffffff;
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .mvc-pdf-bar-title { display: flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 700; }
    .mvc-pdf-bar-link { color: #FFD54F; font-size: 12.5px; font-weight: 700; text-decoration: none; }
    .mvc-pdf-embed-container { background: #1E293B; }
    .mvc-pdf-iframe { width: 100%; height: 680px; border: none; display: block; }
    .mvc-pdf-mobile-callout { padding: 12px 18px; background: #FFFDF5; border-top: 1px solid var(--mvc-border); font-size: 13px; text-align: center; }

    .mvc-letterhead-card {
        background: #ffffff;
        border: 1px solid var(--mvc-border);
        border-top: 5px solid var(--mvc-navy);
        border-radius: 12px;
        padding: 36px 40px;
        box-shadow: var(--mvc-shadow);
        margin-bottom: 32px;
    }
    .mvc-lh-header { text-align: center; border-bottom: 2px double var(--mvc-border); padding-bottom: 18px; margin-bottom: 20px; }
    .mvc-lh-logo { max-height: 68px; margin-bottom: 10px; }
    .mvc-lh-inst-en { font-size: 22px; font-weight: 800; color: var(--mvc-navy); margin: 0 0 4px; }
    .mvc-lh-inst-hi { font-size: 15px; font-weight: 700; color: var(--mvc-maroon); margin-bottom: 4px; }
    .mvc-lh-inst-sub { font-size: 12px; color: #475569; font-weight: 600; }
    .mvc-lh-inst-addr { font-size: 12px; color: #64748B; margin-top: 2px; }
    .mvc-lh-dispatch-row { display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; color: var(--mvc-navy); padding: 10px 0; border-bottom: 1px solid var(--mvc-border); flex-wrap: wrap; gap: 10px; }
    .mvc-lh-order-banner { text-align: center; margin: 18px 0; }
    .mvc-lh-order-banner span { display: inline-block; background: var(--mvc-navy); color: #FFD54F; padding: 6px 18px; border-radius: 6px; font-size: 12.5px; font-weight: 800; letter-spacing: 0.5px; }
    .mvc-lh-subject-box { background: #F8FAFC; border-left: 4px solid var(--mvc-maroon); padding: 14px 18px; border-radius: 0 8px 8px 0; font-size: 15px; font-weight: 700; color: var(--mvc-navy); margin-bottom: 20px; }
    .mvc-lh-subject-label { color: var(--mvc-maroon); margin-right: 6px; }
    .mvc-lh-body-text { font-size: 15px; line-height: 1.75; color: #334155; }
    .mvc-lh-signatory-row { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 32px; padding-top: 20px; border-top: 1px dashed var(--mvc-border); gap: 20px; flex-wrap: wrap; }
    .mvc-lh-copies-box { font-size: 12.5px; line-height: 1.65; color: #475569; max-width: 480px; }
    .mvc-lh-sign-box { text-align: right; }
    .mvc-lh-sign-title { font-size: 12px; font-weight: 700; color: #64748B; text-transform: uppercase; }
    .mvc-lh-sign-name { font-size: 15px; font-weight: 800; color: var(--mvc-navy); margin-top: 4px; }
    .mvc-lh-sign-desig { font-size: 12.5px; color: var(--mvc-maroon); font-weight: 600; }
    .mvc-lh-seal-badge { display: inline-block; margin-top: 8px; padding: 3px 10px; border-radius: 4px; background: #FFFDF5; border: 1px solid var(--mvc-gold); font-size: 11px; font-weight: 700; color: var(--mvc-navy); }

    .mvc-related-notices-sec { margin-bottom: 28px; }
    .mvc-sec-heading { display: flex; align-items: center; gap: 8px; font-size: 19px; font-weight: 800; color: var(--mvc-navy); margin: 0 0 16px; }
    .mvc-related-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .mvc-related-card { background: #ffffff; border: 1px solid var(--mvc-border); border-radius: 10px; padding: 18px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 4px 12px rgba(0, 33, 71, 0.05); }
    .mvc-related-date { font-size: 12px; color: var(--mvc-maroon); font-weight: 700; margin-bottom: 6px; }
    .mvc-related-title { font-size: 14.5px; font-weight: 700; color: var(--mvc-navy); text-decoration: none; line-height: 1.45; display: block; }
    .mvc-related-title:hover { color: var(--mvc-maroon); }
    .mvc-related-btn { font-size: 12px; font-weight: 700; color: var(--mvc-maroon); text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }

    .mvc-portal-nav-footer { display: flex; justify-content: space-between; align-items: center; padding: 18px 24px; background: #ffffff; border-radius: 8px; border: 1px solid var(--mvc-border); flex-wrap: wrap; gap: 12px; }
    .mvc-portal-nav-footer a { color: var(--mvc-navy); font-size: 14px; font-weight: 700; text-decoration: none; }
    .mvc-portal-nav-footer a:hover { color: var(--mvc-maroon); }

    @media print {
        header, footer, .mvc-portal-breadcrumbs, .mvc-actions-toolbar,
        .mvc-pdf-viewer-section, .mvc-related-notices-sec, .mvc-portal-nav-footer { display: none !important; }
        body, .mvc-notice-portal-wrapper { background: #ffffff !important; padding: 0 !important; }
        .mvc-letterhead-card { border: none !important; box-shadow: none !important; padding: 0 !important; }
    }
    @media (max-width: 900px) {
        .mvc-related-grid { grid-template-columns: 1fr; }
        .mvc-letterhead-card { padding: 24px 20px; }
    }
    </style>

    <div class="mvc-notice-container">

        <nav class="mvc-portal-breadcrumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> &rsaquo;
            <a href="<?php echo esc_url(home_url('/tender/')); ?>">Tenders &amp; Procurement</a> &rsaquo;
            <span><?php echo esc_html(wp_trim_words($title, 6)); ?></span>
        </nav>

        <header class="mvc-notice-hero-card">
            <div class="mvc-notice-meta-tags">
                <span class="mvc-pill-audience">📑 <?php echo esc_html($cat_name); ?></span>
                <span class="mvc-pill-ref">REF: <?php echo esc_html($ref_no); ?></span>
                <span class="mvc-pill-date">📅 Published: <?php echo esc_html($disp_date); ?></span>
                <?php if (!empty($disp_deadline)) : ?>
                    <span class="mvc-pill-date">⏰ Closing: <?php echo esc_html($disp_deadline); ?></span>
                <?php endif; ?>
                <span class="mvc-pill-active"><?php echo esc_html($tender_status); ?></span>
            </div>

            <h1 class="mvc-portal-title"><?php echo esc_html($title); ?></h1>

            <div class="mvc-actions-toolbar">
                <?php if (!empty($pdf_url)) : ?>
                    <a href="<?php echo esc_url($pdf_url); ?>" target="_blank" rel="noopener" class="mvc-btn-action mvc-btn-primary-pdf">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M19 19H5V5h7V3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2v-7h-2v7zM14 3v2h3.59l-9.83 9.83 1.41 1.41L19 6.41V10h2V3h-7z"/></svg>
                        Open Official Tender PDF<?php echo $file_size ? ' (' . esc_html($file_size) . ')' : ''; ?>
                    </a>

                    <a href="<?php echo esc_url($pdf_url); ?>" download class="mvc-btn-action mvc-btn-secondary">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
                        Download PDF
                    </a>
                <?php endif; ?>

                <button type="button" onclick="window.print()" class="mvc-btn-action mvc-btn-print">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                    Print Tender Notice
                </button>

                <button type="button" onclick="navigator.clipboard.writeText(window.location.href); alert('Tender URL copied to clipboard!');" class="mvc-btn-action mvc-btn-secondary">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/></svg>
                    Copy Link
                </button>
            </div>
        </header>

        <?php if (!empty($pdf_url)) : ?>
            <section class="mvc-pdf-viewer-section" aria-label="Official Tender PDF Document Preview">
                <div class="mvc-pdf-viewer-bar">
                    <div class="mvc-pdf-bar-title">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M20 2H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
                        <span>Official Tender Document &amp; Technical Specifications</span>
                    </div>
                    <a href="<?php echo esc_url($pdf_url); ?>" target="_blank" rel="noopener" class="mvc-pdf-bar-link">
                        ⛶ Open Raw Document in Fullscreen &rarr;
                    </a>
                </div>

                <div class="mvc-pdf-embed-container">
                    <iframe src="<?php echo esc_url($pdf_url); ?>#toolbar=1&navpanes=0&scrollbar=1" class="mvc-pdf-iframe" title="<?php echo esc_attr($title); ?>">
                        <p style="padding: 30px; text-align: center; color: #fff;">
                            Your browser does not support embedded PDF viewing.
                            <a href="<?php echo esc_url($pdf_url); ?>" target="_blank" style="color: #D4AF37; text-decoration: underline;">Click here to download the official Tender PDF directly &rarr;</a>
                        </p>
                    </iframe>
                </div>

                <div class="mvc-pdf-mobile-callout">
                    📱 On Mobile or Tablet? <a href="<?php echo esc_url($pdf_url); ?>" target="_blank" style="color: #800000; font-weight: 800; text-decoration: underline;">Tap here to open full Tender PDF document directly</a>.
                </div>
            </section>
        <?php endif; ?>

        <article class="mvc-letterhead-card">
            <header class="mvc-lh-header">
                <?php if (!empty($logo_url)) : ?>
                    <img src="<?php echo esc_url($logo_url); ?>" alt="MV College Crest" class="mvc-lh-logo">
                <?php endif; ?>
                <div class="mvc-title-lockup mvc-lh-lockup">
                    <h2 class="mvc-lh-inst-en">Maharshi Vishwamitra Mahavidyalaya, Buxar</h2>
                    <div class="mvc-lh-inst-hi">महर्षि विश्वामित्र महाविद्यालय, बक्सर</div>
                </div>
                <div class="mvc-lh-inst-sub">A Premier Constituent Unit of Veer Kunwar Singh University, Ara (Bihar) &bull; Purchase &amp; Finance Committee &bull; AISHE: C-27158</div>
                <div class="mvc-lh-inst-addr">Charitravan, Buxar - 802101 &bull; Email: mvcollegebuxar@gmail.com</div>
            </header>

            <div class="mvc-lh-dispatch-row">
                <span>TENDER REF: <?php echo esc_html($ref_no); ?></span>
                <span>PUBLISHED: <?php echo esc_html($disp_date); ?></span>
            </div>

            <div class="mvc-lh-order-banner">
                <span>PUBLIC PROCUREMENT &amp; TENDER NOTICE / सार्वजनिक निविदा सूचना</span>
            </div>

            <div class="mvc-lh-subject-box">
                <span class="mvc-lh-subject-label">Tender Scope / विषय:</span>
                <?php echo esc_html($title); ?>
            </div>

            <div class="mvc-lh-body-text">
                <?php
                if (!empty($content)) {
                    echo wp_kses_post(apply_filters('the_content', $content));
                } else {
                    ?>
                    <p>Sealed quotations / technical &amp; financial bids are invited from eligible and experienced vendors, contractors, and authorized suppliers for <strong><?php echo esc_html($title); ?></strong> under <strong><?php echo esc_html($cat_name); ?></strong>.</p>
                    <p>Interested bidders are requested to review the complete tender notice, eligibility norms, technical specifications, and submission schedule provided in the official PDF document attached above.</p>
                    <?php
                }
                ?>
            </div>

            <footer class="mvc-lh-signatory-row">
                <div class="mvc-lh-copies-box">
                    <strong>Procurement Details:</strong><br>
                    1. Category: <?php echo esc_html($cat_name); ?><br>
                    2. Status: <?php echo esc_html($tender_status); ?><br>
                    <?php if (!empty($disp_deadline)) : ?>
                    3. Bid Closing Date: <?php echo esc_html($disp_deadline); ?><br>
                    <?php endif; ?>
                    4. Office Archive: Purchase &amp; Finance Committee, M.V. College, Buxar
                </div>

                <div class="mvc-lh-sign-box">
                    <div class="mvc-lh-sign-title">By Order of the Principal</div>
                    <div class="mvc-lh-sign-name">Purchase &amp; Finance Committee</div>
                    <div class="mvc-lh-sign-desig">M.V. College, Buxar</div>
                    <span class="mvc-lh-seal-badge">Official Procurement Gazette</span>
                </div>
            </footer>
        </article>

        <?php
        $related_tenders = new WP_Query(array(
            'post_type'      => 'tender',
            'posts_per_page' => 3,
            'post__not_in'   => array($current_post_id),
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
        ));

        if ($related_tenders->have_posts()) :
            ?>
            <section class="mvc-related-notices-sec">
                <h3 class="mvc-sec-heading">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6z"/></svg>
                    Recent Public Tenders &amp; Quotations
                </h3>
                <div class="mvc-related-grid">
                    <?php
                    while ($related_tenders->have_posts()) : $related_tenders->the_post();
                        $r_id       = get_the_ID();
                        $r_date_raw = get_post_meta($r_id, 'tender_date', true);
                        $r_disp_d   = $r_date_raw ? (strtotime($r_date_raw) ? date('d M Y', strtotime($r_date_raw)) : $r_date_raw) : get_the_date('d M Y', $r_id);
                        $r_pdf      = function_exists('get_field') ? get_field('pdf_file', $r_id) : '';
                        $r_pdf_url  = '';
                        if (is_array($r_pdf) && !empty($r_pdf['url'])) $r_pdf_url = $r_pdf['url'];
                        elseif (is_numeric($r_pdf) && (int) $r_pdf > 0) $r_pdf_url = wp_get_attachment_url((int) $r_pdf);
                        elseif (is_string($r_pdf) && !empty($r_pdf) && $r_pdf !== '0') $r_pdf_url = $r_pdf;
                        if (empty($r_pdf_url)) {
                            $r_att_id = get_post_meta($r_id, '_pdf_attachment_id', true);
                            if ($r_att_id) $r_pdf_url = wp_get_attachment_url((int) $r_att_id);
                        }
                        if (empty($r_pdf_url)) $r_pdf_url = get_post_meta($r_id, '_pdf_url', true);
                        ?>
                        <div class="mvc-related-card">
                            <div>
                                <div class="mvc-related-date">📅 <?php echo esc_html($r_disp_d); ?></div>
                                <a href="<?php echo esc_url(get_permalink($r_id)); ?>" class="mvc-related-title">
                                    <?php the_title(); ?>
                                </a>
                            </div>
                            <div style="display: flex; gap: 10px; margin-top: 12px;">
                                <?php if ($r_pdf_url) : ?>
                                    <a href="<?php echo esc_url($r_pdf_url); ?>" target="_blank" rel="noopener" class="mvc-related-btn">
                                        📄 PDF Direct &rarr;
                                    </a>
                                <?php endif; ?>
                                <a href="<?php the_permalink(); ?>" class="mvc-related-btn" style="color: var(--mvc-navy);">
                                    Details &rarr;
                                </a>
                            </div>
                        </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </section>
        <?php endif; ?>

        <nav class="mvc-portal-nav-footer">
            <a href="<?php echo esc_url(home_url('/')); ?>">&larr; Return to College Homepage</a>
            <a href="<?php echo esc_url(home_url('/tender/')); ?>">View All Public Tenders &rarr;</a>
        </nav>

    </div>
</div>

<?php
get_footer();
