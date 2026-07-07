<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="masthead">
  <div class="header-inner">

    <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
      <span class="logo-slash">/</span>FPIVOT
    </a>

    <nav class="primary-nav">
      <?php wp_nav_menu(array(
        'theme_location' => 'primary',
        'container'      => false,
        'fallback_cb'    => function() {
          if (class_exists('WooCommerce'))
            echo '<a href="' . get_permalink(wc_get_page_id('shop')) . '">Sklep</a>';
          echo '<a href="' . home_url('/drony-fpv') . '">FPV</a>';
          echo '<a href="' . home_url('/drony-standardowe') . '">Standardowe</a>';
          echo '<a href="' . home_url('/czesci') . '">Części</a>';
          echo '<a href="' . home_url('/kontakt') . '">Kontakt</a>';
        },
        'items_wrap' => '%3$s',
      )); ?>
    </nav>

    <div class="header-right">
      <?php if (class_exists('WooCommerce')) :
        $c = WC()->cart->get_cart_contents_count(); ?>
        <a href="<?php echo wc_get_cart_url(); ?>" class="cart-btn">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/>
          </svg>
          KOSZYK
          <?php if ($c > 0) : ?><span class="cart-n"><?php echo $c; ?></span><?php endif; ?>
        </a>
      <?php endif; ?>
      <button class="menu-toggle" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>

  </div>
</header>
