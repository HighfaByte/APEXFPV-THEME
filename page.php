<?php get_header(); ?>

<header class="page-hero">
  <div class="wrap">
    <div class="section-tag">APEX FPV</div>
    <h1><?php the_title(); ?></h1>
  </div>
</header>

<div class="wrap">
  <?php while (have_posts()) : the_post(); ?>
    <article class="apex-content">
      <?php the_content(); ?>
    </article>
  <?php endwhile; ?>
</div>

<?php get_footer(); ?>
