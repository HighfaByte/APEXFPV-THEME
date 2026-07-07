<?php get_header(); ?>

<div class="error-wrap">
  <div class="section-tag" style="justify-content:center;">Signal Lost</div>
  <div class="error-code"><span>4</span>0<span>4</span></div>
  <h1 style="font-family:var(--font-display);font-size:clamp(1.4rem,4vw,2.5rem);text-transform:uppercase;margin:1rem 0 .75rem;">Strona nie odnaleziona</h1>
  <p style="color:var(--muted);max-width:440px;margin:0 auto 2.5rem;">Dron zgubił sygnał GPS. Ta strona nie istnieje lub została przeniesiona.</p>
  <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-primary">← Wróć do domu</a>
    <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="btn-outline">Kontakt</a>
  </div>
</div>

<?php get_footer(); ?>
