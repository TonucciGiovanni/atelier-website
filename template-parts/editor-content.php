<?php
$current_page = get_queried_object();
if (!$current_page instanceof WP_Post || trim($current_page->post_content) === '') {
    return;
}
?>
<section class="section white">
  <div class="content-page entry-content">
    <?php echo apply_filters('the_content', $current_page->post_content); ?>
  </div>
</section>
