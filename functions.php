<?php
if (!defined('ABSPATH')) { exit; }

define('ATELIER_VERSION', '0.2.4');

require_once get_template_directory() . '/inc/content.php';
require_once get_template_directory() . '/inc/inquiries.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/policies.php';
require_once get_template_directory() . '/inc/settings.php';

function atelier_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('responsive-embeds');
    register_nav_menus(['primary' => __('Primary navigation', 'atelier')]);
}
add_action('after_setup_theme', 'atelier_setup');

function atelier_assets(): void {
    wp_enqueue_style('atelier-fonts', 'https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500&display=swap', [], null);
    wp_enqueue_style('atelier-theme', get_template_directory_uri() . '/assets/css/theme.css', ['atelier-fonts'], ATELIER_VERSION);
    wp_enqueue_script('atelier-site', get_template_directory_uri() . '/assets/js/site.js', [], ATELIER_VERSION, true);
    wp_localize_script('atelier-site', 'atelierData', [
        'homeUrl' => home_url('/'),
        'rates' => atelier_currency_rates(),
        'rateDate' => atelier_rate_date(),
    ]);
}
add_action('wp_enqueue_scripts', 'atelier_assets');

function atelier_body_classes(array $classes): array {
    $classes[] = 'atelier-site';
    return $classes;
}
add_filter('body_class', 'atelier_body_classes');

function atelier_provision_pages(): bool {
    $pages = ['home' => 'Home', 'about' => 'About', 'services' => 'Services', 'process' => 'Process', 'work' => 'Work', 'start-a-project' => 'Start a Project', 'contact' => 'Contact', 'privacy' => 'Privacy', 'terms' => 'Terms', 'cookies' => 'Cookies', 'insights' => 'Insights'];
    $complete = true;
    foreach ($pages as $slug => $title) {
        if (!get_page_by_path($slug)) {
            $id = wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug], true);
            if (is_wp_error($id) || !$id) {
                $complete = false;
            }
        }
    }
    return $complete;
}

function atelier_create_core_pages(): void {
    if (atelier_provision_pages()) {
        update_option('atelier_content_schema', '2', false);
    }
    $home = get_page_by_path('home');
    if ($home && !get_option('page_on_front')) { update_option('show_on_front', 'page'); update_option('page_on_front', $home->ID); }
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'atelier_create_core_pages');

function atelier_upgrade_content(): void {
    if (!current_user_can('manage_options') || get_option('atelier_content_schema') === '2') {
        return;
    }
    if (atelier_provision_pages()) {
        update_option('atelier_content_schema', '2', false);
    }
}
add_action('admin_init', 'atelier_upgrade_content');

function atelier_update_brand_name(): void {
    if (!current_user_can('manage_options')) {
        return;
    }
    $legacy_names = ['atelïer', 'atelier', 'atelïer studio', 'atelier studio', 'atelïer website', 'atelier website', 'atelier-website'];
    $name = strtolower(trim((string) get_option('blogname')));
    if (in_array($name, $legacy_names, true)) {
        update_option('blogname', 'Nusiq');
    }
}
add_action('admin_init', 'atelier_update_brand_name');

function atelier_default_brand_icon(): void {
    if (!has_site_icon()) {
        echo '<link rel="icon" type="image/svg+xml" href="' . esc_url(get_template_directory_uri() . '/assets/images/nusiq-ripple.svg') . '">' . "\n";
    }
}
add_action('wp_head', 'atelier_default_brand_icon');

function atelier_page_url(string $slug): string {
    $page = get_page_by_path($slug);
    return $page ? get_permalink($page) : home_url('/' . $slug . '/');
}


