<?php /* Template Name: Insights */ get_header(); ?>
<main id="main-content">
  <section class="page-hero page-hero--insights"><p class="eyebrow">Atelïer · Insights</p><h1>Ideas that move the work forward.</h1><p>Practical perspectives on design, development, content and digital growth.</p></section>
  <?php get_template_part('template-parts/editor-content'); ?>
  <?php get_template_part('template-parts/insights', null, ['limit' => 9]); ?>
</main><?php get_footer(); ?>
