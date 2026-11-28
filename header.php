<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header">
  <a class="wordmark" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Nusiq home">
    <?php get_template_part('template-parts/brandmark'); ?>
    <span class="wordmark-name">Nusiq</span>
  </a>
  <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation">Menu</button>
  <nav id="site-navigation" class="site-nav" aria-label="Primary navigation">
    <?php foreach (['about' => 'About', 'services' => 'Services', 'process' => 'Process', 'work' => 'Work', 'start-a-project' => 'Start a Project', 'contact' => 'Contact'] as $slug => $label): ?>
      <a<?php if ($slug === 'start-a-project') echo ' class="nav-cta"'; ?> href="<?php echo esc_url(atelier_page_url($slug)); ?>"<?php if (is_page($slug)) echo ' aria-current="page"'; ?>><?php echo esc_html($label); ?></a>
    <?php endforeach; ?>
  </nav>
</header>



