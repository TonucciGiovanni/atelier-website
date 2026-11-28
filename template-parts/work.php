<section class="section" id="work">
  <div class="section-head">
    <p class="eyebrow">04 · Selected Work</p>
    <h2>Work shown with honesty and context.</h2>
    <p>Independent projects, studio concepts and confidential contributions are always labelled clearly.</p>
  </div>

  <div class="work-grid">
    <?php
    $work_page = is_page('work');
    $current_page = $work_page ? max(1, isset($_GET['work_page']) ? absint($_GET['work_page']) : 1) : 1;
    $projects = atelier_projects(6, $current_page);

    if ($projects->have_posts()):
        while ($projects->have_posts()):
            $projects->the_post();
            ?>
            <a class="work-card" href="<?php the_permalink(); ?>">
              <?php if (has_post_thumbnail()): ?>
                <?php the_post_thumbnail('large', ['loading' => 'lazy', 'decoding' => 'async', 'alt' => '']); ?>
              <?php else: ?>
                <span class="work-placeholder" aria-hidden="true"></span>
                <span class="work-illustration-label">Illustrative image</span>
              <?php endif; ?>

              <span class="work-copy">
                <small>
                  <?php
                  echo esc_html(
                      atelier_project_classification(get_the_ID())
                  );
                  ?>
                </small>

                <strong><?php the_title(); ?></strong>
                <em><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></em>
              </span>
            </a>
            <?php
        endwhile;

        wp_reset_postdata();
    else:
        ?>
        <div class="work-empty">
          <p><?php echo $current_page > 1 ? 'There are no more projects on this page.' : 'Our portfolio is being prepared for publication. We share projects when their details are ready and cleared for use.'; ?></p>
          <?php if ($current_page > 1): ?><a href="<?php echo esc_url(atelier_page_url('work')); ?>">View the first page of work</a><?php endif; ?>
        </div>
    <?php endif; ?>
  </div>

  <p class="work-note">Every portfolio label reflects the project’s real status. Confidential client information is never disclosed.</p>

  <?php if ($work_page && $projects->max_num_pages > 1): ?>
    <nav class="pagination" aria-label="Portfolio pages"><?php echo wp_kses_post(paginate_links(['base' => str_replace('999999999', '%#%', esc_url_raw(add_query_arg('work_page', 999999999, atelier_page_url('work')))), 'format' => '', 'current' => $current_page, 'total' => $projects->max_num_pages])); ?></nav>
  <?php endif; ?>
  <?php if (!$work_page): ?>
    <p class="center-link">
      <a href="<?php echo esc_url(atelier_page_url('work')); ?>">Explore All Work →</a>
    </p>
  <?php endif; ?>
</section>
