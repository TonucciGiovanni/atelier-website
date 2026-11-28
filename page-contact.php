<?php /* Template Name: Contact */ get_header(); ?>
<main id="main-content">
  <section class="page-hero page-hero--contact"><p class="eyebrow">06 · Contact</p><h1>Start with the business problem.</h1><p>Tell us what you are building, changing or trying to improve.</p></section>
  <section class="section white centered">
    <h2>Let's start with a conversation.</h2>
    <p>Ask us a question or tell us what you have in mind. If you already have a project to plan, our estimator and detailed brief are ready for you.</p>
    <a class="button secondary" href="<?php echo esc_url(atelier_page_url('start-a-project')); ?>">Open the project brief →</a>
    <?php $instagram_url = atelier_social_url('instagram'); ?>
    <?php if ($instagram_url !== ''): ?>
      <p class="contact-social-link"><a href="<?php echo esc_url($instagram_url); ?>" target="_blank" rel="noopener noreferrer" aria-label="Connect on Instagram (opens in a new tab)">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.3" fill="currentColor"/></svg>
        Connect on Instagram <span aria-hidden="true">↗</span>
      </a></p>
    <?php endif; ?>
  </section>
  <section class="section">
    <div class="section-head"><p class="eyebrow">Get in touch</p><h2>Send us a message.</h2></div>
    <?php get_template_part('template-parts/inquiry-feedback', null, ['kind' => 'contact']); ?>
    <form class="project-form" data-project-form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
      <input type="hidden" name="action" value="atelier_inquiry">
      <input type="hidden" name="inquiry_kind" value="contact">
      <?php wp_nonce_field('atelier_inquiry', 'atelier_nonce'); ?>
      <input type="hidden" name="form_started" value="<?php echo esc_attr((string) time()); ?>">
      <label class="honeypot" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
      <div class="field-grid">
        <label>Full name<input name="name" required minlength="2" maxlength="100" autocomplete="name"></label>
        <label>Email address<input type="email" name="email" required maxlength="190" autocomplete="email"></label>
        <label>Business name<input name="company" maxlength="150" autocomplete="organization"></label>
        <label>Phone or WhatsApp<input type="tel" name="phone" maxlength="40" autocomplete="tel"></label>
      </div>
      <label for="contact-message">Your message<textarea id="contact-message" name="message" rows="6" required minlength="20" maxlength="3000" aria-describedby="contact-message-help" placeholder="Tell us how we can help."></textarea><small class="field-help" id="contact-message-help">Provide at least 20 characters. Please do not include passwords or other sensitive information.</small></label>
      <label class="consent-field"><input type="checkbox" name="consent" value="1" required><span>I agree that Nusiq may use these details to respond to my enquiry. Read our <a href="<?php echo esc_url(atelier_page_url('privacy')); ?>">Privacy Policy</a>.</span></label>
      <button class="button primary" type="submit" data-project-submit data-loading-text="Sending your message…">Send my message</button>
    </form>
  </section>
  <?php get_template_part('template-parts/editor-content'); ?>
</main><?php get_footer(); ?>



