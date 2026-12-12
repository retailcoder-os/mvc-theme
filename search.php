<?php
if (!defined('ABSPATH')) {
    exit;
}

$search_term  = trim((string) get_search_query());
global $wp_query;
$result_count = isset($wp_query->found_posts) ? (int) $wp_query->found_posts : 0;

get_header();
?>
<div class="mvc-search-results-page">
    <header class="mvc-search-hero">
        <div class="mvc-search-hero-inner">
            <nav class="mvc-search-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Search</span>
            </nav>
            <p class="mvc-search-eyebrow">M.V. College, Buxar</p>
            <h1>Search the college website</h1>
            <p class="mvc-search-hero-description">Find official college pages, notices, events, and other information.</p>

            <form class="mvc-search-results-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <label class="screen-reader-text" for="mvc-search-results-input">Search the college website</label>
                <input
                    id="mvc-search-results-input"
                    type="search"
                    name="s"
                    value="<?php echo esc_attr($search_term); ?>"
                    placeholder="What are you looking for?"
                    required
                >
                <button type="submit">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16 16 5 5"></path></svg>
                    <span>Search</span>
                </button>
            </form>
        </div>
    </header>

    <div id="primary" class="content-area mvc-search-results-main">
        <main id="main" class="site-main mvc-search-results-inner">
            <div class="mvc-search-results-summary">
                <div>
                    <?php if ($search_term !== '') : ?>
                        <p class="mvc-search-query-label">Search results for</p>
                        <h2>&ldquo;<?php echo esc_html($search_term); ?>&rdquo;</h2>
                    <?php else : ?>
                        <h2>Search results</h2>
                    <?php endif; ?>
                </div>
                <p class="mvc-search-result-count">
                    <?php echo esc_html(number_format_i18n($result_count)); ?>
                    <?php echo esc_html($result_count === 1 ? 'result' : 'results'); ?>
                </p>
            </div>

            <?php if (have_posts()) : ?>
                <div class="mvc-search-results-list">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php
                        $post_type_object = get_post_type_object(get_post_type());
                        $result_type = ($post_type_object && isset($post_type_object->labels->singular_name))
                            ? $post_type_object->labels->singular_name
                            : get_post_type();
                        $result_excerpt = trim(wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 36));
                        ?>
                        <article <?php post_class('mvc-search-result'); ?>>
                            <div class="mvc-search-result-meta">
                                <span><?php echo esc_html($result_type); ?></span>
                                <span aria-hidden="true">&bull;</span>
                                <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date('j M Y')); ?></time>
                            </div>
                            <h3 class="mvc-search-result-title">
                                <a href="<?php echo esc_url(get_permalink()); ?>"><?php echo esc_html(get_the_title()); ?></a>
                            </h3>
                            <?php if ($result_excerpt !== '') : ?>
                                <p class="mvc-search-result-excerpt"><?php echo esc_html($result_excerpt); ?></p>
                            <?php endif; ?>
                            <a class="mvc-search-result-link" href="<?php echo esc_url(get_permalink()); ?>">
                                Read more <span aria-hidden="true">&rarr;</span>
                            </a>
                        </article>
                    <?php endwhile; ?>
                </div>

                <?php
                the_posts_pagination(array(
                    'mid_size'           => 1,
                    'prev_text'          => 'Previous',
                    'next_text'          => 'Next',
                    'screen_reader_text' => 'Search results pages',
                ));
                ?>
            <?php else : ?>
                <section class="mvc-search-empty-state" aria-labelledby="mvc-search-empty-title">
                    <span class="mvc-search-empty-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"></circle><path d="m16 16 5 5"></path></svg>
                    </span>
                    <h2 id="mvc-search-empty-title">No matching results</h2>
                    <p>Try a different search term or check the spelling. You can also <a href="<?php echo esc_url(home_url('/contact-us/')); ?>">contact the college</a> for help.</p>
                </section>
            <?php endif; ?>
        </main>
    </div>
</div>
<?php
get_footer();
