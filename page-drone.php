<?php
/*
 * Template Name: Drone Landing Page
 */

/* Contact form handler — mirrors page-kontakt.php */
$apex_contact_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fpivot_contact_nonce']) && wp_verify_nonce($_POST['fpivot_contact_nonce'], 'fpivot_contact')) {
  $name    = sanitize_text_field($_POST['contact_name'] ?? '');
  $email   = sanitize_email($_POST['contact_email'] ?? '');
  $subject = sanitize_text_field($_POST['contact_subject'] ?? 'Wiadomość ze strony');
  $message = sanitize_textarea_field($_POST['contact_message'] ?? '');
  if ($name && $email && $message) {
    $to   = get_option('admin_email');
    $body = "Imię: $name\nEmail: $email\n\n$message";
    wp_mail($to, "[APEX FPV] $subject", $body, array("Reply-To: $name <$email>"));
    wp_safe_redirect(home_url('/?sent=1#contact'));
    exit;
  }
}
if (isset($_GET['sent']) && $_GET['sent'] === '1') { $apex_contact_sent = true; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>APEX FPV — Next-Gen Racing Drone</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;900&family=Barlow+Condensed:wght@400;600;700;800;900&display=swap" rel="stylesheet" />

  <style>
    /* ── Reset & Tokens ────────────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --black:        #0a0a0a;
      --dark:         #111113;
      --card-bg:      #16171a;
      --border:       rgba(255,255,255,0.07);
      --orange:       #FF6B1A;
      --orange-glow:  rgba(255,107,26,0.18);
      --teal:         #00E5CC;
      --teal-glow:    rgba(0,229,204,0.14);
      --white:        #FFFFFF;
      --grey:         #6B7280;
      --muted:        rgba(255,255,255,0.45);
      --font-body:    'Inter', system-ui, sans-serif;
      --font-display: 'Barlow Condensed', system-ui, sans-serif;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: var(--font-body);
      background: var(--black);
      color: var(--white);
      overflow-x: hidden;
    }

    /* ── Loader ────────────────────────────────────────────────── */
    #loader {
      position: fixed;
      inset: 0;
      z-index: 1000;
      background: var(--black);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 1.5rem;
      transition: opacity 0.6s ease, visibility 0.6s ease;
    }

    #loader.hidden { opacity: 0; visibility: hidden; pointer-events: none; }

    .loader-logo {
      font-family: var(--font-display);
      font-size: 1.2rem;
      font-weight: 900;
      letter-spacing: 0.35em;
      color: rgba(255,255,255,0.2);
    }
    .loader-logo span { color: var(--orange); }

    .loader-track {
      width: 220px;
      height: 1px;
      background: rgba(255,255,255,0.08);
      position: relative;
      overflow: hidden;
    }

    #loader-fill {
      height: 1px;
      width: 0%;
      background: linear-gradient(90deg, var(--teal), var(--orange));
      transition: width 0.1s linear;
    }

    .loader-label {
      font-size: 0.7rem;
      letter-spacing: 0.16em;
      color: rgba(255,255,255,0.2);
      text-transform: uppercase;
    }

    /* ── Nav ───────────────────────────────────────────────────── */
    nav {
      position: fixed;
      top: 0; left: 0; right: 0;
      z-index: 100;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1.5rem 3rem;
      transition: background 0.3s, border-color 0.3s, padding 0.3s;
      border-bottom: 1px solid transparent;
    }

    nav.scrolled {
      background: rgba(10,10,10,0.92);
      backdrop-filter: blur(14px);
      border-color: var(--border);
      padding: 1rem 3rem;
    }

    .nav-logo {
      font-family: var(--font-display);
      font-size: 1rem;
      font-weight: 900;
      letter-spacing: 0.28em;
      color: var(--white);
      text-transform: uppercase;
    }
    .nav-logo span { color: var(--orange); }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 2.5rem;
      list-style: none;
    }

    .nav-links a {
      font-size: 0.75rem;
      font-weight: 500;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: rgba(255,255,255,0.5);
      text-decoration: none;
      transition: color 0.2s;
    }
    .nav-links a:hover { color: var(--white); }

    .nav-links .nav-cta {
      color: var(--orange);
      border: 1px solid rgba(255,107,26,0.35);
      padding: 0.5rem 1.25rem;
      border-radius: 2rem;
      transition: background 0.2s, color 0.2s;
    }
    .nav-links .nav-cta:hover { background: var(--orange); color: var(--black); }

    /* ── Hero ──────────────────────────────────────────────────── */
    #hero {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      position: relative;
      overflow: hidden;
      padding: 8rem 2rem 6rem;
    }

    /* ambient glows */
    #hero::before {
      content: '';
      position: absolute;
      width: 700px; height: 700px;
      left: -180px; bottom: -200px;
      background: radial-gradient(circle, var(--orange-glow) 0%, transparent 65%);
      pointer-events: none;
    }
    #hero::after {
      content: '';
      position: absolute;
      width: 600px; height: 600px;
      right: -150px; top: 0;
      background: radial-gradient(circle, var(--teal-glow) 0%, transparent 65%);
      pointer-events: none;
    }

    .hero-eyebrow {
      position: relative;
      z-index: 2;
      display: inline-flex;
      align-items: center;
      gap: 0.75rem;
      font-size: 0.68rem;
      font-weight: 700;
      letter-spacing: 0.3em;
      text-transform: uppercase;
      color: var(--teal);
      margin-bottom: 1.75rem;
      opacity: 0;
      animation: fadeUp 0.8s 0.2s ease forwards;
    }
    .hero-eyebrow::before,
    .hero-eyebrow::after {
      content: '';
      display: block;
      width: 28px;
      height: 1px;
      background: var(--teal);
      opacity: 0.5;
    }

    .hero-title {
      position: relative;
      z-index: 2;
      font-family: var(--font-display);
      font-size: clamp(5rem, 14vw, 13rem);
      font-weight: 900;
      line-height: 0.88;
      letter-spacing: -0.01em;
      margin-bottom: 2rem;
      opacity: 0;
      animation: fadeUp 0.8s 0.35s ease forwards;
    }

    .hero-title .line-orange { color: var(--orange); }
    .hero-title .line-dim    { color: rgba(255,255,255,0.2); }

    .hero-subtitle {
      position: relative;
      z-index: 2;
      font-size: clamp(0.9rem, 1.5vw, 1.05rem);
      font-weight: 300;
      color: var(--muted);
      line-height: 1.8;
      max-width: 520px;
      margin-bottom: 2.5rem;
      opacity: 0;
      animation: fadeUp 0.8s 0.5s ease forwards;
    }

    .hero-actions {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 5rem;
      opacity: 0;
      animation: fadeUp 0.8s 0.65s ease forwards;
    }

    .btn-primary {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: var(--orange);
      color: var(--black);
      text-decoration: none;
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 0.9rem 2rem;
      border-radius: 3rem;
      transition: opacity 0.2s, transform 0.2s;
    }
    .btn-primary:hover { opacity: 0.85; transform: translateY(-1px); }

    .btn-outline {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: transparent;
      color: var(--white);
      text-decoration: none;
      font-size: 0.78rem;
      font-weight: 500;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 0.9rem 2rem;
      border-radius: 3rem;
      border: 1px solid rgba(255,255,255,0.15);
      transition: border-color 0.2s, background 0.2s;
    }
    .btn-outline:hover { border-color: rgba(255,255,255,0.4); background: rgba(255,255,255,0.04); }

    .hero-stat-strip {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: center;
      gap: 0;
      opacity: 0;
      animation: fadeUp 0.8s 0.8s ease forwards;
    }

    .hero-stat {
      text-align: center;
      padding: 0 2.5rem;
    }
    .hero-stat:not(:last-child) {
      border-right: 1px solid var(--border);
    }

    .hero-stat strong {
      display: block;
      font-family: var(--font-display);
      font-size: 2.2rem;
      font-weight: 900;
      color: var(--white);
      line-height: 1;
      margin-bottom: 0.2rem;
    }

    .hero-stat span {
      font-size: 0.65rem;
      letter-spacing: 0.12em;
      color: var(--grey);
      text-transform: uppercase;
    }

    .scroll-hint {
      position: absolute;
      bottom: 2rem;
      left: 50%;
      transform: translateX(-50%);
      z-index: 2;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.62rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: rgba(255,255,255,0.2);
      opacity: 0;
      animation: fadeIn 1s 1.4s ease forwards;
    }

    .scroll-line {
      width: 1px;
      height: 40px;
      background: linear-gradient(to bottom, transparent, rgba(255,255,255,0.2));
      animation: scrollPulse 2s ease-in-out infinite;
    }

    @keyframes scrollPulse {
      0%, 100% { transform: scaleY(1); opacity: 1; }
      50% { transform: scaleY(0.7); opacity: 0.4; }
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to   { opacity: 1; }
    }

    /* ── Flipbook Section ──────────────────────────────────────── */
    #flipbook-section {
      position: relative;
      height: 350vh;
    }

    #flipbook-sticky {
      position: sticky;
      top: 0;
      width: 100%;
      height: 100vh;
      overflow: hidden;
    }

    #flipbook-canvas {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      display: block;
    }

    /* scan-line texture */
    #flipbook-sticky::before {
      content: '';
      position: absolute;
      inset: 0;
      background: repeating-linear-gradient(
        to bottom,
        transparent 0px,
        transparent 2px,
        rgba(0,0,0,0.03) 2px,
        rgba(0,0,0,0.03) 4px
      );
      pointer-events: none;
      z-index: 5;
    }

    /* vignette */
    #flipbook-sticky::after {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(ellipse at center, transparent 40%, rgba(10,10,10,0.6) 100%);
      pointer-events: none;
      z-index: 6;
    }

    /* ── Flipbook overlay panels ────────────────────────────────── */
    .fp-panel {
      position: absolute;
      z-index: 10;
      max-width: 340px;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.04s linear;
    }

    .fp-tag {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.62rem;
      font-weight: 700;
      letter-spacing: 0.28em;
      text-transform: uppercase;
      color: var(--teal);
      margin-bottom: 0.75rem;
    }
    .fp-tag::before {
      content: '';
      display: block;
      width: 18px;
      height: 1px;
      background: var(--teal);
    }

    .fp-panel h2 {
      font-family: var(--font-display);
      font-size: clamp(2rem, 3.5vw, 3.2rem);
      font-weight: 900;
      line-height: 1.0;
      letter-spacing: 0.01em;
      color: var(--white);
      margin-bottom: 0.75rem;
    }
    .fp-panel h2 em { font-style: normal; color: var(--orange); }

    .fp-panel p {
      font-size: 0.85rem;
      font-weight: 300;
      line-height: 1.75;
      color: var(--muted);
    }

    #fp-panel-1 { left: 5%; top: 20%; }
    #fp-panel-2 { right: 5%; top: 30%; text-align: right; }
    #fp-panel-2 .fp-tag { justify-content: flex-end; flex-direction: row-reverse; }
    #fp-panel-2 .fp-tag::before { display: none; }
    #fp-panel-2 .fp-tag::after { content: ''; display: block; width: 18px; height: 1px; background: var(--orange); }
    #fp-panel-2 .fp-tag { color: var(--orange); }
    #fp-panel-3 { left: 50%; bottom: 10%; transform: translateX(-50%); text-align: center; max-width: 500px; }
    #fp-panel-3 .fp-tag { justify-content: center; }

    /* X-ray callout dots */
    .xray-callout {
      position: absolute;
      z-index: 11;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.04s linear;
      display: flex;
      align-items: center;
      gap: 0.6rem;
    }
    .xray-callout.right { flex-direction: row-reverse; }

    .xray-dot {
      width: 8px; height: 8px;
      border-radius: 50%;
      background: var(--teal);
      box-shadow: 0 0 10px var(--teal), 0 0 20px rgba(0,229,204,0.5);
      flex-shrink: 0;
      position: relative;
    }
    .xray-dot::after {
      content: '';
      position: absolute;
      inset: -4px;
      border-radius: 50%;
      border: 1px solid rgba(0,229,204,0.35);
      animation: dotPulse 2s ease-in-out infinite;
    }
    @keyframes dotPulse {
      0%, 100% { transform: scale(1);   opacity: 0.7; }
      50%       { transform: scale(1.6); opacity: 0; }
    }

    .xray-line {
      height: 1px; width: 60px;
      background: linear-gradient(to right, var(--teal), transparent);
    }
    .xray-callout.right .xray-line { background: linear-gradient(to left, var(--teal), transparent); }

    .xray-label {
      font-size: 0.68rem;
      font-weight: 600;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--teal);
      white-space: nowrap;
    }

    /* Flipbook progress bar */
    #fp-progress {
      position: absolute;
      bottom: 2rem;
      left: 50%;
      transform: translateX(-50%);
      z-index: 15;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .fp-progress-track {
      width: 140px; height: 1px;
      background: rgba(255,255,255,0.1);
    }

    #fp-fill {
      height: 1px; width: 0%;
      background: linear-gradient(90deg, var(--teal), var(--orange));
      transition: width 0.06s linear;
    }

    .fp-progress-label {
      font-size: 0.62rem;
      letter-spacing: 0.14em;
      color: rgba(255,255,255,0.2);
      text-transform: uppercase;
      font-variant-numeric: tabular-nums;
    }

    /* ── Specs Strip ────────────────────────────────────────────── */
    #specs-strip {
      background: var(--dark);
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
      padding: 2rem 3rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0;
    }

    .spec-divider {
      width: 1px; height: 40px;
      background: var(--border);
      margin: 0 2.5rem;
    }

    .spec-item { text-align: center; }

    .spec-val {
      font-family: var(--font-display);
      font-size: 2rem;
      font-weight: 800;
      color: var(--white);
      line-height: 1;
      margin-bottom: 0.2rem;
    }
    .spec-val span { color: var(--orange); font-size: 1.2rem; }

    .spec-key {
      font-size: 0.62rem;
      letter-spacing: 0.14em;
      color: var(--grey);
      text-transform: uppercase;
    }

    /* ── Features ───────────────────────────────────────────────── */
    #features {
      padding: 8rem 3rem;
      background: var(--black);
      position: relative;
      overflow: hidden;
    }

    #features::before {
      content: '';
      position: absolute;
      width: 600px; height: 600px;
      left: -200px; top: 50%;
      transform: translateY(-50%);
      background: radial-gradient(circle, var(--teal-glow) 0%, transparent 70%);
      pointer-events: none;
    }

    .section-tag {
      display: inline-flex;
      align-items: center;
      gap: 0.6rem;
      font-size: 0.65rem;
      font-weight: 700;
      letter-spacing: 0.28em;
      text-transform: uppercase;
      color: var(--orange);
      margin-bottom: 0.75rem;
    }
    .section-tag::before {
      content: '';
      display: block;
      width: 20px; height: 1px;
      background: var(--orange);
    }

    .section-title {
      font-family: var(--font-display);
      font-size: clamp(2.5rem, 5vw, 4.5rem);
      font-weight: 900;
      line-height: 0.95;
      margin-bottom: 1rem;
    }
    .section-title em {
      font-style: normal;
      background: linear-gradient(90deg, var(--teal), var(--orange));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .section-sub {
      font-size: 0.95rem;
      color: var(--muted);
      line-height: 1.75;
      max-width: 480px;
      margin-bottom: 4rem;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1px;
      background: var(--border);
      border: 1px solid var(--border);
      max-width: 1100px;
      margin: 0 auto;
    }

    .feature-card {
      background: var(--card-bg);
      padding: 2.5rem 2rem;
      transition: background 0.25s;
      position: relative;
      overflow: hidden;
    }
    .feature-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 1px;
      background: linear-gradient(90deg, transparent, var(--teal), transparent);
      opacity: 0;
      transition: opacity 0.3s;
    }
    .feature-card:hover::before { opacity: 1; }
    .feature-card:hover { background: #1a1b1f; }

    .feature-num {
      font-family: var(--font-display);
      font-size: 3.5rem;
      font-weight: 900;
      color: rgba(255,255,255,0.04);
      line-height: 1;
      position: absolute;
      top: 1.5rem; right: 1.5rem;
      pointer-events: none;
    }

    .feature-icon-wrap {
      width: 42px; height: 42px;
      background: var(--orange-glow);
      border: 1px solid rgba(255,107,26,0.2);
      border-radius: 0.6rem;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.5rem;
    }
    .feature-icon-wrap svg { width: 20px; height: 20px; color: var(--orange); }

    .feature-card h3 {
      font-family: var(--font-display);
      font-size: 1.15rem;
      font-weight: 700;
      letter-spacing: 0.04em;
      margin-bottom: 0.5rem;
    }

    .feature-card p {
      font-size: 0.84rem;
      color: var(--muted);
      line-height: 1.75;
    }

    .feature-stat {
      display: inline-block;
      font-family: var(--font-display);
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--teal);
      margin-top: 1rem;
      letter-spacing: 0.04em;
    }

    /* ── Numbers / Manifesto ────────────────────────────────────── */
    #numbers {
      padding: 8rem 3rem;
      background: var(--dark);
      position: relative;
      overflow: hidden;
    }

    #numbers::after {
      content: '';
      position: absolute;
      width: 500px; height: 500px;
      right: -100px; top: 50%;
      transform: translateY(-50%);
      background: radial-gradient(circle, var(--orange-glow) 0%, transparent 70%);
      pointer-events: none;
    }

    .numbers-inner {
      max-width: 1100px;
      margin: 0 auto;
    }

    .numbers-header {
      margin-bottom: 5rem;
    }

    .numbers-list {
      display: flex;
      flex-direction: column;
      gap: 0;
      border-top: 1px solid var(--border);
    }

    .numbers-item {
      display: grid;
      grid-template-columns: 180px 1fr;
      gap: 3rem;
      align-items: start;
      padding: 3rem 0;
      border-bottom: 1px solid var(--border);
      position: relative;
      z-index: 1;
    }

    .numbers-item:hover .numbers-val { color: var(--orange); }

    .numbers-val {
      font-family: var(--font-display);
      font-size: clamp(3.5rem, 6vw, 5.5rem);
      font-weight: 900;
      line-height: 1;
      color: rgba(255,255,255,0.12);
      letter-spacing: -0.02em;
      transition: color 0.3s;
    }

    .numbers-val sub {
      font-size: 0.35em;
      font-weight: 700;
      letter-spacing: 0.08em;
      vertical-align: baseline;
      color: var(--teal);
      opacity: 1;
    }

    .numbers-body {
      padding-top: 0.75rem;
    }

    .numbers-label {
      font-size: 0.62rem;
      font-weight: 700;
      letter-spacing: 0.28em;
      text-transform: uppercase;
      color: var(--teal);
      margin-bottom: 0.75rem;
    }

    .numbers-body h3 {
      font-family: var(--font-display);
      font-size: clamp(1.4rem, 2.5vw, 2rem);
      font-weight: 700;
      color: var(--white);
      margin-bottom: 0.75rem;
      line-height: 1.1;
    }

    .numbers-body p {
      font-size: 0.9rem;
      color: var(--muted);
      line-height: 1.75;
      max-width: 560px;
    }

    /* ── CTA ────────────────────────────────────────────────────── */
    #cta {
      min-height: 80vh;
      background: var(--black);
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 8rem 3rem;
    }

    #cta::before {
      content: '';
      position: absolute;
      inset: 0;
      background:
        radial-gradient(ellipse at 30% 50%, var(--teal-glow) 0%, transparent 60%),
        radial-gradient(ellipse at 70% 50%, var(--orange-glow) 0%, transparent 60%);
    }

    .cta-content {
      position: relative;
      z-index: 2;
      max-width: 700px;
    }

    .cta-content .section-tag {
      justify-content: center;
      margin-bottom: 1rem;
    }
    .cta-content .section-tag::before { display: none; }

    .cta-content h2 {
      font-family: var(--font-display);
      font-size: clamp(3rem, 7vw, 7rem);
      font-weight: 900;
      line-height: 0.92;
      margin-bottom: 1.25rem;
    }
    .cta-content h2 em { font-style: normal; color: var(--orange); }

    .cta-content p {
      font-size: 1rem;
      color: var(--muted);
      font-weight: 300;
      line-height: 1.75;
      margin-bottom: 3rem;
    }

    .cta-form {
      display: flex;
      gap: 0;
      max-width: 460px;
      margin: 0 auto 1.5rem;
      border: 1px solid rgba(255,107,26,0.3);
      border-radius: 3rem;
      overflow: hidden;
      background: rgba(255,255,255,0.04);
    }

    .cta-form input {
      flex: 1;
      background: transparent;
      border: none;
      outline: none;
      padding: 1rem 1.5rem;
      font-family: var(--font-body);
      font-size: 0.88rem;
      color: var(--white);
    }
    .cta-form input::placeholder { color: rgba(255,255,255,0.25); }

    .cta-form button {
      background: var(--orange);
      color: var(--black);
      border: none;
      padding: 1rem 1.75rem;
      font-family: var(--font-body);
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      cursor: pointer;
      transition: opacity 0.2s;
    }
    .cta-form button:hover { opacity: 0.85; }

    .cta-note {
      font-size: 0.75rem;
      color: rgba(255,255,255,0.2);
      letter-spacing: 0.04em;
    }
    .cta-note strong { color: rgba(255,255,255,0.5); }

    /* ── Contact ────────────────────────────────────────────────── */
    #contact {
      background: var(--dark);
      border-top: 1px solid var(--border);
      padding: 8rem 3rem;
    }
    .contact-wrap { max-width: 1080px; margin: 0 auto; }
    .contact-head { text-align: center; max-width: 640px; margin: 0 auto 3.5rem; }
    .contact-head .section-tag { justify-content: center; }
    .contact-head .section-tag::before { display: none; }
    .contact-head h2 {
      font-family: var(--font-display);
      font-size: clamp(2.5rem, 5vw, 4rem);
      font-weight: 900;
      line-height: 0.95;
      text-transform: uppercase;
      margin-bottom: 1rem;
    }
    .contact-head p { color: var(--muted); font-weight: 300; }

    .contact-box {
      display: grid;
      grid-template-columns: 0.9fr 1.1fr;
      gap: 1px;
      background: var(--border);
      border: 1px solid var(--border);
    }
    .contact-side, .contact-main { background: var(--card-bg); padding: clamp(2rem, 4vw, 3rem); }

    .c-item { display: flex; gap: 1rem; align-items: flex-start; margin-bottom: 1.75rem; }
    .c-item .c-ic {
      width: 40px; height: 40px;
      border: 1px solid rgba(255,255,255,0.12);
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .c-item .c-lbl { font-size: 0.68rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--grey); margin-bottom: 0.25rem; }
    .c-item .c-val { font-size: 0.95rem; color: var(--white); font-weight: 600; }
    .c-item a.c-val { transition: color 0.2s; }
    .c-item a.c-val:hover { color: var(--orange); }

    .c-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 0.9rem; }
    .c-field { margin-bottom: 0.9rem; }
    .c-field label { display: block; font-size: 0.68rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--grey); margin-bottom: 0.45rem; }
    .c-field input, .c-field select, .c-field textarea {
      width: 100%;
      background: var(--black);
      border: 1px solid rgba(255,255,255,0.12);
      color: var(--white);
      padding: 0.8rem 1rem;
      font-family: var(--font-body);
      font-size: 0.9rem;
      outline: none;
      transition: border-color 0.2s;
    }
    .c-field textarea { resize: vertical; }
    .c-field input:focus, .c-field select:focus, .c-field textarea:focus { border-color: rgba(255,107,26,0.5); }

    .c-submit {
      width: 100%;
      background: var(--orange);
      color: var(--black);
      border: none;
      padding: 1rem;
      font-family: var(--font-body);
      font-weight: 700;
      font-size: 0.82rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      cursor: pointer;
      border-radius: 3rem;
      transition: opacity 0.2s;
    }
    .c-submit:hover { opacity: 0.85; }

    .c-notice { background: var(--orange-glow); border: 1px solid rgba(255,107,26,0.35); padding: 1rem 1.25rem; margin-bottom: 1.5rem; }
    .c-notice strong { color: var(--orange); display: block; margin-bottom: 0.2rem; }
    .c-notice span { color: var(--muted); font-size: 0.85rem; }

    @media (max-width: 767px) {
      #contact { padding: 5rem 1.5rem; }
      .contact-box { grid-template-columns: 1fr; }
      .c-form-row { grid-template-columns: 1fr; }
    }

    /* ── Footer ─────────────────────────────────────────────────── */
    footer {
      background: #080808;
      border-top: 1px solid var(--border);
      padding: 2rem 3rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .footer-logo {
      font-family: var(--font-display);
      font-size: 0.9rem;
      font-weight: 900;
      letter-spacing: 0.28em;
      color: rgba(255,255,255,0.2);
    }
    .footer-logo span { color: rgba(255,107,26,0.5); }

    .footer-links { display: flex; gap: 2rem; list-style: none; }

    .footer-links a {
      font-size: 0.72rem;
      color: rgba(255,255,255,0.2);
      text-decoration: none;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      transition: color 0.2s;
    }
    .footer-links a:hover { color: var(--teal); }

    .footer-copy {
      font-size: 0.72rem;
      color: rgba(255,255,255,0.15);
      letter-spacing: 0.04em;
    }

    /* ── Responsive ─────────────────────────────────────────────── */
    @media (max-width: 1023px) {
      .numbers-item { grid-template-columns: 140px 1fr; gap: 2rem; }
    }

    @media (max-width: 767px) {
      nav { padding: 1rem 1.5rem; }
      .nav-links { display: none; }
      .hero-stat { padding: 0 1.25rem; }
      .hero-stat strong { font-size: 1.6rem; }
      .features-grid { grid-template-columns: repeat(2, 1fr); }
      #features, #numbers, #cta { padding: 5rem 1.5rem; }
      #specs-strip { flex-wrap: wrap; gap: 1.5rem; padding: 1.5rem; }
      .spec-divider { display: none; }
      footer { flex-direction: column; align-items: flex-start; }
      .numbers-item { grid-template-columns: 1fr; gap: 0.5rem; padding: 2rem 0; }
      .numbers-val { font-size: 3rem; }
      #fp-panel-1, #fp-panel-2 {
        left: 50%; right: auto;
        transform: translateX(-50%);
        text-align: center;
        width: 90%;
        max-width: none;
      }
      #fp-panel-2 .fp-tag { justify-content: center; }
      .xray-callout { display: none; }
    }

    @media (max-width: 480px) {
      .features-grid { grid-template-columns: 1fr; }
      .hero-stat-strip { flex-wrap: wrap; justify-content: center; gap: 1rem; }
      .hero-stat { border-right: none !important; }
    }
  </style>
</head>
<body>

  <!-- ── Loader ──────────────────────────────────────────────── -->
  <div id="loader">
    <div class="loader-logo">APEX<span>FPV</span></div>
    <div class="loader-track">
      <div id="loader-fill"></div>
    </div>
    <div class="loader-label">Preloading — <span id="loader-pct">0%</span></div>
  </div>

  <!-- ── Nav ─────────────────────────────────────────────────── -->
  <nav id="navbar">
    <span class="nav-logo">APEX<span>FPV</span></span>
    <ul class="nav-links">
      <li><a href="#features">Features</a></li>
      <li><a href="#numbers">Engineering</a></li>
      <li><a href="#cta">Pre-Order</a></li>
      <li><a href="#contact">Kontakt</a></li>
      <li><a href="#cta" class="nav-cta">Get Yours</a></li>
    </ul>
  </nav>

  <!-- ── Hero ────────────────────────────────────────────────── -->
  <section id="hero">
    <div class="hero-eyebrow">FPV Racing Drone — 2025</div>
    <h1 class="hero-title">
      FLY<br>
      <span class="line-orange">FASTER</span><br>
      <span class="line-dim">THAN EVER</span>
    </h1>
    <p class="hero-subtitle">
      Sub-100ms latency. Carbon-fiber monocoque frame. Brushless 4S motors engineered for pilots who refuse to lose.
    </p>
    <div class="hero-actions">
      <a href="#cta" class="btn-primary">Pre-Order Now</a>
      <a href="#flipbook-section" class="btn-outline">See Inside</a>
    </div>
    <div class="hero-stat-strip">
      <div class="hero-stat">
        <strong>187</strong>
        <span>km/h Top Speed</span>
      </div>
      <div class="hero-stat">
        <strong>28</strong>
        <span>min Flight Time</span>
      </div>
      <div class="hero-stat">
        <strong>4K</strong>
        <span>120fps Video</span>
      </div>
      <div class="hero-stat">
        <strong>148g</strong>
        <span>All-Up Weight</span>
      </div>
    </div>
    <div class="scroll-hint">
      <div class="scroll-line"></div>
      Scroll to explore
    </div>
  </section>

  <!-- ── Flipbook Section ─────────────────────────────────────── -->
  <section id="flipbook-section">
    <div id="flipbook-sticky">

      <canvas id="flipbook-canvas"></canvas>

      <!-- Panel 1: early scroll -->
      <div class="fp-panel" id="fp-panel-1">
        <div class="fp-tag">01 — Aerodynamics</div>
        <h2>ENGINEERED<br>FOR <em>SPEED</em></h2>
        <p>A single-piece carbon-fiber monocoque body channels airflow across motor pods, eliminating turbulence drag at race speeds.</p>
      </div>

      <!-- Panel 2: mid scroll -->
      <div class="fp-panel" id="fp-panel-2">
        <div class="fp-tag">02 — Construction</div>
        <h2>INSIDE<br>THE <em>BEAST</em></h2>
        <p>Every component placed with sub-millimeter precision. Weight-balanced to within 0.2g — because inertia is the enemy.</p>
      </div>

      <!-- Panel 3: late scroll -->
      <div class="fp-panel" id="fp-panel-3">
        <div class="fp-tag">03 — X-Ray View</div>
        <h2>NOTHING<br>IS <em>HIDDEN</em></h2>
        <p>See every component, every connection, every gram — exactly where it belongs.</p>
      </div>

      <!-- X-ray callout dots -->
      <div class="xray-callout" id="xc-1" style="top:28%;left:18%;">
        <div class="xray-dot"></div>
        <div class="xray-line"></div>
        <span class="xray-label">2306 Brushless Motor</span>
      </div>
      <div class="xray-callout right" id="xc-2" style="top:38%;right:16%;">
        <div class="xray-dot"></div>
        <div class="xray-line"></div>
        <span class="xray-label">30×30 F7 Stack</span>
      </div>
      <div class="xray-callout" id="xc-3" style="top:55%;left:22%;">
        <div class="xray-dot"></div>
        <div class="xray-line"></div>
        <span class="xray-label">1300mAh 4S LiPo</span>
      </div>
      <div class="xray-callout right" id="xc-4" style="top:62%;right:18%;">
        <div class="xray-dot"></div>
        <div class="xray-line"></div>
        <span class="xray-label">ELRS 2.4GHz Rx</span>
      </div>

      <!-- Progress bar -->
      <div id="fp-progress">
        <span class="fp-progress-label">0%</span>
        <div class="fp-progress-track">
          <div id="fp-fill"></div>
        </div>
        <span class="fp-progress-label" id="fp-pct">100%</span>
      </div>

    </div>
  </section>

  <!-- ── Specs Strip ──────────────────────────────────────────── -->
  <div id="specs-strip">
    <div class="spec-item">
      <div class="spec-val">2306<span>kv</span></div>
      <div class="spec-key">Motor Size</div>
    </div>
    <div class="spec-divider"></div>
    <div class="spec-item">
      <div class="spec-val">30<span>×30</span></div>
      <div class="spec-key">Stack Mounting</div>
    </div>
    <div class="spec-divider"></div>
    <div class="spec-item">
      <div class="spec-val">F7</div>
      <div class="spec-key">Flight Controller</div>
    </div>
    <div class="spec-divider"></div>
    <div class="spec-item">
      <div class="spec-val">45<span>A</span></div>
      <div class="spec-key">ESC Per Motor</div>
    </div>
    <div class="spec-divider"></div>
    <div class="spec-item">
      <div class="spec-val">4K</div>
      <div class="spec-key">Camera Resolution</div>
    </div>
    <div class="spec-divider"></div>
    <div class="spec-item">
      <div class="spec-val">2.4<span>GHz</span></div>
      <div class="spec-key">ELRS Protocol</div>
    </div>
  </div>

  <!-- ── Features ─────────────────────────────────────────────── -->
  <section id="features">
    <div class="section-tag">What's Inside</div>
    <h2 class="section-title">Built Different.<br><em>Built Better.</em></h2>
    <p class="section-sub">Every part is chosen for a reason. No filler, no shortcuts — just the components that win races.</p>

    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-num">01</div>
        <div class="feature-icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="12" cy="12" r="3"/>
            <path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/>
          </svg>
        </div>
        <h3>2306 Brushless Motors</h3>
        <p>Wound for 2450KV — enough torque to snap to 180km/h in under 2.5 seconds from a standing start.</p>
        <span class="feature-stat">2450 KV</span>
      </div>

      <div class="feature-card">
        <div class="feature-num">02</div>
        <div class="feature-icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <rect x="2" y="3" width="20" height="14" rx="2"/>
            <path d="M8 21h8M12 17v4"/>
          </svg>
        </div>
        <h3>F7 Flight Controller</h3>
        <p>STM32F7 processor running Betaflight 4.5 at 32kHz looptime. PID response so tight it feels like telepathy.</p>
        <span class="feature-stat">32kHz Loop</span>
      </div>

      <div class="feature-card">
        <div class="feature-num">03</div>
        <div class="feature-icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
          </svg>
        </div>
        <h3>45A Per-Motor ESC</h3>
        <p>Bi-directional DSHOT600 with active braking. Smooth throttle curve from 0 to full power with zero desync.</p>
        <span class="feature-stat">DSHOT600</span>
      </div>

      <div class="feature-card">
        <div class="feature-num">04</div>
        <div class="feature-icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M1 6l5 5M6 6l-5 5"/>
            <path d="M6.5 3a11 11 0 0 1 11 11"/>
            <path d="M3.5 6a8 8 0 0 1 8 8"/>
          </svg>
        </div>
        <h3>ExpressLRS 2.4GHz</h3>
        <p>Sub-1ms latency link with 868/915MHz failover. Fly in noisy RF environments without dropouts or glitches.</p>
        <span class="feature-stat">&lt;1ms Latency</span>
      </div>

      <div class="feature-card">
        <div class="feature-num">05</div>
        <div class="feature-icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
            <polyline points="10 17 15 12 10 7"/>
            <line x1="15" y1="12" x2="3" y2="12"/>
          </svg>
        </div>
        <h3>4K / 120fps Camera</h3>
        <p>Stabilized via 3-axis gimbal with HDR. Stream to goggles at 1080p / 60fps with 30ms display latency.</p>
        <span class="feature-stat">4K HDR</span>
      </div>

      <div class="feature-card">
        <div class="feature-num">06</div>
        <div class="feature-icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
          </svg>
        </div>
        <h3>Carbon Monocoque Frame</h3>
        <p>3K twill carbon-fiber body with CNC-machined titanium standoffs. Survives 12G impacts. All-up weight: 148g.</p>
        <span class="feature-stat">148g AUW</span>
      </div>
    </div>
  </section>

  <!-- ── Numbers / Engineering ────────────────────────────────── -->
  <section id="numbers">
    <div class="numbers-inner">
      <div class="numbers-header">
        <div class="section-tag">Engineering Brief</div>
        <h2 class="section-title">Every Gram<br><em>Earns Its Place</em></h2>
        <p class="section-sub">The APEX FPV was designed around one constraint: eliminate everything that doesn't make you faster.</p>
      </div>

      <div class="numbers-list">
        <div class="numbers-item">
          <div class="numbers-val">67<sub>%</sub></div>
          <div class="numbers-body">
            <div class="numbers-label">Vibration Reduction</div>
            <h3>Monocoque Carbon Shell</h3>
            <p>A single-piece carbon-fiber body reduces vibration transmission by 67% compared to traditional frame stacks — giving Betaflight clean, consistent gyro data at every throttle position.</p>
          </div>
        </div>
        <div class="numbers-item">
          <div class="numbers-val">11<sub>×</sub></div>
          <div class="numbers-body">
            <div class="numbers-label">Fewer Failure Points</div>
            <h3>Integrated Power Distribution</h3>
            <p>Integrated PDB eliminates 11 wire junctions found in conventional builds. Fewer junctions means fewer resistance hotspots, less voltage sag under load, and one less thing to fail mid-flight.</p>
          </div>
        </div>
        <div class="numbers-item">
          <div class="numbers-val">0<sub>Ω</sub></div>
          <div class="numbers-body">
            <div class="numbers-label">Impedance Mismatch</div>
            <h3>Motor-to-ESC Tuned Matching</h3>
            <p>Motor and ESC impedance are precisely matched at the factory. This eliminates the desync events that crash most racing drones at full throttle — a detail competitors overlook entirely.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── CTA ──────────────────────────────────────────────────── -->
  <section id="cta">
    <div class="cta-content">
      <div class="section-tag">Limited First Run — 500 Units</div>
      <h2>FLY<br><em>FIRST.</em></h2>
      <p>Early backers get free motor upgrades, a titanium prop guard set, and lifetime crash-replacement on the frame.</p>
      <div class="cta-form">
        <input type="email" placeholder="Your email address" />
        <button type="button">Notify Me</button>
      </div>
      <p class="cta-note">Ships Q4 2025 · Starting at <strong>$489 USD</strong></p>
    </div>
  </section>

  <!-- ── Contact ──────────────────────────────────────────────── -->
  <section id="contact">
    <div class="contact-wrap">
      <div class="contact-head">
        <div class="section-tag">Contact</div>
        <h2>Have a question?</h2>
        <p>Send us a message about our products, orders, or FPV gear. We'll get back to you within 24 hours.</p>
      </div>

      <div class="contact-box">
        <!-- info -->
        <div class="contact-side">
          <div class="c-item">
            <span class="c-ic">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
              </svg>
            </span>
            <div>
              <div class="c-lbl">Email</div>
              <a class="c-val" href="mailto:hello@fpivot.pl">hello@fpivot.pl</a>
            </div>
          </div>

          <div class="c-item">
            <span class="c-ic">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2">
                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
                <line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>
              </svg>
            </span>
            <div>
              <div class="c-lbl">Instagram</div>
              <a class="c-val" href="https://instagram.com/apexfpv" target="_blank" rel="noopener">@apexfpv</a>
            </div>
          </div>

          <div class="c-item" style="margin-bottom:0;">
            <span class="c-ic">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/>
              </svg>
            </span>
          </div>
        </div>

        <!-- form -->
        <div class="contact-main">
          <?php if ($apex_contact_sent) : ?>
            <div class="c-notice">
              <strong>Message sent!</strong>
              <span>We'll get back to you within 24 hours.</span>
            </div>
          <?php endif; ?>

          <form method="post" action="#contact">
            <?php wp_nonce_field('fpivot_contact', 'fpivot_contact_nonce'); ?>

            <div class="c-form-row">
              <div class="c-field">
                <label>Imię *</label>
                <input type="text" name="contact_name" required>
              </div>
              <div class="c-field">
                <label>Email *</label>
                <input type="email" name="contact_email" required>
              </div>
            </div>

            <div class="c-field">
              <label>Topic</label>
              <select name="contact_subject">
                <option>Question about a product</option>
                <option>Order status</option>
                <option>Return / complaint</option>
                <option>Technical support</option>
                <option>Other</option>
              </select>
            </div>

            <div class="c-field">
              <label>Message *</label>
              <textarea name="contact_message" rows="5" required></textarea>
            </div>

            <button type="submit" class="c-submit">Send Message →</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- ── Footer ───────────────────────────────────────────────── -->
  <footer>
    <span class="footer-logo">APEX<span>FPV</span></span>
    <ul class="footer-links">
      <li><a href="#specs-strip">Specs</a></li>
      <li><a href="/regulamin">Terms</a></li>
      <li><a href="/polityka-prywatnosci">Privacy</a></li>
      <li><a href="/kontakt">Contact</a></li>
    </ul>
    <span class="footer-copy">© 2025 APEX FPV. All rights reserved.</span>
  </footer>

  <!-- ── JavaScript ───────────────────────────────────────────── -->
  <!-- three.js (ES modules via import map) -->
  <script type="importmap">
  {
    "imports": {
      "three": "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js",
      "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/"
    }
  }
  </script>

  <script type="module">
    import * as THREE from 'three';
    import { GLTFLoader }     from 'three/addons/loaders/GLTFLoader.js';
    import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';

    /* ── Config ──────────────────────────────────────────────── */
    const MODEL_SRC = '<?php echo esc_url( get_template_directory_uri() . "/dji-fpv/source/e4e0a592c53ea71bfc3cd948397e31a1.glb" ); ?>';
    const TURNS     = 1.6;    // full rotations of the drone across the scroll
    const BASE_ROT  = -0.45;  // starting yaw (radians) — gives a 3/4 hero angle
    const TILT      = 0.12;   // slight forward tilt (radians)

    /* ── DOM refs ────────────────────────────────────────────── */
    const loader      = document.getElementById('loader');
    const loaderFill  = document.getElementById('loader-fill');
    const loaderPct   = document.getElementById('loader-pct');
    const navbar      = document.getElementById('navbar');
    const canvas      = document.getElementById('flipbook-canvas');
    const flipSection = document.getElementById('flipbook-section');
    const fpFill      = document.getElementById('fp-fill');
    const fpPct       = document.getElementById('fp-pct');

    const fpPanels = [
      { el: document.getElementById('fp-panel-1'), start: 0.05, peak: 0.18, end: 0.38 },
      { el: document.getElementById('fp-panel-2'), start: 0.35, peak: 0.50, end: 0.68 },
      { el: document.getElementById('fp-panel-3'), start: 0.65, peak: 0.78, end: 0.96 },
    ];

    const xrayCallouts = ['xc-1','xc-2','xc-3','xc-4'].map(id => document.getElementById(id));

    /* ── Utilities ───────────────────────────────────────────── */
    const clamp = (v, lo, hi) => Math.max(lo, Math.min(hi, v));

    const panelOpacity = (p, start, peak, end) => {
      if (p <= start || p >= end) return 0;
      if (p <= peak) return clamp((p - start) / (peak - start), 0, 1);
      return clamp(1 - (p - peak) / (end - peak), 0, 1);
    };

    const setProgress = (pct) => {
      loaderFill.style.width = pct + '%';
      loaderPct.textContent  = pct + '%';
    };
    const hideLoader = () => loader.classList.add('hidden');

    /* ── three.js setup ──────────────────────────────────────── */
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.outputColorSpace    = THREE.SRGBColorSpace;
    renderer.toneMapping         = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.15;

    const scene  = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(35, 1, 0.1, 2000);

    // Neutral studio lighting for the PBR materials.
    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;

    const key = new THREE.DirectionalLight(0xffffff, 2.2);
    key.position.set(4, 6, 8);
    scene.add(key);
    const rim = new THREE.DirectionalLight(0x9fe9ff, 1.1);
    rim.position.set(-6, 2, -6);
    scene.add(rim);
    scene.add(new THREE.AmbientLight(0xffffff, 0.25));

    const pivot = new THREE.Group();
    pivot.rotation.x = TILT;
    scene.add(pivot);

    let model    = null;
    let modelReady = false;
    let radius   = 1;        // bounding radius, for camera framing

    /* ── Sizing / framing ────────────────────────────────────── */
    function frameCamera() {
      const w = canvas.clientWidth  || window.innerWidth;
      const h = canvas.clientHeight || window.innerHeight;
      renderer.setSize(w, h, false);
      camera.aspect = w / h;

      // Fit the bounding sphere into the (possibly narrow) viewport.
      const vFov = camera.fov * Math.PI / 180;
      const hFov = 2 * Math.atan(Math.tan(vFov / 2) * camera.aspect);
      const fitFov = Math.min(vFov, hFov);
      let dist = (radius / Math.sin(fitFov / 2)) * 1.15;

      camera.position.set(0, radius * 0.18, dist);
      camera.near = dist / 100;
      camera.far  = dist * 100;
      camera.lookAt(0, 0, 0);
      camera.updateProjectionMatrix();
    }

    window.addEventListener('resize', () => { frameCamera(); needsRender = true; }, { passive: true });
    frameCamera();

    /* ── Render loop (damped, renders only while moving) ─────── */
    let targetRot = BASE_ROT;
    let curRot    = BASE_ROT;
    let needsRender = true;

    function animate() {
      requestAnimationFrame(animate);
      const next = curRot + (targetRot - curRot) * 0.1;
      if (needsRender || Math.abs(next - curRot) > 0.0002) {
        curRot = next;
        if (model) pivot.rotation.y = curRot;
        renderer.render(scene, camera);
        needsRender = false;
      }
    }
    animate();

    /* ── Load the drone model ────────────────────────────────── */
    new GLTFLoader().load(
      MODEL_SRC,
      (gltf) => {
        model = gltf.scene;
        model.updateMatrixWorld(true);

        // Measure in the model's native space.
        const box0    = new THREE.Box3().setFromObject(model);
        const size    = box0.getSize(new THREE.Vector3());
        const center  = box0.getCenter(new THREE.Vector3());
        const sphere0 = box0.getBoundingSphere(new THREE.Sphere());

        // Normalize scale, then center at origin. Note: in three.js the local
        // matrix is T·R·S, so `position` is applied AFTER scale and is itself
        // unscaled — the centering offset must therefore be scaled by `s`,
        // otherwise the model sits off-axis and orbits instead of spinning.
        const target = 2.4;                          // desired world size
        const s      = target / (Math.max(size.x, size.y, size.z) || 1);
        model.scale.setScalar(s);
        model.position.copy(center).multiplyScalar(-s);

        // Frame to the true (post-scale) bounding sphere so the widest
        // prop-tip-to-prop-tip silhouette never clips as the drone rotates.
        radius = (sphere0.radius * s) || 1.2;

        pivot.add(model);
        modelReady = true;
        frameCamera();
        needsRender = true;
        setProgress(100);
        setTimeout(hideLoader, 350);
      },
      (e) => {
        if (e.total) setProgress(Math.min(99, Math.round((e.loaded / e.total) * 100)));
      },
      (err) => {
        console.error('Drone model failed to load:', err);
        hideLoader();
      }
    );

    // Safety net: never trap the user behind the loader.
    setTimeout(() => { if (!modelReady) hideLoader(); }, 15000);

    /* ── Scroll handler ──────────────────────────────────────── */
    let rafPending = false;
    const handleScroll = () => {
      navbar.classList.toggle('scrolled', window.scrollY > 80);

      if (rafPending) return;
      rafPending = true;

      requestAnimationFrame(() => {
        rafPending = false;

        const rect       = flipSection.getBoundingClientRect();
        const scrollable = flipSection.offsetHeight - window.innerHeight;
        const scrolled   = -rect.top;
        const progress   = clamp(scrolled / scrollable, 0, 1);

        // Drive the drone's rotation from scroll progress.
        targetRot = BASE_ROT + progress * TURNS * Math.PI * 2;
        needsRender = true;

        // Progress bar
        const pctStr = Math.round(progress * 100) + '%';
        fpFill.style.width = pctStr;
        fpPct.textContent  = pctStr;

        // Overlay panels
        fpPanels.forEach(({ el, start, peak, end }) => {
          el.style.opacity = panelOpacity(progress, start, peak, end).toFixed(3);
        });

        // X-ray callouts
        const xOp = panelOpacity(progress, 0.68, 0.80, 0.98);
        xrayCallouts.forEach(el => { if (el) el.style.opacity = xOp.toFixed(3); });
      });
    };

    window.addEventListener('scroll', handleScroll, { passive: true });

    /* ── CTA form ────────────────────────────────────────────── */
    document.querySelector('.cta-form button').addEventListener('click', () => {
      const input = document.querySelector('.cta-form input');
      const val   = input.value.trim();
      if (val && val.includes('@')) {
        input.value = '';
        input.placeholder = "You're on the list!";
        setTimeout(() => { input.placeholder = 'Your email address'; }, 3500);
      } else {
        input.focus();
      }
    });

    /* ── Smooth anchor links ─────────────────────────────────── */
    document.querySelectorAll('a[href^="#"]').forEach(a => {
      a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
      });
    });
  </script>

</body>
</html>
