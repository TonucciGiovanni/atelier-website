<?php
$detailed = !empty($args['detailed']);
$descriptions = $detailed ? atelier_service_descriptions() : [];
?>
<div class="offer-grid<?php echo $detailed ? ' detailed' : ''; ?>">
  <?php foreach (atelier_service_groups() as $group): ?>
    <article class="offer-card">
      <div class="offer-media">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/service-' . $group['key'] . '.webp'); ?>" alt="" width="1000" height="563" loading="lazy" decoding="async">
        <span class="offer-number" aria-hidden="true"><?php echo esc_html($group['number']); ?></span>
      </div>
      <p class="eyebrow"><?php echo esc_html($group['short']); ?></p>
      <?php if ($detailed): ?>
        <h2><?php echo esc_html($group['title']); ?></h2>
      <?php else: ?>
        <h3><?php echo esc_html($group['title']); ?></h3>
      <?php endif; ?>
      <p><?php echo esc_html($group['summary']); ?></p>
      <?php if ($detailed): ?>
        <div class="included-services">
          <?php foreach ($group['services'] as $service): ?>
            <div><h3><?php echo esc_html($service); ?></h3><p><?php echo esc_html($descriptions[$service] ?? ''); ?></p></div>
          <?php endforeach; ?>
        </div>
        <a href="<?php echo esc_url(atelier_page_url('start-a-project')); ?>">Discuss <?php echo esc_html(strtolower($group['short'])); ?> services ↗</a>
      <?php else: ?>
        <div class="service-tags">
          <?php foreach ($group['services'] as $service): ?>
            <span><?php echo esc_html($service); ?></span>
          <?php endforeach; ?>
        </div>
        <a href="<?php echo esc_url(atelier_page_url('services')); ?>">Explore <?php echo esc_html(strtolower($group['short'])); ?> services ↗</a>
      <?php endif; ?>
    </article>
  <?php endforeach; ?>
</div>
