<?php get_header(); ?>
<main id="main-content" class="section content-page centered">
  <p class="eyebrow">404 · Page not found</p>
  <h1>This page is not on our table.</h1>
  <p>The link may have changed. You can return home, explore our work or get in touch with us.</p>
  <div class="button-row"><a class="button primary" href="<?php echo esc_url(home_url('/')); ?>">Back to home</a><a class="button secondary" href="<?php echo esc_url(atelier_page_url('contact')); ?>">Contact us</a></div>
</main><?php get_footer(); ?>
