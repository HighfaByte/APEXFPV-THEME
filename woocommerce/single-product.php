<?php defined('ABSPATH') || exit; get_header(); ?>

<div class="woo-wrap">
<?php while(have_posts()): the_post(); global $product; ?>

<!-- BREADCRUMB -->
<div style="padding:20px 0;border-bottom:1px solid var(--line);">
  <nav style="font-size:12px;color:var(--text-3);letter-spacing:.5px;">
    <a href="<?php echo home_url('/'); ?>" style="color:var(--text-3);" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--text-3)'">Fpivot</a>
    <span style="margin:0 8px;opacity:.3;">/</span>
    <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" style="color:var(--text-3);" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--text-3)'">Sklep</a>
    <span style="margin:0 8px;opacity:.3;">/</span>
    <span style="color:var(--text-2);"><?php the_title(); ?></span>
  </nav>
</div>

<!-- PRODUCT MAIN -->
<div style="display:grid;grid-template-columns:55% 45%;gap:0;border-bottom:1px solid var(--line);">

  <!-- GALLERY PANEL -->
  <div class="reveal-left" style="background:var(--bg-card);position:relative;overflow:hidden;border-right:1px solid var(--line);">
    <div class="speed-lines" id="prod-speed-lines" style="pointer-events:none;"></div>
    <div class="scan-overlay"></div>
    <?php $img_id=$product->get_image_id(); $gal=$product->get_gallery_image_ids(); ?>
    <?php if($img_id): ?>
      <img id="main-img" src="<?php echo wp_get_attachment_image_url($img_id,'full'); ?>" alt="<?php the_title(); ?>"
           style="width:100%;aspect-ratio:4/3;object-fit:cover;filter:brightness(.9);transition:transform .5s ease;display:block;position:relative;z-index:1;">
      <?php if(!empty($gal)): ?>
        <div style="display:flex;gap:2px;padding:2px;background:var(--bg);position:relative;z-index:2;">
          <div onclick="swapImg('<?php echo esc_js(wp_get_attachment_image_url($img_id,'full')); ?>', this)"
               style="width:60px;height:45px;overflow:hidden;cursor:pointer;border:1px solid var(--y);flex-shrink:0;">
            <img src="<?php echo wp_get_attachment_image_url($img_id,'thumbnail'); ?>" style="width:100%;height:100%;object-fit:cover;">
          </div>
          <?php foreach($gal as $gid): ?>
            <div onclick="swapImg('<?php echo esc_js(wp_get_attachment_image_url($gid,'full')); ?>', this)"
                 style="width:60px;height:45px;overflow:hidden;cursor:pointer;border:1px solid var(--line);flex-shrink:0;transition:border-color .2s;"
                 onmouseover="this.style.borderColor='var(--y)'" onmouseout="this.style.borderColor='var(--line)'">
              <img src="<?php echo wp_get_attachment_image_url($gid,'thumbnail'); ?>" style="width:100%;height:100%;object-fit:cover;">
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php else: ?>
      <div style="width:100%;aspect-ratio:4/3;background:var(--bg-raised);display:flex;align-items:center;justify-content:center;position:relative;z-index:1;">
        <svg width="72" height="72" viewBox="0 0 80 80" fill="none">
          <line x1="40" y1="40" x2="13" y2="13" stroke="rgba(200,255,0,.25)" stroke-width="1.5"/>
          <line x1="40" y1="40" x2="67" y2="13" stroke="rgba(200,255,0,.25)" stroke-width="1.5"/>
          <line x1="40" y1="40" x2="13" y2="67" stroke="rgba(200,255,0,.25)" stroke-width="1.5"/>
          <line x1="40" y1="40" x2="67" y2="67" stroke="rgba(200,255,0,.25)" stroke-width="1.5"/>
          <circle cx="13" cy="13" r="6" stroke="rgba(200,255,0,.25)" stroke-width="1"/>
          <circle cx="67" cy="13" r="6" stroke="rgba(200,255,0,.25)" stroke-width="1"/>
          <circle cx="13" cy="67" r="6" stroke="rgba(200,255,0,.25)" stroke-width="1"/>
          <circle cx="67" cy="67" r="6" stroke="rgba(200,255,0,.25)" stroke-width="1"/>
          <rect x="33" y="33" width="14" height="14" rx="2" fill="rgba(200,255,0,.06)" stroke="rgba(200,255,0,.4)" stroke-width="1.5"/>
        </svg>
      </div>
    <?php endif; ?>
    <?php if($product->is_on_sale()): ?>
      <div style="position:absolute;top:16px;left:16px;background:var(--y);color:#0c0c0c;font-size:9px;font-weight:700;letter-spacing:2px;padding:4px 10px;z-index:5;">SALE</div>
    <?php endif; ?>
    <?php if($product->is_featured()): ?>
      <div style="position:absolute;top:<?php echo $product->is_on_sale()?'48px':'16px'; ?>;left:16px;background:var(--bg-raised);border:1px solid var(--y-bd);color:var(--y);font-size:9px;font-weight:700;letter-spacing:2px;padding:4px 10px;z-index:5;">HOT</div>
    <?php endif; ?>
  </div>

  <!-- PRODUCT INFO -->
  <div class="reveal-right" style="padding:44px 40px;display:flex;flex-direction:column;background:var(--bg-card);">

    <?php $terms=get_the_terms(get_the_ID(),'product_cat');
    if($terms&&!is_wp_error($terms)):$tc=reset($terms); ?>
      <a href="<?php echo get_term_link($tc); ?>" class="label" style="margin-bottom:14px;"><?php echo esc_html($tc->name); ?></a>
    <?php endif; ?>

    <h1 style="font-family:var(--font-d);font-size:clamp(32px,5vw,60px);letter-spacing:2px;line-height:.9;color:var(--text);margin-bottom:18px;"><?php the_title(); ?></h1>

    <div style="font-family:var(--font-d);font-size:42px;letter-spacing:1px;color:var(--text);margin-bottom:22px;line-height:1;">
      <?php echo $product->get_price_html(); ?>
    </div>

    <?php if($product->get_short_description()): ?>
      <p style="font-size:14px;line-height:1.75;color:var(--text-2);margin-bottom:24px;max-width:400px;"><?php echo wp_kses_post($product->get_short_description()); ?></p>
    <?php endif; ?>

    <!-- WC form (qty + add to cart) -->
    <?php woocommerce_template_single_add_to_cart(); ?>

    <!-- Specs -->
    <div style="margin-top:28px;border-top:1px solid var(--line);padding-top:22px;">
      <p class="label" style="margin-bottom:14px;">Specyfikacja</p>
      <?php $attrs=$product->get_attributes();
      if(!empty($attrs)):
        foreach($attrs as $attr):
          $label=wc_attribute_label($attr->get_name());
          $values=implode(', ',$attr->get_slugs()); ?>
          <div style="display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid var(--line);font-size:13px;">
            <span style="color:var(--text-3);"><?php echo esc_html($label); ?></span>
            <span style="color:var(--text);font-weight:600;"><?php echo esc_html($values); ?></span>
          </div>
        <?php endforeach;
      else: foreach([['Typ','FPV Quad'],['Rozmiar','5 cali'],['Czas lotu','~8 min'],['Waga','~280g']] as $s): ?>
        <div style="display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid var(--line);font-size:13px;">
          <span style="color:var(--text-3);"><?php echo $s[0]; ?></span>
          <span style="color:var(--text);font-weight:600;"><?php echo $s[1]; ?></span>
        </div>
      <?php endforeach; endif; ?>
    </div>

    <!-- Trust badges -->
    <div style="display:flex;gap:20px;flex-wrap:wrap;margin-top:22px;padding-top:18px;border-top:1px solid var(--line);">
      <?php foreach([['Darmowa dostawa od 300zł'],['30 dni na zwrot'],['Support PL']] as $b): ?>
        <div style="display:flex;align-items:center;gap:7px;font-size:11px;color:var(--text-3);">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="var(--y)" stroke-width="2.5"><path d="M5 12l5 5L20 7"/></svg>
          <?php echo $b[0]; ?>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</div>

<!-- DESCRIPTION + REVIEWS -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:0;border-bottom:1px solid var(--line);">
  <div class="reveal" style="padding:48px;border-right:1px solid var(--line);">
    <p class="label" style="margin-bottom:20px;">Opis produktu</p>
    <div style="font-size:15px;line-height:1.8;color:var(--text-2);">
      <?php the_content(); ?>
    </div>
  </div>
  <div class="reveal" style="padding:48px;">
    <p class="label" style="margin-bottom:20px;">Opinie klientów</p>
    <?php if(comments_open()): comments_template();
    else: ?>
      <p style="font-size:14px;color:var(--text-3);">Brak opinii. Bądź pierwszym recenzentem.</p>
    <?php endif; ?>
  </div>
</div>

<!-- RELATED -->
<?php $rel=wc_get_related_products($product->get_id(),3);
if(!empty($rel)):
  $rq=new WP_Query(array('post_type'=>'product','post__in'=>$rel,'posts_per_page'=>3,'orderby'=>'rand')); ?>
  <div style="padding:56px 0 80px;">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:32px;flex-wrap:wrap;gap:14px;">
      <div>
        <p class="label" style="margin-bottom:8px;">Polecane</p>
        <h2 class="t-sub">Może Ci się spodobać</h2>
      </div>
      <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="btn-ghost">Wszystkie produkty <span class="arr">→</span></a>
    </div>
    <div class="prod-grid">
      <?php while($rq->have_posts()):$rq->the_post(); global $product; ?>
        <div class="pcard reveal">
          <a href="<?php the_permalink(); ?>">
            <div class="pcard-img">
              <?php if(has_post_thumbnail()):the_post_thumbnail('large');
              else: ?><div style="width:100%;aspect-ratio:4/3;background:var(--bg-raised);"></div><?php endif; ?>
            </div>
            <div class="pcard-body">
              <div class="pcard-name"><?php the_title(); ?></div>
              <div class="pcard-sub"><?php echo wp_trim_words(get_the_excerpt(),8); ?></div>
            </div>
          </a>
          <div class="pcard-footer">
            <div class="pcard-price"><?php echo $product->get_price_html(); ?></div>
            <a href="<?php the_permalink(); ?>" class="pcard-add">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </div>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>
<?php endif; ?>

<?php endwhile; ?>
</div>

<script>
function swapImg(src, thumb) {
  var m = document.getElementById('main-img');
  if(!m) return;
  document.querySelectorAll('#prod-speed-lines ~ div div').forEach(function(t){t.style.borderColor='var(--line)';});
  thumb.style.borderColor = 'var(--y)';
  m.style.opacity = '0';
  setTimeout(function(){ m.src = src; m.style.opacity = '1'; }, 150);
}
(function(){
  var w=document.getElementById('prod-speed-lines');
  if(!w)return;
  for(var i=0;i<8;i++){
    var l=document.createElement('div');
    l.className='speed-line';
    l.style.cssText='top:'+(10+Math.random()*80)+'%;width:'+(40+Math.random()*160)+'px;animation-duration:'+(1.2+Math.random()*2.5)+'s;animation-delay:'+(Math.random()*4)+'s;opacity:'+(0.12+Math.random()*0.4)+';';
    w.appendChild(l);
  }
  var mi=document.getElementById('main-img');
  if(mi){
    mi.addEventListener('mouseover',function(){this.style.transform='scale(1.03)';});
    mi.addEventListener('mouseout',function(){this.style.transform='scale(1)';});
  }
})();
</script>

<?php get_footer(); ?>
