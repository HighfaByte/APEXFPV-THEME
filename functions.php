<?php
function fpivot_setup() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('woocommerce');
  add_theme_support('wc-product-gallery-zoom');
  add_theme_support('wc-product-gallery-lightbox');
  add_theme_support('wc-product-gallery-slider');
  add_theme_support('html5', array('search-form','comment-form','gallery','caption'));
  register_nav_menus(array(
    'primary' => 'Primary Navigation',
    'footer'  => 'Footer Navigation',
  ));
}
add_action('after_setup_theme', 'fpivot_setup');

function fpivot_enqueue() {
  wp_enqueue_style('fpivot-style', get_stylesheet_uri(), array(), '1.0.0');
  wp_enqueue_style('fpivot-animations', get_template_directory_uri() . '/assets/css/animations.css', array('fpivot-style'), '1.0.0');
  wp_enqueue_script('fpivot-js', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);
  wp_enqueue_script('fpivot-animations', get_template_directory_uri() . '/assets/js/animations.js', array(), '1.0.0', true);
  if (class_exists('WooCommerce')) {
    wp_localize_script('fpivot-js', 'fpivot_ajax', array('ajax_url' => admin_url('admin-ajax.php')));
  }
}
add_action('wp_enqueue_scripts', 'fpivot_enqueue');

add_filter('woocommerce_enqueue_styles', '__return_empty_array');
remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);

remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);
add_action('woocommerce_before_main_content', function() {
  echo '<div class="woo-wrap" style="padding-top:56px;padding-bottom:80px;">';
}, 10);
add_action('woocommerce_after_main_content', function() { echo '</div>'; }, 10);

add_filter('woocommerce_sale_flash', function() {
  return '<span class="onsale" style="background:#FF6B1A;color:#0a0a0a;border-radius:0;font-size:9px;font-weight:700;letter-spacing:1px;">SALE</span>';
});
add_filter('woocommerce_product_add_to_cart_text',    function() { return 'Dodaj do koszyka'; });
add_filter('woocommerce_product_single_add_to_cart_text', function() { return 'Kup teraz'; });
add_filter('excerpt_length', function() { return 15; });

function fpivot_cart_count() {
  echo class_exists('WooCommerce') ? WC()->cart->get_cart_contents_count() : 0;
  wp_die();
}
add_action('wp_ajax_fpivot_cart_count', 'fpivot_cart_count');
add_action('wp_ajax_nopriv_fpivot_cart_count', 'fpivot_cart_count');

/**
 * Pages every nav/footer link points to. Keyed by slug.
 * Woo category archives (drony-fpv, drony-gps, gogle-fpv, czesci,
 * drony-standardowe) are intentionally excluded – those are product
 * category permalinks owned by WooCommerce, not standalone pages.
 */
function fpivot_required_pages() {
  $note = '<p style="color:var(--grey);font-size:13px;">// Uzupełnij ten dział własną, wiążącą treścią przed publikacją.</p>';
  return array(
    'kontakt' => array(
      'title'   => 'Kontakt',
      // Rendered by page-kontakt.php – content is only a fallback.
      'content' => '<p>Masz pytanie o produkt, zamówienie albo sprzęt FPV? Napisz do nas na <a href="mailto:hello@fpivot.pl">hello@fpivot.pl</a> – odpisujemy w ciągu 24h.</p>',
    ),
    'o-nas' => array(
      'title'   => 'O nas',
      'content' =>
        '<p>Fpivot to sklep dla pilotów FPV i dronów – od pierwszego lotu po zawody. Testujemy każdy produkt, zanim trafi do oferty, i wysyłamy tylko sprzęt, na którym sami latamy.</p>'
        . '<h2>Co nas wyróżnia</h2>'
        . '<ul>'
        . '<li>Sprzęt sprawdzony w locie, nie tylko w katalogu.</li>'
        . '<li>Wysyłka tego samego dnia dla zamówień złożonych do 14:00 (Pon–Pt).</li>'
        . '<li>Współpracujemy wyłącznie z autoryzowanymi dystrybutorami.</li>'
        . '<li>Realne wsparcie techniczne – odpowiada pilot, nie bot.</li>'
        . '</ul>'
        . '<h2>Masz pytanie?</h2>'
        . '<p>Napisz do nas przez <a href="/kontakt">stronę kontaktu</a> lub na <a href="mailto:hello@fpivot.pl">hello@fpivot.pl</a>.</p>',
    ),
    'dostawa' => array(
      'title'   => 'Dostawa',
      'content' =>
        '<p>Zamówienia złożone do 14:00 w dni robocze (Pon–Pt) wysyłamy tego samego dnia. Realizujemy wysyłki na terenie Polski oraz do całej Unii Europejskiej.</p>'
        . '<h2>Czas i koszt dostawy</h2>'
        . '<table>'
        . '<tr><th>Metoda</th><th>Czas</th><th>Koszt</th></tr>'
        . '<tr><td>Kurier (Polska)</td><td>1–2 dni robocze</td><td>do uzupełnienia</td></tr>'
        . '<tr><td>Paczkomat</td><td>1–2 dni robocze</td><td>do uzupełnienia</td></tr>'
        . '<tr><td>Wysyłka UE</td><td>3–6 dni roboczych</td><td>liczony w koszyku</td></tr>'
        . '</table>'
        . '<p>Dokładny koszt dostawy zobaczysz w koszyku przed finalizacją zamówienia.</p>'
        . $note,
    ),
    'zwroty' => array(
      'title'   => 'Zwroty i reklamacje',
      'content' =>
        '<p>Masz <strong>30 dni</strong> na bezproblemowy zwrot zakupionego towaru, licząc od dnia jego otrzymania.</p>'
        . '<h2>Jak zwrócić produkt</h2>'
        . '<ul>'
        . '<li>Napisz do nas na <a href="mailto:hello@fpivot.pl">hello@fpivot.pl</a> z numerem zamówienia.</li>'
        . '<li>Odeślij produkt w stanie nienaruszonym, najlepiej w oryginalnym opakowaniu.</li>'
        . '<li>Zwrot środków realizujemy po otrzymaniu i sprawdzeniu przesyłki.</li>'
        . '</ul>'
        . '<h2>Reklamacje</h2>'
        . '<p>Jeśli produkt jest wadliwy, skontaktuj się z nami – rozpatrzymy reklamację zgodnie z obowiązującymi przepisami.</p>'
        . $note,
    ),
    'regulamin' => array(
      'title'   => 'Regulamin',
      'content' =>
        '<p>Niniejszy regulamin określa zasady korzystania ze sklepu internetowego Fpivot oraz warunki składania zamówień.</p>'
        . '<h2>1. Postanowienia ogólne</h2>' . $note
        . '<h2>2. Składanie zamówień</h2>' . $note
        . '<h2>3. Ceny i płatności</h2>' . $note
        . '<h2>4. Dostawa</h2>'
        . '<p>Zasady i koszty dostawy opisaliśmy na stronie <a href="/dostawa">Dostawa</a>.</p>'
        . '<h2>5. Odstąpienie od umowy i zwroty</h2>'
        . '<p>Szczegóły znajdziesz na stronie <a href="/zwroty">Zwroty i reklamacje</a>.</p>'
        . '<h2>6. Reklamacje</h2>' . $note
        . '<h2>7. Postanowienia końcowe</h2>' . $note,
    ),
    'polityka-prywatnosci' => array(
      'title'   => 'Polityka prywatności',
      'content' =>
        '<p>Dbamy o Twoje dane osobowe i przetwarzamy je zgodnie z RODO. Poniżej znajdziesz informacje o tym, jak to robimy.</p>'
        . '<h2>1. Administrator danych</h2>' . $note
        . '<h2>2. Jakie dane zbieramy</h2>' . $note
        . '<h2>3. Cel przetwarzania danych</h2>' . $note
        . '<h2>4. Pliki cookies</h2>' . $note
        . '<h2>5. Twoje prawa</h2>'
        . '<ul>'
        . '<li>Prawo dostępu do danych i ich sprostowania.</li>'
        . '<li>Prawo do usunięcia danych („prawo do bycia zapomnianym”).</li>'
        . '<li>Prawo do ograniczenia przetwarzania oraz wniesienia sprzeciwu.</li>'
        . '</ul>'
        . '<h2>6. Kontakt w sprawie danych</h2>'
        . '<p>W sprawach dotyczących danych osobowych napisz na <a href="mailto:hello@fpivot.pl">hello@fpivot.pl</a>.</p>'
        . $note,
    ),
  );
}

/**
 * Create any missing required page once, so every theme link resolves.
 * Idempotent per-slug; guarded by an option so it runs only when needed.
 * Uses admin_init because after_switch_theme won't fire for an already
 * active theme.
 */
function fpivot_provision_pages() {
  if (get_option('fpivot_pages_provisioned') === '1') return;

  foreach (fpivot_required_pages() as $slug => $page) {
    if (get_page_by_path($slug, OBJECT, 'page')) continue;
    wp_insert_post(array(
      'post_title'   => $page['title'],
      'post_name'    => $slug,
      'post_content' => $page['content'],
      'post_status'  => 'publish',
      'post_type'    => 'page',
      'post_author'  => 1,
      'comment_status' => 'closed',
      'ping_status'    => 'closed',
    ));
  }

  update_option('fpivot_pages_provisioned', '1');
}
add_action('admin_init', 'fpivot_provision_pages');
