<?php get_header(); ?>
<div style="padding:64px 0 40px;border-bottom:1px solid var(--line);position:relative;overflow:hidden;">
  <div class="speed-lines" id="page-speed" style="position:absolute;inset:0;pointer-events:none;opacity:.4;"></div>
  <div class="wrap" style="position:relative;z-index:1;">
    <p class="label" style="margin-bottom:12px;">Fpivot</p>
    <h1 class="t-title"><?php the_title(); ?></h1>
  </div>
</div>
<div class="wrap" style="padding-top:56px;padding-bottom:80px;">
  <?php while(have_posts()):the_post(); ?>
    <div class="reveal" style="max-width:720px;">
      <div class="page-content"><?php the_content(); ?></div>
    </div>
  <?php endwhile; ?>
</div>
<style>
.page-content h2{font-family:var(--font-d);font-size:clamp(22px,3vw,40px);letter-spacing:1px;color:var(--text);margin:36px 0 12px;}
.page-content p{margin-bottom:18px;font-size:15px;line-height:1.8;color:var(--text-2);}
.page-content ul{list-style:none;padding:0;margin-bottom:18px;}
.page-content ul li{padding:6px 0 6px 20px;position:relative;color:var(--text-2);font-size:15px;}
.page-content ul li::before{content:'→';position:absolute;left:0;color:var(--y);font-size:11px;}
.page-content a{color:var(--y);text-decoration:underline;text-underline-offset:3px;}
.page-content table{width:100%;border-collapse:collapse;margin-bottom:24px;}
.page-content th{background:var(--bg-raised);padding:10px 14px;text-align:left;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--text-3);border-bottom:1px solid var(--line);}
.page-content td{padding:10px 14px;border-bottom:1px solid var(--line);color:var(--text-2);font-size:14px;}
</style>
<script>(function(){var w=document.getElementById('page-speed');if(!w)return;for(var i=0;i<8;i++){var l=document.createElement('div');l.className='speed-line';l.style.cssText='top:'+(5+Math.random()*90)+'%;width:'+(50+Math.random()*200)+'px;animation-duration:'+(1.5+Math.random()*3)+'s;animation-delay:'+(Math.random()*5)+'s;opacity:'+(0.08+Math.random()*0.25)+';';w.appendChild(l);}})();</script>
<?php get_footer(); ?>
