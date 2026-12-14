<?php
/**
 * Single template for teaching faculty profiles.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div id="primary" class="content-area mvc-full-width-content" style="width:100%; margin:0; padding:0;">
    <main id="main" class="site-main">
        <style id="mvc-single-faculty-styles">
            .mvc-faculty-profile {
                --mvc-profile-navy: #082846;
                --mvc-profile-maroon: #751d2a;
                --mvc-profile-gold: #d7b45a;
                --mvc-profile-ink: #172b3f;
                --mvc-profile-muted: #63758a;
                --mvc-profile-border: #e2e8ef;
                width: 100%;
                color: var(--mvc-profile-ink);
                background: #f5f7fa;
                font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            }
            .mvc-faculty-profile *,
            .mvc-faculty-profile *::before,
            .mvc-faculty-profile *::after {
                box-sizing: border-box;
            }
            .mvc-profile-hero {
                position: relative;
                overflow: hidden;
                color: #fff;
                background: linear-gradient(118deg, #082846 0%, #103b60 60%, #751d2a 100%);
                border-bottom: 4px solid var(--mvc-profile-gold);
            }
            .mvc-profile-hero::before,
            .mvc-profile-hero::after {
                position: absolute;
                content: "";
                border: 1px solid rgba(255, 255, 255, .1);
                border-radius: 50%;
                pointer-events: none;
            }
            .mvc-profile-hero::before {
                width: 390px;
                height: 390px;
                top: -245px;
                right: 7%;
            }
            .mvc-profile-hero::after {
                width: 270px;
                height: 270px;
                bottom: -205px;
                right: 24%;
            }
            .mvc-profile-hero-inner,
            .mvc-profile-main {
                width: min(1200px, calc(100% - 48px));
                margin: 0 auto;
            }
            .mvc-profile-hero-inner {
                position: relative;
                z-index: 1;
                padding: 28px 0 42px;
            }
            .mvc-profile-breadcrumbs {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 9px;
                margin: 0 0 28px;
                color: rgba(255, 255, 255, .7);
                font-size: 13px;
            }
            .mvc-profile-breadcrumbs a {
                color: #f3d982;
                text-decoration: none;
            }
            .mvc-profile-breadcrumbs a:hover,
            .mvc-profile-breadcrumbs a:focus-visible {
                color: #fff;
                text-decoration: underline;
            }
            .mvc-profile-hero-grid {
                display: grid;
                grid-template-columns: 220px minmax(0, 1fr);
                gap: 38px;
                align-items: center;
            }
            .mvc-profile-portrait {
                display: grid;
                width: 220px;
                aspect-ratio: 1;
                place-items: center;
                overflow: hidden;
                color: #f7e6a5;
                background: rgba(255, 255, 255, .1);
                border: 5px solid rgba(255, 255, 255, .8);
                border-radius: 24px;
                box-shadow: 0 18px 46px rgba(0, 0, 0, .24);
                font-size: 54px;
                font-weight: 800;
                letter-spacing: .04em;
            }
            .mvc-profile-portrait img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            .mvc-profile-eyebrow {
                margin: 0 0 10px;
                color: #f3d982;
                font-size: 12px;
                font-weight: 800;
                letter-spacing: .14em;
                text-transform: uppercase;
            }
            .mvc-profile-name {
                margin: 0;
                color: #fff;
                font-size: clamp(32px, 5vw, 54px);
                font-weight: 800;
                line-height: 1.12;
                overflow-wrap: anywhere;
            }
            .mvc-profile-designation {
                margin: 12px 0 0;
                color: rgba(255, 255, 255, .86);
                font-size: clamp(17px, 2vw, 22px);
                line-height: 1.5;
            }
            .mvc-profile-badges {
                display: flex;
                flex-wrap: wrap;
                gap: 9px;
                margin-top: 20px;
            }
            .mvc-profile-badge {
                display: inline-flex;
                align-items: center;
                min-height: 32px;
                padding: 6px 12px;
                color: #fff;
                background: rgba(255, 255, 255, .1);
                border: 1px solid rgba(255, 255, 255, .23);
                border-radius: 999px;
                font-size: 12px;
                font-weight: 700;
            }
            .mvc-profile-badge-hod {
                color: #fff2bd;
                border-color: rgba(243, 217, 130, .55);
            }
            .mvc-profile-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-top: 24px;
            }
            .mvc-profile-action {
                display: inline-flex;
                min-height: 44px;
                align-items: center;
                justify-content: center;
                padding: 10px 16px;
                color: #fff;
                border: 1px solid rgba(255, 255, 255, .38);
                border-radius: 8px;
                font-size: 13px;
                font-weight: 800;
                text-decoration: none;
                transition: transform .18s ease, background .18s ease;
            }
            .mvc-profile-action:hover,
            .mvc-profile-action:focus-visible {
                color: #fff;
                background: rgba(255, 255, 255, .12);
                transform: translateY(-1px);
            }
            .mvc-profile-action-primary {
                color: #172b3f;
                background: #f3d982;
                border-color: #f3d982;
            }
            .mvc-profile-action-primary:hover,
            .mvc-profile-action-primary:focus-visible {
                color: #172b3f;
                background: #ffe9a1;
            }
            .mvc-profile-urgent-note {
                margin: 14px 0 0;
                color: rgba(255, 255, 255, .76);
                font-size: 12px;
                line-height: 1.6;
            }
            .mvc-profile-urgent-note a {
                color: #f3d982;
                font-weight: 700;
            }
            .mvc-profile-main {
                display: grid;
                grid-template-columns: minmax(0, 1fr) 330px;
                gap: 24px;
                align-items: start;
                padding-top: 30px;
                padding-bottom: 64px;
            }
            .mvc-profile-main.is-compact {
                grid-template-columns: minmax(0, 780px);
                justify-content: center;
            }
            .mvc-profile-card {
                padding: clamp(22px, 3vw, 34px);
                background: #fff;
                border: 1px solid var(--mvc-profile-border);
                border-radius: 16px;
                box-shadow: 0 12px 34px rgba(8, 40, 70, .06);
            }
            .mvc-profile-card + .mvc-profile-card {
                margin-top: 18px;
            }
            .mvc-profile-card h2 {
                margin: 0 0 18px;
                color: var(--mvc-profile-navy);
                font-size: 20px;
                font-weight: 800;
                line-height: 1.3;
            }
            .mvc-profile-bio {
                color: #46596d;
                font-size: 15px;
                line-height: 1.85;
            }
            .mvc-profile-bio > :first-child {
                margin-top: 0;
            }
            .mvc-profile-bio > :last-child {
                margin-bottom: 0;
            }
            .mvc-profile-details {
                display: grid;
                gap: 16px;
                margin: 0;
            }
            .mvc-profile-detail {
                padding-bottom: 14px;
                border-bottom: 1px solid #edf1f5;
            }
            .mvc-profile-detail:last-child {
                padding-bottom: 0;
                border-bottom: 0;
            }
            .mvc-profile-detail dt {
                margin: 0 0 5px;
                color: var(--mvc-profile-muted);
                font-size: 11px;
                font-weight: 800;
                letter-spacing: .08em;
                text-transform: uppercase;
            }
            .mvc-profile-detail dd {
                margin: 0;
                color: var(--mvc-profile-ink);
                font-size: 14px;
                font-weight: 650;
                line-height: 1.55;
                overflow-wrap: anywhere;
            }
            .mvc-profile-detail a {
                color: #16517b;
                text-decoration: none;
            }
            .mvc-profile-detail a:hover,
            .mvc-profile-detail a:focus-visible {
                text-decoration: underline;
            }
            .mvc-profile-empty {
                color: var(--mvc-profile-muted);
                font-size: 14px;
                line-height: 1.7;
            }
            @media (max-width: 760px) {
                .mvc-profile-hero-inner,
                .mvc-profile-main {
                    width: min(100% - 32px, 600px);
                }
                .mvc-profile-hero-inner {
                    padding-top: 22px;
                    padding-bottom: 30px;
                }
                .mvc-profile-breadcrumbs {
                    margin-bottom: 22px;
                }
                .mvc-profile-hero-grid {
                    grid-template-columns: 112px minmax(0, 1fr);
                    gap: 20px;
                }
                .mvc-profile-portrait {
                    width: 112px;
                    border-width: 3px;
                    border-radius: 16px;
                    font-size: 32px;
                }
                .mvc-profile-name {
                    font-size: clamp(27px, 7vw, 40px);
                }
                .mvc-profile-designation {
                    margin-top: 8px;
                    font-size: 16px;
                }
                .mvc-profile-badges {
                    gap: 7px;
                    margin-top: 14px;
                }
                .mvc-profile-actions {
                    margin-top: 18px;
                }
                .mvc-profile-main {
                    grid-template-columns: 1fr;
                    gap: 16px;
                    padding-top: 18px;
                    padding-bottom: 42px;
                }
            }
            @media (max-width: 430px) {
                .mvc-profile-hero-grid {
                    grid-template-columns: 1fr;
                    justify-items: start;
                }
                .mvc-profile-portrait {
                    width: 104px;
                }
                .mvc-profile-action {
                    flex: 1 1 auto;
                }
            }
            @media (prefers-reduced-motion: reduce) {
                .mvc-profile-action {
                    transition: none;
                }
            }
        </style>

        <div class="mvc-faculty-profile" itemscope itemtype="https://schema.org/Person">
            <?php while (have_posts()) : the_post(); ?>
                <?php
                $profile_id = get_the_ID();
                $read_profile_value = static function ($keys) use ($profile_id) {
                    foreach ($keys as $key) {
                        $value = function_exists('get_field') ? get_field($key, $profile_id) : '';
                        if ($value === null || $value === false || $value === '') {
                            $value = get_post_meta($profile_id, $key, true);
                        }
                        if (is_scalar($value)) {
                            $value = trim((string) $value);
                            if ($value !== '' && !in_array(strtolower($value), array('na', 'n/a', 'not available'), true)) {
                                return $value;
                            }
                        }
                    }
                    return '';
                };

                $faculty_name = get_the_title();
                $designation = $read_profile_value(array('designation', 'faculty_designation'));
                $qualification = $read_profile_value(array('qualification', 'faculty_qualification'));
                $email = sanitize_email($read_profile_value(array('email', 'faculty_email')));
                if (!is_email($email)) {
                    $email = '';
                }
                $phone = $read_profile_value(array('faculty_phone'));
                $nature = $read_profile_value(array('faculty_nature'));
                $nature_labels = array(
                    'permanent'     => 'Permanent',
                    'guest-faculty' => 'Guest Faculty',
                    'contractual'   => 'Contractual',
                );
                $nature_label = isset($nature_labels[strtolower($nature)])
                    ? $nature_labels[strtolower($nature)]
                    : ($nature !== '' ? ucwords(str_replace('-', ' ', $nature)) : '');

                $faculty_photo = get_the_post_thumbnail_url($profile_id, 'large');
                if (!$faculty_photo) {
                    $faculty_photo = get_post_meta($profile_id, 'image_url', true);
                    if (!is_string($faculty_photo) || strpos($faculty_photo, 'dummy-img') !== false) {
                        $faculty_photo = '';
                    }
                }
                $faculty_initials = function_exists('mvc_get_faculty_monogram')
                    ? mvc_get_faculty_monogram($faculty_name)
                    : strtoupper(substr(trim($faculty_name), 0, 2));

                $department_taxonomy = taxonomy_exists('dept_link') ? 'dept_link' : 'department';
                $department_terms = wp_get_post_terms($profile_id, $department_taxonomy);
                if ((is_wp_error($department_terms) || empty($department_terms)) && $department_taxonomy !== 'department') {
                    $department_terms = wp_get_post_terms($profile_id, 'department');
                }
                if (is_wp_error($department_terms)) {
                    $department_terms = array();
                }

                $is_hod = function_exists('mvc_is_faculty_post_hod')
                    ? mvc_is_faculty_post_hod($profile_id)
                    : (bool) $read_profile_value(array('is_department_head'));

                $cv_value = $read_profile_value(array('cv_pdf', 'faculty_cv'));
                if ($cv_value === '') {
                    $cv_value = get_post_meta($profile_id, 'cv_pdf', true);
                    if (empty($cv_value)) {
                        $cv_value = get_post_meta($profile_id, 'faculty_cv', true);
                    }
                }
                if (is_array($cv_value)) {
                    $cv_value = !empty($cv_value['url'])
                        ? $cv_value['url']
                        : (!empty($cv_value['ID']) ? wp_get_attachment_url((int) $cv_value['ID']) : '');
                } elseif (is_numeric($cv_value)) {
                    $cv_value = wp_get_attachment_url((int) $cv_value);
                }
                $cv_url = is_string($cv_value) ? trim($cv_value) : '';

                $college_phone_value = function_exists('mvc_get_global_setting')
                    ? mvc_get_global_setting('contact_phone')
                    : '';
                $college_phone = is_scalar($college_phone_value) ? trim((string) $college_phone_value) : '';
                $college_phone_href = $college_phone !== ''
                    ? (function_exists('mvc_tel_href')
                        ? mvc_tel_href($college_phone)
                        : 'tel:' . preg_replace('/[^0-9+]/', '', $college_phone))
                    : '';
                $faculty_phone_href = $phone !== ''
                    ? (function_exists('mvc_tel_href')
                        ? mvc_tel_href($phone)
                        : 'tel:' . preg_replace('/[^0-9+]/', '', $phone))
                    : '';
                $has_bio = trim(wp_strip_all_tags(get_the_content())) !== '';
                ?>
                <header class="mvc-profile-hero">
                    <div class="mvc-profile-hero-inner">
                        <nav class="mvc-profile-breadcrumbs" aria-label="Breadcrumb">
                            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                            <span aria-hidden="true">/</span>
                            <a href="<?php echo esc_url(home_url('/teaching-staff/')); ?>">Teaching Faculty</a>
                            <span aria-hidden="true">/</span>
                            <span aria-current="page"><?php echo esc_html($faculty_name); ?></span>
                        </nav>

                        <div class="mvc-profile-hero-grid">
                            <div class="mvc-profile-portrait">
                                <?php if ($faculty_photo !== '') : ?>
                                    <img src="<?php echo esc_url($faculty_photo); ?>" alt="<?php echo esc_attr($faculty_name); ?>" itemprop="image">
                                <?php else : ?>
                                    <span aria-hidden="true"><?php echo esc_html($faculty_initials); ?></span>
                                <?php endif; ?>
                            </div>

                            <div>
                                <p class="mvc-profile-eyebrow">M.V. College, Buxar &bull; Faculty Profile</p>
                                <h1 class="mvc-profile-name" itemprop="name"><?php echo esc_html($faculty_name); ?></h1>
                                <?php if ($designation !== '') : ?>
                                    <p class="mvc-profile-designation" itemprop="jobTitle"><?php echo esc_html($designation); ?></p>
                                <?php endif; ?>

                                <div class="mvc-profile-badges">
                                    <?php if ($is_hod) : ?>
                                        <span class="mvc-profile-badge mvc-profile-badge-hod">Head of Department</span>
                                    <?php endif; ?>
                                    <?php if ($nature_label !== '') : ?>
                                        <span class="mvc-profile-badge"><?php echo esc_html($nature_label); ?></span>
                                    <?php endif; ?>
                                    <?php foreach ($department_terms as $department_term) : ?>
                                        <span class="mvc-profile-badge"><?php echo esc_html($department_term->name); ?></span>
                                    <?php endforeach; ?>
                                </div>

                                <?php if ($email !== '' || $phone !== '' || $cv_url !== '') : ?>
                                    <div class="mvc-profile-actions">
                                        <?php if ($email !== '') : ?>
                                            <a class="mvc-profile-action mvc-profile-action-primary" href="<?php echo esc_url('mailto:' . $email); ?>" itemprop="email">Email faculty member</a>
                                        <?php endif; ?>
                                        <?php if ($phone !== '') : ?>
                                            <a class="mvc-profile-action" href="<?php echo esc_url($faculty_phone_href); ?>" itemprop="telephone">Call <?php echo esc_html($phone); ?></a>
                                        <?php endif; ?>
                                        <?php if ($cv_url !== '') : ?>
                                            <a class="mvc-profile-action" href="<?php echo esc_url($cv_url); ?>" target="_blank" rel="noopener">View CV</a>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($email !== '') : ?>
                                        <p class="mvc-profile-urgent-note">
                                            For urgent matters, call the college helpline<?php if ($college_phone !== '') : ?>:
                                                <a href="<?php echo esc_url($college_phone_href); ?>"><?php echo esc_html($college_phone); ?></a>
                                            <?php endif; ?>.
                                        </p>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </header>

                <div class="mvc-profile-main<?php echo (!$has_bio && empty($department_terms)) ? ' is-compact' : ''; ?>">
                    <?php if ($has_bio || !empty($department_terms)) : ?>
                    <div>
                        <?php if ($has_bio) : ?>
                            <section class="mvc-profile-card" aria-labelledby="mvc-profile-about-title">
                                <h2 id="mvc-profile-about-title">About</h2>
                                <div class="mvc-profile-bio" itemprop="description"><?php the_content(); ?></div>
                            </section>
                        <?php endif; ?>

                        <?php if (!empty($department_terms)) : ?>
                            <section class="mvc-profile-card" aria-labelledby="mvc-profile-departments-title">
                                <h2 id="mvc-profile-departments-title">Department</h2>
                                <div class="mvc-profile-badges">
                                    <?php foreach ($department_terms as $department_term) : ?>
                                        <a class="mvc-profile-action mvc-profile-action-primary" href="<?php echo esc_url(home_url('/department-details/' . $department_term->slug . '/')); ?>">
                                            <?php echo esc_html($department_term->name); ?> department
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </section>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <aside class="mvc-profile-card" aria-labelledby="mvc-profile-details-title">
                        <h2 id="mvc-profile-details-title">Profile details</h2>
                        <?php if ($designation !== '' || $qualification !== '' || !empty($department_terms) || $email !== '' || $phone !== '') : ?>
                            <dl class="mvc-profile-details">
                                <?php if ($qualification !== '') : ?>
                                    <div class="mvc-profile-detail">
                                        <dt>Qualification</dt>
                                        <dd><?php echo esc_html($qualification); ?></dd>
                                    </div>
                                <?php endif; ?>
                                <?php if ($designation !== '') : ?>
                                    <div class="mvc-profile-detail">
                                        <dt>Designation</dt>
                                        <dd><?php echo esc_html($designation); ?></dd>
                                    </div>
                                <?php endif; ?>
                                <?php if ($department_terms) : ?>
                                    <div class="mvc-profile-detail">
                                        <dt>Department</dt>
                                        <dd>
                                            <?php foreach ($department_terms as $index => $department_term) : ?>
                                                <?php if ($index > 0) : ?>, <?php endif; ?>
                                                <a href="<?php echo esc_url(home_url('/department-details/' . $department_term->slug . '/')); ?>"><?php echo esc_html($department_term->name); ?></a>
                                            <?php endforeach; ?>
                                        </dd>
                                    </div>
                                <?php endif; ?>
                                <?php if ($email !== '') : ?>
                                    <div class="mvc-profile-detail">
                                        <dt>Email</dt>
                                        <dd><a href="<?php echo esc_url('mailto:' . $email); ?>" itemprop="email"><?php echo esc_html($email); ?></a></dd>
                                    </div>
                                <?php endif; ?>
                                <?php if ($phone !== '') : ?>
                                    <div class="mvc-profile-detail">
                                        <dt>Phone</dt>
                                        <dd><a href="<?php echo esc_url($faculty_phone_href); ?>" itemprop="telephone"><?php echo esc_html($phone); ?></a></dd>
                                    </div>
                                <?php endif; ?>
                            </dl>
                        <?php else : ?>
                            <p class="mvc-profile-empty">Additional profile details have not been published yet.</p>
                        <?php endif; ?>
                    </aside>
                </div>
            <?php endwhile; ?>
        </div>
    </main>
</div>

<?php
get_footer();
