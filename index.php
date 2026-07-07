<?php get_header(); ?>

<!-- TICKER -->
<div class="ticker">
  <div class="ticker-track">
    <?php
    $items = ['FPV Racing','·','Freestyle','·','Cinematic','·','Long Range','·','Części & Akcesoria','·','Gogle FPV','·','Sterowniki','·','Drony GPS','·','FPV Racing','·','Freestyle','·','Cinematic','·','Long Range','·','Części & Akcesoria','·','Gogle FPV','·','Sterowniki','·','Drony GPS'];
    foreach ($items as $item) : ?>
      <span class="<?php echo $item === '·' ? 'ticker-dot' : ''; ?>"><?php echo $item; ?></span>
    <?php endforeach; ?>
  </div>
</div>

<!-- HERO -->
<section class="hero">
  <div class="hero-left">
    <p class="label">Nowa kolekcja 2026</p>
    <h1 class="t-hero">FLY<br><span class="hl">FASTER.</span></h1>
    <p class="t-body">Od pierwszego drona po zaawansowane FPV race quady — Fpivot to jedno miejsce dla pilotów wszystkich poziomów. Sprzęt który nie odpuszcza.</p>
    <div class="hero-cta">
      <?php if (class_exists('WooCommerce')) : ?>
        <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="btn btn-primary">Zobacz sklep →</a>
      <?php else : ?>
        <a href="#produkty" class="btn btn-primary">Zobacz sklep →</a>
      <?php endif; ?>
      <a href="<?php echo home_url('/drony-fpv'); ?>" class="btn btn-outline">Drony FPV</a>
    </div>
    <div class="hero-stats">
      <div><div class="hstat-val">200+</div><div class="hstat-lbl">produktów</div></div>
      <div><div class="hstat-val">FPV</div><div class="hstat-lbl">& standardowe</div></div>
      <div><div class="hstat-val">48H</div><div class="hstat-lbl">wysyłka</div></div>
      <div><div class="hstat-val">PL</div><div class="hstat-lbl">support</div></div>
    </div>
  </div>
  <div class="hero-right">
    <div class="speed-lines"></div>
    <div class="scan-overlay"></div>
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero.jpg"
         alt="Fpivot drone"
         onerror="this.style.display='none'">
    <!-- Floating drone widget injected by JS -->
    <div id="hero-drone" style="position:absolute;bottom:36px;right:36px;z-index:3;"></div>
    <!-- Radar widget injected by JS -->
    <div id="radar-slot" style="position:absolute;top:28px;right:28px;z-index:3;"></div>
  </div>
</section>

<!-- CATEGORY TABS -->
<div class="cat-bar">
  <div class="cat-bar-inner">
    <?php if (class_exists('WooCommerce')) :
      $cats = get_terms(array('taxonomy'=>'product_cat','hide_empty'=>true,'exclude'=>array(get_option('default_product_cat'))));
      if (!empty($cats) && !is_wp_error($cats)) :
        $first = true;
        foreach ($cats as $cat) : ?>
          <a href="<?php echo get_term_link($cat); ?>" class="cat-tab <?php echo $first ? 'active' : ''; ?>">
            <?php echo esc_html($cat->name); ?>
          </a>
          <?php $first = false;
        endforeach;
      else : ?>
        <span class="cat-tab active">Wszystko</span>
        <span class="cat-tab">Drony FPV</span>
        <span class="cat-tab">Drony GPS</span>
        <span class="cat-tab">Gogle FPV</span>
        <span class="cat-tab">Sterowniki</span>
        <span class="cat-tab">Części</span>
      <?php endif;
    else : ?>
      <span class="cat-tab active">Wszystko</span>
      <span class="cat-tab">Drony FPV</span>
      <span class="cat-tab">Drony GPS</span>
      <span class="cat-tab">Gogle FPV</span>
    <?php endif; ?>
  </div>
</div>

<!-- PRODUCTS -->
<section class="section" id="produkty">
  <div class="wrap">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:36px;flex-wrap:wrap;gap:16px;">
      <div>
        <p class="label">W magazynie</p>
        <h2 class="t-sub" style="margin-top:10px;">Nasze produkty</h2>
      </div>
      <?php if (class_exists('WooCommerce')) : ?>
        <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="btn-ghost">
          Wszystkie produkty <span class="arr">→</span>
        </a>
      <?php endif; ?>
    </div>

    <?php if (class_exists('WooCommerce')) :
      $loop = new WP_Query(array('post_type'=>'product','posts_per_page'=>6,'orderby'=>'menu_order','order'=>'ASC'));
      if ($loop->have_posts()) : ?>
        <div class="prod-grid">
          <?php while ($loop->have_posts()) : $loop->the_post(); global $product; ?>
            <div class="pcard">
              <a href="<?php the_permalink(); ?>">
                <div class="pcard-img">
                  <?php if (has_post_thumbnail()) : the_post_thumbnail('large');
                  else : ?>
                    <div style="width:100%;aspect-ratio:4/3;background:var(--bg-raised);display:flex;align-items:center;justify-content:center;">
                      <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                        <circle cx="12" cy="12" r="4" stroke="#333" stroke-width="1.5"/>
                        <circle cx="36" cy="12" r="4" stroke="#333" stroke-width="1.5"/>
                        <circle cx="12" cy="36" r="4" stroke="#333" stroke-width="1.5"/>
                        <circle cx="36" cy="36" r="4" stroke="#333" stroke-width="1.5"/>
                        <rect x="20" y="20" width="8" height="8" rx="1" stroke="#444" stroke-width="1.5"/>
                        <line x1="12" y1="16" x2="20" y2="21" stroke="#333" stroke-width="1"/>
                        <line x1="36" y1="16" x2="28" y2="21" stroke="#333" stroke-width="1"/>
                        <line x1="12" y1="32" x2="20" y2="27" stroke="#333" stroke-width="1"/>
                        <line x1="36" y1="32" x2="28" y2="27" stroke="#333" stroke-width="1"/>
                      </svg>
                    </div>
                  <?php endif; ?>
                  <?php if ($product->is_on_sale()) : ?><span class="pcard-tag">Sale</span><?php endif; ?>
                  <?php if ($product->is_featured()) : ?><span class="pcard-tag">Hot</span><?php endif; ?>
                </div>
                <div class="pcard-body">
                  <div class="pcard-name"><?php the_title(); ?></div>
                  <div class="pcard-sub"><?php echo wp_trim_words(get_the_excerpt(), 8); ?></div>
                </div>
              </a>
              <div class="pcard-footer">
                <div class="pcard-price"><?php echo $product->get_price_html(); ?></div>
                <button class="pcard-add" onclick="location.href='<?php the_permalink(); ?>'" aria-label="Dodaj">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                  </svg>
                </button>
              </div>
            </div>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      <?php else : ?>
        <p style="color:var(--text-3);text-align:center;padding:64px 0;">Dodaj produkty w WooCommerce → Produkty</p>
      <?php endif;
    endif; ?>
  </div>
</section>

<!-- BRANDS STRIP -->
<div class="brands-strip">
  <div class="wrap">
    <div class="brands-inner">
      <span class="brands-lbl">Dostępne marki:</span>
      <span class="brand-item">DJI</span>
      <span class="brand-item">BETAFPV</span>
      <span class="brand-item">IFLIGHT</span>
      <span class="brand-item">GEPRC</span>
      <span class="brand-item">RADIOMASTER</span>
      <span class="brand-item">WALKSNAIL</span>
    </div>
  </div>
</div>

<!-- FEATURED PRODUCT -->
<?php
$fq = new WP_Query(array('post_type'=>'product','posts_per_page'=>1,'meta_key'=>'_featured','meta_value'=>'yes'));
if (!$fq->have_posts()) $fq = new WP_Query(array('post_type'=>'product','posts_per_page'=>1));
if (class_exists('WooCommerce') && $fq->have_posts()) : $fq->the_post(); global $product; ?>
<section class="featured">
  <div class="feat-visual">
    <?php if (has_post_thumbnail()) : the_post_thumbnail('full',array('style'=>'width:100%;height:100%;object-fit:cover;'));
    else : ?><div style="width:100%;min-height:560px;background:var(--bg-raised);"></div><?php endif; ?>
    <p class="feat-label">Fpivot / <?php the_title(); ?></p>
  </div>
  <div class="feat-body">
    <div class="feat-top">
      <p class="label">Polecany sprzęt</p>
      <h2 class="t-title" style="margin-top:14px;"><?php the_title(); ?></h2>
      <p class="t-body" style="margin-top:14px;"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
      <div class="spec-table">
        <div class="spec-row"><span class="spec-k">Typ</span><span class="spec-v">FPV Racing Quad</span></div>
        <div class="spec-row"><span class="spec-k">Rozmiar</span><span class="spec-v">5 cali</span></div>
        <div class="spec-row"><span class="spec-k">Czas lotu</span><span class="spec-v">~8 min</span></div>
        <div class="spec-row"><span class="spec-k">Maks. prędkość</span><span class="spec-v">140 km/h</span></div>
        <div class="spec-row"><span class="spec-k">Waga</span><span class="spec-v">~280g</span></div>
      </div>
    </div>
    <div class="feat-bottom">
      <div>
        <div class="feat-price-lbl">CENA</div>
        <div class="feat-price"><?php echo $product->get_price_html(); ?></div>
      </div>
      <a href="<?php the_permalink(); ?>" class="btn btn-primary">Kup teraz →</a>
    </div>
  </div>
</section>
<?php wp_reset_postdata(); endif; ?>

<!-- STATS BAND -->
<div class="stats-band">
  <div class="sband-item"><div class="sband-val">200<span>+</span></div><div class="sband-lbl">Produktów w sklepie</div></div>
  <div class="sband-item"><div class="sband-val"><span>do</span> 48H</div><div class="sband-lbl">Czas wysyłki</div></div>
  <div class="sband-item"><div class="sband-val">30<span>d</span></div><div class="sband-lbl">Zwrot bez pytań</div></div>
  <div class="sband-item"><div class="sband-val">PL</div><div class="sband-lbl">Wsparcie techniczne</div></div>
</div>

<!-- CATEGORIES TILES -->
<section class="cats-section">
  <div class="wrap">
    <p class="label">Przeglądaj</p>
    <h2 class="t-title" style="margin-top:10px;">Kategorie</h2>
    <div class="cats-grid">
      <?php if (class_exists('WooCommerce')) :
        $cats = get_terms(array('taxonomy'=>'product_cat','hide_empty'=>true,'number'=>4,'exclude'=>array(get_option('default_product_cat'))));
        if (!empty($cats) && !is_wp_error($cats)) :
          foreach ($cats as $cat) :
            $thumb_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
            $img = $thumb_id ? wp_get_attachment_url($thumb_id) : ''; ?>
            <a href="<?php echo get_term_link($cat); ?>" class="cat-tile">
              <?php if ($img) : ?><img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($cat->name); ?>"><?php else : ?><div style="width:100%;height:100%;background:var(--bg-raised);"></div><?php endif; ?>
              <div class="cat-tile-body">
                <div class="cat-tile-name"><?php echo esc_html(strtoupper($cat->name)); ?></div>
                <div class="cat-tile-count"><?php echo $cat->count; ?> produktów</div>
              </div>
            </a>
          <?php endforeach;
        else : ?>
          <a href="#" class="cat-tile"><div style="width:100%;height:100%;background:var(--bg-raised);"></div><div class="cat-tile-body"><div class="cat-tile-name">DRONY FPV</div><div class="cat-tile-count">Racing, freestyle, long range</div></div></a>
          <a href="#" class="cat-tile"><div style="width:100%;height:100%;background:var(--bg-raised);"></div><div class="cat-tile-body"><div class="cat-tile-name">DRONY GPS</div><div class="cat-tile-count">Foto, wideo, profesjonalne</div></div></a>
          <a href="#" class="cat-tile"><div style="width:100%;height:100%;background:var(--bg-raised);"></div><div class="cat-tile-body"><div class="cat-tile-name">GOGLE FPV</div><div class="cat-tile-count">Analogowe i cyfrowe</div></div></a>
          <a href="#" class="cat-tile"><div style="width:100%;height:100%;background:var(--bg-raised);"></div><div class="cat-tile-body"><div class="cat-tile-name">CZĘŚCI</div><div class="cat-tile-count">Silniki, FC, ESC i więcej</div></div></a>
        <?php endif;
      else : ?>
        <a href="#" class="cat-tile"><div style="width:100%;height:100%;background:var(--bg-raised);"></div><div class="cat-tile-body"><div class="cat-tile-name">DRONY FPV</div></div></a>
        <a href="#" class="cat-tile"><div style="width:100%;height:100%;background:var(--bg-raised);"></div><div class="cat-tile-body"><div class="cat-tile-name">DRONY GPS</div></div></a>
        <a href="#" class="cat-tile"><div style="width:100%;height:100%;background:var(--bg-raised);"></div><div class="cat-tile-body"><div class="cat-tile-name">GOGLE FPV</div></div></a>
        <a href="#" class="cat-tile"><div style="width:100%;height:100%;background:var(--bg-raised);"></div><div class="cat-tile-body"><div class="cat-tile-name">CZĘŚCI</div></div></a>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- MANIFESTO -->
<section class="manifesto">
  <div class="wrap">
    <div class="manifesto-grid">
      <div class="manifesto-left">
        <p class="label">Dlaczego Fpivot</p>
        <h2 class="t-title" style="margin-top:14px;">Zbudowane<br>dla <span class="hl">pilotów.</span></h2>
        <p class="t-body" style="margin-top:18px;">Fpivot to nie jest kolejny sklep z elektroniką który ma w ofercie też drony. Jesteśmy pilotami — wiemy czego potrzebujesz i dlaczego to ma znaczenie.</p>
        <a href="<?php echo home_url('/o-nas'); ?>" class="btn btn-outline" style="margin-top:28px;">O nas</a>
      </div>
      <div class="manifesto-right">
        <div class="manifest-item">
          <span class="manifest-n">01</span>
          <div>
            <div class="manifest-title">Tylko sprawdzony sprzęt</div>
            <p class="manifest-desc">Każdy produkt w Fpivot był przez nas testowany lub pochodzi od marek z udokumentowaną historią. Zero chińskiego tandemu bez pokrycia.</p>
          </div>
        </div>
        <div class="manifest-item">
          <span class="manifest-n">02</span>
          <div>
            <div class="manifest-title">Support od pilotów</div>
            <p class="manifest-desc">Masz pytanie o ustawienia PID, dobór silnika albo gogle? Nasz support to piloci — rozumieją twoje pytania.</p>
          </div>
        </div>
        <div class="manifest-item">
          <span class="manifest-n">03</span>
          <div>
            <div class="manifest-title">Szybko i bez komplikacji</div>
            <p class="manifest-desc">Zamówienie do 14:00 — wysyłka tego samego dnia. Prosty zwrot, bez tłumaczeń.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
