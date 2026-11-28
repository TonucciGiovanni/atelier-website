<?php
if (!defined('ABSPATH')) { exit; }

function atelier_meta_description(): string {
    if (is_front_page()) {
        return 'Nusiq is an independent digital studio bringing design, development, content and marketing together. Explore our services, work and project planner.';
    }
    if (is_page()) {
        $descriptions = [
            'about' => 'Meet Nusiq, an independent studio bringing design and development together with content and marketing.',
            'services' => 'Explore web design, website redesign, development, e-commerce, mobile app development, SEO and marketing in three connected offers.',
            'process' => 'Discover our clear five-stage approach from the first conversation to design, development, launch and support.',
            'work' => 'Explore Nusiq work, independent projects, studio concepts and confidential contributions with clear context.',
            'start-a-project' => 'Plan your project with an indicative estimate in USD, GBP, EUR or ZAR and share your requirements with Nusiq.',
            'contact' => 'Ask a question or share your goals directly with the Nusiq studio.',
            'insights' => 'Ideas and practical notes on digital design, development, content and marketing from Nusiq.',
            'privacy' => 'Learn how Nusiq handles information shared through its website and enquiry forms.',
            'cookies' => 'Learn how the Nusiq website uses browser storage and cookies.',
            'terms' => 'Read the terms for visiting Nusiq and using its indicative project planner.',
        ];
        $page = get_queried_object();
        if ($page instanceof WP_Post && isset($descriptions[$page->post_name])) {
            return $descriptions[$page->post_name];
        }
    }
    if (is_singular()) {
        $post = get_queried_object();
        if ($post instanceof WP_Post) {
            return wp_trim_words(wp_strip_all_tags(strip_shortcodes($post->post_excerpt ?: $post->post_content)), 25, '…');
        }
    }
    return 'Nusiq | Independent digital design, development and marketing studio.';
}

function atelier_social_metadata(): void {
    if (is_404() || is_search() || isset($_GET['inquiry']) || defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION') || defined('SEOPRESS_VERSION')) {
        return;
    }
    $description = atelier_meta_description();
    $url = is_singular() ? get_permalink() : home_url('/');
    $image = is_singular() ? get_the_post_thumbnail_url(get_queried_object_id(), 'large') : false;
    $image = $image ?: get_template_directory_uri() . '/assets/images/studio-share.jpg';
    ?>
    <meta name="description" content="<?php echo esc_attr($description); ?>">
    <meta property="og:site_name" content="Nusiq">
    <meta property="og:title" content="<?php echo esc_attr(wp_get_document_title()); ?>">
    <meta property="og:description" content="<?php echo esc_attr($description); ?>">
    <meta property="og:type" content="<?php echo is_singular('post') ? 'article' : 'website'; ?>">
    <meta property="og:url" content="<?php echo esc_url($url); ?>">
    <meta property="og:image" content="<?php echo esc_url($image); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <?php
}
add_action('wp_head', 'atelier_social_metadata', 5);

function atelier_prevent_feedback_indexing(array $robots): array {
    if (isset($_GET['inquiry'])) {
        $robots['noindex'] = true;
    }
    return $robots;
}
add_filter('wp_robots', 'atelier_prevent_feedback_indexing');

