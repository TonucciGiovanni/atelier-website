<?php
$kind = $args['kind'] ?? 'terms';
$titles = ['privacy' => 'Privacy Policy', 'cookies' => 'Cookies & Browser Storage', 'terms' => 'Website Terms'];
$page = get_queried_object();
?>
<main id="main-content" class="section content-page policy-page">
  <p class="eyebrow">Atelïer · Website Information</p>
  <h1><?php echo esc_html($titles[$kind] ?? 'Website Information'); ?></h1>
  <div class="entry-content">
    <?php if ($page instanceof WP_Post && trim($page->post_content) !== ''): ?>
      <?php echo apply_filters('the_content', $page->post_content); ?>
    <?php else: ?>
      <?php foreach (atelier_policy_sections($kind) as $heading => $body): ?>
        <section><h2><?php echo esc_html($heading); ?></h2><p><?php echo esc_html($body); ?></p></section>
      <?php endforeach; ?>
      <p class="policy-links"><a href="<?php echo esc_url(atelier_page_url('privacy')); ?>">Privacy</a> · <a href="<?php echo esc_url(atelier_page_url('cookies')); ?>">Cookies</a> · <a href="<?php echo esc_url(atelier_page_url('terms')); ?>">Terms</a> · <a href="<?php echo esc_url(atelier_page_url('contact')); ?>">Contact</a></p>
    <?php endif; ?>
  </div>
</main>
