<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="apex-nav is-solid" id="navbar">
  <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-logo">APEX<span>FPV</span></a>
  <ul class="nav-links">
    <li><a href="<?php echo esc_url(home_url('/#features')); ?>">Features</a></li>
    <li><a href="<?php echo esc_url(home_url('/#numbers')); ?>">Engineering</a></li>
    <li><a href="<?php echo esc_url(home_url('/kontakt')); ?>">Kontakt</a></li>
    <li><a href="<?php echo esc_url(home_url('/#cta')); ?>" class="nav-cta">Get Yours</a></li>
  </ul>
</nav>
