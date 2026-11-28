<?php
$homepage = !empty($args['homepage']);
$limit = max(1, (int) ($args['limit'] ?? 9));
$current = $homepage ? 1 : max(1, isset($_GET['insights_page']) ? absint($_GET['insights_page']) : 1);
$sample = get_page_by_path('hello-world', OBJECT, 'post');
$exclude_sample = $sample instanceof WP_Post && $sample->post_title === 'Hello world!' ? [$sample->ID] : [];
$articles = new WP_Query(['post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => $limit, 'paged' => $current, 'ignore_sticky_posts' => true, 'post__not_in' => $exclude_sample]);
if ($homepage && !$articles->have_posts()) {
    return;
}
?>
<section class="section white" id="insights">
  <div class="section-head"><p class="eyebrow">From the Studio</p><h2>Notes and perspectives.</h2></div>
  <?php if ($articles->have_posts()): ?>
    <div class="insights-grid">
      <?php while ($articles->have_posts()): $articles->the_post(); ?>
        <article class="insight-card">
          <?php if (has_post_thumbnail()): ?>
            <a class="insight-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail('medium_large', ['loading' => 'lazy', 'decoding' => 'async', 'alt' => '']); ?></a>
          <?php endif; ?>
          <p class="eyebrow"><?php echo esc_html(get_the_date()); ?></p>
          <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
          <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 28)); ?></p>
          <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr('Read ' . get_the_title()); ?>">Read article ↗</a>
        </article>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
    <?php if ($homepage): ?>
      <p class="center-link"><a href="<?php echo esc_url(atelier_page_url('insights')); ?>">Explore all insights →</a></p>
    <?php elseif ($articles->max_num_pages > 1): ?>
      <nav class="pagination" aria-label="Insights pages"><?php echo wp_kses_post(paginate_links(['base' => str_replace('999999999', '%#%', esc_url_raw(add_query_arg('insights_page', 999999999, atelier_page_url('insights')))), 'format' => '', 'current' => $current, 'total' => $articles->max_num_pages])); ?></nav>
    <?php endif; ?>
  <?php else: ?>
    <?php if ($current > 1): ?>
      <p class="center-link"><a href="<?php echo esc_url(atelier_page_url('insights')); ?>">Return to insights</a></p>
    <?php else: ?>
      <p class="center-link">Our first studio notes are in the works. In the meantime, explore our <a href="<?php echo esc_url(atelier_page_url('services')); ?>">services</a>.</p>
    <?php endif; ?>
  <?php endif; ?>
</section>
