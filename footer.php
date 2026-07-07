<footer id="colophon">
  <div class="wrap">
    <div class="footer-top">
      <div class="footer-brand">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" style="margin-bottom:14px;display:inline-flex;">
          <span class="logo-slash">/</span>FPIVOT
        </a>
        <p class="footer-tagline">Sprzęt FPV i drony dla pilotów wszystkich poziomów. Testowany. Sprawdzony. Szybko wysłany.</p>
      </div>
      <div>
        <p class="footer-col-lbl">Sklep</p>
        <div class="footer-links">
          <?php if (class_exists('WooCommerce')) : ?>
            <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>">Wszystkie produkty</a>
          <?php endif; ?>
          <a href="<?php echo home_url('/drony-fpv'); ?>">Drony FPV</a>
          <a href="<?php echo home_url('/drony-gps'); ?>">Drony GPS</a>
          <a href="<?php echo home_url('/gogle-fpv'); ?>">Gogle FPV</a>
          <a href="<?php echo home_url('/czesci'); ?>">Części & Akcesoria</a>
        </div>
      </div>
      <div>
        <p class="footer-col-lbl">Informacje</p>
        <div class="footer-links">
          <a href="<?php echo home_url('/o-nas'); ?>">O nas</a>
          <a href="<?php echo home_url('/dostawa'); ?>">Dostawa</a>
          <a href="<?php echo home_url('/zwroty'); ?>">Zwroty</a>
          <a href="<?php echo home_url('/regulamin'); ?>">Regulamin</a>
        </div>
      </div>
      <div>
        <p class="footer-col-lbl">Kontakt</p>
        <div class="footer-links">
          <a href="mailto:hello@fpivot.pl">hello@fpivot.pl</a>
          <a href="#">Instagram</a>
          <a href="#">YouTube</a>
          <a href="#">Facebook</a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> Fpivot. Wszelkie prawa zastrzeżone.</p>
      <div style="display:flex;gap:20px;">
        <a href="<?php echo home_url('/polityka-prywatnosci'); ?>">Polityka prywatności</a>
        <a href="<?php echo home_url('/regulamin'); ?>">Regulamin</a>
      </div>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
