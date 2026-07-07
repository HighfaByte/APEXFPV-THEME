<?php get_header(); ?>

<header class="page-hero">
  <div class="wrap">
    <div class="section-tag">APEX FPV</div>
    <h1>
      <?php
      if (is_search()) {
        echo 'Wyniki: ' . esc_html(get_search_query());
      } elseif (is_archive()) {
        the_archive_title();
      } else {
        $blog_title = get_the_title(get_option('page_for_posts'));
        echo esc_html($blog_title ?: 'Aktualności');
      }
      ?>
    </h1>
  </div>
</header>

<div class="wrap" style="padding:4rem 0 6rem;">
  <?php if (have_posts()) : ?>
    <div style="display:grid;gap:1px;background:var(--border);border:1px solid var(--border);">
      <?php while (have_posts()) : the_post(); ?>
        <a href="<?php the_permalink(); ?>" style="display:block;background:var(--card-bg);padding:2rem clamp(1.5rem,4vw,2.5rem);transition:background .2s;"
           onmouseover="this.style.background='var(--dark)'" onmouseout="this.style.background='var(--card-bg)'">
          <div class="section-tag" style="margin-bottom:.6rem;"><?php echo esc_html(get_the_date()); ?></div>
          <h2 style="font-family:var(--font-display);font-size:clamp(1.4rem,3vw,2rem);font-weight:800;text-transform:uppercase;margin-bottom:.5rem;"><?php the_title(); ?></h2>
          <p style="color:var(--muted);max-width:640px;"><?php echo esc_html(get_the_excerpt()); ?></p>
        </a>
      <?php endwhile; ?>
    </div>

    <div style="margin-top:2.5rem;">
      <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→')); ?>
    </div>
  <?php else : ?>
    <article class="apex-content">
      <p>Brak wpisów do wyświetlenia.</p>
      <p><a href="<?php echo esc_url(home_url('/')); ?>">← Wróć na stronę główną</a></p>
    </article>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
