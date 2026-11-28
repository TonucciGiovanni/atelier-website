<?php $faqs = atelier_faqs(); ?>
<section class="section white faq-section" id="faq">
  <div class="section-head">
    <p class="eyebrow">Common Questions</p>
    <h2>Good things to know before we begin.</h2>
    <p>A few answers to help you plan your next step with confidence.</p>
  </div>
  <div class="faq-list">
    <?php foreach ($faqs as $question => $answer): ?>
      <details class="faq-item"><summary><?php echo esc_html($question); ?></summary><p><?php echo esc_html($answer); ?></p></details>
    <?php endforeach; ?>
  </div>
  <p class="center-link"><a href="<?php echo esc_url(atelier_page_url('contact')); ?>">Have another question? Talk to us ↗</a></p>
</section>
