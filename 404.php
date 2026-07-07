<?php get_header(); ?>

<div style="min-height:calc(100vh - 64px);display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;">

  <!-- Background speed lines -->
  <div class="speed-lines" id="err-speed" style="position:absolute;inset:0;"></div>

  <!-- Grid background -->
  <div style="position:absolute;inset:0;pointer-events:none;opacity:.03;background-image:linear-gradient(var(--line-s) 1px,transparent 1px),linear-gradient(90deg,var(--line-s) 1px,transparent 1px);background-size:48px 48px;"></div>

  <div style="text-align:center;position:relative;z-index:2;padding:40px var(--ph);">

    <!-- Drone animation -->
    <div id="drone-404-wrap" style="display:flex;justify-content:center;margin-bottom:40px;cursor:pointer;" title="Kliknij mnie">
      <!-- JS injects drone SVG here -->
    </div>

    <!-- 404 -->
    <div style="font-family:var(--font-d);font-size:clamp(96px,20vw,220px);line-height:.85;letter-spacing:6px;color:var(--text);position:relative;">
      <span style="color:var(--y);">4</span>0<span style="color:var(--y);">4</span>
      <div style="position:absolute;inset:0;font-family:var(--font-d);font-size:clamp(96px,20vw,220px);letter-spacing:6px;color:rgba(200,255,0,.08);transform:translate(3px,3px);pointer-events:none;line-height:.85;">
        <span>4</span>0<span>4</span>
      </div>
    </div>

    <!-- Terminal line -->
    <div style="display:flex;align-items:center;justify-content:center;gap:8px;margin:20px 0 12px;font-family:var(--font-b);font-size:12px;letter-spacing:3px;text-transform:uppercase;color:var(--y);">
      <span>SIGNAL_LOST</span>
      <span class="cursor-blink"></span>
    </div>

    <h1 style="font-family:var(--font-d);font-size:clamp(20px,4vw,48px);letter-spacing:2px;color:var(--text);margin-bottom:14px;">STRONA NIE ODNALEZIONA</h1>
    <p style="font-size:15px;color:var(--text-2);max-width:440px;margin:0 auto 36px;line-height:1.7;">Dron zgubił sygnał GPS. Ta strona nie istnieje lub została przeniesiona.</p>

    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
      <a href="<?php echo home_url('/'); ?>" class="btn btn-primary">← Wróć do domu</a>
      <?php if(class_exists('WooCommerce')): ?>
        <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="btn btn-outline">Do sklepu</a>
      <?php endif; ?>
    </div>

    <!-- Quick links -->
    <div style="margin-top:56px;border-top:1px solid var(--line);padding-top:36px;display:flex;gap:32px;justify-content:center;flex-wrap:wrap;">
      <?php
      $links = array(
        array(home_url('/'), 'Strona główna'),
        array(class_exists('WooCommerce') ? get_permalink(wc_get_page_id('shop')) : '#', 'Sklep'),
        array(home_url('/kontakt'), 'Kontakt'),
      );
      foreach($links as $l): ?>
        <a href="<?php echo esc_url($l[0]); ?>"
           style="font-size:12px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--text-3);transition:color .2s;"
           onmouseover="this.style.color='var(--y)'" onmouseout="this.style.color='var(--text-3)'">
          <?php echo esc_html($l[1]); ?>
        </a>
      <?php endforeach; ?>
    </div>

  </div>
</div>

<script>
(function(){
  /* Speed lines */
  var w=document.getElementById('err-speed');
  if(w){
    for(var i=0;i<16;i++){
      var l=document.createElement('div');l.className='speed-line';
      l.style.cssText='top:'+(3+Math.random()*94)+'%;width:'+(60+Math.random()*280)+'px;animation-duration:'+(0.8+Math.random()*2.5)+'s;animation-delay:'+(Math.random()*4)+'s;opacity:'+(0.12+Math.random()*0.5)+';';
      w.appendChild(l);
    }
  }
})();
</script>

<?php get_footer(); ?>
