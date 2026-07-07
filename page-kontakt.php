<?php
/**
 * Template Name: Kontakt
 */
get_header(); ?>

<header class="page-hero">
  <div class="wrap">
    <div class="section-tag">Contact</div>
    <h1>Contact us</h1>
    <p class="page-sub">Do you have any questions about our products, orders, or FPV gear? We'll get back to you within 24 hours.</p>
  </div>
</header>

<div class="wrap">
  <div class="contact-grid">

    <!-- LEFT — info -->
    <div class="contact-col">
      <div class="section-tag">Contact Info</div>

      <div class="contact-item">
        <span class="ic">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
            <polyline points="22,6 12,13 2,6"/>
          </svg>
        </span>
        <div>
          <div class="lbl">Email</div>
          <a class="val" href="mailto:hello@fpivot.pl">hello@fpivot.pl</a>
        </div>
      </div>

      <div class="contact-item">
        <span class="ic">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2">
            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
            <line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>
          </svg>
        </span>
        <div>
          <div class="lbl">Instagram</div>
          <a class="val" href="https://instagram.com/apexfpv" target="_blank" rel="noopener">@apexfpv</a>
        </div>
      </div>

      <div class="contact-item" style="margin-bottom:2.5rem;">
        <span class="ic">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/>
          </svg>
        </span>
      </div>

      <div class="section-tag">Frequently Asked Questions</div>
      <?php
      $faqs = array(
        array('Do you ship outside the EU?', 'Yes, we ship to the entire EU. Shipping costs can be checked in the cart.'),
        array('How long does shipping take?', 'Orders placed by 2:00 PM are shipped the same day (Mon–Fri).'),
        array('Can I return a product?', 'Yes, you have 30 days for a hassle-free return.'),
        array('Is the equipment original?', 'Yes, we only work with authorized distributors.'),
      );
      foreach ($faqs as $faq) : ?>
        <div class="faq-item">
          <button type="button" class="faq-q"
            onclick="var a=this.nextElementSibling;var o=a.style.display==='block';a.style.display=o?'none':'block';this.querySelector('.arrow').style.transform=o?'rotate(0deg)':'rotate(90deg)';">
            <?php echo esc_html($faq[0]); ?>
            <span class="arrow">&rsaquo;</span>
          </button>
          <div class="faq-a"><?php echo esc_html($faq[1]); ?></div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- RIGHT — form -->
    <div class="contact-col">
      <div class="section-tag">Send a Message</div>

      <?php if (isset($_GET['sent']) && $_GET['sent'] === '1') : ?>
        <div class="form-notice">
          <strong>Message sent!</strong>
          <span>We'll get back to you within 24 hours.</span>
        </div>
      <?php endif; ?>

      <?php
      /* Simple PHP mailer */
      if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fpivot_contact_nonce']) && wp_verify_nonce($_POST['fpivot_contact_nonce'], 'fpivot_contact')) :
        $name    = sanitize_text_field($_POST['contact_name'] ?? '');
        $email   = sanitize_email($_POST['contact_email'] ?? '');
        $subject = sanitize_text_field($_POST['contact_subject'] ?? 'Message from the websitess');
        $message = sanitize_textarea_field($_POST['contact_message'] ?? '');
        if ($name && $email && $message) {
          $to   = get_option('admin_email');
          $body = "Imię: $name\nEmail: $email\n\n$message";
          wp_mail($to, "[APEX FPV] $subject", $body, array("Reply-To: $name <$email>"));
          wp_redirect(add_query_arg('sent', '1', get_permalink()));
          exit;
        }
      endif; ?>

      <form method="post" action="">
        <?php wp_nonce_field('fpivot_contact', 'fpivot_contact_nonce'); ?>

        <div class="form-row">
          <div class="field" style="margin-bottom:0;">
            <label>Imię *</label>
            <input type="text" name="contact_name" required>
          </div>
          <div class="field" style="margin-bottom:0;">
            <label>Email *</label>
            <input type="email" name="contact_email" required>
          </div>
        </div>

        <div class="field">
          <label>Temat</label>
          <select name="contact_subject">
            <option>Pytanie o produkt</option>
            <option>Status zamówienia</option>
            <option>Zwrot / reklamacja</option>
            <option>Wsparcie techniczne</option>
            <option>Inne</option>
          </select>
        </div>

        <div class="field">
          <label>Wiadomość *</label>
          <textarea name="contact_message" rows="6" required></textarea>
        </div>

        <button type="submit" class="btn-primary" style="width:100%;justify-content:center;">Wyślij wiadomość →</button>
      </form>
    </div>

  </div>
</div>

<?php get_footer(); ?>
