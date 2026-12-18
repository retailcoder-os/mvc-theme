<?php
/**
 * Institutional & Campus Data Configuration Hub
 *
 * Central REST-backed configuration manager for Student Zone tables, Academic Calendar
 * monthly matrix, Library & e-Resources, University Administration leadership,
 * Principal Succession List, About clauses, and Campus Facility/Activity rosters.
 *
 * @package MVC_College
 */

if (!defined('ABSPATH')) {
    exit;
}

function mvc_inst_hub_page_id($slug, $fallback_id) {
    $page = get_page_by_path($slug, OBJECT, 'page');
    if ($page && !empty($page->ID)) {
        return (int) $page->ID;
    }
    return (int) $fallback_id;
}

function mvc_get_default_enrollment_records() {
    return array(
        array('session' => '2023-2027', 'level' => 'FYUGP Semester I-II', 'male' => '648', 'female' => '512', 'gen' => '232', 'bc1' => '310', 'bc2' => '348', 'sc' => '214', 'st' => '18', 'minority' => '38', 'total' => '1,160'),
        array('session' => '2022-2025', 'level' => 'UG Degree (CBCS)',    'male' => '592', 'female' => '488', 'gen' => '218', 'bc1' => '294', 'bc2' => '328', 'sc' => '196', 'st' => '14', 'minority' => '30', 'total' => '1,080'),
        array('session' => '2023-2025', 'level' => 'Postgraduate (M.A.)', 'male' => '142', 'female' => '168', 'gen' => '62',  'bc1' => '84',  'bc2' => '98',  'sc' => '54',  'st' => '4',  'minority' => '8',  'total' => '310'),
    );
}

function mvc_get_default_holiday_schedule() {
    return array(
        array('occasion' => 'नव वर्ष (New Year’s Day)',                                                                        'days' => 1, 'date' => '01 जनवरी (01 January)',                         'day_of_week' => 'शुक्रवार (Friday)'),
        array('occasion' => 'मकर संक्रांति / गुरु गोविन्द सिंह जन्म दिवस (Makar Sankranti / Guru Gobind Singh Jayanti)',       'days' => 1, 'date' => '15 जनवरी (15 January)',                         'day_of_week' => 'शुक्रवार (Friday)'),
        array('occasion' => 'कर्पूरी ठाकुर जयंती / शब-ए-बारात* (Karpoori Thakur Jayanti / Shab-e-Barat*)',                     'days' => 1, 'date' => '24 जनवरी (24 January)',                         'day_of_week' => 'रविवार (Sunday)'),
        array('occasion' => 'गणतंत्र दिवस (Republic Day)',                                                                      'days' => 1, 'date' => '26 जनवरी (26 January)',                         'day_of_week' => 'मंगलवार (Tuesday)'),
        array('occasion' => 'बसंत पंचमी (Basant Panchami)',                                                                     'days' => 1, 'date' => '11 फरवरी (11 February)',                        'day_of_week' => 'गुरुवार (Thursday)'),
        array('occasion' => 'संत रविदास जयंती (Sant Ravidas Jayanti)',                                                         'days' => 1, 'date' => '20 फरवरी (20 February)',                        'day_of_week' => 'शनिवार (Saturday)'),
        array('occasion' => 'महाशिवरात्रि (Maha Shivratri)',                                                                    'days' => 1, 'date' => '06 मार्च (06 March)',                           'day_of_week' => 'शनिवार (Saturday)'),
        array('occasion' => 'ईद-उल-फित्र (ईद)* (Eid-ul-Fitr / Eid*)',                                                          'days' => 2, 'date' => '10 मार्च*, 11 मार्च* (10 March*, 11 March*)',   'day_of_week' => 'बुधवार* एवं गुरुवार* (Wednesday* & Thursday*)'),
        array('occasion' => 'बिहार दिवस / होलिकादहन / होली (Bihar Diwas / Holika Dahan / Holi)',                               'days' => 3, 'date' => '22 मार्च से 24 मार्च (22 March to 24 March)',    'day_of_week' => 'सोमवार से बुधवार (Monday to Wednesday)'),
        array('occasion' => 'गुड फ्राइडे (Good Friday)',                                                                        'days' => 1, 'date' => '26 मार्च (26 March)',                           'day_of_week' => 'शुक्रवार (Friday)'),
        array('occasion' => 'सम्राट अशोक अष्टमी / डॉ. भीमराव अम्बेडकर जयंती (Samrat Ashok Ashtami / Dr. B.R. Ambedkar Jayanti)', 'days' => 1, 'date' => '14 अप्रैल (14 April)',                          'day_of_week' => 'बुधवार (Wednesday)'),
        array('occasion' => 'राम नवमी (Ram Navami)',                                                                            'days' => 1, 'date' => '15 अप्रैल (15 April)',                          'day_of_week' => 'गुरुवार (Thursday)'),
        array('occasion' => 'महावीर जयंती (Mahavir Jayanti)',                                                                   'days' => 1, 'date' => '19 अप्रैल (19 April)',                          'day_of_week' => 'सोमवार (Monday)'),
        array('occasion' => 'वीर कुंवर सिंह जयंती (Veer Kunwar Singh Jayanti)',                                                 'days' => 1, 'date' => '23 अप्रैल (23 April)',                          'day_of_week' => 'शुक्रवार (Friday)'),
        array('occasion' => 'मई दिवस / श्रम दिवस (May Day / Labour Day)',                                                       'days' => 1, 'date' => '01 मई (01 May)',                                'day_of_week' => 'शनिवार (Saturday)'),
        array('occasion' => 'जानकी नवमी (Janaki Navami)',                                                                       'days' => 1, 'date' => '14 मई (14 May)',                                'day_of_week' => 'शुक्रवार (Friday)'),
        array('occasion' => 'ईद-उल-जोहा (बकरीद)* (Eid-ul-Zuha / Bakrid*)',                                                      'days' => 2, 'date' => '17 मई*, 18 मई* (17 May*, 18 May*)',             'day_of_week' => 'सोमवार एवं मंगलवार (Monday & Tuesday)'),
        array('occasion' => 'बुद्ध पूर्णिमा (Buddha Purnima)',                                                                  'days' => 1, 'date' => '20 मई (20 May)',                                'day_of_week' => 'गुरुवार (Thursday)'),
        array('occasion' => 'मुहर्रम (यौम-ए-आशूरा)* (Muharram / Youm-e-Ashura*)',                                              'days' => 2, 'date' => '16 जून*, 17 जून* (16 June*, 17 June*)',         'day_of_week' => 'बुधवार* एवं गुरुवार* (Wednesday* & Thursday*)'),
        array('occasion' => 'कबीर जयंती (Kabir Jayanti)',                                                                       'days' => 1, 'date' => '18 जून (18 June)',                              'day_of_week' => 'शुक्रवार (Friday)'),
        array('occasion' => 'चेहल्लुम* (Chehallum*)',                                                                           'days' => 1, 'date' => '25 जुलाई* (25 July*)',                          'day_of_week' => 'रविवार* (Sunday*)'),
        array('occasion' => 'स्वतंत्रता दिवस / हजरत मोहम्मद साहब का जन्म दिवस* (Independence Day / Eid-e-Milad*)',               'days' => 1, 'date' => '15 अगस्त (15 August)',                          'day_of_week' => 'रविवार (Sunday)'),
        array('occasion' => 'अंतिम श्रावणी सोमवार (Final Shravani Somwar)',                                                     'days' => 1, 'date' => '16 अगस्त (16 August)',                          'day_of_week' => 'सोमवार (Monday)'),
        array('occasion' => 'रक्षाबंधन (Raksha Bandhan)',                                                                       'days' => 1, 'date' => '17 अगस्त (17 August)',                          'day_of_week' => 'मंगलवार (Tuesday)'),
        array('occasion' => 'श्री कृष्ण जन्माष्टमी (Shri Krishna Janmashtami)',                                                 'days' => 1, 'date' => '25 अगस्त (25 August)',                          'day_of_week' => 'बुधवार (Wednesday)'),
        array('occasion' => 'अनन्त चतुर्दशी (Anant Chaturdashi)',                                                               'days' => 1, 'date' => '14 सितम्बर (14 September)',                     'day_of_week' => 'मंगलवार (Tuesday)'),
        array('occasion' => 'विश्वकर्मा पूजा (Vishwakarma Puja)',                                                               'days' => 1, 'date' => '17 सितम्बर (17 September)',                     'day_of_week' => 'शुक्रवार (Friday)'),
        array('occasion' => 'दुर्गा पूजा कलश स्थापना (Durga Puja Kalash Sthapana)',                                             'days' => 1, 'date' => '01 अक्टूबर (01 October)',                       'day_of_week' => 'शुक्रवार (Friday)'),
        array('occasion' => 'महात्मा गांधी जयंती (Mahatma Gandhi Jayanti)',                                                     'days' => 1, 'date' => '02 अक्टूबर (02 October)',                       'day_of_week' => 'शनिवार (Saturday)'),
        array('occasion' => 'दुर्गा पूजा / जय प्रकाश नारायण जयंती (Durga Puja / Jayaprakash Narayan Jayanti)',                 'days' => 6, 'date' => '06 अक्टूबर से 11 अक्टूबर (06 Oct to 11 Oct)',   'day_of_week' => 'बुधवार से सोमवार (Wednesday to Monday)'),
        array('occasion' => 'श्री कृष्ण सिंह जयंती (Shri Krishna Singh Jayanti)',                                               'days' => 1, 'date' => '21 अक्टूबर (21 October)',                       'day_of_week' => 'गुरुवार (Thursday)'),
        array('occasion' => 'दीपावली / चित्रगुप्त पूजा / भाईदूज / छठ पूजा (Deepawali / Chitragupta Puja / Bhai Dooj / Chhath Puja)', 'days' => 9, 'date' => '28 अक्टूबर से 05 नवम्बर (28 Oct to 05 Nov)', 'day_of_week' => 'गुरुवार से शुक्रवार (Thursday to Friday)'),
        array('occasion' => 'गुरु नानक जयंती / कार्तिक पूर्णिमा (Guru Nanak Jayanti / Kartik Purnima)',                         'days' => 1, 'date' => '14 नवम्बर (14 November)',                       'day_of_week' => 'रविवार (Sunday)'),
        array('occasion' => 'डॉ. राजेन्द्र प्रसाद जयंती (Dr. Rajendra Prasad Jayanti)',                                         'days' => 1, 'date' => '03 दिसम्बर (03 December)',                      'day_of_week' => 'शुक्रवार (Friday)'),
        array('occasion' => 'क्रिसमस दिवस (Christmas Day)',                                                                     'days' => 1, 'date' => '25 दिसम्बर (25 December)',                      'day_of_week' => 'शनिवार (Saturday)'),
        array('occasion' => 'शीतकालीन अवकाश (Winter Vacation)',                                                                 'days' => 6, 'date' => '26 दिसम्बर से 31 दिसम्बर (26 Dec to 31 Dec)',   'day_of_week' => 'रविवार से शुक्रवार (Sunday to Friday)'),
    );
}

function mvc_get_default_holiday_calendar_meta() {
    return array(
        'authority'              => '',
        'title'                  => 'वार्षिक अवकाश तालिका — 2027 (Institutional Holiday Calendar 2027)',
        'subtitle'               => 'महाविद्यालय में लागू वर्ष 2027 हेतु राजभवन, बिहार एवं वीर कुंवर सिंह विश्वविद्यालय, आरा द्वारा अनुमोदित पर्व, अवसर, अवकाश के दिनों की संख्या, प्रारंभिक कलैण्डर के अनुसार तिथि एवं सप्ताह के दिनों की आधिकारिक तालिका:',
        'total_excl_sundays'     => 52,
        'summer_vacation_days'   => 30,
        'summer_vacation_period' => '27 मई से 25 जून तक (27 May to 25 June)',
        'footnote'               => '* चाँद दिखाई देने के अनुसार मुस्लिम त्योहारों के अवकाश की तिथि में परिवर्तन हो सकता है। (Dates of Muslim festivals marked with an asterisk * are subject to moon sighting.)',
    );
}

function mvc_normalize_holiday_rows($rows) {
    $clean = array();
    foreach ((array) $rows as $r) {
        if (!is_array($r)) {
            continue;
        }
        $occasion = sanitize_text_field((string) ($r['occasion'] ?? ''));
        if ($occasion === '') {
            continue;
        }
        $days = isset($r['days']) && is_numeric($r['days']) ? max(1, (int) $r['days']) : 1;
        $date = sanitize_text_field((string) ($r['date'] ?? ($r['period'] ?? '')));
        $dow  = sanitize_text_field((string) ($r['day_of_week'] ?? ($r['nature'] ?? '')));
        $clean[] = array(
            'occasion'    => $occasion,
            'days'        => $days,
            'date'        => $date,
            'day_of_week' => $dow,
        );
    }
    return $clean;
}

function mvc_get_holiday_calendar_meta($post_id = 0) {
    if ($post_id <= 0) {
        $post_id = mvc_inst_hub_page_id('holiday-calendar', 280);
    }
    $defaults = mvc_get_default_holiday_calendar_meta();
    $saved = $post_id > 0 ? get_post_meta($post_id, 'mvc_holiday_calendar_meta', true) : array();
    if (!is_array($saved)) {
        $saved = array();
    }
    return wp_parse_args($saved, $defaults);
}

function mvc_get_default_monthly_calendar_matrix() {
    return array(
        array('month' => 'July',      'cal_days' => 31, 'sundays_holidays' => 6,  'teaching_days' => 25, 'progress' => 100, 'primary_activity' => 'Admissions, Orientations & Commencement of Classes'),
        array('month' => 'August',    'cal_days' => 31, 'sundays_holidays' => 7,  'teaching_days' => 24, 'progress' => 96,  'primary_activity' => 'Regular Theory Lectures, NSS/NCC Enrolment & Independence Day'),
        array('month' => 'September', 'cal_days' => 30, 'sundays_holidays' => 6,  'teaching_days' => 24, 'progress' => 96,  'primary_activity' => 'Continuous Internal Assessment (CIA-I) & Subject Assignments'),
        array('month' => 'October',   'cal_days' => 31, 'sundays_holidays' => 12, 'teaching_days' => 19, 'progress' => 76,  'primary_activity' => 'Durga Puja Recess, Remedial Lectures & Departmental Seminars'),
        array('month' => 'November',  'cal_days' => 30, 'sundays_holidays' => 9,  'teaching_days' => 21, 'progress' => 84,  'primary_activity' => 'Diwali/Chhath Recess, Science Practical Labs & CIA-II'),
        array('month' => 'December',  'cal_days' => 31, 'sundays_holidays' => 8,  'teaching_days' => 23, 'progress' => 92,  'primary_activity' => 'Odd Semester Final University Theory & Practical Exams'),
        array('month' => 'January',   'cal_days' => 31, 'sundays_holidays' => 7,  'teaching_days' => 24, 'progress' => 96,  'primary_activity' => 'Even Semester Resumption, Republic Day Celebrations'),
        array('month' => 'February',  'cal_days' => 28, 'sundays_holidays' => 5,  'teaching_days' => 23, 'progress' => 92,  'primary_activity' => 'Annual Athletics, Inter-Department Sports & Science Day'),
        array('month' => 'March',     'cal_days' => 31, 'sundays_holidays' => 9,  'teaching_days' => 22, 'progress' => 88,  'primary_activity' => 'Holi Break, CIA-I Assessments & Mid-Term Lab Submissions'),
        array('month' => 'April',     'cal_days' => 30, 'sundays_holidays' => 7,  'teaching_days' => 23, 'progress' => 92,  'primary_activity' => 'Syllabus Completion Verification, CIA-II & Study Leave'),
        array('month' => 'May',       'cal_days' => 31, 'sundays_holidays' => 6,  'teaching_days' => 25, 'progress' => 100, 'primary_activity' => 'Even Semester Final University Theory & Practical Exams'),
        array('month' => 'June',      'cal_days' => 30, 'sundays_holidays' => 30, 'teaching_days' => 0,  'progress' => 0,   'primary_activity' => 'Summer Vacation, Faculty Development Programs (FDP) & Planning'),
    );
}

function mvc_get_default_library_stats() {
    return array(
        array('num' => '15,000+',   'label' => 'Print Volumes & Titles',    'desc' => 'Textbooks, reference books, and rare regional chronicles.'),
        array('num' => '6,000+',    'label' => 'PR Reviewed e-Journals',    'desc' => 'National and international titles via INFLIBNET N-LIST.'),
        array('num' => '1,99,500+', 'label' => 'Full-Text e-Books',         'desc' => 'Digital scholarly textbooks across Arts, Science & Commerce.'),
        array('num' => '150+',      'label' => 'Reading Hall Capacity',     'desc' => 'Quiet study carrels, faculty zone, and digital terminal desks.'),
    );
}

function mvc_get_default_e_resources_data() {
    $resources = array(
        array('title' => 'SWAYAM Online Courses', 'desc' => 'Study Webs of Active-Learning for Young Aspiring Minds. 2,000+ interactive courses with college credit transfer by Ministry of Education, Govt. of India.', 'sponsor' => 'Ministry of Education (MoE), GoI', 'url' => 'https://swayam.gov.in/', 'badge' => 'Credit Transfer MOOCs', 'icon' => '🎓'),
        array('title' => 'e-PG Pathshala', 'desc' => 'Curriculum-based, interactive e-content for 70+ postgraduate subjects across Humanities, Social Sciences, Natural Sciences, and Languages.', 'sponsor' => 'UGC & INFLIBNET Centre', 'url' => 'https://epgp.inflibnet.ac.in/', 'badge' => 'PG Digital Curricula', 'icon' => '📚'),
        array('title' => 'e-ShodhSindhu', 'desc' => 'Consortium for Higher Education Electronic Resources offering current and archival access to 10,000+ PR Reviewed e-journals and citation databases.', 'sponsor' => 'MoE & INFLIBNET', 'url' => 'https://ess.inflibnet.ac.in/index.php', 'badge' => 'Scholarly e-Journals', 'icon' => '🔬'),
        array('title' => 'Shodhganga (Indian Theses Repository)', 'desc' => 'National digital repository of 5,00,000+ full-text Ph.D. theses and research dissertations submitted to accredited Indian universities.', 'sponsor' => 'INFLIBNET Centre', 'url' => 'https://shodhganga.inflibnet.ac.in/', 'badge' => 'Doctoral Theses', 'icon' => '📜'),
        array('title' => 'Shodh Shuddhi (Plagiarism Detection)', 'desc' => 'Academic integrity software service providing access to Turnitin/Ouriginal to facilitate authentic, plagiarism-free research publications.', 'sponsor' => 'INFLIBNET Centre / UGC', 'url' => 'https://shodhshuddhi.inflibnet.ac.in/', 'badge' => 'Research Integrity', 'icon' => '🛡️'),
        array('title' => 'Vidwan Database', 'desc' => 'Premier database of profiles of scientists, researchers, and faculty members in top academic and research institutions across India.', 'sponsor' => 'INFLIBNET Centre', 'url' => 'https://vidwan.inflibnet.ac.in/', 'badge' => 'Faculty Profiles', 'icon' => '👨‍🏫'),
        array('title' => 'Saksham (UGC Portal)', 'desc' => 'Centralized digital portal for gender sensitization, women empowerment, safety, and grievance monitoring on college campuses.', 'sponsor' => 'University Grants Commission (UGC)', 'url' => 'https://saksham.ugc.ac.in/Home', 'badge' => 'Women Safety & Equality', 'icon' => '⚖️'),
        array('title' => 'National Digital Library of India (NDLI)', 'desc' => 'Multilingual virtual repository containing 7+ crore educational assets including textbooks, articles, audios, and video lectures developed by IIT Kharagpur.', 'sponsor' => 'Ministry of Education & IIT KGP', 'url' => 'https://ndl.iitkgp.ac.in/', 'badge' => '7+ Crore Digital Assets', 'icon' => '🌐'),
        array('title' => 'e-Adhyayan (e-Books for PG)', 'desc' => '700+ curated electronic books mapped directly to postgraduate university curricula under the e-PG Pathshala digital initiative.', 'sponsor' => 'INFLIBNET Centre', 'url' => 'https://ebooks.inflibnet.ac.in/eadhyayan/', 'badge' => '700+ PG e-Books', 'icon' => '📖'),
        array('title' => 'INFLIBNET N-LIST Consortium', 'desc' => 'College consortium access to 6,000+ electronic journals and 1,99,500+ electronic books for degree colleges.', 'sponsor' => 'UGC-INFONET', 'url' => 'https://nlist.inflibnet.ac.in/', 'badge' => 'Degree College Portal', 'icon' => '🏛️'),
    );
    $open_access = array(
        array('title' => 'DOAJ (Directory of Open Access Journals)', 'desc' => 'Over 19,000 PR Reviewed journals across all academic disciplines.', 'url' => 'https://doaj.org/', 'color' => 'var(--mvc-navy)'),
        array('title' => 'arXiv.org (Cornell University)', 'desc' => '2+ million scholarly preprints in Physics, Mathematics, and Computer Science.', 'url' => 'https://arxiv.org/', 'color' => 'var(--mvc-maroon)'),
        array('title' => 'Project Gutenberg', 'desc' => '70,000+ free digital eBooks of world classic literature and philosophy.', 'url' => 'https://www.gutenberg.org/', 'color' => '#96720d'),
        array('title' => 'MIT OpenCourseWare (OCW)', 'desc' => 'Open digital publication of virtually all MIT course content and video lectures.', 'url' => 'https://ocw.mit.edu/', 'color' => 'var(--mvc-navy)'),
    );
    return array('resources' => $resources, 'open_access' => $open_access);
}

function mvc_get_default_vksu_officers() {
    $site_url = home_url();
    return array(
        array('name' => 'Prof. Dr. Ram Krishna Thakur',       'designation' => 'Registrar',                              'img' => $site_url . '/wp-content/uploads/vksu/registrar.jpg'),
        array('name' => 'Sri Arun Prasad Sriwastava',         'designation' => 'Financial Adviser',                      'img' => $site_url . '/wp-content/uploads/vksu/favksu.jpg'),
        array('name' => 'Shri Shailesh Kumar Singh',          'designation' => 'Finance Officer',                        'img' => $site_url . '/wp-content/uploads/vksu/fovksu.jpg'),
        array('name' => 'Dr. Lal Babu Singh',                 'designation' => 'Controller of Examinations',             'img' => $site_url . '/wp-content/uploads/vksu/lalbabu.jpeg'),
        array('name' => 'Dr. Rakesh Kumar Ranjan',            'designation' => 'Proctor',                                'img' => ''),
        array('name' => 'Prof. (Dr.) Narendra Pratap Palit',  'designation' => 'CCDC',                                   'img' => $site_url . '/wp-content/uploads/vksu/ccdc.jpeg'),
        array('name' => 'Dr. Anil Kumar Sinha',               'designation' => 'Nodal Officer, National Knowledge Network (NKN)', 'img' => $site_url . '/wp-content/uploads/vksu/nkn.jpg'),
        array('name' => 'Dr. Shambhu Sharam Sharma',          'designation' => 'Inspector of Colleges (Arts & Commerce)', 'img' => ''),
        array('name' => 'Shri Navneet singh',                 'designation' => 'Assistant Registrar',                    'img' => ''),
        array('name' => 'Md.Wakaru Zama',                     'designation' => 'Nodal Officer (Kanya Utthan)',           'img' => ''),
        array('name' => 'Dr. Anuj Rajak',                     'designation' => 'Public Information Officer',             'img' => $site_url . '/wp-content/uploads/vksu/pio.jpeg'),
        array('name' => 'Dr. Sadhna Rawat',                   'designation' => 'Co-ordinator, N.S.S.',                   'img' => ''),
        array('name' => 'Dr. Om Prakash Dubey',               'designation' => 'Nodal Officer (GeM Portal)',             'img' => ''),
        array('name' => 'Dr. Rakesh Kumar Ranjan',            'designation' => 'Director of MCA Department',             'img' => ''),
        array('name' => 'Dr. Anuj Rajak',                     'designation' => 'Liason Officer (Reservation)',           'img' => ''),
        array('name' => 'Sri Vijay Raj Kumawat',              'designation' => 'Nodal (NAD)',                            'img' => ''),
        array('name' => 'Dr. Sadhu Sharan Pandey',            'designation' => 'University Doctor',                      'img' => ''),
        array('name' => 'Sri Vivekanand Pathak',              'designation' => 'Legal Advisor',                          'img' => ''),
        array('name' => 'Dr. M.K. Pandey',                    'designation' => 'Legal Advisor',                          'img' => ''),
    );
}

function mvc_get_default_admission_reservation() {
    return array(
        array('category' => 'Scheduled Caste (SC)',                             'percentage' => '16%',             'document' => 'Caste Certificate issued by Revenue Officer / SDO / DM (Bihar)'),
        array('category' => 'Scheduled Tribe (ST)',                             'percentage' => '1%',              'document' => 'Caste Certificate issued by competent Bihar Revenue Authority'),
        array('category' => 'Extremely Backward Class (EBC / BC-I)',            'percentage' => '18%',             'document' => 'Non-Creamy Layer (NCL) Certificate issued in current financial year'),
        array('category' => 'Backward Class (BC / BC-II)',                      'percentage' => '12%',             'document' => 'Non-Creamy Layer (NCL) Certificate issued in current financial year'),
        array('category' => 'Women of Backward Classes (WBC)',                  'percentage' => '3%',              'document' => 'Caste and Domicile Certificate issued by Revenue Authority'),
        array('category' => 'Economically Weaker Section (EWS)',                'percentage' => '10%',             'document' => 'Income & Asset Certificate for EWS issued by competent authority'),
        array('category' => 'Divyangjan / Persons with Disabilities (PwD)',     'percentage' => '4% (Horizontal)', 'document' => 'Disability Certificate (>=40%) from District Medical Board'),
    );
}

function mvc_get_default_admission_steps() {
    $uni_url = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('parent_university_url', 'https://vksu.ac.in/') : 'https://vksu.ac.in/';
    $uni_host = wp_parse_url($uni_url, PHP_URL_HOST) ?: 'vksu.ac.in';
    return array(
        array('title' => 'Step 1: Centralized University Registration',     'description' => 'Visit the official university online portal (' . $uni_host . ') during the active admission cycle. Register with candidate details, select Maharshi Vishwamitra Mahavidyalaya (M.V. College, Buxar) as your preferred constituent college, and choose Major (MJC) subjects.', 'accent' => 'navy'),
        array('title' => 'Step 2: Merit List & College Allotment',          'description' => 'University publishes cutoff merit lists based on Intermediate (+2) marks and reservation quotas. Download the Provisional Allotment Letter allotted to M.V. College, Buxar.', 'accent' => 'maroon'),
        array('title' => 'Step 3: Document Verification & Fee Deposit',     'description' => 'Report in person to the M.V. College Admission Desk with original documents and photocopies. Complete online tuition fee payment and obtain official admission receipt and college identity card.', 'accent' => 'gold'),
    );
}

function mvc_get_default_admission_checklist() {
    return array(
        'Class 10th / Matriculation Marksheet & Passing Certificate (DOB proof).',
        'Class 12th / Intermediate (+2) Marksheet, Admit Card & Passing Certificate.',
        'Original College Leaving Certificate (CLC) / School Leaving Certificate (SLC).',
        'Original Migration Certificate (for students coming from boards other than Bihar School Examination Board).',
        'Valid Caste / Category / EWS / Disability Certificate issued by competent Bihar Revenue Authority.',
        'Four (4) recent colored passport-size photographs.',
        'Copy of online VKSU Allotment Letter and Application Form printout.',
    );
}

function mvc_get_default_result_cards() {
    $exam_url = function_exists('mvc_get_global_setting') ? mvc_get_global_setting('exam_portal_url', 'https://vksuexams.com/') : 'https://vksuexams.com/';
    return array(
        array(
            'badge'       => 'Central Portal',
            'title'       => 'VKSU Online Results Portal',
            'description' => 'Access published degree marks, provisional marksheets, semester credit point averages (SGPA / CGPA), and rank lists directly with your Roll Number.',
            'cta_label'   => 'Access VKSU Results Portal',
            'cta_url'     => $exam_url,
            'style'       => 'navy',
        ),
        array(
            'badge'       => 'Institutional Desk',
            'title'       => 'Marksheet Scrutiny & Grievances',
            'description' => 'If you observe discrepancies in theory marks, Continuous Internal Assessment (CIA) records, or practical awards, submit an official application via the College Examination Cell.',
            'cta_label'   => 'Grievance Cell Details',
            'cta_url'     => '/student-grievance/',
            'style'       => 'light',
        ),
        array(
            'badge'       => 'Official Notice',
            'title'       => 'Original Degree & Migration Certificates',
            'description' => 'Original degree certificates and migration records are issued following formal clearance by the college office. Students must carry their original admit card and final consolidated marksheet during collection.',
            'cta_label'   => '',
            'cta_url'     => '',
            'style'       => 'notice',
        ),
    );
}

function mvc_get_default_360_stakeholders() {
    return array(
        array('icon' => '🎓', 'title' => 'Current Students',     'description' => 'Curriculum delivery, teacher punctuality, lab facilities & exams.',  'color' => 'navy'),
        array('icon' => '👨‍🏫', 'title' => 'Faculty Members',      'description' => 'Syllabus autonomy, academic freedom, ICT resources & library.',     'color' => 'maroon'),
        array('icon' => '🤝', 'title' => 'Alumni Association',   'description' => 'Curricular relevance, industry readiness, ethics & placement.',     'color' => 'navy'),
        array('icon' => '👪', 'title' => 'Parents & Guardians',  'description' => 'Discipline, security, personal growth & overall transformation.',   'color' => 'gold'),
    );
}

function mvc_get_default_feedback_atr() {
    return array(
        array('year' => '2023-2024', 'feedback' => 'Students requested greater availability of competitive examination reference books and digital journals in the Central Library.', 'action' => 'Library Committee procured 1,200+ new reference textbooks, registered for INFLIBNET N-LIST e-consortium, and set up 10 dedicated computer terminals with high-speed Wi-Fi.', 'status' => 'Implemented ✓'),
        array('year' => '2023-2024', 'feedback' => 'Science scholars highlighted the requirement of modern spectrophotometers and advanced apparatus for B.Sc. Chemistry & Physics practicals.', 'action' => 'State Govt. and college lab development funds were sanctioned to upgrade Science Laboratories with standardized analytical equipment.', 'status' => 'Implemented ✓'),
        array('year' => '2022-2023', 'feedback' => 'Parents emphasized the need for clean drinking water facilities across all campus wings and improved sanitation facilities for female students.', 'action' => 'Commercial RO water purification plants installed on ground and first floors. Separate Girls Common Room renovated with modern sanitary vending facilities.', 'status' => 'Implemented ✓'),
        array('year' => '2022-2023', 'feedback' => 'Alumni recommended initiating dedicated career counseling workshops and competitive exam guidance classes.', 'action' => 'Career and Counseling Cell initiated weekly weekend coaching for UGC-NET, BPSC, and Banking examinations under faculty mentorship.', 'status' => 'Active & Ongoing ✓'),
    );
}

function mvc_get_default_alumni_objectives() {
    return array(
        array('title' => 'Alumni-Student Mentorship', 'description' => 'Distinguished alumni conduct masterclasses, mock interviews, and career counseling sessions for final-year undergraduate and postgraduate scholars.', 'accent' => 'navy'),
        array('title' => 'Scholarship & Book Bank',   'description' => 'Supporting meritorious economically underprivileged students through alumni-sponsored textbook donations, awards, and laboratory equipment funding.', 'accent' => 'maroon'),
        array('title' => 'Annual Alumni Reunion',     'description' => 'Providing a platform to revisit classrooms, reconnect with teachers, and actively contribute to the ongoing modernization of the college.', 'accent' => 'gold'),
    );
}

function mvc_get_default_grievance_highlights() {
    $sla_days = function_exists('mvc_get_global_setting') ? absint(mvc_get_global_setting('grievance_sla_days', 15)) : 15;
    if ($sla_days <= 0) {
        $sla_days = 15;
    }
    return array(
        array('title' => 'Confidential Inquiry',          'description' => 'Every submission is assigned a unique reference ticket and reviewed maintaining strict applicant confidentiality and zero victimization.', 'accent' => 'navy'),
        array('title' => 'Mandatory Resolution Timeline', 'description' => sprintf('The Committee is statutorily mandated to deliberate and communicate resolution findings to the student within %d working days.', $sla_days), 'accent' => 'maroon'),
        array('title' => 'Appellate Authority',           'description' => 'If not satisfied with internal cell resolution, students can appeal to the Institutional Ombudsman appointed by Veer Kunwar Singh University.', 'accent' => 'gold'),
    );
}

function mvc_get_campus_lists_catalog() {
    return array(
        'ec_facilities' => array(
            'label'   => 'Campus Facilities Roster (/facility/)',
            'page'    => array('slug' => 'facility', 'id' => 286),
            'key'     => 'ec_facilities_data',
            'mode'    => 'object_rows',
            'fields'  => array('sr_no', 'name', 'quantity', 'category', 'icon'),
            'getter'  => 'mvc_get_ec_facilities_data',
        ),
        'ec_nss' => array(
            'label'   => 'NSS Activities & Gallery (/nss/)',
            'page'    => array('slug' => 'nss', 'id' => 288),
            'key'     => 'ec_nss_data',
            'mode'    => 'object_rows',
            'fields'  => array('src', 'caption', 'date'),
            'getter'  => 'mvc_get_ec_nss_data',
        ),
        'ec_ncc' => array(
            'label'   => 'NCC Activities & Gallery (/ncc/)',
            'page'    => array('slug' => 'ncc', 'id' => 289),
            'key'     => 'ec_ncc_data',
            'mode'    => 'object_rows',
            'fields'  => array('src', 'caption', 'date'),
            'getter'  => 'mvc_get_ec_ncc_data',
        ),
        'ec_sports' => array(
            'label'   => 'Sports & Athletics Gallery (/sports/)',
            'page'    => array('slug' => 'sports', 'id' => 290),
            'key'     => 'ec_sports_data',
            'mode'    => 'object_rows',
            'fields'  => array('src', 'caption', 'date'),
            'getter'  => 'mvc_get_ec_sports_data',
        ),
        'ec_cultural' => array(
            'label'   => 'Cultural Activities Gallery (/cultural-activities/)',
            'page'    => array('slug' => 'cultural-activities', 'id' => 291),
            'key'     => 'ec_cultural_data',
            'mode'    => 'object_rows',
            'fields'  => array('src', 'caption', 'date'),
            'getter'  => 'mvc_get_ec_cultural_data',
        ),
        'ec_media' => array(
            'label'   => 'Press Archive Highlights (/media/)',
            'page'    => array('slug' => 'media', 'id' => 287),
            'key'     => 'ec_media_data',
            'mode'    => 'object_rows',
            'fields'  => array('src', 'caption', 'date'),
            'getter'  => 'mvc_get_ec_media_data',
        ),
        'code_student' => array(
            'label'   => 'Code of Conduct — Students (/code-of-conduct/)',
            'page'    => array('slug' => 'code-of-conduct', 'id' => 251),
            'key'     => 'code_conduct_student_points',
            'mode'    => 'string_list',
            'fields'  => array('text'),
            'default' => array(
                'Students should uphold the dignity of the college through their conduct both on and off campus.',
                'Whistling, shouting, or creating disturbances in the campus is not tolerated.',
                'Harassment, threats, or causing physical harm to anyone is strictly prohibited.',
                'Theft or damage to college or personal property is a punishable offense.',
                'Providing false information to any college authority or staff member is unacceptable.',
                'Forgery or misuse of any college document or identification is prohibited.',
                'Ragging in any form is banned and punishable under law.',
                'Malpractices in examinations will attract penalties such as fines, cancellation, or expulsion.',
                'Sexual misconduct of any kind will be dealt with seriously under legal provisions.',
                'Organizing events, meetings, or collecting funds without prior approval from the Principal is prohibited.',
                'Organizing birthday celebrations within the campus is strictly not allowed.',
            ),
        ),
        'code_teacher' => array(
            'label'   => 'Code of Conduct — Teachers (/code-of-conduct/)',
            'page'    => array('slug' => 'code-of-conduct', 'id' => 251),
            'key'     => 'code_conduct_teacher_points',
            'mode'    => 'string_list',
            'fields'  => array('text'),
            'default' => array(
                'A teacher shall carry out the legitimate academic and administrative decisions taken by the authorities of the University pertaining to his/her sphere of responsibility/duties.',
                'A teacher shall not discriminate against a student on political grounds or arbitrary/personal nature.',
                'A teacher shall not remain absent from duty without proper sanction of leave except in case of emergency.',
                'A teacher shall refrain from unempirical publication detrimental to the reputation and progress of the University.',
                'A teacher shall not give private tuition or conduct coaching classes while in service.',
                'Refrain from undertaking any other employment or commitment likely to interfere with professional responsibilities.',
                'Co-operate in institutional policy formulation and discharge committee responsibilities.',
                'Co-operate with authorities for the betterment of the University in conformity with the dignity of the profession.',
                'Give due notice before a change of position and prioritize completion of the academic schedule.',
                'Must follow the Travel Policy, Leave Policy, Research Policy, Social Media Policy and University instructions.',
            ),
        ),
        'code_staff' => array(
            'label'   => 'Code of Conduct — Support Staff (/code-of-conduct/)',
            'page'    => array('slug' => 'code-of-conduct', 'id' => 251),
            'key'     => 'code_conduct_staff_points',
            'mode'    => 'string_list',
            'fields'  => array('text'),
            'default' => array(
                'The support/office staff should acquaint themselves with the college policies and adhere to them to the best of their ability.',
                'Each member of the support/office staff should come well-dressed in the proper uniform assigned to him/her.',
                'The support/office staff should strictly regulate his/her duties as officially assigned and not undertake any other job during working hours.',
                'The support/office staff should not indulge in any political or anti-secular activities.',
                'The support/office staff should behave respectfully towards teachers and students.',
                'Punctuality and discipline are expected of them, just like teachers and students.',
                'The staff should ensure that the service books of all teachers are updated and properly maintained.',
                'The staff should assist teachers in college work if required, as per directions of the Principal.',
                'The Accounts department should prepare, examine, and analyze accounting and financial records from time to time.',
                'The Accounts section should ensure committee documents and records are systematically arranged.',
            ),
        ),
        'sz_reservation' => array(
            'label'   => 'Admission — Statutory Reservation Policy (/admission-procedure/)',
            'page'    => array('slug' => 'admission-procedure', 'id' => 273),
            'key'     => 'mvc_admission_reservation',
            'mode'    => 'object_rows',
            'fields'  => array('category', 'percentage', 'document'),
            'getter'  => 'mvc_get_default_admission_reservation',
        ),
        'sz_admission_steps' => array(
            'label'   => 'Admission — Step-by-Step Procedure (/admission-procedure/)',
            'page'    => array('slug' => 'admission-procedure', 'id' => 273),
            'key'     => 'mvc_admission_steps',
            'mode'    => 'object_rows',
            'fields'  => array('title', 'description', 'accent'),
            'getter'  => 'mvc_get_default_admission_steps',
        ),
        'sz_admission_docs' => array(
            'label'   => 'Admission — Document Checklist (/admission-procedure/)',
            'page'    => array('slug' => 'admission-procedure', 'id' => 273),
            'key'     => 'mvc_admission_checklist',
            'mode'    => 'string_list',
            'fields'  => array('text'),
            'getter'  => 'mvc_get_default_admission_checklist',
        ),
        'sz_result_cards' => array(
            'label'   => 'Examination Results — Portals & Notices (/result/)',
            'page'    => array('slug' => 'result', 'id' => 279),
            'key'     => 'mvc_result_notices',
            'mode'    => 'object_rows',
            'fields'  => array('badge', 'title', 'description', 'cta_label', 'cta_url', 'style'),
            'getter'  => 'mvc_get_default_result_cards',
        ),
        'sz_feedback_360' => array(
            'label'   => '360° Feedback — Stakeholder Categories (/360-degree-feedback/)',
            'page'    => array('slug' => '360-degree-feedback', 'id' => 284),
            'key'     => 'mvc_360_stakeholders',
            'mode'    => 'object_rows',
            'fields'  => array('icon', 'title', 'description', 'color'),
            'getter'  => 'mvc_get_default_360_stakeholders',
        ),
        'sz_feedback_atr' => array(
            'label'   => 'Feedback Report — Action Taken Records (/feedback-report/)',
            'page'    => array('slug' => 'feedback-report', 'id' => 285),
            'key'     => 'mvc_feedback_atr_records',
            'mode'    => 'object_rows',
            'fields'  => array('year', 'feedback', 'action', 'status'),
            'getter'  => 'mvc_get_default_feedback_atr',
        ),
        'sz_alumni_objectives' => array(
            'label'   => 'Alumni Association — Objectives (/alumni-registration/)',
            'page'    => array('slug' => 'alumni-registration', 'id' => 283),
            'key'     => 'mvc_alumni_objectives',
            'mode'    => 'object_rows',
            'fields'  => array('title', 'description', 'accent'),
            'getter'  => 'mvc_get_default_alumni_objectives',
        ),
        'sz_grievance_highlights' => array(
            'label'   => 'Grievance Cell — Process Highlights (/student-grievance/)',
            'page'    => array('slug' => 'student-grievance', 'id' => 269),
            'key'     => 'mvc_grievance_highlights',
            'mode'    => 'object_rows',
            'fields'  => array('title', 'description', 'accent'),
            'getter'  => 'mvc_get_default_grievance_highlights',
        ),
    );
}

/**
 * One-time DB seeder for page-backed institutional & Student Zone config arrays.
 * Preserves existing page post_status (e.g. draft pages remain draft).
 */
add_action('init', 'mvc_maybe_seed_institutional_page_configs', 109);
function mvc_maybe_seed_institutional_page_configs() {
    if (get_option('mvc_sz_configs_seeded_v1')) {
        return;
    }

    $seed_targets = array(
        array('slug' => 'enrollment-position', 'id' => 272, 'key' => 'mvc_enrollment_records',      'val' => mvc_get_default_enrollment_records()),
        array('slug' => 'holiday-calendar',    'id' => 280, 'key' => 'mvc_holiday_schedule',        'val' => mvc_get_default_holiday_schedule()),
        array('slug' => 'academic-calendar',   'id' => 281, 'key' => 'mvc_calendar_monthly_matrix', 'val' => mvc_get_default_monthly_calendar_matrix()),
    );

    foreach ($seed_targets as $t) {
        $pid = mvc_inst_hub_page_id($t['slug'], $t['id']);
        if ($pid > 0 && empty(get_post_meta($pid, $t['key'], true))) {
            update_post_meta($pid, $t['key'], $t['val']);
        }
    }

    foreach (mvc_get_campus_lists_catalog() as $slug => $cfg) {
        if (strpos($slug, 'sz_') !== 0) {
            continue;
        }
        $pid = mvc_inst_hub_page_id($cfg['page']['slug'], $cfg['page']['id']);
        if ($pid > 0 && empty(get_post_meta($pid, $cfg['key'], true))) {
            $val = !empty($cfg['getter']) && function_exists($cfg['getter']) ? call_user_func($cfg['getter']) : ($cfg['default'] ?? array());
            if (!empty($val)) {
                update_post_meta($pid, $cfg['key'], $val);
            }
        }
    }

    update_option('mvc_sz_configs_seeded_v1', 1);
}

/**
 * One-time v4 migration to populate the validated 2027 36-entry Holiday Calendar
 * and clear the default authority badge while preserving subsequent Admin UI edits.
 */
add_action('init', 'mvc_maybe_seed_holiday_calendar_v4', 110);
function mvc_maybe_seed_holiday_calendar_v4() {
    if (get_option('mvc_holiday_calendar_seeded_v4')) {
        return;
    }

    $pid = mvc_inst_hub_page_id('holiday-calendar', 280);
    if ($pid > 0) {
        if (!get_option('mvc_holiday_calendar_seeded_v3')) {
            update_post_meta($pid, 'mvc_holiday_schedule', mvc_get_default_holiday_schedule());
            update_post_meta($pid, 'mvc_holiday_calendar_meta', mvc_get_default_holiday_calendar_meta());
        } else {
            $meta = mvc_get_holiday_calendar_meta($pid);
            if (strpos((string) ($meta['authority'] ?? ''), 'Governor’s Secretariat, Bihar') !== false) {
                $meta['authority'] = '';
                update_post_meta($pid, 'mvc_holiday_calendar_meta', $meta);
            }
        }
        if (function_exists('mvc_flush_all_performance_caches')) {
            mvc_flush_all_performance_caches();
        }
    }

    update_option('mvc_holiday_calendar_seeded_v3', 1);
    update_option('mvc_holiday_calendar_seeded_v4', 1);
}

function mvc_get_institutional_hub_payload() {
    $enr_id  = mvc_inst_hub_page_id('enrollment-position', 272);
    $pro_id  = mvc_inst_hub_page_id('college-prospectus', 275);
    $hol_id  = mvc_inst_hub_page_id('holiday-calendar', 280);
    $cal_id  = mvc_inst_hub_page_id('academic-calendar', 281);
    $lib_id  = mvc_inst_hub_page_id('library', 294);
    $ere_id  = mvc_inst_hub_page_id('e-resources', 295);
    $vksu_id = mvc_inst_hub_page_id('university-administration', 806);
    $suc_id  = mvc_inst_hub_page_id('succession-list', 257);

    $er_defs = mvc_get_default_e_resources_data();

    $suc_raw = get_post_meta($suc_id, 'succession_records_json', true);
    $suc_rows = array();
    if (!empty($suc_raw)) {
        $dec = json_decode($suc_raw, true);
        if (is_array($dec)) {
            $suc_rows = $dec;
        }
    }
    if (empty($suc_rows) && function_exists('mvc_get_default_succession_records')) {
        $suc_rows = mvc_get_default_succession_records();
    }

    $campus_lists = array();
    foreach (mvc_get_campus_lists_catalog() as $slug => $cfg) {
        $pid = mvc_inst_hub_page_id($cfg['page']['slug'], $cfg['page']['id']);
        $fallback = !empty($cfg['getter']) && function_exists($cfg['getter'])
            ? call_user_func($cfg['getter'])
            : ($cfg['default'] ?? array());
        $rows = function_exists('mvc_get_page_array') ? mvc_get_page_array($pid, $cfg['key'], $fallback) : $fallback;
        $campus_lists[$slug] = array(
            'label'  => $cfg['label'],
            'mode'   => $cfg['mode'],
            'fields' => $cfg['fields'],
            'rows'   => array_values((array) $rows),
        );
    }

    $default_gov_img = home_url('/wp-content/uploads/governing-body/GOV_1775040359_GOV_1773653129_Lt. Gen. Syed Ata Hasnain-Photoroom-Photoroom.png');
    $default_vc_img  = file_exists(ABSPATH . 'wp-content/uploads/vksu/vc.jpg')
        ? home_url('/wp-content/uploads/vksu/vc.jpg')
        : home_url('/wp-content/uploads/governing-body/GOV_1775040375_GOV_1773652806_GOV_1767416782_GOV_1763905952_GOV_1763207314_-image-1761377173-sm-Photoroom-Photoroom.png');

    return array(
        'enrollment' => array(
            'rows' => array_values((array) (function_exists('mvc_get_page_array') ? mvc_get_page_array($enr_id, 'mvc_enrollment_records', mvc_get_default_enrollment_records()) : mvc_get_default_enrollment_records())),
        ),
        'prospectus' => array(
            'title'   => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($pro_id, 'mvc_prospectus_title', 'Maharshi Vishwamitra Mahavidyalaya Prospectus (Session 2023-24 & Onwards)') : ''),
            'desc'    => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($pro_id, 'mvc_prospectus_desc', 'Contains institutional charter, Departmental faculty directories, examination schedules, fee charts, student welfare cells, and anti-ragging statutory declarations.') : ''),
            'pdf_url' => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($pro_id, 'mvc_prospectus_pdf_url', home_url('/wp-content/uploads/college_prospectus/prospectus_1763966427.pdf')) : ''),
        ),
        'holidays' => array(
            'rows' => mvc_normalize_holiday_rows(function_exists('mvc_get_page_array') ? mvc_get_page_array($hol_id, 'mvc_holiday_schedule', mvc_get_default_holiday_schedule()) : mvc_get_default_holiday_schedule()),
            'meta' => mvc_get_holiday_calendar_meta($hol_id),
        ),
        'calendar_matrix' => array(
            'rows' => array_values((array) (function_exists('mvc_get_page_array') ? mvc_get_page_array($cal_id, 'mvc_calendar_monthly_matrix', mvc_get_default_monthly_calendar_matrix()) : mvc_get_default_monthly_calendar_matrix())),
        ),
        'library' => array(
            'hero_title'    => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($lib_id, 'library_hero_title', 'Automated Central Library & Information Center') : ''),
            'hero_subtitle' => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($lib_id, 'library_hero_subtitle', 'स्वचालित केंद्रीय ग्रंथालय एवं ज्ञान संसाधन केंद्र') : ''),
            'hero_desc'     => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($lib_id, 'library_hero_desc', 'The intellectual heart of Maharshi Vishwamitra Mahavidyalaya, providing comprehensive print volumes, computerized circulation, digital e-consortium carrels, and INFLIBNET access for undergraduate and postgraduate scholars.') : ''),
            'opac_url'      => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($lib_id, 'library_opac_url', 'https://mvc.autolib.org/') : ''),
            'nlist_url'     => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($lib_id, 'library_nlist_url', 'https://nlist.inflibnet.ac.in/') : ''),
            'stats'         => array_values((array) (function_exists('mvc_get_page_array') ? mvc_get_page_array($lib_id, 'library_stats', mvc_get_default_library_stats()) : mvc_get_default_library_stats())),
        ),
        'e_resources' => array(
            'status'      => get_post_status($ere_id) ?: 'draft',
            'resources'   => array_values((array) (function_exists('mvc_get_page_array') ? mvc_get_page_array($ere_id, 'e_resources_list', $er_defs['resources']) : $er_defs['resources'])),
            'open_access' => array_values((array) (function_exists('mvc_get_page_array') ? mvc_get_page_array($ere_id, 'e_resources_open_access', $er_defs['open_access']) : $er_defs['open_access'])),
        ),
        'vksu_admin' => array(
            'governor_name'  => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($vksu_id, 'vksu_governor_name', 'His Excellency the Governor of Bihar') : ''),
            'governor_title' => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($vksu_id, 'vksu_governor_title', 'Ex-Officio Chancellor of State Universities') : ''),
            'governor_img'   => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($vksu_id, 'vksu_governor_img', $default_gov_img) : ''),
            'vc_name'        => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($vksu_id, 'vksu_vc_name', 'Prof. Shailendra Kumar Chaturvedi') : ''),
            'vc_title'       => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($vksu_id, 'vksu_vc_title', 'Hon’ble Vice-Chancellor • VKSU, Ara') : ''),
            'vc_img'         => (string) (function_exists('mvc_get_page_meta') ? mvc_get_page_meta($vksu_id, 'vksu_vc_img', $default_vc_img) : ''),
            'officers'       => array_values((array) (function_exists('mvc_get_page_array') ? mvc_get_page_array($vksu_id, 'vksu_officers_data', mvc_get_default_vksu_officers()) : mvc_get_default_vksu_officers())),
        ),
        'succession' => array(
            'rows' => array_values($suc_rows),
        ),
        'campus_lists' => $campus_lists,
    );
}

add_action('rest_api_init', function() {
    register_rest_route('mvc/v1', '/institutional-data', array(
        array(
            'methods'             => 'GET',
            'callback'            => 'mvc_rest_get_institutional_data',
            'permission_callback' => function() {
                return current_user_can('manage_options') || current_user_can('mvc_review_content');
            },
        ),
        array(
            'methods'             => 'POST',
            'callback'            => 'mvc_rest_save_institutional_data',
            'permission_callback' => function() {
                return current_user_can('manage_options') || current_user_can('mvc_review_content');
            },
        ),
    ));
});

function mvc_rest_get_institutional_data($request) {
    return rest_ensure_response(mvc_get_institutional_hub_payload());
}

function mvc_rest_save_institutional_data($request) {
    $params = $request->get_json_params();
    if (!is_array($params)) {
        $params = $request->get_params();
    }
    $section = sanitize_key($params['section'] ?? '');
    $message = 'Configuration updated.';

    switch ($section) {
        case 'enrollment':
            $pid = mvc_inst_hub_page_id('enrollment-position', 272);
            $clean = array();
            foreach ((array) ($params['rows'] ?? array()) as $r) {
                if (!is_array($r) || trim((string) ($r['session'] ?? '')) === '') {
                    continue;
                }
                $clean[] = array(
                    'session'  => sanitize_text_field((string) ($r['session'] ?? '')),
                    'level'    => sanitize_text_field((string) ($r['level'] ?? '')),
                    'male'     => sanitize_text_field((string) ($r['male'] ?? '0')),
                    'female'   => sanitize_text_field((string) ($r['female'] ?? '0')),
                    'gen'      => sanitize_text_field((string) ($r['gen'] ?? '0')),
                    'bc1'      => sanitize_text_field((string) ($r['bc1'] ?? '0')),
                    'bc2'      => sanitize_text_field((string) ($r['bc2'] ?? '0')),
                    'sc'       => sanitize_text_field((string) ($r['sc'] ?? '0')),
                    'st'       => sanitize_text_field((string) ($r['st'] ?? '0')),
                    'minority' => sanitize_text_field((string) ($r['minority'] ?? '0')),
                    'total'    => sanitize_text_field((string) ($r['total'] ?? '0')),
                );
            }
            update_post_meta($pid, 'mvc_enrollment_records', $clean);
            $message = sprintf('Enrollment Position updated (%d rows).', count($clean));
            break;

        case 'prospectus':
            $pid = mvc_inst_hub_page_id('college-prospectus', 275);
            update_post_meta($pid, 'mvc_prospectus_title', sanitize_text_field((string) ($params['title'] ?? '')));
            update_post_meta($pid, 'mvc_prospectus_desc', sanitize_textarea_field((string) ($params['desc'] ?? '')));
            update_post_meta($pid, 'mvc_prospectus_pdf_url', esc_url_raw((string) ($params['pdf_url'] ?? '')));
            $message = 'College Prospectus settings saved.';
            break;

        case 'holidays':
            $pid = mvc_inst_hub_page_id('holiday-calendar', 280);
            $clean = mvc_normalize_holiday_rows($params['rows'] ?? array());
            update_post_meta($pid, 'mvc_holiday_schedule', $clean);
            if (is_array($params['meta'] ?? null)) {
                $m = $params['meta'];
                $defaults = mvc_get_default_holiday_calendar_meta();
                $clean_meta = array(
                    //'authority'              => sanitize_text_field((string) ($m['authority'] ?? $defaults['authority'])),
                    'title'                  => sanitize_text_field((string) ($m['title'] ?? $defaults['title'])),
                    'subtitle'               => sanitize_textarea_field((string) ($m['subtitle'] ?? $defaults['subtitle'])),
                    'total_excl_sundays'     => max(0, (int) ($m['total_excl_sundays'] ?? $defaults['total_excl_sundays'])),
                    'summer_vacation_days'   => max(0, (int) ($m['summer_vacation_days'] ?? $defaults['summer_vacation_days'])),
                    'summer_vacation_period' => sanitize_text_field((string) ($m['summer_vacation_period'] ?? $defaults['summer_vacation_period'])),
                    'footnote'               => sanitize_textarea_field((string) ($m['footnote'] ?? $defaults['footnote'])),
                );
                update_post_meta($pid, 'mvc_holiday_calendar_meta', $clean_meta);
            }
            $message = sprintf('Holiday Calendar saved (%d entries).', count($clean));
            break;

        case 'calendar_matrix':
            $pid = mvc_inst_hub_page_id('academic-calendar', 281);
            $clean = array();
            foreach ((array) ($params['rows'] ?? array()) as $r) {
                if (!is_array($r) || trim((string) ($r['month'] ?? '')) === '') {
                    continue;
                }
                $cal_days = max(1, (int) ($r['cal_days'] ?? 30));
                $hols     = max(0, (int) ($r['sundays_holidays'] ?? 0));
                $teach    = max(0, (int) ($r['teaching_days'] ?? max(0, $cal_days - $hols)));
                $prog     = isset($r['progress']) && is_numeric($r['progress']) ? min(100, max(0, (int) $r['progress'])) : min(100, (int) round(($teach / 25) * 100));
                $clean[] = array(
                    'month'            => sanitize_text_field((string) ($r['month'] ?? '')),
                    'cal_days'         => $cal_days,
                    'sundays_holidays' => $hols,
                    'teaching_days'    => $teach,
                    'progress'         => $prog,
                    'primary_activity' => sanitize_text_field((string) ($r['primary_activity'] ?? '')),
                );
            }
            update_post_meta($pid, 'mvc_calendar_monthly_matrix', $clean);
            $message = sprintf('Academic Calendar Monthly Matrix saved (%d months).', count($clean));
            break;

        case 'library':
            $pid = mvc_inst_hub_page_id('library', 294);
            update_post_meta($pid, 'library_hero_title', sanitize_text_field((string) ($params['hero_title'] ?? '')));
            update_post_meta($pid, 'library_hero_subtitle', sanitize_text_field((string) ($params['hero_subtitle'] ?? '')));
            update_post_meta($pid, 'library_hero_desc', sanitize_textarea_field((string) ($params['hero_desc'] ?? '')));
            update_post_meta($pid, 'library_opac_url', esc_url_raw((string) ($params['opac_url'] ?? '')));
            update_post_meta($pid, 'library_nlist_url', esc_url_raw((string) ($params['nlist_url'] ?? '')));
            $clean_stats = array();
            foreach ((array) ($params['stats'] ?? array()) as $st) {
                if (!is_array($st) || trim((string) ($st['label'] ?? '')) === '') {
                    continue;
                }
                $clean_stats[] = array(
                    'num'   => sanitize_text_field((string) ($st['num'] ?? '')),
                    'label' => sanitize_text_field((string) ($st['label'] ?? '')),
                    'desc'  => sanitize_text_field((string) ($st['desc'] ?? '')),
                );
            }
            update_post_meta($pid, 'library_stats', $clean_stats);
            $message = 'Automated Central Library settings & stats saved.';
            break;

        case 'e_resources':
            $pid = mvc_inst_hub_page_id('e-resources', 295);
            $clean_res = array();
            foreach ((array) ($params['resources'] ?? array()) as $r) {
                if (!is_array($r) || trim((string) ($r['title'] ?? '')) === '') {
                    continue;
                }
                $clean_res[] = array(
                    'title'   => sanitize_text_field((string) ($r['title'] ?? '')),
                    'desc'    => sanitize_textarea_field((string) ($r['desc'] ?? '')),
                    'sponsor' => sanitize_text_field((string) ($r['sponsor'] ?? '')),
                    'url'     => esc_url_raw((string) ($r['url'] ?? '')),
                    'badge'   => sanitize_text_field((string) ($r['badge'] ?? '')),
                    'icon'    => sanitize_text_field((string) ($r['icon'] ?? '🌐')),
                );
            }
            $clean_oa = array();
            foreach ((array) ($params['open_access'] ?? array()) as $oa) {
                if (!is_array($oa) || trim((string) ($oa['title'] ?? '')) === '') {
                    continue;
                }
                $clean_oa[] = array(
                    'title' => sanitize_text_field((string) ($oa['title'] ?? '')),
                    'desc'  => sanitize_textarea_field((string) ($oa['desc'] ?? '')),
                    'url'   => esc_url_raw((string) ($oa['url'] ?? '')),
                    'color' => sanitize_text_field((string) ($oa['color'] ?? 'var(--mvc-navy)')),
                );
            }
            update_post_meta($pid, 'e_resources_list', $clean_res);
            update_post_meta($pid, 'e_resources_open_access', $clean_oa);
            $message = 'Digital e-Resources configuration saved (page status unchanged).';
            break;

        case 'vksu_admin':
            $pid = mvc_inst_hub_page_id('university-administration', 806);
            update_post_meta($pid, 'vksu_governor_name', sanitize_text_field((string) ($params['governor_name'] ?? '')));
            update_post_meta($pid, 'vksu_governor_title', sanitize_text_field((string) ($params['governor_title'] ?? '')));
            update_post_meta($pid, 'vksu_governor_img', esc_url_raw((string) ($params['governor_img'] ?? '')));
            update_post_meta($pid, 'vksu_vc_name', sanitize_text_field((string) ($params['vc_name'] ?? '')));
            update_post_meta($pid, 'vksu_vc_title', sanitize_text_field((string) ($params['vc_title'] ?? '')));
            update_post_meta($pid, 'vksu_vc_img', esc_url_raw((string) ($params['vc_img'] ?? '')));
            $clean_off = array();
            foreach ((array) ($params['officers'] ?? array()) as $off) {
                if (!is_array($off) || trim((string) ($off['name'] ?? '')) === '') {
                    continue;
                }
                $clean_off[] = array(
                    'name'        => sanitize_text_field((string) ($off['name'] ?? '')),
                    'designation' => sanitize_text_field((string) ($off['designation'] ?? '')),
                    'img'         => esc_url_raw((string) ($off['img'] ?? '')),
                );
            }
            update_post_meta($pid, 'vksu_officers_data', $clean_off);
            $message = sprintf('University Administration leadership & officers saved (%d officers).', count($clean_off));
            break;

        case 'succession':
            $pid = mvc_inst_hub_page_id('succession-list', 257);
            $clean = array();
            foreach ((array) ($params['rows'] ?? array()) as $idx => $r) {
                if (!is_array($r) || trim((string) ($r['name'] ?? '')) === '') {
                    continue;
                }
                $sl = !empty($r['sl']) ? absint($r['sl']) : ($idx + 1);
                $from = sanitize_text_field((string) ($r['from_date'] ?? ''));
                $to   = sanitize_text_field((string) ($r['to_date'] ?? ''));
                $dur_txt = !empty($r['duration_text']) ? sanitize_text_field((string) $r['duration_text']) : trim($from . ' to ' . $to);
                $clean[] = array(
                    'sl'            => $sl,
                    'name'          => sanitize_text_field((string) ($r['name'] ?? '')),
                    'designation'   => sanitize_text_field((string) ($r['designation'] ?? 'Principal')),
                    'role_type'     => sanitize_text_field((string) ($r['role_type'] ?? 'Regular Principal')),
                    'from_date'     => $from,
                    'to_date'       => $to,
                    'duration_text' => $dur_txt,
                    'span_calc'     => sanitize_text_field((string) ($r['span_calc'] ?? '')),
                    'duration_desc' => sanitize_text_field((string) ($r['duration_desc'] ?? '')),
                    'is_current'    => !empty($r['is_current']),
                    'decade'        => sanitize_text_field((string) ($r['decade'] ?? '')),
                );
            }
            update_post_meta($pid, 'succession_records_json', wp_slash(wp_json_encode($clean, JSON_UNESCAPED_UNICODE)));
            $message = sprintf('Principal Succession List saved (%d tenures).', count($clean));
            break;

        case 'campus_list':
            $list_key = sanitize_key((string) ($params['list_key'] ?? ''));
            $catalog  = mvc_get_campus_lists_catalog();
            if (!isset($catalog[$list_key])) {
                return new WP_Error('mvc_invalid_list', 'Unknown list identifier.', array('status' => 400));
            }
            $cfg = $catalog[$list_key];
            $pid = mvc_inst_hub_page_id($cfg['page']['slug'], $cfg['page']['id']);
            $clean = array();
            if ($cfg['mode'] === 'string_list') {
                foreach ((array) ($params['rows'] ?? array()) as $r) {
                    $val = is_array($r) ? (string) ($r['text'] ?? '') : (string) $r;
                    $val = sanitize_textarea_field(trim($val));
                    if ($val !== '') {
                        $clean[] = $val;
                    }
                }
            } else {
                foreach ((array) ($params['rows'] ?? array()) as $idx => $r) {
                    if (!is_array($r)) {
                        continue;
                    }
                    $item = array();
                    foreach ($cfg['fields'] as $field) {
                        if ($field === 'sr_no') {
                            $item[$field] = absint($r[$field] ?? ($idx + 1));
                        } elseif ($field === 'src' || $field === 'url' || $field === 'cta_url') {
                            $raw = trim((string) ($r[$field] ?? ''));
                            $item[$field] = (strpos($raw, '/') === 0) ? sanitize_text_field($raw) : esc_url_raw($raw);
                        } else {
                            $item[$field] = sanitize_text_field((string) ($r[$field] ?? ''));
                        }
                    }
                    if (implode('', array_map('strval', $item)) !== '') {
                        $clean[] = $item;
                    }
                }
            }
            update_post_meta($pid, $cfg['key'], $clean);
            $message = sprintf('%s saved (%d items).', $cfg['label'], count($clean));
            break;

        default:
            return new WP_Error('mvc_invalid_section', 'Invalid configuration section.', array('status' => 400));
    }

    if (function_exists('mvc_flush_all_performance_caches')) {
        mvc_flush_all_performance_caches();
    }
    if (function_exists('mvc_audit')) {
        mvc_audit('institutional_data_updated', $section, 0);
    }

    return rest_ensure_response(array(
        'success' => true,
        'message' => $message,
        'data'    => mvc_get_institutional_hub_payload(),
    ));
}
