<footer class="site-footer">
  <p class="eyebrow">05 · Start a Project</p>
  <h2>Bring us your <em>brief.</em><br>We’ll shape the first direction.</h2>
  <p>Tell us about your business. We usually reply within one working day.</p>

  <div class="button-row">
    <a class="button primary" href="<?php echo esc_url(atelier_page_url('start-a-project')); ?>">Build Your Estimate</a>
    <a class="button light" href="<?php echo esc_url(atelier_page_url('contact')); ?>">Start a Conversation</a>
  </div>

  <?php get_template_part('template-parts/social'); ?>

  <div class="footer-meta">
    <span>Working across borders · Staying close</span>
    <span>
      <a href="<?php echo esc_url(atelier_page_url('insights')); ?>">Insights</a>
      ·
      <a href="<?php echo esc_url(atelier_page_url('privacy')); ?>">Privacy</a>
      ·
      <a href="<?php echo esc_url(atelier_page_url('cookies')); ?>">Cookies</a>
      ·
      <a href="<?php echo esc_url(atelier_page_url('terms')); ?>">Terms</a>
    </span>
    <span>© <?php echo esc_html(wp_date('Y')); ?> Atelïer</span>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
