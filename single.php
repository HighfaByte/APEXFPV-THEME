<?php get_header(); ?>

<header class="page-hero">
  <div class="wrap">
    <div class="section-tag"><?php echo esc_html(get_the_date()); ?></div>
    <h1><?php the_title(); ?></h1>
  </div>
</header>

<div class="wrap">
  <?php while (have_posts()) : the_post(); ?>
    <article class="apex-content">
      <?php if (has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('full', array('style' => 'width:100%;max-height:480px;object-fit:cover;')); ?>
      <?php endif; ?>
      <?php the_content(); ?>

      <div style="margin-top:3rem;padding-top:1.5rem;border-top:1px solid var(--border);display:flex;gap:1rem;flex-wrap:wrap;">
        <?php
        $prev = get_previous_post();
        $next = get_next_post();
        if ($prev) : ?><a href="<?php echo esc_url(get_permalink($prev)); ?>" class="btn-outline">← <?php echo esc_html(get_the_title($prev)); ?></a><?php endif;
        if ($next) : ?><a href="<?php echo esc_url(get_permalink($next)); ?>" class="btn-outline"><?php echo esc_html(get_the_title($next)); ?> →</a><?php endif; ?>
      </div>
    </article>
  <?php endwhile; ?>
</div>

<?php get_footer(); ?>
