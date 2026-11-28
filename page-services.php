<?php /* Template Name: Services */ get_header(); ?>
<main id="main-content"><section class="page-hero page-hero--services"><p class="eyebrow">02 · Services</p><h1>Design. Build. Grow.</h1><p>Three connected offers covering everything needed to create, launch and strengthen your digital presence.</p></section>
<section class="section"><?php get_template_part('template-parts/service-cards', null, ['detailed' => true]); ?></section>
<?php get_template_part('template-parts/editor-content'); ?>
</main>
<?php get_footer(); ?>


