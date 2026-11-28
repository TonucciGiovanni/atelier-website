<?php get_header(); ?>
<main id="main-content" class="section content-page">
  <?php while (have_posts()): the_post(); ?>
    <p class="eyebrow"><?php echo esc_html(get_post_type() === 'atelier_project' ? atelier_project_classification(get_the_ID()) : get_post_type_object(get_post_type())->labels->singular_name); ?></p>
    <h1><?php the_title(); ?></h1>
    <?php if (has_post_thumbnail()) the_post_thumbnail('large', ['class' => 'entry-featured-image', 'decoding' => 'async']); ?>
    <div class="entry-content"><?php the_content(); ?></div>
    <p class="center-link"><a href="<?php echo esc_url(atelier_page_url(get_post_type() === 'atelier_project' ? 'work' : (get_post_type() === 'atelier_service' ? 'services' : 'insights'))); ?>">← Return to <?php echo esc_html(get_post_type() === 'atelier_project' ? 'Work' : (get_post_type() === 'atelier_service' ? 'Services' : 'Insights')); ?></a></p>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>


