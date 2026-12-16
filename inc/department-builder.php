<?php
/**
 * M.V. College, Buxar - Universal Department Engine & Page Builder
 * 10/10 Standard: Mobile-First, Single Unified Navigation, Zero Redundant Pills, 100% Dynamic
 * 
 * Features:
 * - Single Unified Tab Bar: Sticky, touch-scrollable, mobile-optimized (Zero duplicate pills)
 * - Compact High-Prestige Hero: Crisp royal navy & maroon with bilingual Devanagari insignia
 * - Streamlined Metrics Strip: Minimalist, responsive 4-stat bar taking minimal vertical height
 * - 100% Dynamic & Admin Editable: Reads live DB & ACF Free fields without hardcoding
 * - Instant Tab Pane Switching: Fast, focused, clean mobile UX with URL hash synchronization
 * - Elite Faculty Scholar Directory: HOD pinned first with royal gold crown ribbon, executive monograms
 * - Modern Document Vault: 1-click local PDF downloads with mobile swipe hints
 * - 10/10 SEO: Single <h1> per page, microdata breadcrumbs, Schema.org JSON-LD structured data
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Format academic establishment text (e.g. "UG1958 &PG2007." -> "UG: 1958 • PG: 2007")
 */
function mvc_clean_academic_year($raw) {
    if (empty($raw)) return 'As per VKSU Norms';
    $clean = trim($raw, " .\t\n\r\0\x0B");
    $clean = preg_replace('/UG\s*(\d+)/i', 'UG: $1', $clean);
    $clean = preg_replace('/PG\s*(\d+)/i', 'PG: $1', $clean);
    $clean = str_replace('&', ' • ', $clean);
    return $clean;
}

/**
 * Format sanctioned intake seats (e.g. "UG125 &PG60" -> "UG: 125 Seats • PG: 60 Seats")
 */
function mvc_clean_sanctioned_seats($raw) {
    if (empty($raw)) return 'As per University Sanction';
    $clean = trim($raw, " .\t\n\r\0\x0B");
    $clean = preg_replace('/UG\s*(\d+)/i', 'UG: $1 Seats', $clean);
    $clean = preg_replace('/PG\s*(\d+)/i', 'PG: $1 Seats', $clean);
    $clean = str_replace('&', ' • ', $clean);
    return $clean;
}

/**
 * Put FYUGP syllabus rows in a consistent order and spell out their course codes.
 */
function mvc_prepare_department_syllabus($content) {
    if (!is_string($content) || $content === '') {
        return $content;
    }

    $course_labels = array(
        'MJC' => 'MJC (Major Course)',
        'MIC' => 'MIC (Minor Course)',
        'MDC' => 'MDC (Multidisciplinary Course)',
    );

    return preg_replace_callback('/<table\b[^>]*>.*?<\/table>/is', function($table_match) use ($course_labels) {
        $table_html = $table_match[0];
        if (!preg_match_all('/<tr\b[^>]*>.*?<\/tr>/is', $table_html, $row_matches, PREG_OFFSET_CAPTURE)) {
            return $table_html;
        }

        $rows_by_course = array_fill_keys(array_keys($course_labels), array());
        $course_row_positions = array();

        foreach ($row_matches[0] as $row_match) {
            $row_html = $row_match[0];
            if (!preg_match('/<td\b[^>]*>(.*?)<\/td>/is', $row_html, $cell_match)) {
                continue;
            }

            $course_code = strtoupper(trim(html_entity_decode(strip_tags($cell_match[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if (!isset($course_labels[$course_code])) {
                continue;
            }

            $expanded_row = preg_replace_callback('/(<td\b[^>]*>).*?(<\/td>)/is', function($cell_parts) use ($course_labels, $course_code) {
                return $cell_parts[1] . esc_html($course_labels[$course_code]) . $cell_parts[2];
            }, $row_html, 1);

            $rows_by_course[$course_code][] = $expanded_row;
            $course_row_positions[] = array(
                'offset' => $row_match[1],
                'length' => strlen($row_html),
            );
        }

        if (!$course_row_positions) {
            return $table_html;
        }

        $ordered_rows = array();
        foreach (array_keys($course_labels) as $course_code) {
            foreach ($rows_by_course[$course_code] as $row_html) {
                $ordered_rows[] = $row_html;
            }
        }

        $ordered_table = '';
        $cursor = 0;
        foreach ($course_row_positions as $index => $position) {
            $ordered_table .= substr($table_html, $cursor, $position['offset'] - $cursor);
            $ordered_table .= $ordered_rows[$index];
            $cursor = $position['offset'] + $position['length'];
        }
        $ordered_table .= substr($table_html, $cursor);

        return $ordered_table;
    }, $content);
}

/**
 * Generate 2-3 letter executive monogram initials from a name (e.g. "Dr. Amarjeet Kumar Singh" -> "AKS")
 */
function mvc_get_faculty_monogram($name) {
    $clean_name = preg_replace('/^(Prof\.|Dr\.|Sri|Smt\.|Shri|Md\.|Prof\.\s*\(Dr\.\))\s+/i', '', trim($name));
    $words = preg_split('/\s+/', $clean_name);
    $initials = '';
    foreach ($words as $w) {
        if (!empty($w)) {
            $char = mb_substr($w, 0, 1);
            if (preg_match('/[A-Za-z]/', $char)) {
                $initials .= strtoupper($char);
            }
        }
        if (strlen($initials) >= 3) break;
    }
    return !empty($initials) ? $initials : 'FAC';
}

/**
 * One-time seed of Hindi department titles into DB post/term meta, then 100% DB-driven lookup.
 */
function mvc_maybe_seed_department_hindi_names() {
    if (get_option('mvc_dept_hindi_seeded_v1') || !post_type_exists('department')) {
        return;
    }

    $seed_map = array(
        'hindi'                 => 'स्नातकोत्तर हिंदी विभाग',
        'english'               => 'अंग्रेजी विभाग',
        'sanskrit'              => 'संस्कृत विभाग',
        'philosophy'            => 'दर्शनशास्त्र विभाग',
        'history'               => 'स्नातकोत्तर इतिहास विभाग',
        'political-science'     => 'स्नातकोत्तर राजनीति विज्ञान विभाग',
        'economics'             => 'अर्थशास्त्र विभाग',
        'psychology'            => 'स्नातकोत्तर मनोविज्ञान विभाग',
        'physics'               => 'भौतिकी विभाग',
        'chemistry'             => 'रसायन विज्ञान विभाग',
        'mathematics'           => 'गणित विभाग',
        'botany'                => 'वनस्पति विज्ञान विभाग',
        'zoology'               => 'जंतु विज्ञान विभाग',
        'computer-applications' => 'कंप्यूटर अनुप्रयोग विभाग (BCA)',
        'business-management'   => 'व्यवसाय प्रबंधन विभाग (BBA)',
    );

    $depts = get_posts(array(
        'post_type'      => 'department',
        'post_status'    => 'any',
        'posts_per_page' => -1,
    ));

    foreach ($depts as $dp) {
        $existing = trim((string) get_post_meta($dp->ID, 'department_hindi_name', true));
        if ($existing === '' && isset($seed_map[$dp->post_name])) {
            update_post_meta($dp->ID, 'department_hindi_name', $seed_map[$dp->post_name]);
            $existing = $seed_map[$dp->post_name];
        }
        if ($existing !== '' && taxonomy_exists('dept_link')) {
            $terms = wp_get_object_terms($dp->ID, 'dept_link');
            if (!empty($terms) && !is_wp_error($terms)) {
                update_term_meta((int) $terms[0]->term_id, 'department_hindi_name', $existing);
            }
        }
    }

    update_option('mvc_dept_hindi_seeded_v1', 1);
}
add_action('init', 'mvc_maybe_seed_department_hindi_names', 106);

/**
 * Resolve Department Hindi Devanagari title from DB post/term meta.
 *
 * @param int|string $dept_id_or_slug Department post ID or slug.
 * @param string     $slug_fallback   Optional slug when first arg is an ID.
 * @return string
 */
function mvc_get_department_hindi_name($dept_id_or_slug, $slug_fallback = '') {
    $dept_id = is_numeric($dept_id_or_slug) ? (int) $dept_id_or_slug : 0;
    $slug    = $dept_id > 0 ? sanitize_title((string) $slug_fallback) : sanitize_title((string) $dept_id_or_slug);

    if ($dept_id <= 0 && $slug !== '') {
        $post_obj = get_page_by_path($slug, OBJECT, 'department');
        if ($post_obj) {
            $dept_id = (int) $post_obj->ID;
        }
    }

    if ($dept_id > 0) {
        $val = trim((string) get_post_meta($dept_id, 'department_hindi_name', true));
        if ($val !== '') {
            return $val;
        }
        if (taxonomy_exists('dept_link')) {
            $terms = wp_get_object_terms($dept_id, 'dept_link');
            if (!empty($terms) && !is_wp_error($terms)) {
                $t_val = trim((string) get_term_meta((int) $terms[0]->term_id, 'department_hindi_name', true));
                if ($t_val !== '') {
                    return $t_val;
                }
            }
        }
    }

    if ($slug !== '' && taxonomy_exists('dept_link')) {
        $term = get_term_by('slug', $slug, 'dept_link');
        if ($term && !is_wp_error($term)) {
            $t_val = trim((string) get_term_meta((int) $term->term_id, 'department_hindi_name', true));
            if ($t_val !== '') {
                return $t_val;
            }
        }
    }

    return 'शैक्षणिक विभाग';
}

/**
 * Intelligently parse, clean, and structure raw department about text into an editorial showcase.
 * Filters out raw table dumps and awkward line breaks, generating a vision quote, lead statement, and balanced paragraphs.
 */
function mvc_clean_and_structure_about($raw_html, $dept_title, $est_year = '') {
    if (empty($raw_html)) {
        return array(
            'quote' => 'Committed to quality teaching, thoughtful research, and responsible leadership under NEP 2020 and the VKSU curriculum.',
            'lead' => 'Welcome to the ' . esc_html($dept_title) . ' at Maharshi Vishwamitra Mahavidyalaya, Buxar. Our department helps students build strong subject knowledge through classes and faculty guidance.',
            'paragraphs' => array(
                'Students learn through coursework, tutorials, and seminars under the Choice Based Credit System (CBCS) and NEP 2020.'
            )
        );
    }

    // Strip outer container
    $content = preg_replace('#^<div class="mvc-dept-prose-extracted">\s*#i', '', $raw_html);
    $content = preg_replace('#\s*</div>$#i', '', $content);

    // Remove trailing raw metadata dumps (e.g., Course Establishment Year, Teacher Sanctioned Seat, etc.)
    $meta_strip_patterns = array(
        '#(Course\s+Establishment\s+Year|Teacher\s+Sanctioned\s+Seat|Student\s+Sanctioned\s+Seat|Establishment\s+Year|Sanctioned\s+Seat).*$#is',
        '#(पाठ्यक्रम\s+स्थापना\s+वर्ष|शिक्षक\s+स्वीकृत\s+सीट|छात्र\s+स्वीकृत\s+सीट).*$#is'
    );
    foreach ($meta_strip_patterns as $pat) {
        $content = preg_replace($pat, '', $content);
    }

    // Clean inline breaks that divide sentences awkwardly (never use closing php tag in regex or comments)
    $content = preg_replace('#<br[^>]*>\s*#i', ' ', $content);

    // Normalize whitespace
    $content = preg_replace('#[ \t]+#', ' ', $content);

    // Split paragraphs
    $split = preg_split('#</p>\s*<p>|\n\s*\n#i', $content);
    $clean_paras = array();
    foreach ($split as $p) {
        $p = strip_tags($p);
        $p = trim($p);
        if (!empty($p) && mb_strlen($p) > 25) {
            $clean_paras[] = $p;
        }
    }

    $protect_abbr = function($str) {
        return preg_replace_callback('/(M\.V\.|Dr\.|Prof\.|Smt\.|Shri|U\.G\.|P\.G\.|i\.e\.|e\.g\.)/i', function($m) {
            return str_replace('.', '__DOT__', $m[0]);
        }, $str);
    };
    $unprotect_abbr = function($str) {
        return str_replace('__DOT__', '.', $str);
    };

    // If all text ended up in a single paragraph, split by sentence boundaries for reading elegance
    if (count($clean_paras) === 1 && mb_strlen($clean_paras[0]) > 250) {
        $single = $clean_paras[0];
        $protected = $protect_abbr($single);
        $raw_sentences = preg_split('/(?<=[.!?])\s+/u', $protected);
        $sentences = array_map($unprotect_abbr, $raw_sentences);
        if (count($sentences) >= 3) {
            $chunk1 = array_slice($sentences, 0, 2);
            $chunk2 = array_slice($sentences, 2, 2);
            $chunk3 = array_slice($sentences, 4);

            $clean_paras = array();
            if (!empty($chunk1)) $clean_paras[] = implode(' ', $chunk1);
            if (!empty($chunk2)) $clean_paras[] = implode(' ', $chunk2);
            if (!empty($chunk3)) $clean_paras[] = implode(' ', $chunk3);
        }
    }

    // Extract quote
    $quote = '';
    if (!empty($clean_paras)) {
        $first_para = $clean_paras[0];
        $protected = $protect_abbr($first_para);
        $raw_sentences = preg_split('/(?<=[.!?])\s+/u', $protected);
        $sentences = array_map($unprotect_abbr, $raw_sentences);
        if (count($sentences) > 1 && mb_strlen($sentences[1]) > 35 && mb_strlen($sentences[1]) < 240) {
            $quote = trim($sentences[1]);
        } elseif (!empty($sentences[0]) && mb_strlen($sentences[0]) < 240) {
            $quote = trim($sentences[0]);
        }
    }

    if (empty($quote)) {
        $quote = 'Fostering intellectual inquiry, conceptual mastery, and ethical citizenship under the NEP 2020 curriculum of Veer Kunwar Singh University (VKSU), Ara.';
    }

    $lead = !empty($clean_paras) ? array_shift($clean_paras) : '';

    return array(
        'quote'      => $quote,
        'lead'       => $lead,
        'paragraphs' => $clean_paras
    );
}

/**
 * Master Department Page Renderer (Single Unified Nav & Mobile-First Redesign)
 */
function mvc_render_department_page($post_or_slug = null) {
    ob_start();

    // 1. Resolve Department Post
    $dept_post = null;
    if ($post_or_slug instanceof WP_Post) {
        $dept_post = $post_or_slug;
    } elseif (is_numeric($post_or_slug) && (int)$post_or_slug > 0) {
        $dept_post = get_post($post_or_slug);
    } elseif (is_string($post_or_slug) && !empty($post_or_slug)) {
        $found = get_page_by_path($post_or_slug, OBJECT, 'department');
        if (!$found) {
            $found = get_page_by_title($post_or_slug, OBJECT, 'department');
        }
        $dept_post = $found;
    } elseif (is_singular('department')) {
        global $post;
        $dept_post = $post;
    }

    if (!$dept_post) {
        $depts = get_posts(array(
            'post_type'      => 'department',
            'posts_per_page' => 1,
            'name'           => 'hindi',
            'post_status'    => 'publish'
        ));
        if (!empty($depts)) {
            $dept_post = $depts[0];
        } else {
            $depts = get_posts(array(
                'post_type'      => 'department',
                'posts_per_page' => 1,
                'post_status'    => 'publish'
            ));
            if (!empty($depts)) $dept_post = $depts[0];
        }
    }

    $dept_id = $dept_post ? $dept_post->ID : 0;
    $dept_title = $dept_post ? $dept_post->post_title : 'Academic Department';
    $dept_slug = $dept_post ? $dept_post->post_name : 'hindi';
    $dept_permalink = $dept_id ? get_permalink($dept_id) : home_url('/department/' . $dept_slug . '/');
    $dept_hindi_title = mvc_get_department_hindi_name($dept_id, $dept_slug);

    // Department Group Term & URL
    $group_terms = $dept_id ? wp_get_object_terms($dept_id, 'faculty-group') : array();
    $has_department_group = !empty($group_terms) && !is_wp_error($group_terms);
    $faculty_group = $has_department_group ? $group_terms[0]->name : '';
    $department_group_label = $has_department_group
        ? preg_replace('/\s+Departments?$/i', '', preg_replace('/^Faculty\s+of\s+/i', '', $faculty_group))
        : 'Unassigned';
    $faculty_group_url = $has_department_group ? get_term_link($group_terms[0]) : home_url('/department-details/');

    // Department Taxonomy Term
    $dept_terms = $dept_id ? wp_get_object_terms($dept_id, 'dept_link') : array();
    if (empty($dept_terms) || is_wp_error($dept_terms)) {
        $dept_terms = $dept_id ? wp_get_object_terms($dept_id, 'department') : array();
    }
    $dept_term_slug = (!empty($dept_terms) && !is_wp_error($dept_terms)) ? $dept_terms[0]->slug : $dept_slug;
    $dept_tax = taxonomy_exists('dept_link') ? 'dept_link' : 'department';

    // ACF Core Department Fields + 100% CPT-Driven Academic Assets (No Legacy HTML Fallback)
    $about_text = $dept_id ? get_field('about_text', $dept_id) : '';
    $establishment_year_raw = $dept_id ? get_field('establishment_year', $dept_id) : '';
    $sanctioned_seats_raw = $dept_id ? get_field('sanctioned_seats', $dept_id) : '';
    $dept_syllabi = function_exists('mvc_get_syllabi_records')
        ? mvc_get_syllabi_records(array('dept_terms' => array_unique(array($dept_slug, $dept_term_slug))))
        : array();
    $dept_study_materials = function_exists('mvc_get_study_material_records')
        ? mvc_get_study_material_records(array('dept_terms' => array_unique(array($dept_slug, $dept_term_slug))))
        : array();
    $dept_outcomes = function_exists('mvc_get_outcome_records')
        ? mvc_get_outcome_records(array('dept_terms' => array_unique(array($dept_slug, $dept_term_slug))))
        : array();

    $formatted_est_year = mvc_clean_academic_year($establishment_year_raw);
    $formatted_seats = mvc_clean_sanctioned_seats($sanctioned_seats_raw);
    $overview_data = mvc_clean_and_structure_about($about_text, $dept_title, $formatted_est_year);

    // 2. Query Real Faculty Roster
    $faculty_query = new WP_Query(mvc_with_display_order(array(
        'post_type'      => 'faculty',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'tax_query'      => array(
            array(
                'taxonomy' => $dept_tax,
                'field'    => 'slug',
                'terms'    => array_unique(array($dept_slug, $dept_term_slug))
            )
        )
    )));
    $faculty_posts = $faculty_query->posts;

    $dept_term_id = (!empty($dept_terms) && !is_wp_error($dept_terms)) ? (int) $dept_terms[0]->term_id : 0;

    // Keep the department head first, then apply the configured faculty order.
    $faculty_posts = mvc_sort_faculty_posts($faculty_posts, $dept_term_id);
    $hod_post = null;
    if (!empty($faculty_posts) && mvc_is_faculty_post_hod($faculty_posts[0]->ID, $dept_term_id)) {
        $hod_post = $faculty_posts[0];
    }
    $resolved_hod_data = function_exists('mvc_get_department_hod_data') ? mvc_get_department_hod_data($dept_id, $dept_term_slug) : null;
    $faculty_count = count($faculty_posts);

    // 3. Query Real Departmental Notices
    $dept_notices = new WP_Query(array(
        'post_type'      => 'notice',
        'posts_per_page' => 12,
        'post_status'    => 'publish',
        'tax_query'      => array(
            array(
                'taxonomy' => $dept_tax,
                'field'    => 'slug',
                'terms'    => array_unique(array($dept_slug, $dept_term_slug))
            )
        )
    ));
    $notices_count = $dept_notices->found_posts;

    // 4. Query Real Departmental Events & Activities
    $dept_events_query = new WP_Query(array(
        'post_type'      => 'event',
        'posts_per_page' => 6,
        'post_status'    => 'publish',
        'tax_query'      => array(
            array(
                'taxonomy' => $dept_tax,
                'field'    => 'slug',
                'terms'    => array_unique(array($dept_slug, $dept_term_slug))
            )
        )
    ));

    // 5. Query Real Departmental Photo Galleries (via dept_link or title keyword)
    $dept_galleries_query = new WP_Query(mvc_with_display_order(array(
        'post_type'      => 'gallery-cat',
        'posts_per_page' => 6,
        'post_status'    => 'publish',
        'tax_query'      => array(
            array(
                'taxonomy' => $dept_tax,
                'field'    => 'slug',
                'terms'    => array_unique(array($dept_slug, $dept_term_slug))
            )
        )
    ), 'date'));
    $dept_galleries = $dept_galleries_query->posts;

    if (empty($dept_galleries)) {
        $kw_clean = trim(str_ireplace(array('department of', 'p.g. department of', 'post graduate department of', 'p.g.', 'department'), '', $dept_title));
        $keywords = array_filter(array_unique(array($kw_clean, $dept_slug)));
        if ($dept_slug === 'hindi' || strtolower($kw_clean) === 'hindi') {
            $keywords[] = 'हिंदी';
            $keywords[] = 'राजभाषा';
        }

        global $wpdb;
        $like_clauses = array();
        foreach ($keywords as $kw) {
            if (!empty($kw) && mb_strlen($kw) >= 3) {
                $like_clauses[] = $wpdb->prepare("post_title LIKE %s", '%' . $wpdb->esc_like($kw) . '%');
            }
        }
        if (!empty($like_clauses)) {
            $sql = "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'gallery-cat' AND post_status = 'publish' AND (" . implode(' OR ', $like_clauses) . ") ORDER BY post_date DESC";
            $matched_ids = $wpdb->get_col($sql);
            if (!empty($matched_ids)) {
                $dept_galleries = get_posts(mvc_with_display_order(array(
                    'post_type'      => 'gallery-cat',
                    'post__in'       => $matched_ids,
                    'post_status'    => 'publish',
                    'posts_per_page' => 6,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                ), 'date'));
            }
        }
    }
    $activities_count = (is_array($dept_galleries) ? count($dept_galleries) : 0) + $dept_events_query->found_posts;
    $has_activities = ($activities_count > 0);

    // Dynamic Navigation Registry (Merged Section Anchor Bar)
    $tabs = array();

    $tabs['faculty'] = array(
        'id'    => 'faculty',
        'label' => 'Faculty & Leadership',
        'icon'  => '👨‍🏫',
        'count' => $faculty_count > 0 ? (string)$faculty_count : ''
    );

    if (!empty($dept_syllabi) || !empty($dept_outcomes)) {
        $tabs['syllabus'] = array(
            'id'    => 'syllabus',
            'label' => 'Syllabus & Outcomes',
            'icon'  => '📚',
            'count' => !empty($dept_syllabi) ? (string) count($dept_syllabi) : ''
        );
    }

    if (!empty($dept_study_materials)) {
        $tabs['study_material'] = array(
            'id'    => 'study_material',
            'label' => 'Study Materials',
            'icon'  => '📘',
            'count' => (string) count($dept_study_materials)
        );
    }

    $tabs['activities'] = array(
        'id'    => 'activities',
        'label' => 'Department Activity',
        'icon'  => '📸',
        'count' => $activities_count > 0 ? (string)$activities_count : ''
    );

    $tabs['notices'] = array(
        'id'    => 'notices',
        'label' => 'Dept Notice Board',
        'icon'  => '📢',
        'count' => $notices_count > 0 ? (string)$notices_count : ''
    );

    $tabs['desk'] = array(
        'id'    => 'desk',
        'label' => 'Department Desk',
        'icon'  => '📍',
        'count' => ''
    );

    // Date formatter helper
    $format_acf_date = function($date_raw, $p_id = null) {
        if (!empty($date_raw)) {
            $ts = strtotime($date_raw);
            if ($ts) return date('d M Y', $ts);
            $d = DateTime::createFromFormat('Ymd', $date_raw);
            if ($d) return $d->format('d M Y');
        }
        return $p_id ? get_the_date('d M Y', $p_id) : date('d M Y');
    };

    // Prepare JSON-LD Schema Data
    $schema_faculty = array();
    foreach ($faculty_posts as $fp) {
        $schema_faculty[] = array(
            '@type'    => 'Person',
            'name'     => $fp->post_title,
            'jobTitle' => get_field('designation', $fp->ID) ?: 'Faculty Scholar',
            'email'    => get_field('email', $fp->ID) ?: ''
        );
    }

    $schema_json = array(
        '@context' => 'https://schema.org',
        '@graph'   => array(
            array(
                '@type'         => 'EducationalOrganization',
                '@id'           => home_url('/#institution'),
                'name'          => function_exists('mvc_get_global_setting') ? mvc_get_global_setting('college_name') : get_bloginfo('name'),
                'alternateName' => function_exists('mvc_get_global_setting') ? mvc_get_global_setting('college_short_name') : get_bloginfo('name'),
                'url'           => home_url('/'),
                'address'       => array(
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => function_exists('mvc_get_global_setting') ? mvc_get_global_setting('street_address') : '',
                    'addressLocality' => function_exists('mvc_get_global_setting') ? mvc_get_global_setting('city') : '',
                    'addressRegion'   => function_exists('mvc_get_global_setting') ? mvc_get_global_setting('state') : '',
                    'postalCode'      => function_exists('mvc_get_global_setting') ? mvc_get_global_setting('postal_code') : '',
                    'addressCountry'  => 'IN'
                )
            ),
            array(
                '@type'              => 'Department',
                '@id'                => esc_url($dept_permalink) . '#department',
                'name'               => esc_attr($dept_title),
                'alternateName'      => esc_attr($dept_hindi_title),
                'url'                => esc_url($dept_permalink),
                'parentOrganization' => array(
                    '@id' => home_url('/#institution')
                ),
                'description'        => esc_attr(wp_strip_all_tags(substr($about_text ?: $dept_title, 0, 240))),
                'member'             => $schema_faculty
            ),
            array(
                '@type'           => 'BreadcrumbList',
                'itemListElement' => array(
                    array(
                        '@type'    => 'ListItem',
                        'position' => 1,
                        'name'     => 'Home',
                        'item'     => home_url('/')
                    ),
                    array(
                        '@type'    => 'ListItem',
                        'position' => 2,
                        'name'     => 'Academics',
                        'item'     => home_url('/department-details/')
                    ),
                    array(
                        '@type'    => 'ListItem',
                        'position' => 3,
                        'name'     => 'Department Group: ' . $department_group_label,
                        'item'     => esc_url($faculty_group_url)
                    ),
                    array(
                        '@type'    => 'ListItem',
                        'position' => 4,
                        'name'     => $dept_title,
                        'item'     => esc_url($dept_permalink)
                    )
                )
            )
        )
    );
    ?>

    <!-- JSON-LD SEO SCHEMA (10/10 Standard) -->
    <script type="application/ld+json">
    <?php echo json_encode($schema_json, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
    </script>

    <div class="mvc-dept-showcase-root" id="mvcDeptShowcaseRoot">
        <style>
        /* ========================================================
           MOBILE-FIRST CLEAN ACADEMIC DESIGN SYSTEM
           Palette: Royal Navy, Institutional Maroon, Metallic Gold
           ======================================================== */
        :root {
            --mvc-navy-royal: #002147;
            --mvc-navy-dark: #001733;
            --mvc-maroon-crimson: #800000;
            --mvc-gold-primary: #D4AF37;
            --mvc-gold-light: #FBF3D5;
            --mvc-cream-soft: #FAF9F6;
            --mvc-surface-card: #FFFFFF;
            --mvc-surface-muted: #F8FAFC;
            --mvc-text-dark: #0F172A;
            --mvc-text-body: #334155;
            --mvc-text-muted: #64748B;
            --mvc-border-light: #E2E8F0;
            --mvc-shadow-card: 0 4px 18px rgba(0, 33, 71, 0.06);
            --mvc-shadow-hover: 0 14px 32px rgba(0, 33, 71, 0.12);
            --mvc-radius-pill: 50px;
            --mvc-radius-card: 14px;
            --mvc-radius-inner: 8px;
            --mvc-ease: cubic-bezier(0.16, 1, 0.3, 1);
        }

        .mvc-dept-showcase-root {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: var(--mvc-text-body);
            background: #FAFAFC;
            line-height: 1.7;
            width: 100%;
            overflow-x: hidden;
            box-sizing: border-box;
        }
        .mvc-dept-showcase-root *,
        .mvc-dept-showcase-root *::before,
        .mvc-dept-showcase-root *::after {
            box-sizing: border-box;
        }

        .mvc-portal-container {
            max-width: 100% !important;
            margin: 0 auto;
            padding-left: clamp(16px, 2.5vw, 40px) !important;
            padding-right: clamp(16px, 2.5vw, 40px) !important;
            width: 100% !important;
            box-sizing: border-box;
        }

        /* 1. COMPACT HIGH-PRESTIGE HERO */
        .mvc-compact-hero {
            position: relative;
            background: linear-gradient(135deg, #001226 0%, #002147 45%, #420000 85%, #660000 100%);
            color: #ffffff;
            padding: 38px 0 28px;
            box-shadow: 0 4px 20px rgba(0, 16, 36, 0.2);
        }

        /* Semantic Breadcrumbs */
        .mvc-hero-breadcrumbs {
            margin-bottom: 12px;
        }
        .mvc-hero-breadcrumbs ol {
            display: flex;
            align-items: center;
            gap: 7px;
            list-style: none;
            padding: 0;
            margin: 0;
            flex-wrap: wrap;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.72);
        }
        .mvc-hero-breadcrumbs a {
            color: var(--mvc-gold-primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .mvc-hero-breadcrumbs a:hover {
            color: #ffffff;
            text-decoration: underline;
        }
        .mvc-hero-breadcrumbs .mvc-sep {
            color: rgba(255, 255, 255, 0.35);
            font-size: 11px;
        }
        .mvc-hero-breadcrumbs li[aria-current="page"] span {
            color: #ffffff;
            font-weight: 700;
        }

        /* Insignia Row */
        .mvc-hero-insignia-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        .mvc-hero-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: var(--mvc-radius-pill);
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: var(--mvc-gold-light);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .mvc-hero-hindi-badge {
            background: rgba(212, 175, 55, 0.2);
            border: 1px solid rgba(212, 175, 55, 0.45);
            color: #ffffff;
            padding: 3px 12px;
            border-radius: var(--mvc-radius-pill);
            font-size: 13px;
            font-weight: 700;
        }

        /* Single H1 Title */
        .mvc-hero-headline {
            font-size: clamp(26px, 3.8vw, 42px);
            font-weight: 800;
            color: #ffffff;
            margin: 0 0 18px;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        /* Streamlined Metrics Ribbon (Minimal Height, Mobile First) */
        .mvc-metrics-ribbon {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }
        .mvc-metric-pill-item {
            background: rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 10px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.25s;
        }
        .mvc-metric-pill-item:hover {
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(212, 175, 55, 0.5);
            transform: translateY(-2px);
        }
        .mvc-metric-mini-icon {
            font-size: 20px;
            flex-shrink: 0;
        }
        .mvc-metric-mini-text {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .mvc-metric-mini-label {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255, 255, 255, 0.65);
            line-height: 1.2;
        }
        .mvc-metric-mini-val {
            font-size: 13.5px;
            font-weight: 700;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.35;
        }

        /* 2. THE SINGLE UNIFIED STICKY NAVIGATION BAR WITH MOBILE < > BUTTONS */
        .mvc-single-nav-bar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: #ffffff;
            border-bottom: 2px solid var(--mvc-border-light);
            box-shadow: 0 4px 16px rgba(0, 33, 71, 0.05);
            padding: 0;
            width: 100%;
        }
        .mvc-nav-wrapper-flex {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            width: 100%;
            padding: 8px 0;
        }
        .mvc-single-nav-scroll {
            display: flex;
            overflow-x: auto;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
            gap: 8px;
            padding: 4px 0;
            scroll-behavior: smooth;
            flex-grow: 1;
        }
        .mvc-single-nav-scroll::-webkit-scrollbar {
            display: none;
        }
        .mvc-nav-arrow-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            min-width: 36px;
            border-radius: 50%;
            background: #ffffff;
            border: 1.5px solid #CBD5E1;
            color: var(--mvc-navy-royal);
            box-shadow: 0 2px 8px rgba(0, 33, 71, 0.1);
            cursor: pointer;
            transition: all 0.22s var(--mvc-ease);
            flex-shrink: 0;
            padding: 0;
            outline: none;
        }
        .mvc-nav-arrow-btn:hover {
            background: var(--mvc-navy-royal);
            color: var(--mvc-gold-primary);
            border-color: var(--mvc-navy-royal);
            transform: scale(1.08);
            box-shadow: 0 4px 12px rgba(0, 33, 71, 0.25);
        }
        .mvc-nav-arrow-btn[aria-disabled="true"] {
            opacity: 0.3;
            cursor: default;
            pointer-events: none;
            box-shadow: none;
        }
        .mvc-nav-tab-btn {
            background: transparent;
            border: 1px solid transparent;
            padding: 10px 18px;
            border-radius: var(--mvc-radius-pill);
            font-size: 13.5px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.22s var(--mvc-ease);
            text-decoration: none;
            font-family: inherit;
            flex-shrink: 0;
        }
        .mvc-nav-tab-btn:hover {
            color: var(--mvc-maroon-crimson);
            background: #FFF5F5;
        }
        .mvc-nav-tab-btn.active {
            background: var(--mvc-maroon-crimson);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(128, 0, 0, 0.22);
            font-weight: 700;
        }
        .mvc-tab-count-bubble {
            font-size: 11px;
            font-weight: 800;
            padding: 1px 7px;
            border-radius: 10px;
            background: #E2E8F0;
            color: #334155;
            transition: all 0.2s;
        }
        .mvc-nav-tab-btn.active .mvc-tab-count-bubble {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }

        /* 3. MERGED PORTAL BODY & SECTIONS */
        .mvc-portal-body {
            padding: 35px 0 65px;
            min-height: 480px;
        }
        .mvc-dept-section {
            margin-bottom: 52px;
            scroll-margin-top: 80px;
        }

        /* Pane Header */
        .mvc-pane-head-box {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--mvc-border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .mvc-pane-title-txt {
            font-size: clamp(20px, 2.5vw, 26px);
            font-weight: 800;
            color: var(--mvc-navy-royal);
            margin: 0 0 4px;
        }
        .mvc-pane-sub-txt {
            font-size: 13.5px;
            color: var(--mvc-text-muted);
            margin: 0;
        }

        /* HOD Tag for Faculty Card */
        .mvc-hod-ribbon-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: linear-gradient(135deg, var(--mvc-gold-primary) 0%, #B48200 100%);
            color: #001733;
            font-size: 11px;
            font-weight: 800;
            padding: 4px 14px;
            border-radius: var(--mvc-radius-pill);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            box-shadow: 0 2px 6px rgba(212, 175, 55, 0.25);
        }

        /* TAB 2: FACULTY ROSTER */
        .mvc-faculty-cards-flow {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 22px;
        }
        .mvc-scholar-card-item {
            background: #ffffff;
            border: 1px solid var(--mvc-border-light);
            border-radius: var(--mvc-radius-card);
            padding: 26px 20px 22px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: var(--mvc-shadow-card);
            transition: all 0.25s var(--mvc-ease);
            position: relative;
        }
        .mvc-scholar-card-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--mvc-shadow-hover);
            border-color: #cbd5e1;
        }
        .mvc-scholar-avatar-ring {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            margin: 4px auto 12px;
            padding: 3px;
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.45) 0%, rgba(0, 33, 71, 0.2) 100%);
        }
        .mvc-scholar-avatar-img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            display: block;
        }
        .mvc-scholar-monogram-box {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: var(--mvc-navy-royal);
            color: var(--mvc-gold-primary);
            font-size: 28px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .mvc-scholar-name-txt {
            font-size: 16px;
            font-weight: 800;
            color: var(--mvc-navy-royal);
            margin: 0 0 3px;
            line-height: 1.35;
        }
        .mvc-scholar-desig-txt {
            font-size: 13px;
            font-weight: 700;
            color: var(--mvc-maroon-crimson);
            margin: 0 0 6px;
        }
        .mvc-scholar-qual-tag {
            font-size: 11.5px;
            color: #64748B;
            background: #F1F5F9;
            padding: 3px 10px;
            border-radius: 10px;
            margin-bottom: 12px;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .mvc-scholar-mail-cta {
            font-size: 12px;
            color: var(--mvc-navy-royal);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 6px;
            background: #F8FAFC;
            border: 1px solid var(--mvc-border-light);
            transition: all 0.2s;
            margin-top: auto;
            word-break: break-all;
        }
        .mvc-scholar-mail-cta:hover {
            background: var(--mvc-navy-royal);
            color: #ffffff;
            border-color: var(--mvc-navy-royal);
        }

        /* TABLES & DOCUMENT VAULT */
        .mvc-doc-vault-box {
            background: #ffffff;
            border: 1px solid var(--mvc-border-light);
            border-radius: var(--mvc-radius-card);
            padding: 24px;
            box-shadow: var(--mvc-shadow-card);
        }
        .mvc-advisory-note-bar {
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            border-left: 4px solid var(--mvc-gold-primary);
            border-radius: 6px;
            padding: 12px 16px;
            font-size: 13.5px;
            color: #78350F;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }
        .mvc-table-touch-container {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
        }
        .mvc-table-touch-container table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            text-align: left;
            margin: 0 !important;
        }
        .mvc-table-touch-container th {
            background: linear-gradient(135deg, var(--mvc-navy-royal) 0%, #1e3a5f 100%) !important;
            color: #ffffff !important;
            padding: 12px 16px !important;
            font-weight: 700 !important;
            border: none !important;
            white-space: nowrap;
        }
        .mvc-table-touch-container td {
            padding: 12px 16px !important;
            border-top: 1px solid #E2E8F0 !important;
            vertical-align: middle !important;
            color: #334155 !important;
        }
        .mvc-table-touch-container tr:nth-child(even) td {
            background: #F8FAFC !important;
        }
        .mvc-table-touch-container tr:hover td {
            background: #FFFDF5 !important;
        }
        .mvc-btn-direct-dl,
        .mvc-table-touch-container .mvc-btn-download,
        .mvc-table-touch-container td a {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
            padding: 7px 16px !important;
            border-radius: 6px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            background: var(--mvc-maroon-crimson) !important;
            color: #ffffff !important;
            text-decoration: none !important;
            box-shadow: 0 2px 6px rgba(128, 0, 0, 0.2) !important;
            transition: all 0.2s ease !important;
            white-space: nowrap !important;
            border: none !important;
        }
        .mvc-btn-direct-dl:hover,
        .mvc-table-touch-container .mvc-btn-download:hover,
        .mvc-table-touch-container td a:hover {
            background: var(--mvc-navy-royal) !important;
            color: #ffffff !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 10px rgba(0, 33, 71, 0.25) !important;
        }

        /* TAB 6: NOTICES FEED */
        .mvc-notices-feed-stack {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .mvc-notice-feed-row {
            background: #ffffff;
            border: 1px solid var(--mvc-border-light);
            border-left: 4px solid var(--mvc-maroon-crimson);
            border-radius: 8px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        /* TAB 6: ACTIVITIES & GALLERIES GRID */
        .mvc-activities-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 22px;
        }
        .mvc-activity-card {
            background: #ffffff;
            border: 1px solid var(--mvc-border-light);
            border-radius: var(--mvc-radius-card);
            overflow: hidden;
            box-shadow: var(--mvc-shadow-card);
            transition: all 0.25s var(--mvc-ease);
            display: flex;
            flex-direction: column;
        }
        .mvc-activity-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--mvc-shadow-hover);
            border-color: #cbd5e1;
        }
        .mvc-activity-img-box {
            position: relative;
            width: 100%;
            height: 200px;
            background: #001733;
            overflow: hidden;
        }
        .mvc-activity-thumb {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.35s var(--mvc-ease);
        }
        .mvc-activity-card:hover .mvc-activity-thumb {
            transform: scale(1.05);
        }
        .mvc-activity-badge {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(0, 23, 51, 0.88);
            backdrop-filter: blur(4px);
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .mvc-activity-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .mvc-activity-meta-tag {
            font-size: 12px;
            color: var(--mvc-maroon-crimson);
            font-weight: 700;
            margin-bottom: 6px;
            display: block;
        }
        .mvc-activity-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--mvc-navy-royal);
            margin: 0 0 8px;
            line-height: 1.4;
        }
        .mvc-activity-title a {
            color: inherit;
            text-decoration: none;
        }
        .mvc-activity-title a:hover {
            color: var(--mvc-maroon-crimson);
        }
        .mvc-activity-desc {
            font-size: 13px;
            color: var(--mvc-text-muted);
            line-height: 1.6;
            margin: 0 0 16px;
            flex-grow: 1;
        }
        .mvc-activity-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--mvc-navy-royal);
            text-decoration: none;
            transition: color 0.2s;
            margin-top: auto;
        }
        .mvc-activity-link:hover {
            color: var(--mvc-maroon-crimson);
            text-decoration: underline;
        }

        /* TAB 7: CAMPUS DESK CARDS */
        .mvc-campus-desk-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .mvc-campus-card-box {
            background: #ffffff;
            border: 1px solid var(--mvc-border-light);
            border-radius: var(--mvc-radius-card);
            padding: 24px;
            box-shadow: var(--mvc-shadow-card);
        }
        .mvc-campus-card-box h4 {
            font-size: 16.5px;
            font-weight: 800;
            color: var(--mvc-navy-royal);
            margin: 8px 0 6px;
        }
        .mvc-campus-card-box p {
            font-size: 13px;
            color: var(--mvc-text-muted);
            margin: 0 0 12px;
            line-height: 1.55;
        }
        .mvc-campus-card-box ul {
            list-style: none;
            padding: 0;
            margin: 0;
            font-size: 13px;
        }
        .mvc-campus-card-box li {
            padding: 4px 0;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .mvc-campus-card-box a {
            color: var(--mvc-maroon-crimson);
            text-decoration: none;
            font-weight: 700;
        }

        /* MOBILE FIRST BREAKPOINTS */
        @media (max-width: 1024px) {
            .mvc-metrics-ribbon {
                grid-template-columns: repeat(2, 1fr);
            }
            .mvc-campus-desk-cards {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 768px) {
            .mvc-compact-hero {
                padding: 28px 0 22px;
            }
            .mvc-hero-headline {
                font-size: 25px;
            }
            .mvc-metrics-ribbon {
                grid-template-columns: 1fr;
                gap: 8px;
            }
            .mvc-metric-pill-item {
                padding: 8px 12px;
            }
            .mvc-nav-wrapper-flex {
                gap: 6px;
            }
            .mvc-nav-arrow-btn {
                width: 32px;
                height: 32px;
                min-width: 32px;
            }
            .mvc-nav-tab-btn {
                padding: 8px 14px;
                font-size: 13px;
            }
            .mvc-faculty-cards-flow {
                grid-template-columns: 1fr;
            }
            .mvc-activities-cards-grid {
                grid-template-columns: 1fr;
            }

            /* Responsive Mobile Syllabus Table Cards */
            .mvc-table-touch-container {
                border: none !important;
                background: transparent !important;
                overflow: visible !important;
            }
            .mvc-table-touch-container table,
            .mvc-table-touch-container tbody,
            .mvc-table-touch-container tr,
            .mvc-table-touch-container td {
                display: block !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }
            .mvc-table-touch-container thead {
                display: none !important;
            }
            .mvc-table-touch-container tr {
                background: #ffffff !important;
                border: 1px solid #E2E8F0 !important;
                border-radius: 12px !important;
                padding: 16px !important;
                margin-bottom: 14px !important;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04) !important;
            }
            .mvc-table-touch-container td {
                padding: 4px 0 !important;
                border: none !important;
                background: transparent !important;
            }
            .mvc-table-touch-container td:first-child {
                display: inline-block !important;
                width: auto !important;
                background: #EFF6FF !important;
                color: var(--mvc-navy-royal) !important;
                font-weight: 800 !important;
                font-size: 13px !important;
                padding: 4px 12px !important;
                border-radius: 6px !important;
                border: 1px solid #BFDBFE !important;
                margin-bottom: 8px !important;
                letter-spacing: 0.5px;
            }
            .mvc-table-touch-container td:nth-child(2) {
                font-size: 14.5px !important;
                color: #1E293B !important;
                font-weight: 600 !important;
                line-height: 1.45 !important;
                margin-bottom: 12px !important;
            }
            .mvc-table-touch-container td:last-child {
                padding-top: 6px !important;
            }
            .mvc-table-touch-container td .mvc-btn-download,
            .mvc-table-touch-container td .mvc-btn-direct-dl,
            .mvc-table-touch-container td a {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                width: 100% !important;
                padding: 11px 16px !important;
                font-size: 14px !important;
                box-sizing: border-box !important;
            }
        }
        </style>

        <!-- 1. COMPACT HIGH-PRESTIGE HERO (NO REDUNDANT ACTION PILLS) -->
        <header class="mvc-compact-hero">
            <div class="mvc-portal-container">

                <!-- Semantic Microdata Breadcrumbs -->
                <nav class="mvc-hero-breadcrumbs" aria-label="Breadcrumb">
                    <ol itemscope itemtype="https://schema.org/BreadcrumbList">
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <a itemprop="item" href="<?php echo esc_url(home_url('/')); ?>">
                                <span itemprop="name">Home</span>
                            </a>
                            <meta itemprop="position" content="1" />
                        </li>
                        <li class="mvc-sep">/</li>
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <a itemprop="item" href="<?php echo esc_url(home_url('/department-details/')); ?>">
                                <span itemprop="name">Academics</span>
                            </a>
                            <meta itemprop="position" content="2" />
                        </li>
                        <li class="mvc-sep">/</li>
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <a itemprop="item" href="<?php echo esc_url($faculty_group_url); ?>">
                                <span itemprop="name"><?php echo esc_html($department_group_label); ?> Departments</span>
                            </a>
                            <meta itemprop="position" content="3" />
                        </li>
                        <li class="mvc-sep">/</li>
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" aria-current="page">
                            <span itemprop="name"><?php echo esc_html($dept_title); ?></span>
                            <meta itemprop="position" content="4" />
                        </li>
                    </ol>
                </nav>

                <!-- Insignia Badges -->
                <div class="mvc-hero-insignia-row">
                    <span class="mvc-hero-badge-pill">
                        🏛️ <?php echo esc_html($department_group_label); ?> Department Group &bull; VKSU Ara
                    </span>
                    <span class="mvc-hero-hindi-badge">
                        <?php echo esc_html($dept_hindi_title); ?>
                    </span>
                </div>

                <!-- Single H1 Headline for 10/10 SEO -->
                <h1 class="mvc-hero-headline"><?php echo esc_html($dept_title); ?></h1>

                <!-- Streamlined Metrics Ribbon (Minimal Height, Zero Extra Buttons) -->
                <div class="mvc-metrics-ribbon">
                    <div class="mvc-metric-pill-item">
                        <span class="mvc-metric-mini-icon">📅</span>
                        <div class="mvc-metric-mini-text">
                            <span class="mvc-metric-mini-label">Establishment</span>
                            <span class="mvc-metric-mini-val"><?php echo esc_html($formatted_est_year); ?></span>
                        </div>
                    </div>

                    <div class="mvc-metric-pill-item">
                        <span class="mvc-metric-mini-icon">🎓</span>
                        <div class="mvc-metric-mini-text">
                            <span class="mvc-metric-mini-label">Sanctioned Seats</span>
                            <span class="mvc-metric-mini-val"><?php echo esc_html($formatted_seats); ?></span>
                        </div>
                    </div>

                    <div class="mvc-metric-pill-item">
                        <span class="mvc-metric-mini-icon">👨‍🏫</span>
                        <div class="mvc-metric-mini-text">
                            <span class="mvc-metric-mini-label">Faculty Strength</span>
                            <span class="mvc-metric-mini-val"><?php echo esc_html($faculty_count); ?> Active Educators</span>
                        </div>
                    </div>

                    <div class="mvc-metric-pill-item">
                        <span class="mvc-metric-mini-icon">📜</span>
                        <div class="mvc-metric-mini-text">
                            <span class="mvc-metric-mini-label">Curriculum</span>
                            <span class="mvc-metric-mini-val">NEP 2020 &bull; CBCS</span>
                        </div>
                    </div>
                </div>

            </div>
        </header>

        <!-- 2. THE SINGLE UNIFIED STICKY NAVIGATION BAR WITH MOBILE < > BUTTONS -->
        <nav class="mvc-single-nav-bar" id="mvcUnifiedNavBar" aria-label="Department Navigation">
            <div class="mvc-portal-container mvc-nav-wrapper-flex">
                
                <!-- Scroll Left Arrow Button -->
                <button type="button" 
                        class="mvc-nav-arrow-btn mvc-arrow-prev" 
                        id="mvcNavArrowPrev" 
                        aria-label="Scroll tabs left" 
                        title="Scroll left"
                        aria-disabled="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </button>

                <!-- Scrollable Navigation Track -->
                <div class="mvc-single-nav-scroll" id="mvcNavScrollTrack" role="tablist">
                    <?php 
                    $first_btn = true;
                    foreach ($tabs as $tid => $tinfo) : 
                    ?>
                        <a href="#section-<?php echo esc_attr($tid); ?>" 
                           class="mvc-nav-tab-btn <?php echo $first_btn ? 'active' : ''; ?>" 
                           id="tab-btn-<?php echo esc_attr($tid); ?>"
                           data-target="section-<?php echo esc_attr($tid); ?>"
                           role="tab"
                           aria-selected="<?php echo $first_btn ? 'true' : 'false'; ?>">
                            <span><?php echo esc_html($tinfo['icon']); ?> <?php echo esc_html($tinfo['label']); ?></span>
                            <?php if (!empty($tinfo['count'])) : ?>
                                <span class="mvc-tab-count-bubble"><?php echo esc_html($tinfo['count']); ?></span>
                            <?php endif; ?>
                        </a>
                    <?php 
                        $first_btn = false;
                    endforeach; 
                    ?>
                </div>

                <!-- Scroll Right Arrow Button -->
                <button type="button" 
                        class="mvc-nav-arrow-btn mvc-arrow-next" 
                        id="mvcNavArrowNext" 
                        aria-label="Scroll tabs right" 
                        title="Scroll right"
                        aria-disabled="false">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </button>

            </div>
        </nav>

        <!-- 3. MAIN PORTAL BODY -->
        <main class="mvc-portal-body" id="mvcPortalBody">
            <div class="mvc-portal-container">

                <!-- 1. FACULTY MEMBERS & LEADERSHIP -->
                <section class="mvc-dept-section" id="section-faculty">
                    <div class="mvc-pane-head-box">
                        <div>
                            <h2 class="mvc-pane-title-txt">👨‍🏫 Faculty Members &amp; Academic Leadership</h2>
                            <p class="mvc-pane-sub-txt">Distinguished professors, scholars, and academic administration of <?php echo esc_html($dept_title); ?></p>
                        </div>
                        <span class="mvc-hero-badge-pill" style="color: var(--mvc-navy-royal); border-color: #cbd5e1; background: #ffffff;">
                            <?php echo esc_html($faculty_count); ?> Active Educators
                        </span>
                    </div>


                    <?php if (!empty($resolved_hod_data)) : ?>
                        <div class="mvc-advisory-note-bar" style="background:#FFFBEB; border:1px solid #FDE68A; color:#78350F; margin-bottom:18px; display:flex; align-items:center; gap:12px;">
                            <span style="font-size:20px;">👑</span>
                            <div>
                                <strong>Head of Department (HOD):</strong> <?php echo esc_html($resolved_hod_data['name']); ?>
                                <?php if (!empty($resolved_hod_data['email'])) : ?>
                                    &bull; <a href="mailto:<?php echo esc_attr($resolved_hod_data['email']); ?>" style="color:#002147; font-weight:700; text-decoration:underline;"><?php echo esc_html($resolved_hod_data['email']); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($faculty_posts)) : ?>
                        <div class="mvc-faculty-cards-flow">
                            <?php
                            foreach ($faculty_posts as $fp) :
                                $f_id = $fp->ID;
                                $f_name = $fp->post_title;
                                $f_desig = get_field('designation', $f_id) ?: get_post_meta($f_id, 'designation', true) ?: 'Assistant Professor';
                                $f_qual = get_field('qualification', $f_id) ?: get_post_meta($f_id, 'qualification', true) ?: 'M.A., Ph.D.';
                                $f_email = get_field('email', $f_id) ?: get_post_meta($f_id, 'email', true) ?: '';
                                $is_hod = function_exists('mvc_is_faculty_post_hod')
                                    ? mvc_is_faculty_post_hod($f_id, $dept_term_id)
                                    : (bool) get_field('is_department_head', $f_id);
                                $f_photo = get_the_post_thumbnail_url($f_id, 'medium');
                                $f_mono = mvc_get_faculty_monogram($f_name);
                                ?>
                                <article class="mvc-scholar-card-item" itemscope itemtype="https://schema.org/Person">
                                    <?php if ($is_hod) : ?>
                                        <div class="mvc-hod-ribbon-tag" style="margin-bottom: 8px;">👑 HOD</div>
                                    <?php endif; ?>

                                    <div class="mvc-scholar-avatar-ring">
                                        <?php if (!empty($f_photo)) : ?>
                                            <img src="<?php echo esc_url($f_photo); ?>" alt="<?php echo esc_attr($f_name); ?>" class="mvc-scholar-avatar-img" itemprop="image" loading="lazy">
                                        <?php else : ?>
                                            <div class="mvc-scholar-monogram-box" aria-hidden="true"><?php echo esc_html($f_mono); ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <h3 class="mvc-scholar-name-txt" itemprop="name"><?php echo esc_html($f_name); ?></h3>
                                    <div class="mvc-scholar-desig-txt" itemprop="jobTitle"><?php echo esc_html($f_desig); ?></div>
                                    <div class="mvc-scholar-qual-tag"><?php echo esc_html($f_qual); ?></div>

                                    <?php if (!empty($f_email)) : ?>
                                        <a href="mailto:<?php echo esc_attr($f_email); ?>" class="mvc-scholar-mail-cta" itemprop="email" title="Send Official Email">
                                            ✉️ <?php echo esc_html($f_email); ?>
                                        </a>
                                    <?php endif; ?>

                                    <?php $cv_url = mvc_get_faculty_cv_url($f_id); ?>
                                    <a href="<?php echo esc_url(get_permalink($f_id)); ?>" class="mvc-scholar-cv-btn" style="display:inline-flex; align-items:center; justify-content:center; gap:6px; width:100%; padding:7px 12px; margin-top:8px; font-size:12px; font-weight:700; color:var(--mvc-navy-royal); background:#F8FAFC; border:1px solid #CBD5E1; border-radius:6px; text-decoration:none;">
                                        View Faculty Profile &rarr;
                                    </a>
                                    <?php if (!empty($cv_url)) : ?>
                                        <a href="<?php echo esc_url($cv_url . '#toolbar=0'); ?>" class="mvc-scholar-cv-btn" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; justify-content:center; gap:6px; width:100%; padding:7px 12px; margin-top:8px; font-size:12px; font-weight:700; color:var(--mvc-navy-royal); background:#F8FAFC; border:1px solid #CBD5E1; border-radius:6px; text-decoration:none;" title="View faculty CV">
                                            View CV (PDF) &rarr;
                                        </a>
                                    <?php endif; ?>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php else : ?>
                        <div class="mvc-advisory-note-bar">
                            <span>ℹ️</span>
                            <div>Faculty details for <?php echo esc_html($dept_title); ?> are currently being updated by the Academic Administration.</div>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- 3. SYLLABUS & CURRICULUM -->
                <?php if (isset($tabs['syllabus'])) : ?>
                    <section class="mvc-dept-section" id="section-syllabus">
                        <div class="mvc-pane-head-box">
                            <div>
                                <h2 class="mvc-pane-title-txt">📚 Syllabus &amp; Academic Regulations</h2>
                                <p class="mvc-pane-sub-txt">Curriculum prescribed by Veer Kunwar Singh University (VKSU), Ara under NEP 2020 &amp; CBCS</p>
                            </div>
                            <a href="<?php echo esc_url(home_url('/syllabus/')); ?>" class="mvc-hero-badge-pill" style="color: var(--mvc-navy-royal); border-color: #cbd5e1; background: #ffffff; text-decoration: none;">
                                All College Syllabi &rarr;
                            </a>
                        </div>

                        <div class="mvc-doc-vault-box">
                            <div class="mvc-advisory-note-bar">
                                <span>ℹ️</span>
                                <div>
                                    <strong>Official Curriculum Repository:</strong> Departmental syllabi for Undergraduate (FYUGP NEP 2020: MJC, MIC, MDC), Postgraduate (CBCS), and Add-on courses are synchronized live with the central Syllabus portal.
                                </div>
                            </div>

                            <div class="mvc-table-touch-container">
                                <?php if (!empty($dept_syllabi)) :
                                    $level_labels = array(
                                        'ug'    => 'UG (FYUGP NEP 2020)',
                                        'pg'    => 'PG (CBCS)',
                                        'other' => 'Other / Vocational',
                                    );
                                ?>
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Program Level</th>
                                                <th>Course / Paper</th>
                                                <th>Semester Coverage</th>
                                                <th>Curriculum PDF</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($dept_syllabi as $syl) :
                                                $lvl_label = $level_labels[$syl['level']] ?? 'Curriculum';
                                                $course_txt = trim(implode(' • ', array_filter(array($syl['course'], $syl['paper_code']))));
                                            ?>
                                                <tr>
                                                    <td><?php echo esc_html($lvl_label); ?></td>
                                                    <td>
                                                        <strong><?php echo esc_html($syl['paper_code']); ?></strong>
                                                        <?php if (!empty($course_txt) && $course_txt !== $syl['paper_code']) : ?>
                                                            <div style="font-size: 12px; color: var(--mvc-text-muted); margin-top: 2px;"><?php echo esc_html($syl['course'] . (!empty($syl['stream']) ? ' • ' . $syl['stream'] : '')); ?></div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo esc_html($syl['coverage']); ?></td>
                                                    <td>
                                                        <?php if (!empty($syl['url'])) : ?>
                                                            <a href="<?php echo esc_url($syl['url']); ?>" target="_blank" rel="noopener">View / Download PDF &darr;</a>
                                                        <?php else : ?>
                                                            <span style="color: #94a3b8; font-size: 12px;">File pending</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php else : ?>
                                    <p style="color: var(--mvc-text-muted); margin: 0; font-size: 14px;">No departmental syllabi have been published yet. Visit the <a href="<?php echo esc_url(home_url('/syllabus/')); ?>">Central Syllabus Repository</a> for college-wide curricula.</p>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($dept_outcomes)) : ?>
                                <div style="margin-top: 26px; padding-top: 22px; border-top: 1px dashed #CBD5E1;">
                                    <h3 style="font-size: 16px; font-weight: 800; color: var(--mvc-navy-royal); margin: 0 0 12px;">
                                        🎯 Learning Outcomes (CO / PO / PSO)
                                    </h3>
                                    <div class="mvc-table-touch-container">
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>Program Level</th>
                                                    <th>Course Outcomes (CO)</th>
                                                    <th>Program Outcomes (PO)</th>
                                                    <th>Program Specific Outcomes (PSO)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($dept_outcomes as $out_row) :
                                                    $out_lbl = ($out_row['level'] === 'pg') ? 'PG (M.A.)' : (($out_row['level'] === 'other') ? 'Other / Vocational' : 'UG (FYUGP)');
                                                ?>
                                                    <tr>
                                                        <td><?php echo esc_html($out_lbl); ?></td>
                                                        <td><?php echo !empty($out_row['co']) ? '<a href="' . esc_url($out_row['co']) . '" target="_blank" rel="noopener">Download CO (PDF) &darr;</a>' : '<span style="color:#94a3b8;">&mdash;</span>'; ?></td>
                                                        <td><?php echo !empty($out_row['po']) ? '<a href="' . esc_url($out_row['po']) . '" target="_blank" rel="noopener">Download PO (PDF) &darr;</a>' : '<span style="color:#94a3b8;">&mdash;</span>'; ?></td>
                                                        <td><?php echo !empty($out_row['pso']) ? '<a href="' . esc_url($out_row['pso']) . '" target="_blank" rel="noopener">Download PSO (PDF) &darr;</a>' : '<span style="color:#94a3b8;">&mdash;</span>'; ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if (isset($tabs['study_material'])) : ?>
                    <section class="mvc-dept-section" id="section-study_material">
                        <div class="mvc-pane-head-box">
                            <div>
                                <h2 class="mvc-pane-title-txt">📘 Departmental Study Materials &amp; Notes</h2>
                                <p class="mvc-pane-sub-txt">Faculty lecture handouts, digital study modules, and reference readings for <?php echo esc_html($dept_title); ?></p>
                            </div>
                            <a href="<?php echo esc_url(home_url('/study-material/')); ?>" class="mvc-hero-badge-pill" style="color: var(--mvc-navy-royal); border-color: #cbd5e1; background: #ffffff; text-decoration: none;">
                                All Study Materials &rarr;
                            </a>
                        </div>

                        <div class="mvc-doc-vault-box">
                            <div class="mvc-table-touch-container">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Resource Title</th>
                                            <th>Faculty Member</th>
                                            <th>Course / Semester</th>
                                            <th>Resource File</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($dept_study_materials as $sm) : ?>
                                            <tr>
                                                <td><?php echo esc_html($sm['title']); ?></td>
                                                <td><?php echo esc_html($sm['faculty']); ?></td>
                                                <td><?php echo esc_html(trim($sm['class'] . ' • ' . $sm['sem'], ' •')); ?></td>
                                                <td>
                                                    <?php if (!empty($sm['url'])) : ?>
                                                        <a href="<?php echo esc_url($sm['url']); ?>" target="_blank" rel="noopener">View / Download PDF &darr;</a>
                                                    <?php else : ?>
                                                        <span style="color:#94a3b8; font-size:12px;">File pending</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>

                <!-- 4. DEPARTMENT ACTIVITIES & GALLERY -->
                <section class="mvc-dept-section" id="section-activities">
                    <div class="mvc-pane-head-box">
                        <div>
                            <h2 class="mvc-pane-title-txt">📸 Department Activities &amp; Gallery</h2>
                            <p class="mvc-pane-sub-txt">Academic workshops, student seminars, guest lectures, and photographic documentation for <?php echo esc_html($dept_title); ?></p>
                        </div>
                        <?php if ($has_activities) : ?>
                            <span class="mvc-hero-badge-pill" style="color: var(--mvc-navy-royal); border-color: #cbd5e1; background: #ffffff;">
                                <?php echo esc_html($activities_count); ?> Records
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if ($has_activities) : ?>
                        <div class="mvc-activities-cards-grid">
                            <?php 
                            // 1. Render Department Photo Galleries
                            if (!empty($dept_galleries)) :
                                foreach ($dept_galleries as $gal) :
                                    $gid = $gal->ID;
                                    $g_title = $gal->post_title;
                                    $g_year = get_post_meta($gid, 'gallery_year', true) ?: date('Y', strtotime($gal->post_date));
                                    $g_count = intval(get_post_meta($gid, 'gallery_photo_count', true)) ?: 1;
                                    $g_cover = get_post_meta($gid, 'gallery_cover_url', true);
                                    if (!$g_cover && has_post_thumbnail($gid)) {
                                        $g_cover = get_the_post_thumbnail_url($gid, 'large');
                                    }
                                    if (!$g_cover) {
                                        $g_cover = home_url('/wp-content/themes/astra-child/screenshot.png');
                                    }
                                    $g_desc = get_post_meta($gid, 'gallery_description', true) ?: wp_trim_words($gal->post_content, 22);
                            ?>
                                    <article class="mvc-activity-card">
                                        <div class="mvc-activity-img-box">
                                            <img src="<?php echo esc_url($g_cover); ?>" alt="<?php echo esc_attr($g_title); ?>" class="mvc-activity-thumb" loading="lazy">
                                            <span class="mvc-activity-badge">📸 <?php echo esc_html($g_count); ?> Photos &bull; <?php echo esc_html($g_year); ?></span>
                                        </div>
                                        <div class="mvc-activity-body">
                                            <span class="mvc-activity-meta-tag">🏛️ Photo Archive</span>
                                            <h3 class="mvc-activity-title"><?php echo esc_html($g_title); ?></h3>
                                            <?php if (!empty($g_desc)) : ?>
                                                <p class="mvc-activity-desc"><?php echo esc_html($g_desc); ?></p>
                                            <?php endif; ?>
                                            <a href="<?php echo esc_url(home_url('/photo-gallery/')); ?>" class="mvc-activity-link">
                                                Explore Full Album &rarr;
                                            </a>
                                        </div>
                                    </article>
                            <?php 
                                endforeach;
                            endif;

                            // 2. Render Department Events
                            if ($dept_events_query->have_posts()) :
                                while ($dept_events_query->have_posts()) : $dept_events_query->the_post();
                                    $eid = get_the_ID();
                                    $e_title = get_the_title();
                                    $e_venue = get_post_meta($eid, 'event_venue', true) ?: 'M.V. College Campus';
                                    $e_date = get_post_meta($eid, 'from_date', true) ?: get_the_date('d M Y');
                                    $e_cat = get_post_meta($eid, 'event_category_label', true) ?: 'Academic Seminar';
                                    $e_img = get_the_post_thumbnail_url($eid, 'medium_large') ?: get_post_meta($eid, 'event_image_url', true);
                            ?>
                                    <article class="mvc-activity-card">
                                        <?php if (!empty($e_img)) : ?>
                                            <div class="mvc-activity-img-box">
                                                <img src="<?php echo esc_url($e_img); ?>" alt="<?php echo esc_attr($e_title); ?>" class="mvc-activity-thumb" loading="lazy">
                                                <span class="mvc-activity-badge">🎙️ <?php echo esc_html($e_cat); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <div class="mvc-activity-body">
                                            <span class="mvc-activity-meta-tag">📅 <?php echo esc_html($e_date); ?> &bull; 📍 <?php echo esc_html($e_venue); ?></span>
                                            <h3 class="mvc-activity-title"><a href="<?php the_permalink(); ?>"><?php echo esc_html($e_title); ?></a></h3>
                                            <a href="<?php the_permalink(); ?>" class="mvc-activity-link">
                                                View Event Details &rarr;
                                            </a>
                                        </div>
                                    </article>
                            <?php 
                                endwhile;
                                wp_reset_postdata();
                            endif; 
                            ?>
                        </div>
                    <?php else : ?>
                        <div class="mvc-advisory-note-bar" style="background:#F8FAFC; border-color:#CBD5E1; color:#334155; margin-bottom: 20px;">
                            <span>📸</span>
                            <div style="flex-grow:1;">
                                Departmental photo galleries and activity records for <?php echo esc_html($dept_title); ?> are documented regularly. You can also view all college-wide photo albums in the central media gallery.
                            </div>
                            <a href="<?php echo esc_url(home_url('/photo-gallery/')); ?>" class="mvc-btn-direct-dl" style="white-space:nowrap; background:var(--mvc-navy-royal); margin-left:12px;">
                                Visit Photo Gallery &rarr;
                            </a>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- 7. DEPT NOTICE BOARD -->
                <section class="mvc-dept-section" id="section-notices">
                    <div class="mvc-pane-head-box">
                        <div>
                            <h2 class="mvc-pane-title-txt">📢 Department Notice Board</h2>
                            <p class="mvc-pane-sub-txt">Official departmental notifications, class circulars, and test schedules for <?php echo esc_html($dept_title); ?></p>
                        </div>
                        <?php if ($notices_count > 0) : ?>
                            <span class="mvc-hero-badge-pill" style="color: var(--mvc-navy-royal); border-color: #cbd5e1; background: #ffffff;">
                                <?php echo esc_html($notices_count); ?> Active Circulars
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if ($dept_notices->have_posts()) : ?>
                        <div class="mvc-notices-feed-stack">
                            <?php
                            while ($dept_notices->have_posts()) : $dept_notices->the_post();
                                $raw_d = get_field('date_picker');
                                $disp_d = $format_acf_date($raw_d, get_the_ID());
                                $pdf = get_field('pdf_file');
                                $pdf_url = '';
                                if (is_array($pdf) && !empty($pdf['url'])) $pdf_url = $pdf['url'];
                                elseif (is_numeric($pdf) && (int)$pdf > 0) $pdf_url = wp_get_attachment_url((int)$pdf);
                                elseif (is_string($pdf) && !empty($pdf) && $pdf !== '0') $pdf_url = $pdf;
                                if (empty($pdf_url)) {
                                    $att_id = get_post_meta(get_the_ID(), '_pdf_attachment_id', true);
                                    if ($att_id) $pdf_url = wp_get_attachment_url((int)$att_id);
                                }
                                if (empty($pdf_url)) {
                                    $pdf_url = get_post_meta(get_the_ID(), '_pdf_url', true);
                                }
                                ?>
                                <div class="mvc-notice-feed-row">
                                    <div>
                                        <h3 style="font-size: 15.5px; font-weight: 700; color: var(--mvc-navy-royal); margin: 0 0 6px;">
                                            <?php if ($pdf_url) : ?>
                                                <a href="<?php echo esc_url($pdf_url); ?>" target="_blank" rel="noopener" style="color: inherit; text-decoration: none;">
                                                    <?php the_title(); ?>
                                                </a>
                                            <?php else : ?>
                                                <a href="<?php the_permalink(); ?>" style="color: inherit; text-decoration: none;">
                                                    <?php the_title(); ?>
                                                </a>
                                            <?php endif; ?>
                                        </h3>
                                        <span style="font-size: 12px; color: #64748B;">📅 <?php echo esc_html($disp_d); ?></span>
                                    </div>
                                    <div style="display: flex; gap: 8px;">
                                        <?php if ($pdf_url) : ?>
                                            <a href="<?php echo esc_url($pdf_url); ?>" target="_blank" rel="noopener" class="mvc-btn-direct-dl">
                                                📄 Download PDF &rarr;
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?php the_permalink(); ?>" class="mvc-btn-direct-dl" style="background: var(--mvc-navy-royal);">
                                            Details &rarr;
                                        </a>
                                    </div>
                                </div>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                            ?>
                        </div>
                    <?php else : ?>
                        <div class="mvc-advisory-note-bar" style="background:#F8FAFC; border-color:#CBD5E1; color:#334155; margin-bottom:20px;">
                            <span>ℹ️</span>
                            <div>No exclusive departmental circulars active at present for <?php echo esc_html($dept_title); ?>. Recent institutional notices from the Central Notice Board are displayed below.</div>
                        </div>
                        
                    <?php endif; ?>
                </section>

                <!-- 8. CAMPUS DESK -->
                <section class="mvc-dept-section" id="section-desk">
                    <div class="mvc-pane-head-box">
                        <div>
                            <h2 class="mvc-pane-title-txt">📍 Department Desk &amp; Campus Helpdesk</h2>
                            <p class="mvc-pane-sub-txt">Office hours, campus block location, and student welfare support</p>
                        </div>
                    </div>

                    <div class="mvc-campus-desk-cards">
                        <div class="mvc-campus-card-box">
                            <span style="font-size: 26px;">📍</span>
                            <h4>Departmental Office</h4>
                            <p>Located in the Academic Block at M.V. College campus, welcoming students during official academic working hours.</p>
                            <ul>
                                <li>🕒 <strong>Hours:</strong> <?php echo esc_html(mvc_get_global_setting('office_hours')); ?></li>
                                <li>📍 <strong>Campus:</strong> <?php echo esc_html(mvc_get_global_setting('campus_address')); ?></li>
                                <?php $dynamic_office_email = mvc_get_global_setting('college_email'); ?>
                                <li>✉️ <strong>Office:</strong> <a href="mailto:<?php echo esc_attr($dynamic_office_email); ?>"><?php echo esc_html($dynamic_office_email); ?></a></li>
                            </ul>
                        </div>

                        <?php
                        $desk_uni_name   = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('parent_university', 'Veer Kunwar Singh University (VKSU), Ara') : 'Veer Kunwar Singh University (VKSU), Ara';
                        $desk_exam_url   = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('exam_portal_url', 'https://vksuexams.com/') : 'https://vksuexams.com/';
                        $desk_accred     = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('accreditation_text', 'UGC Recognized') : 'UGC Recognized';
                        $desk_short_name = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('college_short_name', 'M.V. College') : 'M.V. College';
                        ?>
                        <div class="mvc-campus-card-box">
                            <span style="font-size: 26px;">🎓</span>
                            <h4>University &amp; Examinations</h4>
                            <p>Affiliated to <?php echo esc_html($desk_uni_name); ?> for curriculum, semester registrations, and examinations.</p>
                            <ul>
                                <li>🏛️ <strong>Affiliation:</strong> <?php echo esc_html($desk_uni_name . ' • ' . $desk_accred); ?></li>
                                <li>📝 <strong>Portal:</strong> <a href="<?php echo esc_url($desk_exam_url); ?>" target="_blank" rel="noopener">Examination Results Portal &rarr;</a></li>
                                <li>📢 <strong>Notice Board:</strong> <a href="<?php echo esc_url(home_url('/notices/')); ?>">Central Notice Board &rarr;</a></li>
                            </ul>
                        </div>

                        <div class="mvc-campus-card-box">
                            <span style="font-size: 26px;">🛡️</span>
                            <h4>Student Welfare &amp; IQAC</h4>
                            <p>Committed to holistic student support at <?php echo esc_html($desk_short_name); ?>, continuous academic quality improvement, and grievance redressal.</p>
                            <ul>
                                <li>⚖️ <strong>Grievance:</strong> <a href="<?php echo esc_url(home_url('/student-grievance/')); ?>">Grievance Desk &rarr;</a></li>
                                <li>📖 <strong>Library:</strong> <a href="<?php echo esc_url(home_url('/library/')); ?>">Central College Library &rarr;</a></li>
                                <li>💡 <strong>IQAC:</strong> <a href="<?php echo esc_url(home_url('/iqac/')); ?>">Quality Assurance &amp; Advising &rarr;</a></li>
                            </ul>
                        </div>
                    </div>
                </section>

            </div>
        </main>

        <!-- 4. PURE VANILLA JS ANCHOR NAVIGATION CONTROLLER -->
        <script>
        (function() {
            function initUnifiedDeptNav() {
                var navBar = document.getElementById('mvcUnifiedNavBar');
                if (!navBar) return;

                var navLinks = navBar.querySelectorAll('.mvc-nav-tab-btn');
                var sections = document.querySelectorAll('.mvc-dept-section');
                var scrollTrack = document.getElementById('mvcNavScrollTrack');
                var prevBtn = document.getElementById('mvcNavArrowPrev');
                var nextBtn = document.getElementById('mvcNavArrowNext');

                // Dynamic Arrow State Updater
                function updateNavArrowStates() {
                    if (!scrollTrack || !prevBtn || !nextBtn) return;
                    var canScrollLeft = scrollTrack.scrollLeft > 6;
                    var canScrollRight = (scrollTrack.scrollLeft + scrollTrack.clientWidth) < (scrollTrack.scrollWidth - 6);

                    prevBtn.style.opacity = canScrollLeft ? '1' : '0.3';
                    prevBtn.style.pointerEvents = canScrollLeft ? 'auto' : 'none';
                    prevBtn.setAttribute('aria-disabled', !canScrollLeft);

                    nextBtn.style.opacity = canScrollRight ? '1' : '0.3';
                    nextBtn.style.pointerEvents = canScrollRight ? 'auto' : 'none';
                    nextBtn.setAttribute('aria-disabled', !canScrollRight);
                }

                if (prevBtn && scrollTrack) {
                    prevBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        scrollTrack.scrollBy({ left: -220, behavior: 'smooth' });
                    });
                }

                if (nextBtn && scrollTrack) {
                    nextBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        scrollTrack.scrollBy({ left: 220, behavior: 'smooth' });
                    });
                }

                if (scrollTrack) {
                    scrollTrack.addEventListener('scroll', updateNavArrowStates);
                    window.addEventListener('resize', updateNavArrowStates);
                    setTimeout(updateNavArrowStates, 120);
                }

                var isProgrammaticScroll = false;
                var scrollTimeout = null;

                // Smooth scroll to section ONLY on explicit navigation click
                navLinks.forEach(function(link) {
                    link.addEventListener('click', function(e) {
                        var targetId = this.getAttribute('data-target');
                        var targetEl = document.getElementById(targetId);
                        if (!targetEl) return;
                        e.preventDefault();

                        isProgrammaticScroll = true;
                        clearTimeout(scrollTimeout);

                        navLinks.forEach(function(btn) { 
                            btn.classList.remove('active'); 
                            btn.setAttribute('aria-selected', 'false'); 
                        });
                        this.classList.add('active');
                        this.setAttribute('aria-selected', 'true');

                        // Horizontal track centering without window scroll
                        if (scrollTrack) {
                            var btnLeft = this.offsetLeft;
                            var btnWidth = this.offsetWidth;
                            var trackWidth = scrollTrack.offsetWidth;
                            scrollTrack.scrollTo({ left: btnLeft - (trackWidth / 2) + (btnWidth / 2), behavior: 'smooth' });
                        }

                        var navHeight = navBar.offsetHeight || 60;
                        var targetTop = targetEl.getBoundingClientRect().top + window.pageYOffset - navHeight - 15;
                        window.scrollTo({ top: targetTop, behavior: 'smooth' });

                        scrollTimeout = setTimeout(function() {
                            isProgrammaticScroll = false;
                        }, 800);
                    });
                });

                // ScrollSpy: highlight active tab as user scrolls naturally
                function onScrollSpy() {
                    if (isProgrammaticScroll) return;
                    var navHeight = navBar.offsetHeight || 60;
                    var scrollPos = window.pageYOffset + navHeight + 60;
                    var currentSection = null;

                    sections.forEach(function(sec) {
                        var top = sec.offsetTop;
                        var height = sec.offsetHeight;
                        if (scrollPos >= top && scrollPos < (top + height)) {
                            currentSection = sec;
                        }
                    });

                    // If at the very bottom of page, activate last section
                    if ((window.innerHeight + window.pageYOffset) >= (document.documentElement.scrollHeight - 60) && sections.length > 0) {
                        currentSection = sections[sections.length - 1];
                    }

                    if (currentSection) {
                        var tid = currentSection.id.replace('section-', '');
                        var activeBtn = document.getElementById('tab-btn-' + tid);
                        if (activeBtn && !activeBtn.classList.contains('active')) {
                            navLinks.forEach(function(btn) { 
                                btn.classList.remove('active'); 
                                btn.setAttribute('aria-selected', 'false'); 
                            });
                            activeBtn.classList.add('active');
                            activeBtn.setAttribute('aria-selected', 'true');

                            // Horizontal track centering ONLY (never touches window scroll)
                            if (scrollTrack) {
                                var btnLeft = activeBtn.offsetLeft;
                                var btnWidth = activeBtn.offsetWidth;
                                var trackWidth = scrollTrack.offsetWidth;
                                scrollTrack.scrollTo({ left: btnLeft - (trackWidth / 2) + (btnWidth / 2), behavior: 'smooth' });
                            }
                        }
                    }
                }

                window.addEventListener('scroll', onScrollSpy, { passive: true });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initUnifiedDeptNav);
            } else {
                initUnifiedDeptNav();
            }
        })();
        </script>
    </div>

    <?php
    return ob_get_clean();
}

/**
 * Shortcode handler: [mvc_department slug="hindi"] or [mvc_department id="224"]
 */
function mvc_department_shortcode($atts) {
    $a = shortcode_atts(array(
        'slug' => '',
        'id'   => 0
    ), $atts);

    $param = !empty($a['slug']) ? $a['slug'] : (!empty($a['id']) ? intval($a['id']) : null);
    return mvc_render_department_page($param);
}
add_shortcode('mvc_department', 'mvc_department_shortcode');
