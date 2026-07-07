<?php defined('ABSPATH') || exit; get_header(); ?>

<div class="shop-header" style="padding:64px 0 40px;border-bottom:1px solid var(--line);position:relative;overflow:hidden;">
  <div style="position:absolute;inset:0;pointer-events:none;opacity:.04;display:flex;align-items:center;justify-content:flex-end;padding-right:6%;">
    <svg width="280" height="280" viewBox="0 0 80 80" fill="none">
      <line x1="40" y1="40" x2="13" y2="13" stroke="#C8FF00" stroke-width="1.5"/>
      <line x1="40" y1="40" x2="67" y2="13" stroke="#C8FF00" stroke-width="1.5"/>
      <line x1="40" y1="40" x2="13" y2="67" stroke="#C8FF00" stroke-width="1.5"/>
      <line x1="40" y1="40" x2="67" y2="67" stroke="#C8FF00" stroke-width="1.5"/>
      <circle cx="13" cy="13" r="6" stroke="#C8FF00" stroke-width="1"/>
      <circle cx="67" cy="13" r="6" stroke="#C8FF00" stroke-width="1"/>
      <circle cx="13" cy="67" r="6" stroke="#C8FF00" stroke-width="1"/>
      <circle cx="67" cy="67" r="6" stroke="#C8FF00" stroke-width="1"/>
      <rect x="33" y="33" width="14" height="14" rx="2" stroke="#C8FF00" stroke-width="1.5"/>
    </svg>
  </div>
  <div class="wrap">
    <p class="label" style="margin-bottom:12px;">Sklep</p>
    <h1 class="t-title glitch" data-g="WSZYSTKIE PRODUKTY">WSZYSTKIE PRODUKTY</h1>
    <?php if(class_exists('WooCommerce')): ?>
      <p class="t-body" style="margin-top:10px;color:var(--text-3);"><?php woocommerce_result_count(); ?></p>
    <?php endif; ?>
  </div>
</div>

<?php if(class_exists('WooCommerce')):
  $cats=get_terms(array('taxonomy'=>'product_cat','hide_empty'=>true,'exclude'=>array(get_option('default_product_cat'))));
?>
<div class="cat-bar">
  <div class="cat-bar-inner">
    <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>"
       class="cat-tab <?php echo !is_product_category()?'active':''; ?>">Wszystko</a>
    <?php if(!empty($cats)&&!is_wp_error($cats)):
      foreach($cats as $cat): ?>
        <a href="<?php echo get_term_link($cat); ?>"
           class="cat-tab <?php echo is_product_category($cat->slug)?'active':''; ?>">
          <?php echo esc_html($cat->name); ?>
          <span style="margin-left:6px;opacity:.4;font-size:10px;"><?php echo $cat->count; ?></span>
        </a>
      <?php endforeach;
    endif; ?>
  </div>
</div>
<?php endif; ?>

<div class="woo-wrap" style="padding-top:48px;padding-bottom:80px;">
  <?php if(woocommerce_product_loop()):
    do_action('woocommerce_before_shop_loop');
    woocommerce_product_loop_start();
    while(have_posts()):the_post();wc_get_template_part('content','product');endwhile;
    woocommerce_product_loop_end();
    do_action('woocommerce_after_shop_loop');
  else: ?>
    <div style="text-align:center;padding:80px 0;">
      <p class="t-sub" style="color:var(--text-3);margin-bottom:12px;">Brak produktów</p>
      <p class="t-body" style="margin-bottom:24px;">Nie znaleziono produktów.</p>
      <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="btn btn-outline">Wróć do sklepu</a>
    </div>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
