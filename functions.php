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
  return '<span class="onsale" style="background:#C8FF00;color:#0c0c0c;border-radius:0;font-size:9px;font-weight:700;letter-spacing:1px;">SALE</span>';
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
