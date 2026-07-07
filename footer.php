<footer class="apex-footer">
  <span class="footer-logo">APEX<span>FPV</span></span>
  <ul class="footer-links">
    <li><a href="<?php echo esc_url(home_url('/regulamin')); ?>">Regulamin</a></li>
    <li><a href="<?php echo esc_url(home_url('/dostawa')); ?>">Dostawa</a></li>
    <li><a href="<?php echo esc_url(home_url('/zwroty')); ?>">Zwroty</a></li>
    <li><a href="<?php echo esc_url(home_url('/polityka-prywatnosci')); ?>">Polityka prywatności</a></li>
    <li><a href="<?php echo esc_url(home_url('/kontakt')); ?>">Kontakt</a></li>
  </ul>
  <span class="footer-copy">&copy; <?php echo date('Y'); ?> APEX FPV. Wszelkie prawa zastrzeżone.</span>
</footer>

<script>
(function () {
  var nav = document.getElementById('navbar');
  if (!nav) return;
  var onScroll = function () {
    if (window.scrollY > 20) nav.classList.add('scrolled');
    else nav.classList.remove('scrolled');
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
