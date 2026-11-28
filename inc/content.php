<?php
if (!defined('ABSPATH')) { exit; }

function atelier_register_content(): void {
    register_post_type('atelier_service', [
        'labels' => ['name' => 'Services', 'singular_name' => 'Service'],
        'public' => true, 'show_in_rest' => true, 'menu_icon' => 'dashicons-art',
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
        'rewrite' => ['slug' => 'service'], 'has_archive' => false,
    ]);
    register_post_type('atelier_project', [
        'labels' => ['name' => 'Work', 'singular_name' => 'Project'],
        'public' => true, 'show_in_rest' => true, 'menu_icon' => 'dashicons-portfolio',
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'page-attributes'],
        'rewrite' => ['slug' => 'work'], 'has_archive' => false,
    ]);
}
add_action('init', 'atelier_register_content');

function atelier_service_groups(): array {
    return [
        [
            'key' => 'design',
            'number' => '01',
            'short' => 'Design',
            'title' => 'Shape Your Presence',
            'summary' => 'We turn ideas into clear, distinctive digital experiences that feel like your business.',
            'services' => [
                'Web Design',
                'Website Redesign',
            ],
        ],
        [
            'key' => 'build',
            'number' => '02',
            'short' => 'Build',
            'title' => 'Build What You Need',
            'summary' => 'We create dependable websites, online stores and mobile products around real business needs.',
            'services' => [
                'Web Development',
                'E-commerce',
                'Mobile App Development',
            ],
        ],
        [
            'key' => 'grow',
            'number' => '03',
            'short' => 'Grow',
            'title' => 'Reach the Right People',
            'summary' => 'We help your business get found, communicate clearly and stay memorable.',
            'services' => [
                'SEO',
                'Marketing',
            ],
        ],
    ];
}

function atelier_service_descriptions(): array {
    $descriptions = [
        'Web Design' => 'Clear, user-focused interfaces shaped around your business and audience.',
        'Website Redesign' => 'A focused rethink for websites that feel dated, unclear or difficult to use.',
        'Web Development' => 'Fast, responsive websites built to remain reliable and easy to manage.',
        'E-commerce' => 'Online stores that make products easy to discover, understand and purchase.',
        'Mobile App Development' => 'Thoughtful mobile-product planning, interface design and development.',
        'SEO' => 'Technical and content foundations that help the right people discover you.',
        'Marketing' => 'Messaging, campaigns and launch content that keep your brand consistent.',
    ];

    $services = get_posts(['post_type' => 'atelier_service', 'post_status' => 'publish', 'numberposts' => 50]);
    foreach ($services as $service) {
        $title = $service->post_title;
        if (isset($descriptions[$title])) {
            $summary = trim(wp_strip_all_tags($service->post_excerpt ?: $service->post_content));
            if ($summary !== '') {
                $descriptions[$title] = wp_trim_words($summary, 45);
            }
        }
    }
    return $descriptions;
}

function atelier_projects(int $limit = 6, int $page = 1): WP_Query {
    return new WP_Query(['post_type' => 'atelier_project', 'post_status' => 'publish', 'posts_per_page' => $limit, 'paged' => $page, 'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC']]);
}

function atelier_project_classification(int $post_id): string {
    return (string) (get_post_meta($post_id, 'atelier_classification', true) ?: get_post_meta($post_id, '_atelier_classification', true) ?: 'Independent Project');
}

function atelier_faqs(): array {
    return [
        'What kinds of projects do you take on?' => 'We work across web design and redesign, website development, e-commerce, mobile app development, SEO and marketing. You can start with one service or bring several together.',
        'How much does a project cost?' => 'Every project has different requirements. Use the Project Planner for an indicative range in your preferred currency, then share your brief so we can confirm the right scope and quotation.',
        'Can you improve a website I already have?' => 'Yes. We can review an existing website and agree on the changes that will make the biggest difference, whether that means a focused refresh or a larger redesign.',
        'What is the typical project timeline?' => 'We agree on a timeline after understanding your scope, content, integrations and review needs. You will have a clear plan and review points before development begins.',
        'Can we work together remotely?' => 'Yes. We keep conversations, decisions and progress connected through regular updates and review points, wherever your business is based.',
        'What happens after launch?' => 'We agree on handover, initial support and any ongoing maintenance needs as part of your project scope. You will know what is included before work starts.',
        'How do I begin?' => 'Choose the project brief if you are ready to share requirements, or send a general message through Contact if you have questions first.',
    ];
}


