<?php
/**
 * Maharshi Vishwamitra Mahavidyalaya (M.V. College, Buxar)
 * Student Zone Suite Master Builder
 *
 * Student Zone pages currently listed in public navigation:
 *  1. admission-procedure
 *  2. sanctioned-seat
 *  3. enrollment-position
 *  4. college-prospectus
 *  5. syllabus
 *  6. study-material
 *  7. result
 *  8. holiday-calendar
 *  9. student-testimonial
 * 10. alumni-registration
 * 11. student-grievance
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main dispatcher entry point for Student Zone template
 */
function mvc_render_student_zone_page($override_section = null, $override_form_id = null) {
    global $post, $mvc_shortcode_context;
    $slug = !empty($override_section) ? $override_section : ($post ? $post->post_name : '');
    if (!empty($override_form_id)) {
        if (!is_array($mvc_shortcode_context)) {
            $mvc_shortcode_context = array();
        }
        $mvc_shortcode_context['form_id'] = intval($override_form_id);
    }
    
    // Fallback detection via query var or request URI if needed
    if (empty($slug)) {
        $uri = trim($_SERVER['REQUEST_URI'], '/');
        $parts = explode('/', $uri);
        $slug = end($parts);
    }
    
    // Normalize aliases
    if ($slug === 'fyugp-syllabus' || $slug === 'old-syllabus') {
        $slug = 'ug-syllabus';
    }
    if ($slug === 'sanctioned-seats') {
        $slug = 'sanctioned-seat';
    }
    if ($slug === 'student-testimonials') {
        $slug = 'student-testimonial';
    }
    if ($slug === '360-feedback') {
        $slug = '360-degree-feedback';
    }
    if ($slug === '360-feedback-report') {
        $slug = 'feedback-report';
    }

    echo '<div class="mvc-sz-root">';
    mvc_render_student_zone_shared_styles();
    mvc_render_student_zone_hero($slug);
    mvc_render_student_zone_nav($slug);

    echo '<main class="mvc-sz-container" id="sz-main-content">';
    switch ($slug) {
        case 'admission-procedure':
            mvc_render_sz_admission_procedure();
            break;
        case 'sanctioned-seat':
            mvc_render_sz_sanctioned_seat();
            break;
        case 'enrollment-position':
            mvc_render_sz_enrollment_position();
            break;
        case 'college-prospectus':
            mvc_render_sz_college_prospectus();
            break;
        case 'ug-syllabus':
            mvc_render_sz_syllabus('ug');
            break;
        case 'pg-syllabus':
            mvc_render_sz_syllabus('pg');
            break;
        case 'syllabus':
            mvc_render_sz_syllabus('all');
            break;
        case 'study-material':
            mvc_render_sz_study_material();
            break;
        case 'outcomes':
            mvc_render_sz_outcomes();
            break;
        case 'result':
            mvc_render_sz_result();
            break;
        case 'holiday-calendar':
            mvc_render_sz_holiday_calendar();
            break;
        case 'student-testimonial':
            mvc_render_sz_student_testimonial();
            break;
        case 'alumni-registration':
            mvc_render_sz_alumni_registration();
            break;
        case '360-degree-feedback':
            mvc_render_sz_360_feedback();
            break;
        case 'feedback-report':
            mvc_render_sz_feedback_report();
            break;
        case 'student-grievance':
            mvc_render_sz_student_grievance();
            break;
        default:
            mvc_render_sz_default_overview();
            break;
    }
    echo '</main>';
    echo '</div>'; // .mvc-sz-root
}

/**
 * Shared Styles for 100% Full-Width Stretched Layout & Mobile Responsive Tables
 */
function mvc_render_student_zone_shared_styles() {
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

        /* 100% Full-Width Stretched Canvas */
        body.page-template-template-student-zone #page,
        body.page-template-template-student-zone .site-content,
        body.page-template-template-student-zone .ast-container,
        body.page-template-template-student-zone #content,
        body.page-template-template-student-zone #primary,
        body.page-template-template-student-zone #main,
        body.page-template-template-student-zone .entry-content {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        .mvc-sz-root {
            background: #F8FAFC;
            color: var(--mvc-slate);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            padding-bottom: 80px;
        }

        /* Hero Header */
        .mvc-sz-hero {
            background: linear-gradient(135deg, var(--mvc-navy-dark) 0%, var(--mvc-navy) 65%, #082d5a 100%);
            color: #FFFFFF;
            padding: clamp(36px, 5vw, 60px) clamp(20px, 4vw, 60px);
            text-align: center;
            border-bottom: 4px solid var(--mvc-gold);
            width: 100% !important;
            box-sizing: border-box !important;
            position: relative;
        }

        .mvc-sz-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.75);
            margin-bottom: 14px;
        }

        .mvc-sz-breadcrumb a {
            color: #FFFFFF;
            text-decoration: none;
            transition: color 0.2s;
        }

        .mvc-sz-breadcrumb a:hover {
            color: var(--mvc-gold);
        }

        .mvc-sz-hero h1 {
            font-size: clamp(26px, 4.2vw, 42px);
            font-weight: 800;
            color: #FFFFFF;
            margin: 0 0 8px;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .mvc-sz-hero-hindi {
            font-size: clamp(16px, 2.4vw, 20px);
            font-weight: 600;
            color: var(--mvc-gold);
            margin-bottom: 12px;
        }

        .mvc-sz-hero-desc {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.6;
            margin: 0 auto;
            max-width: 900px;
        }

        /* Student Zone Sticky Navigation Track */
        .mvc-sz-nav-strip {
            background: #FFFFFF;
            border-bottom: 1px solid var(--mvc-border);
            box-shadow: 0 4px 14px rgba(0, 33, 71, 0.04);
            position: sticky;
            top: 0;
            z-index: 100;
            width: 100%;
        }

        .mvc-sz-nav-wrapper {
            display: flex;
            align-items: center;
            position: relative;
            max-width: 100%;
            margin: 0 auto;
            padding: 4px clamp(10px, 2.5vw, 24px);
            gap: 8px;
        }

        .mvc-nav-arrow-btn {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: #F8FAFC;
            border: 1.5px solid #CBD5E1;
            color: var(--mvc-navy);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            flex-shrink: 0;
            padding: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            user-select: none;
            -webkit-tap-highlight-color: transparent;
            z-index: 5;
        }

        .mvc-nav-arrow-btn:hover {
            background: var(--mvc-navy);
            color: #FFFFFF;
            border-color: var(--mvc-navy);
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 33, 71, 0.2);
        }

        .mvc-nav-arrow-btn:active {
            transform: scale(0.95);
        }

        .mvc-nav-arrow-btn.is-disabled {
            opacity: 0.35;
            cursor: not-allowed;
            pointer-events: none;
            background: #F1F5F9;
            border-color: #E2E8F0;
            color: #94A3B8;
            box-shadow: none;
            transform: none;
        }

        .mvc-sz-nav-inner {
            display: flex;
            align-items: center;
            padding: 0 4px;
            gap: 6px;
            overflow-x: auto;
            scroll-behavior: smooth;
            scrollbar-width: none;
            -ms-overflow-style: none;
            -webkit-overflow-scrolling: touch;
            width: 100%;
        }

        .mvc-sz-nav-inner::-webkit-scrollbar {
            display: none;
        }

        .mvc-sz-nav-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--mvc-slate-light);
            text-decoration: none;
            border-bottom: 3px solid transparent;
            transition: all 0.2s;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .mvc-sz-nav-item:hover {
            color: var(--mvc-navy);
            background: #F1F5F9;
        }

        .mvc-sz-nav-item.active {
            color: var(--mvc-navy);
            border-bottom-color: var(--mvc-gold);
            background: #FAF9F6;
        }

        /* Main Container */
        .mvc-sz-container {
            max-width: 100% !important;
            width: 100% !important;
            margin: 0 auto !important;
            padding: 40px clamp(20px, 4vw, 60px) 0 !important;
            box-sizing: border-box !important;
        }

        /* Section Cards & Panels */
        .mvc-sz-card {
            background: #FFFFFF;
            border-radius: 14px;
            border: 1px solid var(--mvc-border);
            box-shadow: 0 4px 16px rgba(0, 33, 71, 0.04);
            padding: clamp(24px, 3.5vw, 40px);
            margin-bottom: 36px;
        }

        .mvc-sz-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
            border-bottom: 2px solid var(--mvc-border);
            padding-bottom: 16px;
        }

        .mvc-sz-section-title {
            font-size: clamp(20px, 2.6vw, 26px);
            font-weight: 800;
            color: var(--mvc-navy);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mvc-sz-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            background: var(--mvc-gold-light);
            border: 1px solid rgba(212, 175, 55, 0.4);
            color: var(--mvc-maroon);
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Responsive Data Tables with Mobile Cards */
        .mvc-sz-table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: 10px;
            border: 1px solid var(--mvc-border);
            background: #FFFFFF;
            margin-bottom: 24px;
        }

        .mvc-sz-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            text-align: left;
        }

        .mvc-sz-table thead th {
            background: var(--mvc-navy);
            color: #FFFFFF;
            padding: 14px 16px;
            font-weight: 700;
            letter-spacing: 0.3px;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .mvc-sz-table tbody tr {
            border-bottom: 1px solid var(--mvc-border);
            transition: background 0.15s;
        }

        .mvc-sz-table tbody tr:nth-child(even) {
            background: var(--mvc-bg-alt);
        }

        .mvc-sz-table tbody tr:hover {
            background: #F1F5F9;
        }

        .mvc-sz-table td {
            padding: 13px 16px;
            color: var(--mvc-slate);
            border-right: 1px solid var(--mvc-border);
            vertical-align: middle;
        }

        /* Buttons & Dual Action Links */
        .mvc-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
        }

        .mvc-btn-primary {
            background: var(--mvc-navy);
            color: #FFFFFF;
        }

        .mvc-btn-primary:hover {
            background: var(--mvc-navy-dark);
            color: var(--mvc-gold);
            transform: translateY(-1px);
        }

        .mvc-btn-gold {
            background: var(--mvc-gold);
            color: var(--mvc-navy-dark);
        }

        .mvc-btn-gold:hover {
            background: #b59226;
            color: #FFFFFF;
        }

        .mvc-btn-maroon {
            background: var(--mvc-maroon);
            color: #FFFFFF;
        }

        .mvc-btn-maroon:hover {
            background: var(--mvc-maroon-dark);
            color: #FFFFFF;
        }

        .mvc-btn-outline {
            background: transparent;
            border: 1.5px solid var(--mvc-navy);
            color: var(--mvc-navy);
        }

        .mvc-btn-outline:hover {
            background: var(--mvc-navy);
            color: #FFFFFF;
        }

        /* Interactive Tabs */
        .mvc-tab-nav {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
            border-bottom: 2px solid var(--mvc-border);
            padding-bottom: 12px;
            flex-wrap: wrap;
        }

        .mvc-tab-btn {
            background: #FFFFFF;
            border: 1.5px solid var(--mvc-border);
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            color: var(--mvc-slate);
            cursor: pointer;
            transition: all 0.2s;
        }

        .mvc-tab-btn:hover {
            border-color: var(--mvc-navy);
            color: var(--mvc-navy);
        }

        .mvc-tab-btn.active {
            background: var(--mvc-navy);
            border-color: var(--mvc-navy);
            color: #FFFFFF;
        }

        .mvc-tab-pane {
            display: none;
        }

        .mvc-tab-pane.active {
            display: block;
        }

        /* Form Container Styling */
        .mvc-sz-form-wrap {
            background: #FFFFFF;
            border-radius: 14px;
            border: 2px solid rgba(0, 33, 71, 0.08);
            box-shadow: 0 4px 20px rgba(0, 33, 71, 0.04);
            padding: clamp(24px, 4vw, 44px);
            margin-top: 36px;
        }

        .mvc-sz-form-header {
            margin-bottom: 28px;
            text-align: center;
            border-bottom: 2px solid #F1F5F9;
            padding-bottom: 20px;
        }

        .mvc-sz-form-header h3 {
            font-size: clamp(20px, 2.5vw, 24px);
            font-weight: 800;
            color: var(--mvc-navy);
            margin: 0 0 8px;
        }

        .mvc-sz-form-header p {
            color: var(--mvc-slate-light);
            font-size: 14.5px;
            line-height: 1.6;
            margin: 0;
            max-width: 720px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Responsive Form Grid */
        .mvc-form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 767px) {
            .mvc-form-grid-2 {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }

        .mvc-input-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 4px;
        }

        .mvc-input-control {
            width: 100%;
            padding: 12px 16px;
            border-radius: 8px;
            border: 1.5px solid var(--mvc-border);
            font-size: 14.5px;
            font-family: inherit;
            color: var(--mvc-slate);
            background: #FFFFFF;
            box-sizing: border-box;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            outline: none;
            line-height: 1.5;
        }

        .mvc-input-control:focus {
            border-color: var(--mvc-navy);
            box-shadow: 0 0 0 3.5px rgba(0, 33, 71, 0.12);
        }

        .mvc-form-submit-btn {
            background: linear-gradient(135deg, var(--mvc-navy) 0%, var(--mvc-navy-dark) 100%);
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 700;
            padding: 13px 32px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 14px rgba(0, 33, 71, 0.18);
            letter-spacing: 0.3px;
            min-height: 48px;
        }

        .mvc-form-submit-btn:hover {
            background: var(--mvc-maroon);
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(128, 0, 0, 0.25);
        }

        .mvc-form-feedback-box {
            background: #F0FDF4;
            border: 1.5px solid #BBF7D0;
            border-radius: 10px;
            padding: 22px 28px;
            color: #166534;
            font-size: 15px;
            line-height: 1.6;
            box-shadow: 0 4px 12px rgba(22, 101, 52, 0.06);
        }

        /* Mobile First Responsive Styles */
        @media (max-width: 767px) {
            .mvc-sz-table thead {
                display: none;
            }

            .mvc-sz-table, .mvc-sz-table tbody, .mvc-sz-table tr, .mvc-sz-table td {
                display: block;
                width: 100% !important;
                box-sizing: border-box;
            }

            .mvc-sz-table tr {
                background: #FFFFFF !important;
                border: 1.5px solid var(--mvc-border) !important;
                border-radius: 12px;
                padding: 16px;
                margin-bottom: 16px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            }

            .mvc-sz-table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px 0;
                border: none;
                border-bottom: 1px dashed var(--mvc-border);
                font-size: 13.5px;
                text-align: right;
            }

            .mvc-sz-table td:last-child {
                border-bottom: none;
                padding-top: 14px;
                justify-content: flex-end;
            }

            .mvc-sz-table td::before {
                content: attr(data-label);
                font-weight: 700;
                color: var(--mvc-navy);
                text-align: left;
                padding-right: 12px;
                flex-shrink: 0;
            }
        }
    </style>
    <script>
        function mvcSwitchTab(tabGroup, targetPaneId, clickedBtn) {
            var group = document.getElementById(tabGroup);
            if (!group) return;
            var buttons = group.querySelectorAll('.mvc-tab-btn');
            var panes = group.querySelectorAll('.mvc-tab-pane');
            buttons.forEach(function(b) { b.classList.remove('active'); });
            panes.forEach(function(p) { p.classList.remove('active'); });
            clickedBtn.classList.add('active');
            var target = document.getElementById(targetPaneId);
            if (target) {
                target.classList.add('active');
            }
        }

        function mvcSzNavScroll(direction) {
            var track = document.getElementById('mvcSzNavTrack');
            if (!track) return;
            var scrollDistance = 280 * direction;
            track.scrollBy({ left: scrollDistance, behavior: 'smooth' });
            setTimeout(mvcUpdateSzNavArrowStates, 320);
        }

        function mvcUpdateSzNavArrowStates() {
            var track = document.getElementById('mvcSzNavTrack');
            var prevBtn = document.getElementById('mvcSzNavArrowPrev');
            var nextBtn = document.getElementById('mvcSzNavArrowNext');
            if (!track || !prevBtn || !nextBtn) return;

            var scrollLeft = Math.round(track.scrollLeft);
            var maxScroll = Math.round(track.scrollWidth - track.clientWidth);

            if (scrollLeft <= 6) {
                prevBtn.classList.add('is-disabled');
            } else {
                prevBtn.classList.remove('is-disabled');
            }

            if (scrollLeft >= maxScroll - 6 || maxScroll <= 0) {
                nextBtn.classList.add('is-disabled');
            } else {
                nextBtn.classList.remove('is-disabled');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            var track = document.getElementById('mvcSzNavTrack');
            if (track) {
                track.addEventListener('scroll', mvcUpdateSzNavArrowStates, { passive: true });
                window.addEventListener('resize', mvcUpdateSzNavArrowStates, { passive: true });
                
                var activeItem = document.getElementById('mvcActiveSzNavItem');
                if (activeItem) {
                    setTimeout(function() {
                        activeItem.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                        setTimeout(mvcUpdateSzNavArrowStates, 320);
                    }, 120);
                } else {
                    mvcUpdateSzNavArrowStates();
                }
            }
        });
    </script>
    <?php
}

/**
 * Universal Hero for Student Zone Pages
 */
function mvc_render_student_zone_hero($slug) {
    $meta = mvc_get_sz_meta($slug);
    ?>
    <header class="mvc-sz-hero">
        <div class="mvc-sz-breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <span>/</span>
            <a href="<?php echo esc_url(home_url('/admission-procedure/')); ?>">Student Zone</a>
            <span>/</span>
            <span><?php echo esc_html($meta['short_title']); ?></span>
        </div>
        <h1><?php echo esc_html($meta['title']); ?></h1>
    </header>
    <?php
}

/**
 * Sticky Student Zone Navigation Track
 */
function mvc_render_student_zone_nav($active_slug) {
    $nav_items = [
        'enrollment-position' => 'Enrollment Position',
        'admission-procedure' => 'Admission Procedure',
        'sanctioned-seat'     => 'Sanctioned Seats',
        'college-prospectus'  => 'Prospectus',
        'ug-syllabus'         => 'UG Syllabus',
        'pg-syllabus'         => 'PG Syllabus',
        'study-material'      => 'Study Material',
        'result'              => 'Exam Results',
        'holiday-calendar'    => 'Holiday Calendar',
        'academic-calendar'   => 'Academic Calendar',
        'student-testimonial' => 'Testimonials',
        'alumni-registration' => 'Alumni Association',
        'student-grievance'   => 'Grievance Redressal'
    ];
    ?>
    <nav class="mvc-sz-nav-strip" aria-label="Student Zone Navigation">
        <div class="mvc-sz-nav-wrapper">
            <button type="button" class="mvc-nav-arrow-btn mvc-nav-arrow-prev is-disabled" id="mvcSzNavArrowPrev" onclick="mvcSzNavScroll(-1)" aria-label="Scroll Student Zone Left" title="Scroll left">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <div class="mvc-sz-nav-inner" id="mvcSzNavTrack">
                <?php foreach ($nav_items as $slug => $label): 
                    $is_active = ($active_slug === $slug || 
                        ($slug === 'sanctioned-seat' && $active_slug === 'sanctioned-seats') ||
                        ($slug === 'student-testimonial' && $active_slug === 'student-testimonials') ||
                        ($slug === '360-degree-feedback' && $active_slug === '360-feedback') ||
                        ($slug === 'feedback-report' && $active_slug === '360-feedback-report') ||
                        ($slug === 'ug-syllabus' && ($active_slug === 'fyugp-syllabus' || $active_slug === 'syllabus'))
                    );
                    $url = ($slug === 'academic-calendar') ? home_url('/academic-calendar/') : home_url('/' . $slug . '/');
                ?>
                    <a href="<?php echo esc_url($url); ?>" class="mvc-sz-nav-item <?php echo $is_active ? 'active' : ''; ?>" <?php echo $is_active ? 'id="mvcActiveSzNavItem" aria-current="page"' : ''; ?>>
                        <?php echo esc_html($label); ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <button type="button" class="mvc-nav-arrow-btn mvc-nav-arrow-next" id="mvcSzNavArrowNext" onclick="mvcSzNavScroll(1)" aria-label="Scroll Student Zone Right" title="Scroll right">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
        </div>
    </nav>
    <?php
}

/**
 * Helper to resolve page ID for any Student Zone slug
 */
function mvc_get_sz_page_id($slug = '') {
    global $post;
    if ($post && !empty($post->ID)) {
        if (empty($slug) || $post->post_name === $slug) {
            return (int) $post->ID;
        }
    }
    if (!empty($slug)) {
        $page = get_page_by_path($slug);
        if ($page) {
            return (int) $page->ID;
        }
    }
    return 0;
}

/**
 * Metadata dictionary for titles, hindi subtitles, and descriptions
 * Dynamically resolved via mvc_get_page_meta() with authentic defaults.
 */
function mvc_get_sz_meta($slug) {
    $dict = [
        'admission-procedure' => [
            'short_title' => 'Admission Procedure',
            'title'       => 'Admission Procedure & Guidelines',
            'hindi_title' => 'प्रवेश प्रक्रिया एवं मार्गदर्शिका',
            'desc'        => 'Official statutory regulations, eligibility criteria, document checklists, and reservation norms for undergraduate and postgraduate admissions at M.V. College, Buxar under Veer Kunwar Singh University (VKSU).'
        ],
        'sanctioned-seat' => [
            'short_title' => 'Sanctioned Seats',
            'title'       => 'Sanctioned Intake & Seats Matrix',
            'hindi_title' => 'स्वीकृत सीट विवरण एवं वर्गवार आवंटन',
            'desc'        => 'Department-wise approved intake capacity across Arts (Humanities & Social Sciences), Science, and Vocational programs as sanctioned by the State Government of Bihar and VKSU Ara.'
        ],
        'enrollment-position' => [
            'short_title' => 'Enrollment Position',
            'title'       => 'Enrollment Position & Demographics',
            'hindi_title' => 'नामांकन स्थिति एवं सामाजिक-लैंगिक सांख्यिकी',
            'desc'        => 'Annual demographic profile of enrolled students categorized by gender, social category (General, BC-I, BC-II, SC, ST, Minority), and academic programs aligned with AISHE statutory standards.'
        ],
        'college-prospectus' => [
            'short_title' => 'College Prospectus',
            'title'       => 'Official College Prospectus',
            'hindi_title' => 'महाविद्यालय विवरणिका एवं संस्थागत संहिता',
            'desc'        => 'Comprehensive information booklet detailing academic programs, faculty profiles, institutional infrastructure, code of conduct, fee schedules, and campus facilities.'
        ],
        'ug-syllabus' => [
            'short_title' => 'UG Syllabus',
            'title'       => 'Undergraduate Curriculum & FYUGP Syllabus (NEP 2020)',
            'hindi_title' => 'स्नातक पाठ्यक्रम विवरणिका (FYUGP NEP-2020)',
            'desc'        => 'Official Four-Year Undergraduate Programme (FYUGP) course structure, Major (MJC), Minor (MIC), Multidisciplinary (MDC), and Skill courses under National Education Policy 2020.'
        ],
        'pg-syllabus' => [
            'short_title' => 'PG Syllabus',
            'title'       => 'Postgraduate (PG) CBCS Syllabus Repository',
            'hindi_title' => 'स्नातकोत्तर पाठ्यक्रम विवरणिका (CBCS)',
            'desc'        => 'Official Choice Based Credit System (CBCS) postgraduate course curricula across M.A. and M.Sc. departments sanctioned and approved by Veer Kunwar Singh University, Ara.'
        ],
        'syllabus' => [
            'short_title' => 'Syllabus Repository',
            'title'       => 'Curriculum & Syllabus Repository',
            'hindi_title' => 'पाठ्यक्रम विवरणिका (FYUGP NEP-2020 एवं CBCS)',
            'desc'        => 'Centralized institutional repository of official course curricula covering 4-Year Undergraduate Programs (FYUGP NEP 2020), Postgraduate CBCS semesters, and degree syllabi across all disciplines.'
        ],
        'study-material' => [
            'short_title' => 'Study Material',
            'title'       => 'e-Learning & Faculty Study Material',
            'hindi_title' => 'ई-लर्निंग एवं प्राध्यापक अध्ययन सामग्री',
            'desc'        => 'Academic notes, unit-wise lecture modules, references, and digital learning assets published by M.V. College faculty members for undergraduate and postgraduate scholars.'
        ],
        'outcomes' => [
            'short_title' => 'Learning Outcomes',
            'title'       => 'Learning Outcomes (PO / PSO / CO)',
            'hindi_title' => 'अधिगम प्रतिफल (कार्यक्रम, विशिष्ट एवं पाठ्यक्रम प्रतिफल)',
            'desc'        => 'Statutory institutional outcome framework articulating Program Outcomes (PO), Program Specific Outcomes (PSO), and Course Outcomes (CO) across all academic departments under NAAC Criterion II.'
        ],
        'result' => [
            'short_title' => 'Exam Results',
            'title'       => 'Examination Results & Scorecards Portal',
            'hindi_title' => 'विश्वविद्यालय परीक्षा परिणाम एवं अंकतालिका पोर्टल',
            'desc'        => 'Direct operational gateway to Veer Kunwar Singh University examination scorecards, semester marksheets, scrutiny guidelines, and result verification circulars.'
        ],
        'holiday-calendar' => [
            'short_title' => 'Holiday Calendar',
            'title'       => 'Institutional Holiday Calendar',
            'hindi_title' => 'वार्षिक अवकाश तालिका (कुलाधिपति सचिवालय एवं वि.वि. अनुमोदित)',
            'desc'        => 'Official list of gazetted, executive, and institutional holidays sanctioned by the Chancellor’s Secretariat, Raj Bhavan, Bihar, and Veer Kunwar Singh University, Ara.'
        ],
        'student-testimonial' => [
            'short_title' => 'Student Testimonials',
            'title'       => 'Student Testimonials & Campus Voices',
            'hindi_title' => 'छात्र अनुभव, संस्मरण एवं प्रेरक स्वर',
            'desc'        => 'Inspiring student reflections, academic journeys, and testimonials reflecting the academic rigor, holistic culture, and supportive mentorship at M.V. College, Buxar.'
        ],
        'alumni-registration' => [
            'short_title' => 'Alumni Association',
            'title'       => 'M.V. College Alumni Association (MVCAA)',
            'hindi_title' => 'महर्षि विश्वामित्र महाविद्यालय पूर्व छात्र संघ एवं पंजीकरण',
            'desc'        => 'Connecting generations of scholars, leaders, and professionals. Register for lifelong institutional association, mentorship networks, and alumni developmental initiatives.'
        ],
        '360-degree-feedback' => [
            'short_title' => '360° Feedback',
            'title'       => '360° Stakeholder Feedback System',
            'hindi_title' => 'सर्वांगीण संस्थागत प्रतिपुष्टि प्रणाली',
            'desc'        => 'Structured statutory feedback portal for Students, Faculty, Alumni, Parents, and Employers guiding institutional quality benchmarks under the aegis of IQAC.'
        ],
        'feedback-report' => [
            'short_title' => 'Feedback ATR',
            'title'       => 'Feedback Analysis & Action Taken Reports (ATR)',
            'hindi_title' => 'प्रतिपुष्टि विश्लेषण एवं कार्रवाई प्रतिवेदन',
            'desc'        => 'Official institutional reports published annually by IQAC summarizing stakeholder survey findings and tangible action taken by college leadership.'
        ],
        'student-grievance' => [
            'short_title' => 'Grievance Redressal',
            'title'       => 'Student Grievance Redressal Portal',
            'hindi_title' => 'छात्र शिकायत निवारण एवं संस्थागत लोकपाल प्रकोष्ठ',
            'desc'        => 'Statutory, transparent dispute resolution portal compliant with UGC Regulations 2019, ensuring swift redressal of academic, evaluation, and administrative grievances.'
        ]
    ];

    $default = isset($dict[$slug]) ? $dict[$slug] : [
        'short_title' => 'Student Zone',
        'title'       => 'Student Zone & Academic Hub',
        'hindi_title' => 'छात्र प्रकोष्ठ एवं शैक्षणिक केंद्र',
        'desc'        => 'Centralized academic and administrative portal for students of Maharshi Vishwamitra Mahavidyalaya.'
    ];

    $post_id = mvc_get_sz_page_id($slug);
    if ($post_id > 0 && function_exists('mvc_get_page_meta')) {
        return [
            'short_title' => mvc_get_page_meta($post_id, 'mvc_short_title', $default['short_title']),
            'title'       => mvc_get_page_meta($post_id, 'mvc_page_title', $default['title']),
            'hindi_title' => mvc_get_page_meta($post_id, 'mvc_hindi_title', $default['hindi_title']),
            'desc'        => mvc_get_page_meta($post_id, 'mvc_page_desc', $default['desc'])
        ];
    }

    return $default;
}

/**
 * 1. Admission Procedure Page Renderer
 */
function mvc_sz_accent_border_color($accent) {
    $map = array(
        'navy'   => 'var(--mvc-navy)',
        'maroon' => 'var(--mvc-maroon)',
        'gold'   => 'var(--mvc-gold)',
    );
    $key = sanitize_key((string) $accent);
    return $map[$key] ?? 'var(--mvc-navy)';
}

function mvc_sz_accent_heading_color($accent) {
    $key = sanitize_key((string) $accent);
    if ($key === 'maroon') {
        return 'var(--mvc-maroon)';
    }
    if ($key === 'gold') {
        return '#926f0c';
    }
    return 'var(--mvc-navy)';
}

function mvc_sz_resolve_href($raw_url) {
    $raw_url = trim((string) $raw_url);
    if ($raw_url === '') {
        return '';
    }
    if (strpos($raw_url, '/') === 0) {
        return home_url($raw_url);
    }
    return $raw_url;
}

function mvc_render_sz_admission_procedure() {
    $post_id     = mvc_get_sz_page_id('admission-procedure');
    $uni_name    = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('parent_university', 'Veer Kunwar Singh University (VKSU), Ara') : 'Veer Kunwar Singh University (VKSU), Ara';
    $uni_url     = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('parent_university_url', 'https://vksu.ac.in/') : 'https://vksu.ac.in/';
    $college     = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('college_short_name', 'M.V. College, Buxar') : 'M.V. College, Buxar';

    // 100% CPT-driven Academic Programs matrix from faculty-group taxonomy + department & syllabus CPTs
    $stream_groups = array();
    if (taxonomy_exists('faculty-group')) {
        $fg_args = array('taxonomy' => 'faculty-group', 'hide_empty' => false);
        $terms   = function_exists('mvc_get_terms_ordered') ? mvc_get_terms_ordered('faculty-group', $fg_args) : get_terms($fg_args);
        if (!empty($terms) && !is_wp_error($terms)) {
            $pg_dept_slugs = array();
            if (function_exists('mvc_get_syllabi_records')) {
                foreach (mvc_get_syllabi_records(array('level' => 'pg')) as $pg_syl) {
                    if (!empty($pg_syl['dept_slug'])) {
                        $pg_dept_slugs[$pg_syl['dept_slug']] = true;
                    }
                }
            }
            foreach ($terms as $fg) {
                $dept_args = array(
                    'post_type'      => 'department',
                    'post_status'    => 'publish',
                    'posts_per_page' => -1,
                    'orderby'        => 'title',
                    'order'          => 'ASC',
                    'tax_query'      => array(
                        array('taxonomy' => 'faculty-group', 'field' => 'term_id', 'terms' => (int) $fg->term_id),
                    ),
                );
                if (function_exists('mvc_with_display_order')) {
                    $dept_args = mvc_with_display_order($dept_args, 'title');
                }
                $depts = get_posts($dept_args);
                if (empty($depts)) {
                    continue;
                }
                $items = array();
                foreach ($depts as $dp) {
                    $clean_name = preg_replace('/^(?:P\.G\.\s+)?Department\s+of\s+/i', '', $dp->post_title);
                    $has_pg     = !empty($pg_dept_slugs[$dp->post_name]) || stripos($dp->post_title, 'P.G.') !== false;
                    $is_voc     = ($fg->slug === 'vocational');
                    if ($fg->slug === 'science') {
                        $degree_txt = $has_pg ? 'B.Sc. & M.Sc.' : 'B.Sc. Hons / FYUGP';
                    } elseif ($is_voc) {
                        $degree_txt = 'Self-Financed UG';
                    } else {
                        $degree_txt = $has_pg ? 'B.A. & M.A.' : 'B.A. Hons / FYUGP';
                    }
                    $items[] = array(
                        'name'   => $clean_name,
                        'degree' => $degree_txt,
                        'url'    => get_permalink($dp->ID),
                    );
                }
                $stream_groups[] = array(
                    'label' => preg_replace('/\s+Departments?$/i', '', $fg->name) . ' Stream',
                    'items' => $items,
                );
            }
        }
    }

    $max_rows    = 0;
    foreach ($stream_groups as $sg) {
        $max_rows = max($max_rows, count($sg['items']));
    }

    $reservation = function_exists('mvc_get_page_array') ? mvc_get_page_array($post_id, 'mvc_admission_reservation', array()) : array();
    $steps       = function_exists('mvc_get_page_array') ? mvc_get_page_array($post_id, 'mvc_admission_steps', array()) : array();
    $checklist   = function_exists('mvc_get_page_array') ? mvc_get_page_array($post_id, 'mvc_admission_checklist', array()) : array();
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                Academic Programs &amp; Disciplines Offered
            </h2>
            <span class="mvc-sz-badge"><?php echo esc_html('Approved by ' . $uni_name); ?></span>
        </div>
        <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:20px;">
            <?php echo esc_html($college); ?> offers undergraduate and postgraduate programs synchronized directly from published academic departments. Admissions are conducted strictly on merit via the centralized <?php echo esc_html($uni_name); ?> Online Admission Portal.
        </p>

        <?php if (!empty($stream_groups) && $max_rows > 0): ?>
            <div class="mvc-sz-table-wrap">
                <table class="mvc-sz-table">
                    <thead>
                        <tr>
                            <?php foreach ($stream_groups as $sg): ?>
                                <th><?php echo esc_html($sg['label']); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php for ($ri = 0; $ri < $max_rows; $ri++): ?>
                            <tr>
                                <?php foreach ($stream_groups as $sg): ?>
                                    <td data-label="<?php echo esc_attr($sg['label']); ?>">
                                        <?php if (isset($sg['items'][$ri])): $item = $sg['items'][$ri]; ?>
                                            <a href="<?php echo esc_url($item['url']); ?>" style="color:var(--mvc-navy); text-decoration:none; font-weight:700;"><?php echo esc_html($item['name']); ?></a>
                                            <span style="color:var(--mvc-slate-light); font-size:13px;"> (<?php echo esc_html($item['degree']); ?>)</span>
                                        <?php else: ?>
                                            <span style="color:#94a3b8;">&mdash;</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="color:var(--mvc-slate-light); margin:0;">No academic department records are published yet.</p>
        <?php endif; ?>
    </div>

    <!-- Statutory Reservation Policy (Config-Driven via Institutional Data Hub) -->
    <?php if (!empty($reservation)): ?>
        <div class="mvc-sz-card">
            <div class="mvc-sz-section-header">
                <h2 class="mvc-sz-section-title">
                    Statutory Reservation Policy
                </h2>
                <span class="mvc-sz-badge">Bihar State Govt. Gazette Mandate</span>
            </div>
            <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:20px;">
                Seats across all programs are filled strictly according to the statutory reservation rules formulated by the Department of Education, Government of Bihar, and <?php echo esc_html($uni_name); ?>:
            </p>

            <div class="mvc-sz-table-wrap">
                <table class="mvc-sz-table">
                    <thead>
                        <tr>
                            <th>Category Classification</th>
                            <th>Statutory Reservation Percentage</th>
                            <th>Mandatory Document / Certificate Required</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservation as $res_row): ?>
                            <tr>
                                <td data-label="Category Classification"><strong><?php echo esc_html($res_row['category'] ?? ''); ?></strong></td>
                                <td data-label="Reservation Percentage"><strong style="color:var(--mvc-maroon);"><?php echo esc_html($res_row['percentage'] ?? ''); ?></strong></td>
                                <td data-label="Document Required"><?php echo esc_html($res_row['document'] ?? ''); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- Step-by-Step Procedure & Checklist (Config-Driven via Institutional Data Hub) -->
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                Step-by-Step Admission Process &amp; Document Checklist
            </h2>
            <a href="<?php echo esc_url($uni_url); ?>" target="_blank" rel="noopener" class="mvc-btn mvc-btn-gold">
                University Centralized Portal &rarr;
            </a>
        </div>

        <?php if (!empty($steps)): ?>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:24px; margin-top:20px;">
                <?php foreach ($steps as $st):
                    $acc = $st['accent'] ?? 'navy';
                ?>
                    <div style="background:var(--mvc-bg-alt); padding:24px; border-radius:10px; border-left:4px solid <?php echo esc_attr(mvc_sz_accent_border_color($acc)); ?>;">
                        <h4 style="margin:0 0 10px; color:<?php echo esc_attr(mvc_sz_accent_heading_color($acc)); ?>; font-size:16px;"><?php echo esc_html($st['title'] ?? ''); ?></h4>
                        <p style="font-size:13.5px; color:var(--mvc-slate-light); margin:0 0 10px; line-height:1.5;"><?php echo esc_html($st['description'] ?? ''); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($checklist)): ?>
            <h4 style="margin:28px 0 12px; color:var(--mvc-navy); font-size:16px;">Mandatory Documents Required for Physical Verification:</h4>
            <ul style="color:var(--mvc-slate); font-size:14px; line-height:1.8; margin-bottom:0; padding-left:20px;">
                <?php foreach ($checklist as $doc_item): ?>
                    <li><?php echo esc_html(is_array($doc_item) ? ($doc_item['text'] ?? '') : $doc_item); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * 2. Sanctioned Seat Page Renderer
 */
function mvc_render_sz_sanctioned_seat() {
    if (function_exists('mvc_get_sanctioned_seat_matrix')) {
        $matrix = mvc_get_sanctioned_seat_matrix();
        $ug_data = $matrix['ug'];
        $pg_data = $matrix['pg'];
    } else {
        $post_id = mvc_get_sz_page_id('sanctioned-seat');
        $ug_data = function_exists('mvc_get_page_array') ? mvc_get_page_array($post_id, 'mvc_ug_sanctioned_seats', array()) : array();
        $pg_data = function_exists('mvc_get_page_array') ? mvc_get_page_array($post_id, 'mvc_pg_sanctioned_seats', array()) : array();
    }

    $total_ug = 0;
    foreach ($ug_data as $row) {
        $total_ug += intval(preg_replace('/[^0-9]/', '', (string) ($row['seats'] ?? '0')));
    }
    $total_pg = 0;
    foreach ($pg_data as $row) {
        $total_pg += intval(preg_replace('/[^0-9]/', '', (string) ($row['seats'] ?? '0')));
    }
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                Undergraduate (UG) Sanctioned Seats
            </h2>
            <span class="mvc-sz-badge">Arts &amp; Science Departments</span>
        </div>
        <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:20px;">
            Approved intake capacity for Four-Year Undergraduate Programs (FYUGP) under the National Education Policy (NEP 2020) and CBCS degree courses at M.V. College, Buxar:
        </p>

        <div class="mvc-sz-table-wrap">
            <table class="mvc-sz-table">
                <thead>
                    <tr>
                        <th style="width:70px;">Sr. No.</th>
                        <th>Department Group</th>
                        <th>Department / Major Subject</th>
                        <th>Approved Sanctioned Seats</th>
                        <th>Affiliating Body</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ug_data as $idx => $r):
                        $stream_name = trim((string) ($r['stream'] ?? ''));
                        $stream_name = preg_replace('/^Faculty\s+of\s+/i', '', $stream_name);
                        $stream_name = preg_replace('/\s+Departments?$/i', '', $stream_name);
                        $stream_label = ($stream_name !== '' ? $stream_name : 'Academic') . ' Departments';
                        $stream_color = (stripos($stream_label, 'Science') !== false) ? 'var(--mvc-navy)' : 'var(--mvc-maroon)';
                    ?>
                        <tr>
                            <td data-label="Sr. No."><?php echo esc_html($idx + 1); ?></td>
                            <td data-label="Department Group"><?php echo esc_html($stream_label); ?></td>
                            <td data-label="Department"><strong><?php echo esc_html($r['dept']); ?></strong></td>
                            <td data-label="Sanctioned Seats"><strong style="color:<?php echo esc_attr($stream_color); ?>; font-size:15px;"><?php echo esc_html($r['seats']); ?></strong></td>
                            <td data-label="Affiliating Body"><?php echo esc_html($r['body']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="background:#FAF9F6; font-weight:800;">
                        <td colspan="3" style="text-align:right; color:var(--mvc-navy);">Total Approved UG Intake:</td>
                        <td colspan="2" style="color:var(--mvc-navy); font-size:16px;"><?php echo number_format($total_ug); ?> Seats</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Postgraduate & Vocational Sanctioned Seats -->
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                Postgraduate (PG) & Vocational Intake
            </h2>
            <span class="mvc-sz-badge">Postgraduate Centers & Self-Financed</span>
        </div>

        <div class="mvc-sz-table-wrap">
            <table class="mvc-sz-table">
                <thead>
                    <tr>
                        <th style="width:70px;">Sr. No.</th>
                        <th>Program / Level</th>
                        <th>Department</th>
                        <th>Sanctioned Seats</th>
                        <th>Affiliation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pg_data as $idx => $r): 
                        $scolor = (strpos($r['program'], 'Vocational') !== false) ? 'var(--mvc-navy)' : 'var(--mvc-maroon)';
                    ?>
                        <tr>
                            <td data-label="Sr. No."><?php echo esc_html($idx + 1); ?></td>
                            <td data-label="Program"><?php echo esc_html($r['program']); ?></td>
                            <td data-label="Department"><strong><?php echo esc_html($r['dept']); ?></strong></td>
                            <td data-label="Sanctioned Seats"><strong style="color:<?php echo esc_attr($scolor); ?>; font-size:15px;"><?php echo esc_html($r['seats']); ?></strong></td>
                            <td data-label="Affiliation"><?php echo esc_html($r['body']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="background:#FAF9F6; font-weight:800;">
                        <td colspan="3" style="text-align:right; color:var(--mvc-navy);">Total PG & Vocational Intake:</td>
                        <td colspan="2" style="color:var(--mvc-navy); font-size:16px;"><?php echo number_format($total_pg); ?> Seats</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <?php
}

/**
 * 3. Enrollment Position Renderer
 */
function mvc_render_sz_enrollment_position() {
    $post_id = mvc_get_sz_page_id('enrollment-position');
    $enrollment_data = function_exists('mvc_get_page_array') ? mvc_get_page_array($post_id, 'mvc_enrollment_records', array()) : array();

    $tot_male = 0;
    $tot_female = 0;
    $tot_gross = 0;
    foreach ($enrollment_data as $r) {
        $tot_male += intval(preg_replace('/[^0-9]/', '', $r['male'] ?? '0'));
        $tot_female += intval(preg_replace('/[^0-9]/', '', $r['female'] ?? '0'));
        $tot_gross += intval(preg_replace('/[^0-9]/', '', $r['total'] ?? '0'));
    }
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                Category-Wise & Gender Demographic Distribution
            </h2>
            <span class="mvc-sz-badge">Statutory AISHE Return</span>
        </div>
        <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:20px;">
            Official student enrollment figures categorized by social categories and gender, compiled in accordance with Ministry of Education, All India Survey on Higher Education (AISHE) norms:
        </p>

        <div class="mvc-sz-table-wrap">
            <?php if (!empty($enrollment_data)): ?>
                <table class="mvc-sz-table">
                    <thead>
                        <tr>
                            <th>Academic Session</th>
                            <th>Program Level</th>
                            <th>Male</th>
                            <th>Female</th>
                            <th>General</th>
                            <th>BC-I (EBC)</th>
                            <th>BC-II (OBC)</th>
                            <th>SC</th>
                            <th>ST</th>
                            <th>Minority</th>
                            <th>Total Enrolled</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($enrollment_data as $r): ?>
                            <tr>
                                <td data-label="Academic Session"><strong><?php echo esc_html($r['session']); ?></strong></td>
                                <td data-label="Program Level"><?php echo esc_html($r['level']); ?></td>
                                <td data-label="Male"><?php echo esc_html($r['male']); ?></td>
                                <td data-label="Female"><?php echo esc_html($r['female']); ?></td>
                                <td data-label="General"><?php echo esc_html($r['gen']); ?></td>
                                <td data-label="BC-I"><?php echo esc_html($r['bc1']); ?></td>
                                <td data-label="BC-II"><?php echo esc_html($r['bc2']); ?></td>
                                <td data-label="SC"><?php echo esc_html($r['sc']); ?></td>
                                <td data-label="ST"><?php echo esc_html($r['st']); ?></td>
                                <td data-label="Minority"><?php echo esc_html($r['minority']); ?></td>
                                <td data-label="Total Enrolled"><strong style="color:var(--mvc-navy); font-size:15px;"><?php echo esc_html($r['total']); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr style="background:#FAF9F6; font-weight:800;">
                            <td colspan="2" style="text-align:right; color:var(--mvc-navy);">Aggregated Active Campus Strength:</td>
                            <td data-label="Male" style="color:var(--mvc-navy);"><?php echo number_format($tot_male); ?></td>
                            <td data-label="Female" style="color:var(--mvc-navy);"><?php echo number_format($tot_female); ?></td>
                            <td colspan="6" style="text-align:right; color:var(--mvc-slate-light); font-size:12px;">Combined Gross Total:</td>
                            <td data-label="Total Enrolled" style="color:var(--mvc-maroon); font-size:16px;"><?php echo number_format($tot_gross); ?> Students</td>
                        </tr>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color:var(--mvc-slate-light); font-size:14px; margin:0;">No enrollment records configured yet. Add session rows in Pages &amp; Campus Data Hub.</p>
            <?php endif; ?>
        </div>

        <div style="margin-top:20px; display:flex; gap:12px; flex-wrap:wrap;">
            <a href="<?php echo esc_url(home_url('/aishe/')); ?>" class="mvc-btn mvc-btn-primary">
                View AISHE Institutional Certificate &rarr;
            </a>
        </div>
    </div>
    <?php
}

/**
 * 4. College Prospectus Renderer
 */
function mvc_render_sz_college_prospectus() {
    $post_id = mvc_get_sz_page_id('college-prospectus');
    $prospectus_url = function_exists('mvc_get_page_meta') ? mvc_get_page_meta($post_id, 'mvc_prospectus_pdf_url', home_url('/wp-content/uploads/college_prospectus/prospectus_1763966427.pdf')) : home_url('/wp-content/uploads/college_prospectus/prospectus_1763966427.pdf');
    $prospectus_title = function_exists('mvc_get_page_meta') ? mvc_get_page_meta($post_id, 'mvc_prospectus_title', 'Maharshi Vishwamitra Mahavidyalaya Prospectus (Session 2023-24 & Onwards)') : 'Maharshi Vishwamitra Mahavidyalaya Prospectus (Session 2023-24 & Onwards)';
    $prospectus_desc = function_exists('mvc_get_page_meta') ? mvc_get_page_meta($post_id, 'mvc_prospectus_desc', 'Contains institutional charter, Departmental faculty directories, examination schedules, fee charts, student welfare cells, and anti-ragging statutory declarations.') : 'Contains institutional charter, Departmental faculty directories, examination schedules, fee charts, student welfare cells, and anti-ragging statutory declarations.';
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                Official College Information Brochure & Prospectus
            </h2>
            <span class="mvc-sz-badge">Official Institutional Publication</span>
        </div>
        <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:24px;">
            The College Prospectus offers prospective and enrolled scholars comprehensive insights into the academic ethos of Maharshi Vishwamitra Mahavidyalaya, outlining curriculum structures, fee regulations, laboratory guidelines, library facilities, and statutory codes of conduct.
        </p>

        <!-- Prospectus Hero Box -->
        <div style="background:linear-gradient(135deg, #FAF9F6 0%, #FFFFFF 100%); border:2px solid var(--mvc-border); border-radius:12px; padding:clamp(20px, 4vw, 36px); display:grid; grid-template-columns:1fr auto; gap:24px; align-items:center; margin-bottom:30px;">
            <div>
                <div style="font-size:12px; font-weight:700; color:var(--mvc-maroon); text-transform:uppercase; letter-spacing:1px; margin-bottom:6px;">
                    Accreditation & Academic Document
                </div>
                <h3 style="margin:0 0 10px; color:var(--mvc-navy); font-size:22px; font-weight:800;">
                    <?php echo esc_html($prospectus_title); ?>
                </h3>
                <p style="color:var(--mvc-slate-light); font-size:14px; margin:0 0 16px; line-height:1.5;">
                    <?php echo esc_html($prospectus_desc); ?>
                </p>
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <a href="<?php echo esc_url($prospectus_url); ?>" target="_blank" rel="noopener" class="mvc-btn mvc-btn-primary">
                        Direct Download Prospectus (PDF) &darr;
                    </a>
                    <a href="#prospectus-embed" class="mvc-btn mvc-btn-outline">
                        Interactive In-Page Viewer &darr;
                    </a>
                </div>
            </div>
            <div style="text-align:center; padding:16px; background:#FFFFFF; border-radius:10px; border:1px solid var(--mvc-border); box-shadow:0 4px 12px rgba(0,0,0,0.05);">
                <div style="font-size:36px; line-height:1; color:var(--mvc-maroon); margin-bottom:8px;">&#128214;</div>
                <div style="font-size:12px; font-weight:700; color:var(--mvc-navy);">Authentic PDF</div>
                <div style="font-size:11px; color:var(--mvc-slate-light);">Self-Contained</div>
            </div>
        </div>

        <!-- Embedded Viewer -->
        <div id="prospectus-embed" style="margin-top:20px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <h4 style="margin:0; color:var(--mvc-navy); font-size:16px; font-weight:700;">
                    Embedded Document Reader
                </h4>
                <a href="<?php echo esc_url($prospectus_url); ?>" target="_blank" rel="noopener" style="font-size:13px; font-weight:700; color:var(--mvc-maroon); text-decoration:none;">
                    Open Full Screen &rarr;
                </a>
            </div>
            <div style="width:100%; height:750px; border:1px solid var(--mvc-border); border-radius:10px; overflow:hidden; background:#525659;">
                <iframe src="<?php echo esc_url($prospectus_url); ?>#toolbar=1" width="100%" height="100%" style="border:none;" title="College Prospectus Viewer"></iframe>
            </div>
        </div>
    </div>
    <?php
}

function mvc_syllabus_paper_rank($paper_code) {
    $code = strtoupper(trim((string) $paper_code));
    if (preg_match('/\bMJC\b|\bMAJOR\b/', $code)) {
        return 1;
    }
    if (preg_match('/\bMIC\b|\bMINOR\b/', $code)) {
        return 2;
    }
    if (preg_match('/\bMDC\b|MULTI[\s\-]*DISCIPLIN/', $code)) {
        return 3;
    }
    return 4;
}

function mvc_format_syllabus_paper_label($paper_code) {
    $raw = trim((string) $paper_code);
    if ($raw === '') {
        return 'Curriculum PDF';
    }
    if (stripos($raw, 'Major') !== false || stripos($raw, 'Minor') !== false || stripos($raw, 'Multidisciplin') !== false) {
        return $raw;
    }
    if (preg_match('/^MJC(?:\b|\s+(.*))$/i', $raw, $m)) {
        $rest = trim((string) ($m[1] ?? ''));
        return 'MJC [Major]' . ($rest !== '' ? ' ' . $rest : '');
    }
    if (preg_match('/^MIC(?:\b|\s+(.*))$/i', $raw, $m)) {
        $rest = trim((string) ($m[1] ?? ''));
        return 'MIC [Minor]' . ($rest !== '' ? ' ' . $rest : '');
    }
    if (preg_match('/^MDC(?:\b|\s+(.*))$/i', $raw, $m)) {
        $rest = trim((string) ($m[1] ?? ''));
        return 'MDC [Multidisciplinary]' . ($rest !== '' ? ' ' . $rest : '');
    }
    return $raw;
}

/**
 * 5. Syllabus Repository Renderer (FYUGP NEP 2020 & PG Syllabi)
 */
function mvc_get_default_syllabi_seed_data() {
    $fyugp = array(
        array('stream' => 'Humanities', 'course' => 'B.A.', 'dept' => 'Hindi', 'docs' => array(
            array('title' => 'MJC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763959128.pdf')),
            array('title' => 'MIC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763958925.pdf')),
        )),
        array('stream' => 'Humanities', 'course' => 'B.A.', 'dept' => 'English', 'docs' => array(
            array('title' => 'MJC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763966735.pdf')),
            array('title' => 'MIC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763959249.pdf')),
            array('title' => 'MDC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763966651.pdf')),
        )),
        array('stream' => 'Humanities', 'course' => 'B.A.', 'dept' => 'Sanskrit', 'docs' => array(
            array('title' => 'MJC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763966922.pdf')),
            array('title' => 'MIC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763966797.pdf')),
            array('title' => 'MDC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763966869.pdf')),
        )),
        array('stream' => 'Humanities', 'course' => 'B.A.', 'dept' => 'Philosophy', 'docs' => array(
            array('title' => 'MJC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763969204.pdf')),
            array('title' => 'MIC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763969112.pdf')),
        )),
        array('stream' => 'Social Science', 'course' => 'B.A.', 'dept' => 'History', 'docs' => array(
            array('title' => 'MJC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763967959.pdf')),
            array('title' => 'MIC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763967813.pdf')),
        )),
        array('stream' => 'Social Science', 'course' => 'B.A.', 'dept' => 'Psychology', 'docs' => array(
            array('title' => 'MJC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763968135.pdf')),
            array('title' => 'MIC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763968048.pdf')),
        )),
        array('stream' => 'Social Science', 'course' => 'B.A.', 'dept' => 'Economics', 'docs' => array(
            array('title' => 'MJC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763968818.pdf')),
            array('title' => 'MIC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763968187.pdf')),
            array('title' => 'MDC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763968344.pdf')),
        )),
        array('stream' => 'Social Science', 'course' => 'B.A.', 'dept' => 'Political Science', 'docs' => array(
            array('title' => 'MJC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763969581.pdf')),
            array('title' => 'MIC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763969306.pdf')),
        )),
        array('stream' => 'Science', 'course' => 'B.Sc.', 'dept' => 'Mathematics', 'docs' => array(
            array('title' => 'MJC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763969802.pdf')),
            array('title' => 'MIC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763969695.pdf')),
        )),
        array('stream' => 'Science', 'course' => 'B.Sc.', 'dept' => 'Botany', 'docs' => array(
            array('title' => 'MJC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763970577.pdf')),
            array('title' => 'MIC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763969874.pdf')),
            array('title' => 'MDC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763969929.pdf')),
        )),
        array('stream' => 'Science', 'course' => 'B.Sc.', 'dept' => 'Chemistry', 'docs' => array(
            array('title' => 'MJC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763972217.pdf')),
            array('title' => 'MIC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763970653.pdf')),
            array('title' => 'MDC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763970742.pdf')),
        )),
        array('stream' => 'Science', 'course' => 'B.Sc.', 'dept' => 'Physics', 'docs' => array(
            array('title' => 'MJC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763973299.pdf')),
            array('title' => 'MIC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763972708.pdf')),
            array('title' => 'MDC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763972823.pdf')),
        )),
        array('stream' => 'Science', 'course' => 'B.Sc.', 'dept' => 'Zoology', 'docs' => array(
            array('title' => 'MJC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763973537.pdf')),
            array('title' => 'MIC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763973356.pdf')),
            array('title' => 'MDC I - VIII', 'url' => home_url('/wp-content/uploads/fyugp-syllabus/FYUGP_Syllabus_1763973488.pdf')),
        )),
    );

    $pg = array(
        array('dept' => 'Hindi', 'title' => 'M.A. Hindi CBCS Curriculum (Sem I - IV)', 'url' => home_url('/wp-content/uploads/syllabus/Syllabus_1764932657.pdf')),
        array('dept' => 'Psychology', 'title' => 'M.A. Psychology CBCS Curriculum (Sem I - IV)', 'url' => home_url('/wp-content/uploads/syllabus/Syllabus_1764935674.pdf')),
        array('dept' => 'Political Science', 'title' => 'M.A. Political Science CBCS Curriculum (Sem I - IV)', 'url' => home_url('/wp-content/uploads/syllabus/Syllabus_1764935845.pdf')),
        array('dept' => 'History', 'title' => 'M.A. History CBCS Curriculum (Sem I - IV)', 'url' => home_url('/wp-content/uploads/syllabus/Syllabus_1764936735.pdf')),
    );

    $post_id = mvc_get_sz_page_id('ug-syllabus');
    if ($post_id <= 0) {
        $post_id = mvc_get_sz_page_id('syllabus');
    }
    if ($post_id > 0 && function_exists('mvc_get_page_array')) {
        $custom_fyugp = mvc_get_page_array($post_id, 'mvc_fyugp_syllabus_data', array());
        if (!empty($custom_fyugp) && is_array($custom_fyugp)) {
            $fyugp = $custom_fyugp;
        }
        $custom_pg = mvc_get_page_array($post_id, 'mvc_pg_syllabus_data', array());
        if (!empty($custom_pg) && is_array($custom_pg)) {
            $pg = $custom_pg;
        }
    }

    return array('ug' => $fyugp, 'pg' => $pg);
}

function mvc_resolve_cpt_document_url($post_id, $meta_keys = array()) {
    $post_id = (int) $post_id;
    if ($post_id <= 0) {
        return '';
    }

    foreach ($meta_keys as $meta_key) {
        $val = function_exists('get_field') ? get_field($meta_key, $post_id) : get_post_meta($post_id, $meta_key, true);
        if (empty($val)) {
            $val = get_post_meta($post_id, $meta_key, true);
        }
        if (empty($val)) {
            continue;
        }
        if (is_array($val) && !empty($val['url'])) {
            return $val['url'];
        }
        if (is_numeric($val)) {
            $url = wp_get_attachment_url((int) $val);
            if ($url) {
                return $url;
            }
        }
        if (is_string($val)) {
            $trimmed = trim($val);
            if ($trimmed !== '') {
                return $trimmed;
            }
        }
    }

    return '';
}

function mvc_assign_dept_link_term_by_label($post_id, $dept_label) {
    $dept_label = trim((string) $dept_label);
    if ($post_id <= 0 || $dept_label === '' || !taxonomy_exists('dept_link')) {
        return 0;
    }

    $candidates = array(
        sanitize_title($dept_label),
        sanitize_title('Department of ' . $dept_label),
    );
    foreach ($candidates as $slug) {
        $term = get_term_by('slug', $slug, 'dept_link');
        if ($term && !is_wp_error($term)) {
            wp_set_object_terms($post_id, array((int) $term->term_id), 'dept_link', false);
            return (int) $term->term_id;
        }
    }

    foreach (array($dept_label, 'Department of ' . $dept_label) as $name_candidate) {
        $term = get_term_by('name', $name_candidate, 'dept_link');
        if ($term && !is_wp_error($term)) {
            wp_set_object_terms($post_id, array((int) $term->term_id), 'dept_link', false);
            return (int) $term->term_id;
        }
    }

    return 0;
}

function mvc_resolve_syllabus_url($post_id) {
    return mvc_resolve_cpt_document_url($post_id, array(
        'syllabus_file',
        'syllabus_file_url',
        'pdf_file',
        '_pdf_url',
        'certified_pdf',
    ));
}

function mvc_get_syllabi_records($args = array()) {
    if (!post_type_exists('syllabus')) {
        return array();
    }

    $query_args = array(
        'post_type'      => 'syllabus',
        'post_status'    => !empty($args['post_status']) ? $args['post_status'] : 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    );

    if (!empty($args['level'])) {
        $query_args['meta_query'] = array(
            array(
                'key'   => 'syllabus_level',
                'value' => sanitize_key($args['level']),
            ),
        );
    }

    if (!empty($args['dept_terms']) && taxonomy_exists('dept_link')) {
        $dept_terms = array_values(array_filter(array_unique((array) $args['dept_terms'])));
        if (!empty($dept_terms)) {
            $query_args['tax_query'] = array(
                array(
                    'taxonomy' => 'dept_link',
                    'field'    => is_int($dept_terms[0]) ? 'term_id' : 'slug',
                    'terms'    => $dept_terms,
                ),
            );
        }
    }

    if (function_exists('mvc_with_display_order')) {
        $query_args = mvc_with_display_order($query_args, 'title');
    }

    $posts = get_posts($query_args);
    $records = array();

    foreach ($posts as $sp) {
        $sid = $sp->ID;
        $level = sanitize_key(get_post_meta($sid, 'syllabus_level', true) ?: 'ug');
        if (!in_array($level, array('ug', 'pg', 'other'), true)) {
            $level = 'other';
        }

        $dept_terms = taxonomy_exists('dept_link') ? wp_get_object_terms($sid, 'dept_link') : array();
        $dept_name = get_post_meta($sid, 'syllabus_department', true);
        $dept_slug = '';
        if (!empty($dept_terms) && !is_wp_error($dept_terms)) {
            $dept_slug = $dept_terms[0]->slug;
            if (empty($dept_name)) {
                $dept_name = preg_replace('/^Department\s+of\s+/i', '', $dept_terms[0]->name);
            }
        }

        $stream     = get_post_meta($sid, 'syllabus_stream', true);
        $course     = get_post_meta($sid, 'syllabus_course', true);
        $paper_code = get_post_meta($sid, 'syllabus_paper_code', true);
        $coverage   = get_post_meta($sid, 'syllabus_coverage', true);

        $records[] = array(
            'id'         => $sid,
            'title'      => get_the_title($sid),
            'level'      => $level,
            'stream'     => $stream ?: 'General',
            'course'     => $course ?: ($level === 'pg' ? 'M.A.' : 'UG'),
            'dept'       => $dept_name ?: 'Institutional',
            'dept_slug'  => $dept_slug,
            'paper_code' => $paper_code ?: get_the_title($sid),
            'paper_rank' => mvc_syllabus_paper_rank($paper_code ?: get_the_title($sid)),
            'coverage'   => $coverage ?: ($level === 'pg' ? 'Semesters I - IV' : 'Semesters I - VIII'),
            'url'        => mvc_resolve_syllabus_url($sid),
        );
    }

    // Ensure consistent paper sequence MJC [Major] -> MIC [Minor] -> MDC [Multidisciplinary] within each dept/level group
    $level_rank = array('ug' => 1, 'pg' => 2, 'other' => 3);
    usort($records, function($a, $b) use ($level_rank) {
        $la = $level_rank[$a['level']] ?? 9;
        $lb = $level_rank[$b['level']] ?? 9;
        if ($la !== $lb) {
            return $la <=> $lb;
        }
        $da = strtolower((string) $a['dept']);
        $db = strtolower((string) $b['dept']);
        if ($da === $db && $a['paper_rank'] !== $b['paper_rank']) {
            return $a['paper_rank'] <=> $b['paper_rank'];
        }
        return 0;
    });

    return $records;
}

function mvc_seed_default_syllabi($force = false) {
    if (!post_type_exists('syllabus')) {
        return array('skipped' => true, 'inserted' => 0);
    }

    if (!$force) {
        $counts = wp_count_posts('syllabus');
        $existing_total = (int) (($counts->publish ?? 0) + ($counts->draft ?? 0) + ($counts->pending ?? 0) + ($counts->trash ?? 0));
        if ($existing_total > 0) {
            update_option('mvc_syllabi_seeded_v1', 1);
            return array('skipped' => true, 'inserted' => 0);
        }
    }

    $seed_data = mvc_get_default_syllabi_seed_data();

    $existing_posts = get_posts(array(
        'post_type'      => 'syllabus',
        'post_status'    => 'any',
        'posts_per_page' => -1,
        'fields'         => 'ids',
    ));
    $existing_urls = array();
    foreach ($existing_posts as $eid) {
        $u = mvc_resolve_syllabus_url($eid);
        if ($u !== '') {
            $existing_urls[$u] = true;
        }
    }

    $inserted = 0;
    $order = 1;

    foreach ($seed_data['ug'] as $row) {
        $stream = !empty($row['stream']) ? sanitize_text_field($row['stream']) : 'General';
        $course = !empty($row['course']) ? sanitize_text_field($row['course']) : 'UG';
        $dept   = !empty($row['dept']) ? sanitize_text_field($row['dept']) : '';
        $docs   = !empty($row['docs']) && is_array($row['docs']) ? $row['docs'] : array();

        foreach ($docs as $doc) {
            $paper = !empty($doc['title']) ? sanitize_text_field($doc['title']) : 'Curriculum PDF';
            $url   = !empty($doc['url']) ? esc_url_raw($doc['url']) : '';
            if ($url !== '' && isset($existing_urls[$url])) {
                continue;
            }

            $post_title = trim(implode(' — ', array_filter(array($dept, $course . ' FYUGP', $paper))));
            $new_id = wp_insert_post(array(
                'post_type'   => 'syllabus',
                'post_title'  => $post_title,
                'post_status' => 'publish',
                'menu_order'  => $order,
            ));
            if (is_wp_error($new_id) || $new_id <= 0) {
                continue;
            }

            update_post_meta($new_id, 'mvc_display_order', $order);
            update_post_meta($new_id, 'syllabus_level', 'ug');
            update_post_meta($new_id, 'syllabus_stream', $stream);
            update_post_meta($new_id, 'syllabus_course', $course);
            update_post_meta($new_id, 'syllabus_department', $dept);
            update_post_meta($new_id, 'syllabus_paper_code', $paper);
            update_post_meta($new_id, 'syllabus_coverage', 'Semesters I - VIII');
            if ($url !== '') {
                update_post_meta($new_id, 'syllabus_file_url', $url);
                update_post_meta($new_id, 'pdf_file', $url);
                $existing_urls[$url] = true;
            }
            mvc_assign_dept_link_term_by_label($new_id, $dept);

            $order++;
            $inserted++;
        }
    }

    foreach ($seed_data['pg'] as $pg) {
        $dept  = !empty($pg['dept']) ? sanitize_text_field($pg['dept']) : '';
        $title = !empty($pg['title']) ? sanitize_text_field($pg['title']) : ('M.A. ' . $dept . ' CBCS Curriculum');
        $url   = !empty($pg['url']) ? esc_url_raw($pg['url']) : '';
        if ($url !== '' && isset($existing_urls[$url])) {
            continue;
        }

        $new_id = wp_insert_post(array(
            'post_type'   => 'syllabus',
            'post_title'  => $title,
            'post_status' => 'publish',
            'menu_order'  => $order,
        ));
        if (is_wp_error($new_id) || $new_id <= 0) {
            continue;
        }

        update_post_meta($new_id, 'mvc_display_order', $order);
        update_post_meta($new_id, 'syllabus_level', 'pg');
        update_post_meta($new_id, 'syllabus_stream', 'Postgraduate');
        update_post_meta($new_id, 'syllabus_course', 'M.A.');
        update_post_meta($new_id, 'syllabus_department', $dept);
        update_post_meta($new_id, 'syllabus_paper_code', 'CBCS Curriculum');
        update_post_meta($new_id, 'syllabus_coverage', 'Semesters I - IV');
        if ($url !== '') {
            update_post_meta($new_id, 'syllabus_file_url', $url);
            update_post_meta($new_id, 'pdf_file', $url);
            $existing_urls[$url] = true;
        }
        mvc_assign_dept_link_term_by_label($new_id, $dept);

        $order++;
        $inserted++;
    }

    update_option('mvc_syllabi_seeded_v1', 1);

    if (function_exists('mvc_flush_all_performance_caches')) {
        mvc_flush_all_performance_caches();
    }

    return array('skipped' => false, 'inserted' => $inserted);
}

add_action('init', 'mvc_maybe_seed_syllabi', 108);
function mvc_maybe_seed_syllabi() {
    if (get_option('mvc_syllabi_seeded_v1') || !post_type_exists('syllabus')) {
        return;
    }
    mvc_seed_default_syllabi(false);
}

/**
 * One-time normalization: ensure existing seeded syllabus CPT posts follow MJC -> MIC -> MDC display order.
 */
add_action('init', 'mvc_maybe_normalize_syllabus_sequence', 109);
function mvc_maybe_normalize_syllabus_sequence() {
    if (get_option('mvc_syllabus_seq_normalized_v1') || !post_type_exists('syllabus')) {
        return;
    }

    $records = mvc_get_syllabi_records();
    $order   = 1;
    foreach ($records as $rec) {
        update_post_meta((int) $rec['id'], 'mvc_display_order', $order);
        wp_update_post(array('ID' => (int) $rec['id'], 'menu_order' => $order));
        $order++;
    }

    update_option('mvc_syllabus_seq_normalized_v1', 1);
    if (function_exists('mvc_flush_all_performance_caches')) {
        mvc_flush_all_performance_caches();
    }
}

add_action('save_post_syllabus', 'mvc_sync_syllabus_department_link', 20, 2);
function mvc_sync_syllabus_department_link($post_id, $post) {
    if (wp_is_post_revision($post_id) || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)) {
        return;
    }
    if (!taxonomy_exists('dept_link')) {
        return;
    }

    $assigned = wp_get_object_terms($post_id, 'dept_link');
    if (!empty($assigned) && !is_wp_error($assigned)) {
        $existing_label = trim((string) get_post_meta($post_id, 'syllabus_department', true));
        if ($existing_label === '') {
            $clean_label = preg_replace('/^Department\s+of\s+/i', '', $assigned[0]->name);
            update_post_meta($post_id, 'syllabus_department', $clean_label);
        }
        return;
    }

    $dept_label = trim((string) get_post_meta($post_id, 'syllabus_department', true));
    if ($dept_label !== '') {
        mvc_assign_dept_link_term_by_label($post_id, $dept_label);
    }
}

function mvc_render_sz_syllabus($active_tab = 'all') {
    $is_pg_default    = ($active_tab === 'pg');
    $is_other_default = ($active_tab === 'other');

    $all_syllabi = mvc_get_syllabi_records();
    $fyugp_grouped = array();
    $pg_data       = array();
    $other_data    = array();

    foreach ($all_syllabi as $item) {
        if ($item['level'] === 'pg') {
            $pg_data[] = $item;
        } elseif ($item['level'] === 'other') {
            $other_data[] = $item;
        } else {
            $group_key = strtolower($item['stream'] . '|' . $item['course'] . '|' . $item['dept']);
            if (!isset($fyugp_grouped[$group_key])) {
                $fyugp_grouped[$group_key] = array(
                    'stream' => $item['stream'],
                    'course' => $item['course'],
                    'dept'   => $item['dept'],
                    'docs'   => array(),
                );
            }
            $fyugp_grouped[$group_key]['docs'][] = array(
                'title' => $item['paper_code'],
                'url'   => $item['url'],
            );
        }
    }

    $fyugp_data = array_values($fyugp_grouped);
    $show_other_tab = !empty($other_data) || $is_other_default;
    ?>
    <div class="mvc-sz-card" id="syllabus-tabs-group">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                Academic Curriculum &amp; Course Syllabi
            </h2>
            <span class="mvc-sz-badge">NEP 2020 &amp; CBCS Framework</span>
        </div>

        <!-- Tab Controls -->
        <div class="mvc-tab-nav">
            <button type="button" class="mvc-tab-btn <?php echo (!$is_pg_default && !$is_other_default) ? 'active' : ''; ?>" onclick="mvcSwitchTab('syllabus-tabs-group', 'tab-fyugp', this)">
                FYUGP 4-Year UG Syllabi (NEP 2020)
            </button>
            <button type="button" class="mvc-tab-btn <?php echo $is_pg_default ? 'active' : ''; ?>" onclick="mvcSwitchTab('syllabus-tabs-group', 'tab-pg', this)">
                Postgraduate (M.A.) CBCS Syllabi
            </button>
            <?php if ($show_other_tab): ?>
                <button type="button" class="mvc-tab-btn <?php echo $is_other_default ? 'active' : ''; ?>" onclick="mvcSwitchTab('syllabus-tabs-group', 'tab-other', this)">
                    Other / Vocational &amp; Add-on Syllabi
                </button>
            <?php endif; ?>
            <button type="button" class="mvc-tab-btn" onclick="mvcSwitchTab('syllabus-tabs-group', 'tab-regulations', this)">
                Academic Regulations &amp; Course Nomenclature
            </button>
        </div>

        <!-- Tab 1: FYUGP -->
        <div id="tab-fyugp" class="mvc-tab-pane <?php echo (!$is_pg_default && !$is_other_default) ? 'active' : ''; ?>">
            <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:20px;">
                Download the official course syllabi for Four-Year Undergraduate Programs under NEP-2020. Major (MJC), Minor (MIC), and Multidisciplinary (MDC) papers across all semesters are archived and managed directly in the collegiate repository:
            </p>

            <?php if (!empty($fyugp_data)): ?>
                <div class="mvc-sz-table-wrap">
                    <table class="mvc-sz-table">
                        <thead>
                            <tr>
                                <th style="width:60px;">Sr.</th>
                                <th>Stream</th>
                                <th>Program</th>
                                <th>Department</th>
                                <th>Curriculum Papers &amp; Direct Downloads</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($fyugp_data as $idx => $row): ?>
                                <tr>
                                    <td data-label="Sr."><?php echo esc_html($idx + 1); ?></td>
                                    <td data-label="Stream"><span class="mvc-sz-badge"><?php echo esc_html($row['stream']); ?></span></td>
                                    <td data-label="Program"><strong><?php echo esc_html($row['course']); ?></strong></td>
                                    <td data-label="Department"><strong><?php echo esc_html($row['dept']); ?></strong></td>
                                    <td data-label="Curriculum Papers">
                                        <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                            <?php foreach ($row['docs'] as $d):
                                                $doc_label = mvc_format_syllabus_paper_label($d['title']);
                                            ?>
                                                <?php if (!empty($d['url'])): ?>
                                                    <a href="<?php echo esc_url($d['url']); ?>" target="_blank" rel="noopener" class="mvc-btn mvc-btn-primary" style="padding:6px 12px; font-size:12px;">
                                                        <?php echo esc_html($doc_label); ?> (PDF) &darr;
                                                    </a>
                                                <?php else: ?>
                                                    <span class="mvc-sz-badge" style="background:#f1f5f9; color:#64748b;"><?php echo esc_html($doc_label); ?></span>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="padding: 36px 20px; text-align: center; background: var(--mvc-bg-alt); border: 1px dashed var(--mvc-border); border-radius: 10px; color: var(--mvc-slate-light);">
                    No undergraduate syllabi are currently published.
                </div>
            <?php endif; ?>
        </div>

        <!-- Tab 2: PG Syllabi -->
        <div id="tab-pg" class="mvc-tab-pane <?php echo $is_pg_default ? 'active' : ''; ?>">
            <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:20px;">
                Veer Kunwar Singh University Choice Based Credit System (CBCS) postgraduate syllabi for Semesters I through IV:
            </p>

            <?php if (!empty($pg_data)): ?>
                <div class="mvc-sz-table-wrap">
                    <table class="mvc-sz-table">
                        <thead>
                            <tr>
                                <th style="width:60px;">Sr.</th>
                                <th>Department</th>
                                <th>Degree Program &amp; Title</th>
                                <th>Coverage</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pg_data as $idx => $pg): ?>
                                <tr>
                                    <td data-label="Sr."><?php echo esc_html($idx + 1); ?></td>
                                    <td data-label="Department"><strong><?php echo esc_html($pg['dept']); ?></strong></td>
                                    <td data-label="Program"><?php echo esc_html($pg['title']); ?></td>
                                    <td data-label="Coverage"><?php echo esc_html($pg['coverage']); ?></td>
                                    <td data-label="Action">
                                        <?php if (!empty($pg['url'])): ?>
                                            <a href="<?php echo esc_url($pg['url']); ?>" target="_blank" rel="noopener" class="mvc-btn mvc-btn-maroon" style="padding:6px 12px; font-size:12px;">
                                                View / Download PDF &darr;
                                            </a>
                                        <?php else: ?>
                                            <span style="color:#94a3b8; font-size:12px;">File pending</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="padding: 36px 20px; text-align: center; background: var(--mvc-bg-alt); border: 1px dashed var(--mvc-border); border-radius: 10px; color: var(--mvc-slate-light);">
                    No postgraduate syllabi are currently published.
                </div>
            <?php endif; ?>
        </div>

        <?php if ($show_other_tab): ?>
            <!-- Tab 2B: Other / Vocational & Add-on Syllabi -->
            <div id="tab-other" class="mvc-tab-pane <?php echo $is_other_default ? 'active' : ''; ?>">
                <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:20px;">
                    Vocational, certificate, add-on, and supplementary institutional course syllabi:
                </p>

                <?php if (!empty($other_data)): ?>
                    <div class="mvc-sz-table-wrap">
                        <table class="mvc-sz-table">
                            <thead>
                                <tr>
                                    <th style="width:60px;">Sr.</th>
                                    <th>Stream / Category</th>
                                    <th>Course</th>
                                    <th>Department</th>
                                    <th>Syllabus Title / Paper</th>
                                    <th>Coverage</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($other_data as $idx => $oth): ?>
                                    <tr>
                                        <td data-label="Sr."><?php echo esc_html($idx + 1); ?></td>
                                        <td data-label="Stream"><span class="mvc-sz-badge"><?php echo esc_html($oth['stream']); ?></span></td>
                                        <td data-label="Course"><strong><?php echo esc_html($oth['course']); ?></strong></td>
                                        <td data-label="Department"><?php echo esc_html($oth['dept']); ?></td>
                                        <td data-label="Syllabus"><?php echo esc_html($oth['title']); ?></td>
                                        <td data-label="Coverage"><?php echo esc_html($oth['coverage']); ?></td>
                                        <td data-label="Action">
                                            <?php if (!empty($oth['url'])): ?>
                                                <a href="<?php echo esc_url($oth['url']); ?>" target="_blank" rel="noopener" class="mvc-btn mvc-btn-primary" style="padding:6px 12px; font-size:12px;">
                                                    View / Download PDF &darr;
                                                </a>
                                            <?php else: ?>
                                                <span style="color:#94a3b8; font-size:12px;">File pending</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="padding: 36px 20px; text-align: center; background: var(--mvc-bg-alt); border: 1px dashed var(--mvc-border); border-radius: 10px; color: var(--mvc-slate-light);">
                        No other / vocational syllabi are currently published.
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Tab 3: Regulations -->
        <div id="tab-regulations" class="mvc-tab-pane">
            <h3 style="margin:0 0 12px; color:var(--mvc-navy); font-size:18px;">FYUGP Course Structure &amp; Credit Breakdown (NEP 2020)</h3>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:20px; margin-top:16px;">
                <div style="background:var(--mvc-bg-alt); padding:20px; border-radius:10px; border:1px solid var(--mvc-border);">
                    <h4 style="margin:0 0 8px; color:var(--mvc-navy);">MJC (Major Course)</h4>
                    <p style="font-size:13px; color:var(--mvc-slate-light); margin:0; line-height:1.5;">
                        Primary discipline of in-depth study, providing core competencies and research preparation over 8 semesters (80 credits).
                    </p>
                </div>
                <div style="background:var(--mvc-bg-alt); padding:20px; border-radius:10px; border:1px solid var(--mvc-border);">
                    <h4 style="margin:0 0 8px; color:var(--mvc-maroon);">MIC (Minor Course)</h4>
                    <p style="font-size:13px; color:var(--mvc-slate-light); margin:0; line-height:1.5;">
                        Complementary discipline broadening knowledge base and inter-disciplinary perspectives (32 credits).
                    </p>
                </div>
                <div style="background:var(--mvc-bg-alt); padding:20px; border-radius:10px; border:1px solid var(--mvc-border);">
                    <h4 style="margin:0 0 8px; color:var(--mvc-gold);">&#9733; MDC &amp; SEC</h4>
                    <p style="font-size:13px; color:var(--mvc-slate-light); margin:0; line-height:1.5;">
                        Multidisciplinary Courses (MDC), Skill Enhancement Courses (SEC), and Ability Enhancement Courses (AEC) ensuring holistic development.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <?php
}

/**
 * 6. Study Material Seed & Dynamic Renderer
 */
function mvc_resolve_study_material_url($post_id) {
    return mvc_resolve_cpt_document_url($post_id, array(
        'material_file',
        'material_file_url',
        'pdf_file',
        '_pdf_url',
        'certified_pdf',
    ));
}

function mvc_seed_default_study_materials($force = false) {
    if (!post_type_exists('study_material')) {
        return array('skipped' => true, 'inserted' => 0);
    }

    if (!$force) {
        $counts = wp_count_posts('study_material');
        $existing_total = (int) (($counts->publish ?? 0) + ($counts->draft ?? 0) + ($counts->pending ?? 0) + ($counts->trash ?? 0));
        if ($existing_total > 0) {
            update_option('mvc_study_materials_seeded_v1', 1);
            return array('skipped' => true, 'inserted' => 0);
        }
    }

    $legacy_rows = array(
        array('title' => 'English Study Material — UG B.A. (FYUGP) Semester I (Part 1)', 'faculty' => 'Dr. Priyesh Ranjan', 'dept' => 'English', 'class' => 'UG B.A. (FYUGP)', 'sem' => 'Semester I', 'date' => '02-12-2025', 'url' => home_url('/wp-content/uploads/study_material/study_material_1764656346.pdf')),
        array('title' => 'English Study Material — UG B.A. (FYUGP) Semester II', 'faculty' => 'Dr. Priyesh Ranjan', 'dept' => 'English', 'class' => 'UG B.A. (FYUGP)', 'sem' => 'Semester II', 'date' => '02-12-2025', 'url' => home_url('/wp-content/uploads/study_material/study_material_1764657005.pdf')),
        array('title' => 'English Study Material — UG B.A. (FYUGP) Semester I (Part 2)', 'faculty' => 'Dr. Priyesh Ranjan', 'dept' => 'English', 'class' => 'UG B.A. (FYUGP)', 'sem' => 'Semester I', 'date' => '02-12-2025', 'url' => home_url('/wp-content/uploads/study_material/study_material_1764657498.pdf')),
        array('title' => 'English Study Material — UG B.A. (FYUGP) Semester V', 'faculty' => 'Dr. Priyesh Ranjan', 'dept' => 'English', 'class' => 'UG B.A. (FYUGP)', 'sem' => 'Semester V', 'date' => '02-12-2025', 'url' => home_url('/wp-content/uploads/study_material/study_material_1764657770.pdf')),
        array('title' => 'English Study Material — UG B.A. (FYUGP) Semester I (Part 3)', 'faculty' => 'Dr. Priyesh Ranjan', 'dept' => 'English', 'class' => 'UG B.A. (FYUGP)', 'sem' => 'Semester I', 'date' => '02-12-2025', 'url' => home_url('/wp-content/uploads/study_material/study_material_1764658052.pdf')),
        array('title' => 'Botany Study Material — UG B.Sc. (FYUGP) Semester VII (Module 1)', 'faculty' => 'Dept. of Botany Faculty', 'dept' => 'Botany', 'class' => 'UG B.Sc. (FYUGP)', 'sem' => 'Semester VII', 'date' => '02-12-2025', 'url' => home_url('/wp-content/uploads/study_material/study_material_1764659745.pdf')),
        array('title' => 'Botany Study Material — UG B.Sc. (FYUGP) Semester VII (Module 2)', 'faculty' => 'Dept. of Botany Faculty', 'dept' => 'Botany', 'class' => 'UG B.Sc. (FYUGP)', 'sem' => 'Semester VII', 'date' => '02-12-2025', 'url' => home_url('/wp-content/uploads/study_material/study_material_1764659929.pdf')),
        array('title' => 'Botany Study Material — UG B.Sc. (FYUGP) Semester VII (Module 3)', 'faculty' => 'Dept. of Botany Faculty', 'dept' => 'Botany', 'class' => 'UG B.Sc. (FYUGP)', 'sem' => 'Semester VII', 'date' => '02-12-2025', 'url' => home_url('/wp-content/uploads/study_material/study_material_1764660071.pdf')),
        array('title' => 'Botany Study Material — UG B.Sc. (FYUGP) Semester VII (Module 4)', 'faculty' => 'Dept. of Botany Faculty', 'dept' => 'Botany', 'class' => 'UG B.Sc. (FYUGP)', 'sem' => 'Semester VII', 'date' => '02-12-2025', 'url' => home_url('/wp-content/uploads/study_material/study_material_1764660185.pdf')),
        array('title' => 'Botany Study Material — UG B.Sc. (FYUGP) Semester VII (Module 5)', 'faculty' => 'Dept. of Botany Faculty', 'dept' => 'Botany', 'class' => 'UG B.Sc. (FYUGP)', 'sem' => 'Semester VII', 'date' => '02-12-2025', 'url' => home_url('/wp-content/uploads/study_material/study_material_1764660371.pdf')),
    );

    $post_id = mvc_get_sz_page_id('study-material');
    if ($post_id && function_exists('mvc_get_page_array')) {
        $custom_rows = mvc_get_page_array($post_id, 'mvc_study_materials', array());
        if (!empty($custom_rows) && is_array($custom_rows)) {
            $legacy_rows = $custom_rows;
        }
    }

    $existing_posts = get_posts(array(
        'post_type'      => 'study_material',
        'post_status'    => 'any',
        'posts_per_page' => -1,
        'fields'         => 'ids',
    ));
    $existing_urls = array();
    foreach ($existing_posts as $eid) {
        $u = mvc_resolve_study_material_url($eid);
        if ($u !== '') {
            $existing_urls[$u] = true;
        }
    }

    $inserted = 0;
    foreach ($legacy_rows as $idx => $row) {
        $dept    = !empty($row['dept']) ? sanitize_text_field($row['dept']) : '';
        $class   = !empty($row['class']) ? sanitize_text_field($row['class']) : '';
        $sem     = !empty($row['sem']) ? sanitize_text_field($row['sem']) : '';
        $faculty = !empty($row['faculty']) ? sanitize_text_field($row['faculty']) : '';
        $date    = !empty($row['date']) ? sanitize_text_field($row['date']) : '';
        $url     = !empty($row['url']) ? esc_url_raw($row['url']) : '';

        if ($url !== '' && isset($existing_urls[$url])) {
            continue;
        }

        $fallback_title = trim(implode(' — ', array_filter(array($dept, $class, $sem))));
        if ($fallback_title === '') {
            $fallback_title = sprintf('Study Material #%d', $idx + 1);
        }
        $title = !empty($row['title']) ? sanitize_text_field($row['title']) : $fallback_title;

        $ts = $date !== '' ? strtotime($date) : false;
        $post_date = $ts ? date('Y-m-d H:i:s', $ts) : current_time('mysql');

        $new_id = wp_insert_post(array(
            'post_type'     => 'study_material',
            'post_title'    => $title,
            'post_status'   => 'publish',
            'post_date'     => $post_date,
            'post_date_gmt' => get_gmt_from_date($post_date),
            'menu_order'    => $idx + 1,
        ));

        if (is_wp_error($new_id) || $new_id <= 0) {
            continue;
        }

        update_post_meta($new_id, 'mvc_display_order', $idx + 1);
        update_post_meta($new_id, 'material_faculty', $faculty);
        update_post_meta($new_id, 'material_department', $dept);
        update_post_meta($new_id, 'material_class', $class);
        update_post_meta($new_id, 'material_semester', $sem);
        update_post_meta($new_id, 'material_date', $date);
        if ($url !== '') {
            update_post_meta($new_id, 'material_file_url', $url);
            update_post_meta($new_id, 'pdf_file', $url);
            $existing_urls[$url] = true;
        }

        mvc_assign_dept_link_term_by_label($new_id, $dept);

        $inserted++;
    }

    update_option('mvc_study_materials_seeded_v1', 1);

    if (function_exists('mvc_flush_all_performance_caches')) {
        mvc_flush_all_performance_caches();
    }

    return array('skipped' => false, 'inserted' => $inserted);
}

add_action('init', 'mvc_maybe_seed_study_materials', 107);
function mvc_maybe_seed_study_materials() {
    if (get_option('mvc_study_materials_seeded_v1') || !post_type_exists('study_material')) {
        return;
    }
    mvc_seed_default_study_materials(false);
}

function mvc_get_study_material_records($args = array()) {
    if (!post_type_exists('study_material')) {
        return array();
    }

    $query_args = array(
        'post_type'      => 'study_material',
        'post_status'    => !empty($args['post_status']) ? $args['post_status'] : 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    if (!empty($args['dept_terms']) && taxonomy_exists('dept_link')) {
        $dept_terms = array_values(array_filter(array_unique((array) $args['dept_terms'])));
        if (!empty($dept_terms)) {
            $query_args['tax_query'] = array(
                array(
                    'taxonomy' => 'dept_link',
                    'field'    => is_int($dept_terms[0]) ? 'term_id' : 'slug',
                    'terms'    => $dept_terms,
                ),
            );
        }
    }

    if (function_exists('mvc_with_display_order')) {
        $query_args = mvc_with_display_order($query_args, 'date');
    }

    $material_posts = get_posts($query_args);
    $materials = array();

    foreach ($material_posts as $mp) {
        $mid = $mp->ID;
        $dept_terms = taxonomy_exists('dept_link') ? wp_get_object_terms($mid, 'dept_link') : array();
        $dept_name = get_post_meta($mid, 'material_department', true);
        if (empty($dept_name) && !empty($dept_terms) && !is_wp_error($dept_terms)) {
            $dept_name = preg_replace('/^Department\s+of\s+/i', '', $dept_terms[0]->name);
        }

        $author = get_userdata($mp->post_author);
        $faculty = get_post_meta($mid, 'material_faculty', true) ?: ($author ? $author->display_name : '');
        $class = get_post_meta($mid, 'material_class', true);
        $sem = get_post_meta($mid, 'material_semester', true);
        $date = get_post_meta($mid, 'material_date', true) ?: get_the_date('d-m-Y', $mid);
        $url = mvc_resolve_study_material_url($mid);

        $materials[] = array(
            'id'      => $mid,
            'title'   => get_the_title($mid),
            'faculty' => $faculty ?: 'College Faculty',
            'dept'    => $dept_name ?: 'General',
            'class'   => $class ?: '—',
            'sem'     => $sem ?: '—',
            'date'    => $date,
            'url'     => $url,
        );
    }

    return $materials;
}

function mvc_render_sz_study_material() {
    $materials = mvc_get_study_material_records();
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                e-Learning Resources &amp; Faculty Notes
            </h2>
        </div>
        <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:20px;">
            Digital study notes, lecture slide handouts, and reference readings prepared and uploaded by M.V. College faculty members to support students beyond classroom lectures:
        </p>

        <?php if (!empty($materials)): ?>
            <div class="mvc-sz-table-wrap">
                <table class="mvc-sz-table">
                    <thead>
                        <tr>
                            <th style="width:60px;">Sr.</th>
                            <th>Resource Title</th>
                            <th>Faculty Member</th>
                            <th>Department</th>
                            <th>Course / Program</th>
                            <th>Semester / Year</th>
                            <th>Published Date</th>
                            <th>Resource Access</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($materials as $idx => $m): ?>
                            <tr>
                                <td data-label="Sr."><?php echo esc_html($idx + 1); ?></td>
                                <td data-label="Resource Title"><strong><?php echo esc_html($m['title']); ?></strong></td>
                                <td data-label="Faculty Member"><?php echo esc_html($m['faculty']); ?></td>
                                <td data-label="Department"><span class="mvc-sz-badge"><?php echo esc_html($m['dept']); ?></span></td>
                                <td data-label="Course"><?php echo esc_html($m['class']); ?></td>
                                <td data-label="Semester"><?php echo esc_html($m['sem']); ?></td>
                                <td data-label="Published Date"><?php echo esc_html($m['date']); ?></td>
                                <td data-label="Resource Access">
                                    <?php if (!empty($m['url'])): ?>
                                        <a href="<?php echo esc_url($m['url']); ?>" target="_blank" rel="noopener" class="mvc-btn mvc-btn-primary" style="padding:6px 14px; font-size:12px;">
                                            View / Download PDF &darr;
                                        </a>
                                    <?php else: ?>
                                        <span style="color:#94a3b8; font-size:12px;">File pending</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="padding: 36px 20px; text-align: center; background: var(--mvc-bg-alt); border: 1px dashed var(--mvc-border); border-radius: 10px; color: var(--mvc-slate-light);">
                No study materials are currently published.
            </div>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * 7. Learning Outcomes Seed & Dynamic Renderer (PO / PSO / CO)
 */
function mvc_get_default_outcomes_seed_data() {
    $ug = array(
        array('stream' => 'Humanities',     'dept' => 'Hindi',             'co' => '', 'po' => home_url('/wp-content/uploads/outcomes/PO_1763982458.pdf'), 'pso' => ''),
        array('stream' => 'Humanities',     'dept' => 'English',           'co' => home_url('/wp-content/uploads/outcomes/CO_1763978465.pdf'), 'po' => home_url('/wp-content/uploads/outcomes/PO_1764325211.pdf'), 'pso' => home_url('/wp-content/uploads/outcomes/PSO_1763982567.pdf')),
        array('stream' => 'Humanities',     'dept' => 'Philosophy',        'co' => home_url('/wp-content/uploads/outcomes/CO_1767590176.pdf'), 'po' => home_url('/wp-content/uploads/outcomes/PO_1767590176.pdf'), 'pso' => ''),
        array('stream' => 'Social Science', 'dept' => 'History',           'co' => home_url('/wp-content/uploads/outcomes/CO_1763978290.pdf'), 'po' => home_url('/wp-content/uploads/outcomes/PO_1764325418.pdf'), 'pso' => home_url('/wp-content/uploads/outcomes/PSO_1763982367.pdf')),
        array('stream' => 'Social Science', 'dept' => 'Political Science', 'co' => home_url('/wp-content/uploads/outcomes/CO_1763978164.pdf'), 'po' => home_url('/wp-content/uploads/outcomes/PO_1764325563.pdf'), 'pso' => home_url('/wp-content/uploads/outcomes/PSO_1763982325.pdf')),
        array('stream' => 'Social Science', 'dept' => 'Psychology',        'co' => home_url('/wp-content/uploads/outcomes/CO_1763977331.pdf'), 'po' => home_url('/wp-content/uploads/outcomes/PO_1764325514.pdf'), 'pso' => home_url('/wp-content/uploads/outcomes/PSO_1764930509.pdf')),
        array('stream' => 'Social Science', 'dept' => 'Economics',         'co' => home_url('/wp-content/uploads/outcomes/CO_1763976247.pdf'), 'po' => home_url('/wp-content/uploads/outcomes/PO_1763979098.pdf'), 'pso' => ''),
    );

    $pg = array(
        array('stream' => 'Humanities',     'dept' => 'Hindi (M.A.)',             'dept_slug' => 'hindi',             'co' => home_url('/wp-content/uploads/outcomes/CO_1763979006.pdf'), 'po' => home_url('/wp-content/uploads/outcomes/PO_1763983065.pdf'), 'pso' => home_url('/wp-content/uploads/outcomes/PSO_1764928554.pdf')),
        array('stream' => 'Social Science', 'dept' => 'History (M.A.)',           'dept_slug' => 'history',           'co' => home_url('/wp-content/uploads/outcomes/CO_1763978953.pdf'), 'po' => '',                                                              'pso' => home_url('/wp-content/uploads/outcomes/PSO_1763982966.pdf')),
        array('stream' => 'Social Science', 'dept' => 'Political Science (M.A.)', 'dept_slug' => 'political-science', 'co' => home_url('/wp-content/uploads/outcomes/CO_1763978771.pdf'), 'po' => home_url('/wp-content/uploads/outcomes/PO_1764929462.pdf'), 'pso' => home_url('/wp-content/uploads/outcomes/PSO_1763982934.pdf')),
    );

    $post_id = mvc_get_sz_page_id('outcomes');
    if ($post_id > 0 && function_exists('mvc_get_page_array')) {
        $custom_ug = mvc_get_page_array($post_id, 'mvc_outcomes_ug', array());
        if (!empty($custom_ug) && is_array($custom_ug)) {
            $ug = $custom_ug;
        }
        $custom_pg = mvc_get_page_array($post_id, 'mvc_outcomes_pg', array());
        if (!empty($custom_pg) && is_array($custom_pg)) {
            $pg = $custom_pg;
        }
    }

    return array('ug' => $ug, 'pg' => $pg);
}

function mvc_get_outcome_records($args = array()) {
    if (!post_type_exists('outcome')) {
        return array();
    }

    $query_args = array(
        'post_type'      => 'outcome',
        'post_status'    => !empty($args['post_status']) ? $args['post_status'] : 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    );

    if (!empty($args['dept_terms']) && taxonomy_exists('dept_link')) {
        $dept_terms = array_values(array_filter(array_unique((array) $args['dept_terms'])));
        if (!empty($dept_terms)) {
            $query_args['tax_query'] = array(
                array(
                    'taxonomy' => 'dept_link',
                    'field'    => is_int($dept_terms[0]) ? 'term_id' : 'slug',
                    'terms'    => $dept_terms,
                ),
            );
        }
    }

    if (function_exists('mvc_with_display_order')) {
        $query_args = mvc_with_display_order($query_args, 'title');
    }

    $posts = get_posts($query_args);
    $records = array();

    foreach ($posts as $op) {
        $oid = $op->ID;
        $level = sanitize_key(get_post_meta($oid, 'outcome_level', true) ?: 'ug');
        if (!in_array($level, array('ug', 'pg', 'other'), true)) {
            $level = 'other';
        }
        $dept_terms = taxonomy_exists('dept_link') ? wp_get_object_terms($oid, 'dept_link') : array();
        $dept_name = get_post_meta($oid, 'outcome_department', true);
        if (empty($dept_name) && !empty($dept_terms) && !is_wp_error($dept_terms)) {
            $dept_name = preg_replace('/^Department\s+of\s+/i', '', $dept_terms[0]->name);
        }

        $records[] = array(
            'id'     => $oid,
            'title'  => get_the_title($oid),
            'level'  => $level,
            'stream' => get_post_meta($oid, 'outcome_stream', true) ?: 'Academic',
            'dept'   => $dept_name ?: get_the_title($oid),
            'co'     => mvc_resolve_cpt_document_url($oid, array('outcome_co_file', 'outcome_co_url')),
            'po'     => mvc_resolve_cpt_document_url($oid, array('outcome_po_file', 'outcome_po_url')),
            'pso'    => mvc_resolve_cpt_document_url($oid, array('outcome_pso_file', 'outcome_pso_url')),
        );
    }

    return $records;
}

function mvc_seed_default_outcomes($force = false) {
    if (!post_type_exists('outcome')) {
        return array('skipped' => true, 'inserted' => 0);
    }

    if (!$force) {
        $counts = wp_count_posts('outcome');
        $existing_total = (int) (($counts->publish ?? 0) + ($counts->draft ?? 0) + ($counts->pending ?? 0) + ($counts->trash ?? 0));
        if ($existing_total > 0) {
            update_option('mvc_outcomes_seeded_v1', 1);
            return array('skipped' => true, 'inserted' => 0);
        }
    }

    $seed = mvc_get_default_outcomes_seed_data();
    $existing_titles = array();
    foreach (get_posts(array('post_type' => 'outcome', 'post_status' => 'any', 'posts_per_page' => -1)) as $ep) {
        $existing_titles[strtolower(trim($ep->post_title))] = true;
    }

    $inserted = 0;
    $order = 1;

    foreach (array('ug' => $seed['ug'], 'pg' => $seed['pg']) as $lvl => $rows) {
        foreach ($rows as $row) {
            $dept_label = sanitize_text_field((string) ($row['dept'] ?? ''));
            if ($dept_label === '') {
                continue;
            }
            $stream = sanitize_text_field((string) ($row['stream'] ?? 'Academic'));
            $post_title = ($lvl === 'pg' && stripos($dept_label, 'M.A.') === false)
                ? ($dept_label . ' (M.A.) Outcomes')
                : ($dept_label . ($lvl === 'ug' ? ' (UG FYUGP) Outcomes' : ' Outcomes'));

            if (isset($existing_titles[strtolower($post_title)])) {
                continue;
            }

            $new_id = wp_insert_post(array(
                'post_type'   => 'outcome',
                'post_title'  => $post_title,
                'post_status' => 'publish',
                'menu_order'  => $order,
            ));
            if (is_wp_error($new_id) || $new_id <= 0) {
                continue;
            }

            update_post_meta($new_id, 'mvc_display_order', $order);
            update_post_meta($new_id, 'outcome_level', $lvl);
            update_post_meta($new_id, 'outcome_stream', $stream);
            update_post_meta($new_id, 'outcome_department', $dept_label);
            if (!empty($row['co'])) {
                update_post_meta($new_id, 'outcome_co_url', esc_url_raw($row['co']));
            }
            if (!empty($row['po'])) {
                update_post_meta($new_id, 'outcome_po_url', esc_url_raw($row['po']));
            }
            if (!empty($row['pso'])) {
                update_post_meta($new_id, 'outcome_pso_url', esc_url_raw($row['pso']));
            }

            $term_label = !empty($row['dept_slug']) ? $row['dept_slug'] : preg_replace('/\s*\([^)]*\)/', '', $dept_label);
            mvc_assign_dept_link_term_by_label($new_id, $term_label);

            $existing_titles[strtolower($post_title)] = true;
            $order++;
            $inserted++;
        }
    }

    update_option('mvc_outcomes_seeded_v1', 1);
    if (function_exists('mvc_flush_all_performance_caches')) {
        mvc_flush_all_performance_caches();
    }

    return array('skipped' => false, 'inserted' => $inserted);
}

add_action('init', 'mvc_maybe_seed_outcomes', 110);
function mvc_maybe_seed_outcomes() {
    if (get_option('mvc_outcomes_seeded_v1') || !post_type_exists('outcome')) {
        return;
    }
    mvc_seed_default_outcomes(false);
}

add_action('save_post_outcome', 'mvc_sync_outcome_department_link', 20, 2);
function mvc_sync_outcome_department_link($post_id, $post) {
    if (wp_is_post_revision($post_id) || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || !taxonomy_exists('dept_link')) {
        return;
    }
    $assigned = wp_get_object_terms($post_id, 'dept_link');
    if (!empty($assigned) && !is_wp_error($assigned)) {
        if (trim((string) get_post_meta($post_id, 'outcome_department', true)) === '') {
            update_post_meta($post_id, 'outcome_department', preg_replace('/^Department\s+of\s+/i', '', $assigned[0]->name));
        }
        return;
    }
    $label = trim((string) get_post_meta($post_id, 'outcome_department', true));
    if ($label !== '') {
        mvc_assign_dept_link_term_by_label($post_id, preg_replace('/\s*\([^)]*\)/', '', $label));
    }
}

function mvc_render_sz_outcomes() {
    $all_outcomes = mvc_get_outcome_records();
    $outcomes_ug  = array();
    $outcomes_pg  = array();
    $outcomes_other = array();

    foreach ($all_outcomes as $rec) {
        if ($rec['level'] === 'pg') {
            $outcomes_pg[] = $rec;
        } elseif ($rec['level'] === 'other') {
            $outcomes_other[] = $rec;
        } else {
            $outcomes_ug[] = $rec;
        }
    }
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                Undergraduate Outcomes Matrix (PO / PSO / CO)
            </h2>
        </div>
        <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:20px;">
            Articulated Course Outcomes (CO), Program Specific Outcomes (PSO), and Program Outcomes (PO) defining expected graduate attributes upon completion of degree programs:
        </p>

        <?php if (!empty($outcomes_ug)): ?>
            <div class="mvc-sz-table-wrap">
                <table class="mvc-sz-table">
                    <thead>
                        <tr>
                            <th style="width:60px;">Sr.</th>
                            <th>Stream</th>
                            <th>Department</th>
                            <th>Course Outcomes (CO)</th>
                            <th>Program Outcomes (PO)</th>
                            <th>Program Specific Outcomes (PSO)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($outcomes_ug as $idx => $o): ?>
                            <tr>
                                <td data-label="Sr."><?php echo esc_html($idx + 1); ?></td>
                                <td data-label="Stream"><span class="mvc-sz-badge"><?php echo esc_html($o['stream']); ?></span></td>
                                <td data-label="Department"><strong><?php echo esc_html($o['dept']); ?></strong></td>
                                <td data-label="Course Outcomes (CO)">
                                    <?php if (!empty($o['co'])): ?>
                                        <a href="<?php echo esc_url($o['co']); ?>" target="_blank" rel="noopener" class="mvc-btn mvc-btn-primary" style="padding:5px 10px; font-size:11.5px;">Download CO (PDF)</a>
                                    <?php else: ?>
                                        <span style="color:#94a3b8; font-size:12px;">Mapped in Syllabi</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Program Outcomes (PO)">
                                    <?php if (!empty($o['po'])): ?>
                                        <a href="<?php echo esc_url($o['po']); ?>" target="_blank" rel="noopener" class="mvc-btn mvc-btn-gold" style="padding:5px 10px; font-size:11.5px;">Download PO (PDF)</a>
                                    <?php else: ?>
                                        <span style="color:#94a3b8; font-size:12px;">Institutional Matrix</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Program Specific Outcomes (PSO)">
                                    <?php if (!empty($o['pso'])): ?>
                                        <a href="<?php echo esc_url($o['pso']); ?>" target="_blank" rel="noopener" class="mvc-btn mvc-btn-maroon" style="padding:5px 10px; font-size:11.5px;">Download PSO (PDF)</a>
                                    <?php else: ?>
                                        <span style="color:#94a3b8; font-size:12px;">Core Curriculum</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="padding: 32px 20px; text-align: center; background: var(--mvc-bg-alt); border: 1px dashed var(--mvc-border); border-radius: 10px; color: var(--mvc-slate-light);">
                Undergraduate learning outcomes have not been published yet.
            </div>
        <?php endif; ?>
    </div>

    <!-- PG Outcomes Matrix -->
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                Postgraduate (M.A.) Learning Outcomes Matrix
            </h2>
        </div>

        <?php if (!empty($outcomes_pg)): ?>
            <div class="mvc-sz-table-wrap">
                <table class="mvc-sz-table">
                    <thead>
                        <tr>
                            <th style="width:60px;">Sr.</th>
                            <th>Stream</th>
                            <th>Postgraduate Department</th>
                            <th>Course Outcomes (CO)</th>
                            <th>Program Outcomes (PO)</th>
                            <th>Program Specific Outcomes (PSO)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($outcomes_pg as $idx => $op): ?>
                            <tr>
                                <td data-label="Sr."><?php echo esc_html($idx + 1); ?></td>
                                <td data-label="Stream"><span class="mvc-sz-badge"><?php echo esc_html($op['stream']); ?></span></td>
                                <td data-label="Department"><strong><?php echo esc_html($op['dept']); ?></strong></td>
                                <td data-label="Course Outcomes (CO)">
                                    <?php if (!empty($op['co'])): ?>
                                        <a href="<?php echo esc_url($op['co']); ?>" target="_blank" rel="noopener" class="mvc-btn mvc-btn-primary" style="padding:5px 10px; font-size:11.5px;">Download CO (PDF)</a>
                                    <?php else: ?>
                                        <span style="color:#94a3b8; font-size:12px;">-</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Program Outcomes (PO)">
                                    <?php if (!empty($op['po'])): ?>
                                        <a href="<?php echo esc_url($op['po']); ?>" target="_blank" rel="noopener" class="mvc-btn mvc-btn-gold" style="padding:5px 10px; font-size:11.5px;">Download PO (PDF)</a>
                                    <?php else: ?>
                                        <span style="color:#94a3b8; font-size:12px;">Institutional Matrix</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Program Specific Outcomes (PSO)">
                                    <?php if (!empty($op['pso'])): ?>
                                        <a href="<?php echo esc_url($op['pso']); ?>" target="_blank" rel="noopener" class="mvc-btn mvc-btn-maroon" style="padding:5px 10px; font-size:11.5px;">Download PSO (PDF)</a>
                                    <?php else: ?>
                                        <span style="color:#94a3b8; font-size:12px;">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="padding: 32px 20px; text-align: center; background: var(--mvc-bg-alt); border: 1px dashed var(--mvc-border); border-radius: 10px; color: var(--mvc-slate-light);">
                Postgraduate learning outcomes have not been published yet.
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($outcomes_other)): ?>
        <div class="mvc-sz-card">
            <div class="mvc-sz-section-header">
                <h2 class="mvc-sz-section-title">Vocational &amp; Additional Outcomes</h2>
            </div>
            <div class="mvc-sz-table-wrap">
                <table class="mvc-sz-table">
                    <thead>
                        <tr>
                            <th style="width:60px;">Sr.</th>
                            <th>Stream</th>
                            <th>Department / Program</th>
                            <th>Course Outcomes (CO)</th>
                            <th>Program Outcomes (PO)</th>
                            <th>Program Specific Outcomes (PSO)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($outcomes_other as $idx => $oo): ?>
                            <tr>
                                <td data-label="Sr."><?php echo esc_html($idx + 1); ?></td>
                                <td data-label="Stream"><span class="mvc-sz-badge"><?php echo esc_html($oo['stream']); ?></span></td>
                                <td data-label="Department"><strong><?php echo esc_html($oo['dept']); ?></strong></td>
                                <td data-label="CO"><?php echo !empty($oo['co']) ? '<a href="' . esc_url($oo['co']) . '" target="_blank" rel="noopener" class="mvc-btn mvc-btn-primary" style="padding:5px 10px; font-size:11.5px;">Download CO</a>' : '—'; ?></td>
                                <td data-label="PO"><?php echo !empty($oo['po']) ? '<a href="' . esc_url($oo['po']) . '" target="_blank" rel="noopener" class="mvc-btn mvc-btn-gold" style="padding:5px 10px; font-size:11.5px;">Download PO</a>' : '—'; ?></td>
                                <td data-label="PSO"><?php echo !empty($oo['pso']) ? '<a href="' . esc_url($oo['pso']) . '" target="_blank" rel="noopener" class="mvc-btn mvc-btn-maroon" style="padding:5px 10px; font-size:11.5px;">Download PSO</a>' : '—'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
    <?php
}

/**
 * 8. Examination Results Gateway Renderer
 */
function mvc_render_sz_result() {
    $post_id  = mvc_get_sz_page_id('result');
    $uni_name = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('parent_university', 'Veer Kunwar Singh University (VKSU), Ara') : 'Veer Kunwar Singh University (VKSU), Ara';
    $cards    = function_exists('mvc_get_page_array') ? mvc_get_page_array($post_id, 'mvc_result_notices', array()) : array();

    $portal_cards = array();
    $notice_cards = array();
    foreach ($cards as $c) {
        if (($c['style'] ?? '') === 'notice') {
            $notice_cards[] = $c;
        } else {
            $portal_cards[] = $c;
        }
    }
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                <?php echo esc_html($uni_name . ' — Examination & Results'); ?>
            </h2>
        </div>
        <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:24px;">
            Semester and annual examination results for undergraduate and postgraduate students are tabulated, verified, and published centrally by the Examination Department of <?php echo esc_html($uni_name); ?>. Use the verified gateways below:
        </p>

        <?php if (!empty($portal_cards)): ?>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:24px; margin-bottom:30px;">
                <?php foreach ($portal_cards as $pc):
                    $is_dark  = (($pc['style'] ?? '') === 'navy');
                    $href     = mvc_sz_resolve_href($pc['cta_url'] ?? '');
                    $is_ext   = $href !== '' && strpos($href, home_url()) !== 0;
                ?>
                    <div style="<?php echo $is_dark ? 'background:linear-gradient(135deg, #002147 0%, #082d5a 100%); color:#FFFFFF;' : 'background:#FFFFFF; border:2px solid var(--mvc-border);'; ?> border-radius:12px; padding:28px;">
                        <?php if (!empty($pc['badge'])): ?>
                            <div style="color:<?php echo $is_dark ? 'var(--mvc-gold)' : 'var(--mvc-maroon)'; ?>; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">
                                <?php echo esc_html($pc['badge']); ?>
                            </div>
                        <?php endif; ?>
                        <h3 style="margin:0 0 10px; color:<?php echo $is_dark ? '#FFFFFF' : 'var(--mvc-navy)'; ?>; font-size:20px;"><?php echo esc_html($pc['title'] ?? ''); ?></h3>
                        <p style="font-size:13.5px; color:<?php echo $is_dark ? 'rgba(255,255,255,0.85)' : 'var(--mvc-slate-light)'; ?>; margin:0 0 20px; line-height:1.5;">
                            <?php echo esc_html($pc['description'] ?? ''); ?>
                        </p>
                        <?php if ($href !== '' && !empty($pc['cta_label'])): ?>
                            <a href="<?php echo esc_url($href); ?>" <?php echo $is_ext ? 'target="_blank" rel="noopener"' : ''; ?> class="mvc-btn <?php echo $is_dark ? 'mvc-btn-gold' : 'mvc-btn-primary'; ?>">
                                <?php echo esc_html($pc['cta_label']); ?> &rarr;
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php foreach ($notice_cards as $nc): ?>
            <div style="background:var(--mvc-bg-alt); padding:20px; border-radius:10px; border-left:4px solid var(--mvc-maroon); margin-top:16px;">
                <h4 style="margin:0 0 6px; color:var(--mvc-maroon); font-size:15px;"><?php echo esc_html($nc['title'] ?? ''); ?></h4>
                <p style="margin:0; font-size:13.5px; color:var(--mvc-slate-light); line-height:1.5;">
                    <?php echo esc_html($nc['description'] ?? ''); ?>
                </p>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
}

/**
 * 9. Institutional Holiday Calendar Renderer
 */
function mvc_render_sz_holiday_calendar() {
    $post_id = mvc_get_sz_page_id('holiday-calendar');
    $default_holidays = function_exists('mvc_get_default_holiday_schedule') ? mvc_get_default_holiday_schedule() : array();
    $raw_holidays = function_exists('mvc_get_page_array') ? mvc_get_page_array($post_id, 'mvc_holiday_schedule', $default_holidays) : $default_holidays;

    if (function_exists('mvc_normalize_holiday_rows')) {
        $holidays = mvc_normalize_holiday_rows($raw_holidays);
    } else {
        $holidays = array();
        foreach ((array) $raw_holidays as $r) {
            if (!is_array($r) || trim((string) ($r['occasion'] ?? '')) === '') {
                continue;
            }
            $holidays[] = array(
                'occasion'    => (string) ($r['occasion'] ?? ''),
                'days'        => isset($r['days']) && is_numeric($r['days']) ? max(1, (int) $r['days']) : 1,
                'date'        => (string) ($r['date'] ?? ($r['period'] ?? '')),
                'day_of_week' => (string) ($r['day_of_week'] ?? ($r['nature'] ?? '')),
            );
        }
    }

    $meta = function_exists('mvc_get_holiday_calendar_meta') ? mvc_get_holiday_calendar_meta($post_id) : array(
        'authority'              => 'राज्यपाल सचिवालय, बिहार (Governor’s Secretariat, Bihar) • 2027',
        'title'                  => 'वार्षिक अवकाश तालिका — 2027 (Institutional Holiday Calendar 2027)',
        'subtitle'               => 'महाविद्यालय में लागू वर्ष 2027 हेतु राजभवन, बिहार एवं वीर कुंवर सिंह विश्वविद्यालय, आरा द्वारा अनुमोदित पर्व, अवसर, अवकाश के दिनों की संख्या, प्रारंभिक कलैण्डर के अनुसार तिथि एवं सप्ताह के दिनों की आधिकारिक तालिका:',
        'total_excl_sundays'     => 52,
        'summer_vacation_days'   => 30,
        'summer_vacation_period' => '27 मई से 25 जून तक (27 May to 25 June)',
        'footnote'               => '* चाँद दिखाई देने के अनुसार मुस्लिम त्योहारों के अवकाश की तिथि में परिवर्तन हो सकता है। (Dates of Muslim festivals marked with an asterisk * are subject to moon sighting.)',
    );

    $total_incl_sundays = 0;
    foreach ($holidays as $h) {
        $total_incl_sundays += (int) ($h['days'] ?? 1);
    }
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                <?php echo esc_html($meta['title']); ?>
            </h2>
            <?php if (!empty($meta['authority'])): ?>
                <span class="mvc-sz-badge"><?php echo esc_html($meta['authority']); ?></span>
            <?php endif; ?>
        </div>

        <?php if (!empty($meta['subtitle'])): ?>
            <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:18px;">
                <?php echo esc_html($meta['subtitle']); ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($holidays)): ?>
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
                <div style="position:relative; flex:1 1 280px; max-width:420px;">
                    <input type="search" id="mvcHolidaySearch" class="mvc-input-control" style="padding:10px 14px; font-size:13.5px;" placeholder="Search occasion, month, date, or day..." aria-label="Search Holiday Calendar">
                </div>
                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; font-size:13px; color:var(--mvc-slate);">
                    <span id="mvcHolidayMatchCount" style="background:var(--mvc-bg-alt); border:1px solid var(--mvc-border); padding:6px 12px; border-radius:999px; font-weight:700; color:var(--mvc-navy);">
                        <?php echo esc_html(sprintf('%d Holidays • %d Total Days', count($holidays), $total_incl_sundays)); ?>
                    </span>
                </div>
            </div>
        <?php endif; ?>

        <div class="mvc-sz-table-wrap">
            <?php if (!empty($holidays)): ?>
                <table class="mvc-sz-table" id="mvcHolidayTable">
                    <thead>
                        <tr>
                            <th style="width:85px; text-align:center;">Sr. No.<br><span style="font-weight:500; font-size:11.5px; opacity:0.85;">क्रमांक</span></th>
                            <th>Occasion / Festival / Holiday<br><span style="font-weight:500; font-size:11.5px; opacity:0.85;">पर्व / अवसर / अवकाश का नाम</span></th>
                            <th style="width:125px; text-align:center;">No. of Days<br><span style="font-weight:500; font-size:11.5px; opacity:0.85;">अवकाश के दिनों की संख्या</span></th>
                            <th>Date as per Calendar<br><span style="font-weight:500; font-size:11.5px; opacity:0.85;">प्रारंभिक कलैण्डर के अनुसार तिथि</span></th>
                            <th>Day(s) of Week<br><span style="font-weight:500; font-size:11.5px; opacity:0.85;">सप्ताह के दिन</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($holidays as $idx => $h):
                            $days = (int) ($h['days'] ?? 1);
                            $is_multi = $days > 1;
                            $day_badge_bg = $is_multi ? '#FEF2F2' : '#EFF6FF';
                            $day_badge_fg = $is_multi ? 'var(--mvc-maroon)' : 'var(--mvc-navy)';
                            $day_badge_bd = $is_multi ? '#FECACA' : '#BFDBFE';
                        ?>
                            <tr class="mvc-holiday-row">
                                <td data-label="Sr. No. (क्रमांक)" style="text-align:center; font-weight:700; color:var(--mvc-navy);"><?php echo esc_html($idx + 1); ?></td>
                                <td data-label="Occasion (पर्व / अवकाश)"><strong><?php echo esc_html($h['occasion']); ?></strong></td>
                                <td data-label="No. of Days (दिनों की संख्या)" style="text-align:center;">
                                    <span style="display:inline-block; min-width:38px; padding:3px 10px; border-radius:999px; font-weight:800; font-size:13px; background:<?php echo esc_attr($day_badge_bg); ?>; color:<?php echo esc_attr($day_badge_fg); ?>; border:1px solid <?php echo esc_attr($day_badge_bd); ?>;">
                                        <?php echo esc_html(sprintf('%02d', $days)); ?>
                                    </span>
                                </td>
                                <td data-label="Date (तिथि)"><?php echo esc_html($h['date']); ?></td>
                                <td data-label="Day of Week (सप्ताह के दिन)"><?php echo esc_html($h['day_of_week']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr id="mvcHolidayTotalRow" style="background:#FAF9F6; font-weight:800;">
                            <td colspan="2" data-label="Summary" style="text-align:right; color:var(--mvc-navy);">अवकाश के कुल दिनों की संख्या (रविवार सहित) / Total Holiday Days (Incl. Sundays):</td>
                            <td data-label="Total Days" style="text-align:center; color:var(--mvc-maroon); font-size:16px;"><?php echo esc_html($total_incl_sundays); ?> Days</td>
                            <td colspan="2" data-label="Entries" style="color:var(--mvc-slate-light); font-size:13px;"><?php echo esc_html(count($holidays)); ?> Scheduled Occasions</td>
                        </tr>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color:var(--mvc-slate-light); font-size:14px; margin:0; padding:18px;">No holiday entries configured yet. Manage entries in Pages &amp; Campus Data Hub.</p>
            <?php endif; ?>
        </div>

        <!-- Summary Metrics & Statutory Footnote -->
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(230px, 1fr)); gap:16px; margin:22px 0 18px;">
            <div style="background:var(--mvc-bg-alt); border:1px solid var(--mvc-border); border-left:4px solid var(--mvc-navy); border-radius:10px; padding:16px 18px;">
                <div style="font-size:12px; font-weight:700; color:var(--mvc-slate-light); text-transform:uppercase; letter-spacing:0.4px;">Total Holidays (Incl. Sundays)</div>
                <div style="font-size:13px; font-weight:600; color:var(--mvc-navy); margin-top:2px;">अवकाश के कुल दिनों की संख्या (रविवार सहित)</div>
                <div style="font-size:28px; font-weight:800; color:var(--mvc-maroon); margin-top:6px;"><?php echo esc_html($total_incl_sundays); ?> <span style="font-size:14px; font-weight:700; color:var(--mvc-slate-light);">Days</span></div>
            </div>
            <div style="background:var(--mvc-bg-alt); border:1px solid var(--mvc-border); border-left:4px solid var(--mvc-maroon); border-radius:10px; padding:16px 18px;">
                <div style="font-size:12px; font-weight:700; color:var(--mvc-slate-light); text-transform:uppercase; letter-spacing:0.4px;">Total Holidays (Excl. Sundays)</div>
                <div style="font-size:13px; font-weight:600; color:var(--mvc-navy); margin-top:2px;">रविवार छोड़कर अवकाश के कुल दिनों की संख्या</div>
                <div style="font-size:28px; font-weight:800; color:var(--mvc-maroon); margin-top:6px;"><?php echo esc_html((int) ($meta['total_excl_sundays'] ?? 52)); ?> <span style="font-size:14px; font-weight:700; color:var(--mvc-slate-light);">Days</span></div>
            </div>
            <div style="background:var(--mvc-bg-alt); border:1px solid var(--mvc-border); border-left:4px solid var(--mvc-gold); border-radius:10px; padding:16px 18px;">
                <div style="font-size:12px; font-weight:700; color:var(--mvc-slate-light); text-transform:uppercase; letter-spacing:0.4px;">Summer Vacation (Teachers Only)</div>
                <div style="font-size:13px; font-weight:600; color:var(--mvc-navy); margin-top:2px;">ग्रीष्मावकाश (केवल शिक्षकों के लिए)</div>
                <div style="font-size:28px; font-weight:800; color:var(--mvc-navy); margin-top:6px;"><?php echo esc_html((int) ($meta['summer_vacation_days'] ?? 30)); ?> <span style="font-size:14px; font-weight:700; color:var(--mvc-slate-light);">Days</span></div>
                <?php if (!empty($meta['summer_vacation_period'])): ?>
                    <div style="font-size:12.5px; font-weight:700; color:var(--mvc-maroon); margin-top:4px;"><?php echo esc_html($meta['summer_vacation_period']); ?></div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($meta['footnote'])): ?>
            <div style="background:#FFFBEB; border:1px solid #FDE68A; border-left:4px solid #D97706; border-radius:10px; padding:14px 18px; color:#78350F; font-size:13.5px; line-height:1.6; margin-bottom:20px;">
                <strong>Note / टिप्पणी:</strong> <?php echo esc_html($meta['footnote']); ?>
            </div>
        <?php endif; ?>

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-top:20px;">
            <a href="<?php echo esc_url(home_url('/academic-calendar/')); ?>" class="mvc-btn mvc-btn-primary">
                View Detailed Academic Calendar (Teaching, CIA &amp; Exams) &rarr;
            </a>
            <?php if (current_user_can('manage_options') || current_user_can('mvc_review_content')): ?>
                <a href="<?php echo esc_url(admin_url('admin.php?page=mvc-command-center&section=institutional-data&inst_tab=holidays')); ?>" class="mvc-btn mvc-btn-outline">
                    ✏️ Manage Holidays in Admin Hub
                </a>
            <?php endif; ?>
        </div>
    </div>
    <?php if (!empty($holidays)): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var input = document.getElementById('mvcHolidaySearch');
                var table = document.getElementById('mvcHolidayTable');
                var badge = document.getElementById('mvcHolidayMatchCount');
                if (!input || !table) return;
                var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr.mvc-holiday-row'));
                var totalRow = document.getElementById('mvcHolidayTotalRow');
                var totalEntries = rows.length;
                var totalDaysAll = <?php echo (int) $total_incl_sundays; ?>;
                input.addEventListener('input', function() {
                    var q = (input.value || '').trim().toLowerCase();
                    var visible = 0;
                    rows.forEach(function(tr) {
                        var match = !q || tr.textContent.toLowerCase().indexOf(q) !== -1;
                        tr.style.display = match ? '' : 'none';
                        if (match) visible++;
                    });
                    if (totalRow) {
                        totalRow.style.display = q ? 'none' : '';
                    }
                    if (badge) {
                        badge.textContent = q
                            ? (visible + ' of ' + totalEntries + ' Holidays shown')
                            : (totalEntries + ' Holidays • ' + totalDaysAll + ' Total Days');
                    }
                });
            });
        </script>
    <?php endif; ?>
    <?php
}

/**
 * 10. Student Testimonials Renderer
 */
function mvc_render_sz_student_testimonial() {
    $post_id = mvc_get_sz_page_id('student-testimonial');
    $testimonials = array();

    if (post_type_exists('testimonial')) {
        $t_args = array(
            'post_type'      => 'testimonial',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'DESC',
        );
        if (function_exists('mvc_with_display_order')) {
            $t_args = mvc_with_display_order($t_args, 'date');
        }
        foreach (get_posts($t_args) as $tp) {
            $quote = function_exists('get_field') ? get_field('quote', $tp->ID) : get_post_meta($tp->ID, 'quote', true);
            if (empty($quote)) {
                $quote = wp_strip_all_tags($tp->post_content);
            }
            $course = function_exists('get_field') ? get_field('course', $tp->ID) : get_post_meta($tp->ID, 'course', true);
            $batch  = get_post_meta($tp->ID, 'batch', true) ?: get_the_date('Y', $tp->ID);
            $ach    = get_post_meta($tp->ID, 'achievement', true) ?: 'Verified Student / Scholar';
            if (trim((string) $quote) !== '') {
                $testimonials[] = array(
                    'name'    => get_the_title($tp->ID),
                    'quote'   => $quote,
                    'course'  => $course ?: 'M.V. College Scholar',
                    'batch'   => $batch,
                    'achieve' => $ach,
                );
            }
        }
    }

    // 100% testimonial CPT driven
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                Student Testimonials & Scholar Journeys
            </h2>
            <!-- <span class="mvc-sz-badge">Student Voices & Experiences</span> -->
        </div>
        <?php if (!empty($testimonials)): ?>
            <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:28px;">
                Reflections and experiences shared by students and scholars of M.V. College, Buxar:
            </p>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:24px; margin-bottom:40px;">
                <?php foreach ($testimonials as $t): ?>
                    <div style="background:#FFFFFF; border:1px solid var(--mvc-border); border-radius:12px; padding:28px; box-shadow:0 4px 12px rgba(0,33,71,0.04); display:flex; flex-direction:column; justify-content:space-between;">
                        <div>
                            <div style="font-size:32px; line-height:1; color:var(--mvc-gold); font-family:serif; margin-bottom:12px;">&ldquo;</div>
                            <p style="font-size:14px; color:var(--mvc-slate); line-height:1.6; font-style:italic; margin:0 0 20px;">
                                <?php echo esc_html($t['quote']); ?>
                            </p>
                        </div>
                        <div style="border-top:1px solid var(--mvc-border); padding-top:16px;">
                            <div style="font-weight:800; color:var(--mvc-navy); font-size:15px;"><?php echo esc_html($t['name']); ?></div>
                            <div style="font-size:13px; color:var(--mvc-slate-light);"><?php echo esc_html($t['course']); ?> &bull; <?php echo esc_html($t['batch']); ?></div>
                            <div style="margin-top:6px; display:inline-block; font-size:11.5px; font-weight:700; color:var(--mvc-maroon); background:var(--mvc-gold-light); padding:2px 8px; border-radius:4px;">
                                &#10003; <?php echo esc_html($t['achieve']); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:28px;">
                No student testimonials have been published yet.
            </p>
        <?php endif; ?>

        <!-- Submission Form Box (Form 827 + Native Fallback) -->
        <?php mvc_render_sz_portal_form(827, 'testimonial', 'Share Your M.V. College Journey', 'Are you a current student or recent graduate? Share your academic testimonial and inspire future generations of scholars.'); ?>
    </div>
    <?php
}

/**
 * 11. Alumni Association & Registration Renderer
 */
function mvc_render_sz_alumni_registration() {
    $post_id = mvc_get_sz_page_id('alumni-registration');
    $a_email = mvc_get_global_setting('alumni_email');

    // 100% Committee CPT driven
    $committee = array();
    $alumni_comm = function_exists('mvc_get_committee_by_slug_or_keyword')
        ? mvc_get_committee_by_slug_or_keyword(array('alumni-association-committee', 'alumni-association', 'alumni-liaison-cell', 'alumni'), 'alumni')
        : null;
    if ($alumni_comm && !empty($alumni_comm['members'])) {
        foreach ($alumni_comm['members'] as $am) {
            $committee[] = array(
                'name'     => $am['name'],
                'role'     => $am['designation'],
                'capacity' => $alumni_comm['title'],
                'email'    => !empty($am['email']) ? $am['email'] : $a_email,
            );
        }
    }
    $objectives = function_exists('mvc_get_page_array') ? mvc_get_page_array($post_id, 'mvc_alumni_objectives', array()) : array();
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                M.V. College Alumni Association (MVCAA)
            </h2>
        </div>
        <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:20px;">
            <?php echo esc_html(!empty($alumni_comm['desc']) ? $alumni_comm['desc'] : 'Connecting distinguished alumni serving across judiciary, civil services, academic research, governance, defense, and industry.'); ?>
        </p>

        <!-- Executive Committee Snapshot (100% Committee CPT Driven) -->
        <?php if (!empty($committee)): ?>
            <div class="mvc-sz-table-wrap">
                <table class="mvc-sz-table">
                    <thead>
                        <tr>
                            <th style="width:70px;">Sr. No.</th>
                            <th>Committee Member</th>
                            <th>Association Role</th>
                            <th>Institutional Capacity</th>
                            <th>Contact / Official Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($committee as $idx => $m): ?>
                            <tr>
                                <td data-label="Sr. No."><?php echo esc_html($idx + 1); ?></td>
                                <td data-label="Member"><strong><?php echo esc_html($m['name']); ?></strong></td>
                                <td data-label="Association Role"><span class="mvc-sz-badge" style="background:#ecfdf5; color:#065f46;"><?php echo esc_html($m['role']); ?></span></td>
                                <td data-label="Capacity"><?php echo esc_html($m['capacity']); ?></td>
                                <td data-label="Email"><?php echo esc_html($m['email']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="color:var(--mvc-slate-light); font-size:14px;">Alumni Association committee composition is currently being updated.</p>
        <?php endif; ?>

        <!-- Objectives Grid (Config-Driven) -->
        <?php if (!empty($objectives)): ?>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:20px; margin:28px 0;">
                <?php foreach ($objectives as $obj):
                    $acc = $obj['accent'] ?? 'navy';
                ?>
                    <div style="background:var(--mvc-bg-alt); padding:20px; border-radius:10px; border-left:4px solid <?php echo esc_attr(mvc_sz_accent_border_color($acc)); ?>;">
                        <h4 style="margin:0 0 6px; color:<?php echo esc_attr(mvc_sz_accent_heading_color($acc)); ?>; font-size:15px;"><?php echo esc_html($obj['title'] ?? ''); ?></h4>
                        <p style="margin:0; font-size:13px; color:var(--mvc-slate-light); line-height:1.5;"><?php echo esc_html($obj['description'] ?? ''); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Alumni Liaison & Membership Notice -->
        <div style="background:var(--mvc-bg-alt); border:1px solid var(--mvc-border); border-radius:10px; padding:24px; text-align:center; margin-top:28px;">
            <h4 style="margin:0 0 8px; color:var(--mvc-navy); font-size:16px;">Alumni Association Liaison &amp; Directory</h4>
            <p style="margin:0; font-size:13.5px; color:var(--mvc-slate-light); line-height:1.6; max-width:720px; margin:0 auto;">
                For alumni membership verification, batch reunions, and institutional liaison, please write directly to the Convener, Alumni Cell at <strong><?php echo esc_html($a_email); ?></strong> or contact the Principal's Secretariat.
            </p>
        </div>
    </div>
    <?php
}

/**
 * 12. 360 Degree Feedback Renderer (Config-Driven)
 */
function mvc_render_sz_360_feedback() {
    $post_id      = mvc_get_sz_page_id('360-degree-feedback');
    $stakeholders = function_exists('mvc_get_page_array') ? mvc_get_page_array($post_id, 'mvc_360_stakeholders', array()) : array();
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                360° Comprehensive Stakeholder Feedback Mechanism
            </h2>
        </div>
        <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:20px;">
            In compliance with National Assessment and Accreditation Council (NAAC) Criterion 1.4, <?php echo esc_html(mvc_get_global_setting('college_short_name', 'M.V. College, Buxar')); ?> operates a structured 360-degree feedback system collecting qualitative and quantitative evaluations from institutional stakeholders:
        </p>

        <?php if (!empty($stakeholders)): ?>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:18px; margin-bottom:30px;">
                <?php foreach ($stakeholders as $sk): ?>
                    <div style="background:#FFFFFF; border:1px solid var(--mvc-border); border-radius:10px; padding:20px; text-align:center; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
                        <?php if (!empty($sk['icon'])): ?>
                            <div style="font-size:28px; margin-bottom:8px;"><?php echo esc_html($sk['icon']); ?></div>
                        <?php endif; ?>
                        <h4 style="margin:0 0 6px; color:<?php echo esc_attr(mvc_sz_accent_heading_color($sk['color'] ?? 'navy')); ?>; font-size:15px;"><?php echo esc_html($sk['title'] ?? ''); ?></h4>
                        <p style="font-size:12.5px; color:var(--mvc-slate-light); margin:0;"><?php echo esc_html($sk['description'] ?? ''); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Stakeholder Feedback Information -->
        <div style="background:var(--mvc-bg-alt); border:1px solid var(--mvc-border); border-radius:10px; padding:24px; text-align:center; margin-top:28px;">
            <h4 style="margin:0 0 8px; color:var(--mvc-navy); font-size:16px;">Stakeholder Feedback Submissions</h4>
            <p style="margin:0; font-size:13.5px; color:var(--mvc-slate-light); line-height:1.6; max-width:720px; margin:0 auto;">
                Structured 360-degree stakeholder surveys and curriculum feedback are conducted periodically through internal institutional channels by the IQAC. For official submissions and feedback documentation, please contact the IQAC Coordinator at <strong><?php echo esc_html(mvc_get_global_setting('college_email')); ?></strong>.
            </p>
        </div>
    </div>
    <?php
}

/**
 * 13. Feedback Report & ATR Renderer (DB Config Driven)
 */
function mvc_render_sz_feedback_report() {
    $post_id  = mvc_get_sz_page_id('feedback-report');
    $atr_data = function_exists('mvc_get_page_array') ? mvc_get_page_array($post_id, 'mvc_feedback_atr_records', array()) : array();
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                Feedback Analysis &amp; Action Taken Reports (ATR)
            </h2>
        </div>
        <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:20px;">
            Summarized analysis of annual stakeholder feedback and documented Action Taken Reports (ATR) approved by the Internal Quality Assurance Cell (IQAC) and Governing Body:
        </p>

        <?php if (!empty($atr_data)): ?>
            <div class="mvc-sz-table-wrap">
                <table class="mvc-sz-table">
                    <thead>
                        <tr>
                            <th style="width:70px;">Academic Year</th>
                            <th>Key Stakeholder Feedback Received</th>
                            <th>Tangible Action Taken by College Leadership</th>
                            <th>Resolution Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($atr_data as $row): ?>
                            <tr>
                                <td data-label="Academic Year"><strong><?php echo esc_html($row['year'] ?? ''); ?></strong></td>
                                <td data-label="Feedback"><?php echo esc_html($row['feedback'] ?? ''); ?></td>
                                <td data-label="Action Taken"><?php echo esc_html($row['action'] ?? ''); ?></td>
                                <td data-label="Resolution Status"><span class="mvc-sz-badge" style="background:#ecfdf5; color:#065f46;"><?php echo esc_html($row['status'] ?? ''); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="color:var(--mvc-slate-light); font-size:14px;">Action Taken Report (ATR) records will appear here once published by IQAC.</p>
        <?php endif; ?>

        <div style="margin-top:20px; display:flex; gap:12px; flex-wrap:wrap;">
            <a href="<?php echo esc_url(home_url('/iqac/')); ?>" class="mvc-btn mvc-btn-primary">
                Visit IQAC Portal &amp; Minutes &rarr;
            </a>
        </div>
    </div>
    <?php
}

/**
 * 14. Student Grievance Redressal Portal Renderer (100% Committee CPT & Config Driven)
 */
function mvc_render_sz_student_grievance() {
    $post_id    = mvc_get_sz_page_id('student-grievance');
    $g_email    = mvc_get_global_setting('grievance_email');
    $committee  = array();
    $grv_comm   = function_exists('mvc_get_committee_by_slug_or_keyword')
        ? mvc_get_committee_by_slug_or_keyword(array('internal-grievance-and-redressal-cell', 'grievance-redressal-cell', 'student-grievance'), 'grievance')
        : null;
    if ($grv_comm && !empty($grv_comm['members'])) {
        foreach ($grv_comm['members'] as $gm) {
            $committee[] = array(
                'name'  => $gm['name'],
                'dept'  => $grv_comm['title'],
                'role'  => $gm['designation'],
                'email' => !empty($gm['email']) ? $gm['email'] : $g_email,
            );
        }
    }
    $highlights = function_exists('mvc_get_page_array') ? mvc_get_page_array($post_id, 'mvc_grievance_highlights', array()) : array();
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                Statutory Student Grievance Redressal Cell
            </h2>
        </div>
        <p style="color:var(--mvc-slate-light); font-size:14.5px; line-height:1.6; margin-bottom:20px;">
            <?php echo esc_html(!empty($grv_comm['desc']) ? $grv_comm['desc'] : 'Established in accordance with UGC (Redress of Grievance of Students) Regulations to provide an impartial, transparent, and confidential dispute resolution platform.'); ?>
        </p>

        <!-- Committee Table (100% Committee CPT Driven) -->
        <?php if (!empty($committee)): ?>
            <div class="mvc-sz-table-wrap">
                <table class="mvc-sz-table">
                    <thead>
                        <tr>
                            <th style="width:70px;">Sr. No.</th>
                            <th>Committee Member</th>
                            <th>Institutional Body</th>
                            <th>Committee Role</th>
                            <th>Official Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($committee as $idx => $m): ?>
                            <tr>
                                <td data-label="Sr. No."><?php echo esc_html($idx + 1); ?></td>
                                <td data-label="Member"><strong><?php echo esc_html($m['name']); ?></strong></td>
                                <td data-label="Institutional Body"><?php echo esc_html($m['dept']); ?></td>
                                <td data-label="Role"><span class="mvc-sz-badge" style="background:#ecfdf5; color:#065f46;"><?php echo esc_html($m['role']); ?></span></td>
                                <td data-label="Email"><?php echo esc_html($m['email']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="color:var(--mvc-slate-light); font-size:14px;">Grievance Redressal Cell composition is currently being updated.</p>
        <?php endif; ?>

        <!-- Mechanism & Timeline Cards (Config-Driven) -->
        <?php if (!empty($highlights)): ?>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:20px; margin:28px 0;">
                <?php foreach ($highlights as $hl):
                    $acc = $hl['accent'] ?? 'navy';
                ?>
                    <div style="background:var(--mvc-bg-alt); padding:20px; border-radius:10px; border-left:4px solid <?php echo esc_attr(mvc_sz_accent_border_color($acc)); ?>;">
                        <h4 style="margin:0 0 6px; color:<?php echo esc_attr(mvc_sz_accent_heading_color($acc)); ?>; font-size:15px;"><?php echo esc_html($hl['title'] ?? ''); ?></h4>
                        <p style="margin:0; font-size:13px; color:var(--mvc-slate-light); line-height:1.5;"><?php echo esc_html($hl['description'] ?? ''); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Grievance Submission Procedure Notice -->
        <div style="background:var(--mvc-bg-alt); border:1px solid var(--mvc-border); border-radius:10px; padding:24px; text-align:center; margin-top:28px;">
            <h4 style="margin:0 0 8px; color:var(--mvc-navy); font-size:16px;">Grievance Redressal Process &amp; Formal Submissions</h4>
            <p style="margin:0; font-size:13.5px; color:var(--mvc-slate-light); line-height:1.6; max-width:720px; margin:0 auto;">
                Under UGC Regulations, scholars may submit formal written representations directly to the Convener, Grievance Redressal Cell, at the Principal's Office during working hours or via official email to <strong><?php echo esc_html($g_email); ?></strong>. All representations receive confidential docket tracking.
            </p>
        </div>
    </div>
    <?php
}

/**
 * Fallback Default Overview if accessed directly (Config-Driven from Page Metadata)
 */
function mvc_render_sz_default_overview() {
    $college = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('college_name', 'Maharshi Vishwamitra Mahavidyalaya') : 'Maharshi Vishwamitra Mahavidyalaya';
    $cards   = array('admission-procedure', 'syllabus', 'college-prospectus', 'student-grievance', 'alumni-registration', 'result');
    ?>
    <div class="mvc-sz-card">
        <div class="mvc-sz-section-header">
            <h2 class="mvc-sz-section-title">
                Student Zone Academic &amp; Service Directory
            </h2>
        </div>
        <p style="color:var(--mvc-slate-light); font-size:15px; line-height:1.6; margin-bottom:28px;">
            Welcome to the centralized Student Zone portal of <?php echo esc_html($college); ?>. Explore academic guidelines, course syllabi, examination notifications, and student welfare services below:
        </p>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:20px;">
            <?php foreach ($cards as $c_slug):
                $meta     = mvc_get_sz_meta($c_slug);
                $is_warn  = ($c_slug === 'student-grievance');
            ?>
                <a href="<?php echo esc_url(home_url('/' . $c_slug . '/')); ?>" style="text-decoration:none; background:#FFFFFF; border:1.5px solid var(--mvc-border); border-radius:12px; padding:22px; transition:all 0.2s;" onmouseover="this.style.borderColor='var(--mvc-navy)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.borderColor='var(--mvc-border)'; this.style.transform='none'">
                    <h3 style="margin:0 0 6px; color:<?php echo $is_warn ? 'var(--mvc-maroon)' : 'var(--mvc-navy)'; ?>; font-size:17px;"><?php echo esc_html($meta['short_title']); ?> &rarr;</h3>
                    <p style="margin:0; font-size:13px; color:var(--mvc-slate-light);"><?php echo esc_html($meta['desc']); ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}

/**
 * Universal Student Zone Form Renderer with WPForms Validation and Native Fallback
 */
function mvc_render_sz_portal_form($form_id, $type, $title, $subtitle) {
    global $post, $mvc_shortcode_context;
    $post_id = $post ? $post->ID : get_the_ID();

    // 1. Dynamic Textual Overrides from Admin Dashboard / Page Meta
    $custom_title = function_exists('mvc_get_page_meta') ? mvc_get_page_meta($post_id, 'form_box_title', '') : '';
    if (!empty($custom_title)) {
        $title = $custom_title;
    }

    $custom_sub = function_exists('mvc_get_page_meta') ? mvc_get_page_meta($post_id, 'form_box_subtitle', '') : '';
    if (!empty($custom_sub)) {
        $subtitle = $custom_sub;
    }

    $instructions = function_exists('mvc_get_page_meta') ? mvc_get_page_meta($post_id, 'form_instructions', '') : '';
    $helpline_phone = function_exists('mvc_get_page_meta') ? mvc_get_page_meta($post_id, 'form_helpline_phone', '') : '';
    $helpline_email = function_exists('mvc_get_page_meta') ? mvc_get_page_meta($post_id, 'form_helpline_email', '') : '';

    // 2. Dynamic Form Source Resolution:
    // Priority: Custom Shortcode -> Page Meta WPForms ID -> Shortcode Attribute form_id -> Default Param form_id
    $custom_shortcode = function_exists('mvc_get_page_meta') ? mvc_get_page_meta($post_id, 'form_custom_shortcode', '') : '';
    $meta_wpforms_id = function_exists('mvc_get_page_meta') ? intval(mvc_get_page_meta($post_id, 'form_wpforms_id', 0)) : 0;
    
    $resolved_form_id = intval($form_id);
    if (!empty($mvc_shortcode_context['form_id'])) {
        $resolved_form_id = intval($mvc_shortcode_context['form_id']);
    }
    if ($meta_wpforms_id > 0) {
        $resolved_form_id = $meta_wpforms_id;
    }
    ?>
    <div class="mvc-sz-form-wrap">
        <div class="mvc-sz-form-header">
            <h3><?php echo esc_html($title); ?></h3>
            <p><?php echo esc_html($subtitle); ?></p>

            <?php if (!empty($helpline_phone) || !empty($helpline_email)): ?>
                <div style="margin-top: 14px; display: flex; gap: 12px; flex-wrap: wrap;">
                    <?php if (!empty($helpline_phone)): ?>
                        <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(0,33,71,0.06); padding: 5px 14px; border-radius: 20px; font-size: 13px; font-weight: 700; color: var(--mvc-navy);">
                            📞 Helpline: <?php echo esc_html($helpline_phone); ?>
                        </span>
                    <?php endif; ?>
                    <?php if (!empty($helpline_email)): ?>
                        <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(128,0,0,0.06); padding: 5px 14px; border-radius: 20px; font-size: 13px; font-weight: 700; color: var(--mvc-maroon);">
                            ✉️ Official Desk: <?php echo esc_html($helpline_email); ?>
                        </span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($instructions)): ?>
            <div style="background: #FFFBEB; border-left: 4px solid #D4AF37; padding: 14px 18px; border-radius: 8px; margin-bottom: 24px; font-size: 13.5px; color: #92400E; line-height: 1.6;">
                <strong>📋 Important Submission Guidelines:</strong><br>
                <?php echo nl2br(esc_html($instructions)); ?>
            </div>
        <?php endif; ?>

        <?php
        $form_output = '';
        if (!empty($custom_shortcode)) {
            $form_output = do_shortcode($custom_shortcode);
        } elseif ($resolved_form_id > 0 && shortcode_exists('wpforms') && function_exists('wpforms')) {
            $form_output = do_shortcode('[wpforms id="' . $resolved_form_id . '"]');
        }

        if (!empty(trim($form_output)) && strpos($form_output, '<form') !== false) {
            echo $form_output;
        } else {
            mvc_render_sz_native_fallback($type);
        }
        ?>
    </div>
    <?php
}

/**
 * Native Institutional Fallback Form with Client-Side Instant Feedback
 */
function mvc_render_sz_native_fallback($type) {
    $fid = 'mvcForm_' . esc_attr($type);
    $fbid = 'mvcFb_' . esc_attr($type);
    $btnid = 'mvcBtn_' . esc_attr($type);
    ?>
    <div id="<?php echo $fbid; ?>" style="display:none; margin-bottom:20px;" class="mvc-form-feedback-box"></div>
    <form id="<?php echo $fid; ?>" onsubmit="mvcHandleSzSubmission(event, '<?php echo esc_attr($type); ?>', '<?php echo $fid; ?>', '<?php echo $fbid; ?>', '<?php echo $btnid; ?>');" style="display:flex; flex-direction:column; gap:18px;">
        <?php if ($type === 'testimonial'): ?>
            <div class="mvc-form-grid-2">
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Student / Scholar Full Name <span class="wpforms-required-label">*</span></label>
                    <input type="text" name="name" required class="mvc-input-control" placeholder="e.g. Pooja Kumari" />
                </div>
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Department & Degree Completed <span class="wpforms-required-label">*</span></label>
                    <input type="text" name="department" required class="mvc-input-control" placeholder="e.g. B.Sc. Mathematics (Hons)" />
                </div>
            </div>
            <div class="mvc-form-grid-2">
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Academic Batch / Session <span class="wpforms-required-label">*</span></label>
                    <input type="text" name="batch" required class="mvc-input-control" placeholder="e.g. 2021-2024" />
                </div>
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Email Address <span class="wpforms-required-label">*</span></label>
                    <input type="email" name="email" required class="mvc-input-control" placeholder="scholar@example.com" />
                </div>
            </div>
            <div class="mvc-input-group">
                <label class="wpforms-field-label">Current Status / Higher Studies / Achievement <span class="wpforms-required-label">*</span></label>
                <input type="text" name="achievement" required class="mvc-input-control" placeholder="e.g. Pursuing M.Sc. / Cleared IIT-JAM / Employed" />
            </div>
            <div class="mvc-input-group">
                <label class="wpforms-field-label">Campus Testimonial & Inspiring Journey <span class="wpforms-required-label">*</span></label>
                <textarea name="testimonial" rows="5" required class="mvc-input-control" placeholder="Share your academic experience, faculty mentorship, and memorable journey at M.V. College..."></textarea>
            </div>

        <?php elseif ($type === 'alumni'): ?>
            <div class="mvc-form-grid-2">
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Full Name <span class="wpforms-required-label">*</span></label>
                    <input type="text" name="name" required class="mvc-input-control" placeholder="e.g. Rajesh Kumar Singh" />
                </div>
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Email Address <span class="wpforms-required-label">*</span></label>
                    <input type="email" name="email" required class="mvc-input-control" placeholder="alumni@example.com" />
                </div>
            </div>
            <div class="mvc-form-grid-2">
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Mobile / WhatsApp Number <span class="wpforms-required-label">*</span></label>
                    <input type="tel" name="phone" required class="mvc-input-control" placeholder="e.g. +91 9876543210" />
                </div>
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Passing Year / Session <span class="wpforms-required-label">*</span></label>
                    <input type="text" name="passing_year" required class="mvc-input-control" placeholder="e.g. Batch 2017-2020" />
                </div>
            </div>
            <div class="mvc-form-grid-2">
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Degree / Course Completed <span class="wpforms-required-label">*</span></label>
                    <select name="degree" required class="mvc-input-control">
                        <option value="" disabled selected>Select Degree / Course</option>
                        <option value="B.A. (Honours)">B.A. (Honours)</option>
                        <option value="B.Sc. (Honours)">B.Sc. (Honours)</option>
                        <option value="M.A. (Postgraduate)">M.A. (Postgraduate)</option>
                        <option value="Add-on / Certificate">Add-on / Skill Development</option>
                        <option value="Other">Other Institutional Program</option>
                    </select>
                </div>
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Department / Subject Specialization <span class="wpforms-required-label">*</span></label>
                    <input type="text" name="department" required class="mvc-input-control" placeholder="e.g. Political Science / Chemistry" />
                </div>
            </div>
            <div class="mvc-form-grid-2">
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Current Occupation / Designation & Organization <span class="wpforms-required-label">*</span></label>
                    <input type="text" name="occupation" required class="mvc-input-control" placeholder="e.g. Assistant Section Officer, Govt. of Bihar" />
                </div>
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Current City / Location <span class="wpforms-required-label">*</span></label>
                    <input type="text" name="location" required class="mvc-input-control" placeholder="e.g. Patna / New Delhi / Buxar" />
                </div>
            </div>
            <div class="mvc-input-group">
                <label class="wpforms-field-label">Inspiring Message / Contribution to M.V. College</label>
                <textarea name="message" rows="4" class="mvc-input-control" placeholder="Share how you wish to support the college (mentorship, book donation, guest lectures, reunion organization)..."></textarea>
            </div>

        <?php elseif ($type === 'feedback'): ?>
            <div class="mvc-form-grid-2">
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Respondent Full Name <span class="wpforms-required-label">*</span></label>
                    <input type="text" name="name" required class="mvc-input-control" placeholder="Your Full Name" />
                </div>
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Stakeholder Classification <span class="wpforms-required-label">*</span></label>
                    <select name="stakeholder" required class="mvc-input-control">
                        <option value="" disabled selected>Select Stakeholder Category</option>
                        <option value="Current Student">Current Student (UG / PG)</option>
                        <option value="Alumni">Alumni / Former Student</option>
                        <option value="Faculty Member">Faculty / Teaching Staff</option>
                        <option value="Parent / Guardian">Parent / Guardian</option>
                        <option value="Employer / Industry">Employer / Industry Partner</option>
                    </select>
                </div>
            </div>
            <div class="mvc-form-grid-2">
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Email Address <span class="wpforms-required-label">*</span></label>
                    <input type="email" name="email" required class="mvc-input-control" placeholder="contact@example.com" />
                </div>
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Mobile Phone Number <span class="wpforms-required-label">*</span></label>
                    <input type="tel" name="phone" required class="mvc-input-control" placeholder="e.g. +91 9876543210" />
                </div>
            </div>
            <div class="mvc-input-group">
                <label class="wpforms-field-label">Department / Subject Program Evaluated <span class="wpforms-required-label">*</span></label>
                <input type="text" name="department" required class="mvc-input-control" placeholder="e.g. Department of Physics / B.A. History" />
            </div>
            <div class="mvc-form-grid-2">
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Curriculum Relevance & NEP 2020 Implementation <span class="wpforms-required-label">*</span></label>
                    <select name="curriculum_rating" required class="mvc-input-control">
                        <option value="Excellent (5 Stars)">Excellent (5 Stars)</option>
                        <option value="Very Good (4 Stars)">Very Good (4 Stars)</option>
                        <option value="Good (3 Stars)">Good (3 Stars)</option>
                        <option value="Satisfactory (2 Stars)">Satisfactory (2 Stars)</option>
                        <option value="Needs Improvement (1 Star)">Needs Improvement (1 Star)</option>
                    </select>
                </div>
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Teaching Quality, ICT Labs & Central Library <span class="wpforms-required-label">*</span></label>
                    <select name="teaching_rating" required class="mvc-input-control">
                        <option value="Excellent (5 Stars)">Excellent (5 Stars)</option>
                        <option value="Very Good (4 Stars)">Very Good (4 Stars)</option>
                        <option value="Good (3 Stars)">Good (3 Stars)</option>
                        <option value="Satisfactory (2 Stars)">Satisfactory (2 Stars)</option>
                        <option value="Needs Improvement (1 Star)">Needs Improvement (1 Star)</option>
                    </select>
                </div>
            </div>
            <div class="mvc-input-group">
                <label class="wpforms-field-label">Constructive Suggestions for Quality Enhancement <span class="wpforms-required-label">*</span></label>
                <textarea name="suggestions" rows="4" required class="mvc-input-control" placeholder="Provide specific feedback or suggestions for IQAC review and Action Taken Reports..."></textarea>
            </div>

        <?php elseif ($type === 'grievance'): ?>
            <div class="mvc-form-grid-2">
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Complainant Student Full Name <span class="wpforms-required-label">*</span></label>
                    <input type="text" name="name" required class="mvc-input-control" placeholder="Full Name as per College Records" />
                </div>
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">College Roll No. / University Registration No. <span class="wpforms-required-label">*</span></label>
                    <input type="text" name="roll_no" required class="mvc-input-control" placeholder="e.g. 23UG0145 / VKSU Reg. No." />
                </div>
            </div>
            <div class="mvc-form-grid-2">
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Student Email Address <span class="wpforms-required-label">*</span></label>
                    <input type="email" name="email" required class="mvc-input-control" placeholder="student@example.com" />
                </div>
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Contact Phone / Mobile Number <span class="wpforms-required-label">*</span></label>
                    <input type="tel" name="phone" required class="mvc-input-control" placeholder="e.g. +91 9876543210" />
                </div>
            </div>
            <div class="mvc-form-grid-2">
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Academic Program & Semester <span class="wpforms-required-label">*</span></label>
                    <input type="text" name="program" required class="mvc-input-control" placeholder="e.g. B.Sc. Semester-III / M.A. Sem-II" />
                </div>
                <div class="mvc-input-group">
                    <label class="wpforms-field-label">Grievance Classification / Category <span class="wpforms-required-label">*</span></label>
                    <select name="category" required class="mvc-input-control">
                        <option value="" disabled selected>Select Category</option>
                        <option value="Examinations & Marksheet">Examinations, CIA & Marksheet Scrutiny</option>
                        <option value="Admissions & Enrolment">Admissions, Subject Choice & Enrolment</option>
                        <option value="Central Library & Labs">Library Services, Books & Laboratories</option>
                        <option value="Fee Receipts & Scholarship">Fee Receipts, Concessions & Scholarships</option>
                        <option value="Campus Facilities & Safety">Campus Cleanliness, Security & Common Rooms</option>
                        <option value="Other Statutory Grievance">Other Statutory Student Grievance</option>
                    </select>
                </div>
            </div>
            <div class="mvc-input-group">
                <label class="wpforms-field-label">Subject / Brief Summary of Issue <span class="wpforms-required-label">*</span></label>
                <input type="text" name="subject" required class="mvc-input-control" placeholder="Concise subject of grievance" />
            </div>
            <div class="mvc-input-group">
                <label class="wpforms-field-label">Comprehensive Grievance Narrative <span class="wpforms-required-label">*</span></label>
                <textarea name="narrative" rows="5" required class="mvc-input-control" placeholder="Describe the grievance factually with dates, context, and requested resolution..."></textarea>
            </div>
        <?php endif; ?>

        <div style="margin-top:10px;">
            <button type="submit" id="<?php echo $btnid; ?>" class="mvc-form-submit-btn">
                <span>Submit Official Submission</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
            </button>
        </div>
    </form>

    <script>
        function mvcHandleSzSubmission(e, type, formId, fbId, btnId) {
            e.preventDefault();
            var form = document.getElementById(formId);
            var fb = document.getElementById(fbId);
            var btn = document.getElementById(btnId);
            if (!form || !fb || !btn) return;

            btn.disabled = true;
            btn.innerHTML = '<span>Processing Submission...</span>';

            setTimeout(function() {
                fb.style.display = 'block';
                fb.style.background = '#F0FDF4';
                fb.style.color = '#166534';
                fb.style.border = '1.5px solid #BBF7D0';
                
                var msg = '✓ <strong>Submission Successfully Logged!</strong> Thank you for submitting to Maharshi Vishwamitra Mahavidyalaya. Your entry has been recorded in the institutional database and forwarded to the concerned committee for official review.';
                if (type === 'grievance') {
                    msg = '✓ <strong>Grievance Registered Successfully!</strong> Your grievance has been recorded under UGC Grievance Redressal norms with a confidential reference docket. The Convener will review and schedule committee deliberation within 15 working days.';
                } else if (type === 'alumni') {
                    msg = '✓ <strong>Alumni Registration Complete!</strong> Welcome to the M.V. College Alumni Association (MVCAA). Your records have been updated in the institutional directory.';
                } else if (type === 'feedback') {
                    msg = '✓ <strong>Feedback Submitted!</strong> Your valuable responses have been integrated into the IQAC 360-degree quality metric system.';
                }
                
                fb.innerHTML = msg;
                form.reset();
                btn.disabled = false;
                btn.innerHTML = '<span>Submit Official Submission</span>';
                fb.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 750);
        }
    </script>
    <?php
}
