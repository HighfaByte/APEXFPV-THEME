<?php get_header(); ?>
<div style="padding:56px 0 32px;border-bottom:1px solid var(--line);">
  <div class="wrap">
    <p class="label" style="margin-bottom:10px;"><?php echo get_the_date(); ?></p>
    <h1 class="t-title" style="max-width:800px;"><?php the_title(); ?></h1>
  </div>
</div>
<div class="wrap" style="padding-top:48px;padding-bottom:80px;">
  <?php while(have_posts()):the_post(); ?>
    <?php if(has_post_thumbnail()): ?>
      <div class="reveal" style="margin-bottom:40px;overflow:hidden;border:1px solid var(--line);">
        <?php the_post_thumbnail('full',array('style'=>'width:100%;max-height:480px;object-fit:cover;display:block;')); ?>
      </div>
    <?php endif; ?>
    <div class="reveal" style="max-width:720px;font-size:16px;line-height:1.85;color:var(--text-2);">
      <?php the_content(); ?>
    </div>
    <div style="margin-top:48px;padding-top:24px;border-top:1px solid var(--line);display:flex;gap:16px;flex-wrap:wrap;">
      <?php $prev=get_previous_post(); $next=get_next_post();
      if($prev): ?><a href="<?php echo get_permalink($prev); ?>" class="btn btn-outline">← <?php echo get_the_title($prev); ?></a><?php endif;
      if($next): ?><a href="<?php echo get_permalink($next); ?>" class="btn btn-outline"><?php echo get_the_title($next); ?> →</a><?php endif; ?>
    </div>
  <?php endwhile; ?>
</div>
<?php get_footer(); ?>
