<?php
/**
 * Template Name: Kontakt
 */
get_header(); ?>

<!-- HEADER -->
<div style="padding:72px 0 48px;border-bottom:1px solid var(--line);position:relative;overflow:hidden;">
  <div style="position:absolute;inset:0;pointer-events:none;">
    <div class="speed-lines" id="contact-speed" style="opacity:.5;"></div>
  </div>
  <div class="wrap" style="position:relative;z-index:1;">
    <p class="label" style="margin-bottom:14px;">Kontakt</p>
    <h1 class="t-title glitch" data-g="SKONTAKTUJ SIĘ">SKONTAKTUJ SIĘ</h1>
    <p class="t-body" style="margin-top:14px;max-width:480px;">Masz pytanie o produkt, zamówienie albo sprzęt FPV? Odpisujemy w ciągu 24h.</p>
  </div>
</div>

<!-- CONTACT LAYOUT -->
<div class="wrap" style="padding:72px 0 96px;">
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:2px;border:1px solid var(--line);overflow:hidden;">

    <!-- LEFT – info -->
    <div class="reveal-left" style="padding:52px;background:var(--bg-card);border-right:1px solid var(--line);">

      <p class="label" style="margin-bottom:28px;">Dane kontaktowe</p>

      <div class="contact-info-item" style="display:flex;gap:16px;margin-bottom:28px;align-items:flex-start;">
        <div style="width:40px;height:40px;border:1px solid var(--line-s);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--y)" stroke-width="2">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
            <polyline points="22,6 12,13 2,6"/>
          </svg>
        </div>
        <div>
          <div style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--text-3);margin-bottom:4px;">Email</div>
          <a href="mailto:hello@fpivot.pl" style="font-size:15px;color:var(--text);font-weight:600;transition:color .2s;"
             onmouseover="this.style.color='var(--y)'" onmouseout="this.style.color='var(--text)'">hello@fpivot.pl</a>
        </div>
      </div>

      <div class="contact-info-item" style="display:flex;gap:16px;margin-bottom:28px;align-items:flex-start;">
        <div style="width:40px;height:40px;border:1px solid var(--line-s);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--y)" stroke-width="2">
            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
            <line x1="8" y1="21" x2="16" y2="21"/>
            <line x1="12" y1="17" x2="12" y2="21"/>
          </svg>
        </div>
        <div>
          <div style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--text-3);margin-bottom:4px;">Instagram</div>
          <a href="https://instagram.com/fpivot" target="_blank" style="font-size:15px;color:var(--text);font-weight:600;transition:color .2s;"
             onmouseover="this.style.color='var(--y)'" onmouseout="this.style.color='var(--text)'">@fpivot</a>
        </div>
      </div>

      <div class="contact-info-item" style="display:flex;gap:16px;margin-bottom:48px;align-items:flex-start;">
        <div style="width:40px;height:40px;border:1px solid var(--line-s);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--y)" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <polyline points="12,6 12,12 16,14"/>
          </svg>
        </div>
        <div>
          <div style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--text-3);margin-bottom:4px;">Godziny odpowiedzi</div>
          <span style="font-size:15px;color:var(--text);font-weight:600;">Pon–Pt, 9:00–18:00</span>
        </div>
      </div>

      <!-- FAQ quick -->
      <p class="label" style="margin-bottom:20px;">Najczęstsze pytania</p>
      <?php
      $faqs = array(
        array('Czy wysyłacie za granicę?','Tak, realizujemy wysyłki do całej UE. Koszty sprawdzisz w koszyku.'),
        array('Jak długo trwa wysyłka?','Zamówienia złożone do 14:00 wysyłamy tego samego dnia (Pon–Pt).'),
        array('Czy mogę zwrócić produkt?','Tak, masz 30 dni na bezproblemowy zwrot.'),
        array('Czy sprzęt jest oryginalny?','Tak, współpracujemy wyłącznie z autoryzowanymi dystrybutorami.'),
      );
      foreach($faqs as $i=>$faq): ?>
        <div style="border-top:1px solid var(--line);padding:14px 0;" class="reveal" data-d="<?php echo $i*60; ?>">
          <button onclick="this.nextElementSibling.style.display=this.nextElementSibling.style.display==='block'?'none':'block'; this.querySelector('.faq-arrow').style.transform=this.nextElementSibling.style.display==='block'?'rotate(90deg)':'rotate(0deg)';"
                  style="width:100%;display:flex;justify-content:space-between;align-items:center;background:none;border:none;cursor:pointer;text-align:left;color:var(--text);font-family:var(--font-b);font-size:14px;font-weight:600;padding:0;">
            <?php echo $faq[0]; ?>
            <span class="faq-arrow" style="color:var(--y);font-size:16px;transition:transform .3s;flex-shrink:0;margin-left:12px;">›</span>
          </button>
          <div style="display:none;font-size:13px;color:var(--text-2);line-height:1.7;margin-top:10px;padding-right:24px;">
            <?php echo $faq[1]; ?>
          </div>
        </div>
      <?php endforeach; ?>
      <div style="border-top:1px solid var(--line);"></div>

    </div>

    <!-- RIGHT – form -->
    <div class="reveal-right" style="padding:52px;background:var(--bg-card);">
      <p class="label" style="margin-bottom:28px;">Wyślij wiadomość</p>

      <?php if(isset($_GET['sent'])&&$_GET['sent']==='1'): ?>
        <div style="background:rgba(200,255,0,.1);border:1px solid var(--y-bd);padding:20px 24px;margin-bottom:28px;">
          <p style="color:var(--y);font-weight:700;font-size:14px;margin-bottom:4px;">Wiadomość wysłana!</p>
          <p style="color:var(--text-2);font-size:13px;">Odpiszemy w ciągu 24 godzin.</p>
        </div>
      <?php endif; ?>

      <?php
      /* Simple PHP mailer */
      if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['fpivot_contact_nonce'])&&wp_verify_nonce($_POST['fpivot_contact_nonce'],'fpivot_contact')):
        $name    = sanitize_text_field($_POST['contact_name']??'');
        $email   = sanitize_email($_POST['contact_email']??'');
        $subject = sanitize_text_field($_POST['contact_subject']??'Wiadomość ze strony');
        $message = sanitize_textarea_field($_POST['contact_message']??'');
        if($name&&$email&&$message){
          $to   = get_option('admin_email');
          $body = "Imię: $name\nEmail: $email\n\n$message";
          wp_mail($to,"[Fpivot] $subject",$body,array("Reply-To: $name <$email>"));
          wp_redirect(add_query_arg('sent','1',get_permalink()));
          exit;
        }
      endif; ?>

      <form method="post" action="">
        <?php wp_nonce_field('fpivot_contact','fpivot_contact_nonce'); ?>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px;">
          <div>
            <label style="display:block;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--text-3);margin-bottom:7px;">Imię *</label>
            <input type="text" name="contact_name" required
                   style="width:100%;background:var(--bg-raised);border:1px solid var(--line-s);color:var(--text);padding:11px 14px;font-family:var(--font-b);font-size:14px;border-radius:0;outline:none;transition:border-color .2s;"
                   onfocus="this.style.borderColor='var(--y-bd)'" onblur="this.style.borderColor='var(--line-s)'">
          </div>
          <div>
            <label style="display:block;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--text-3);margin-bottom:7px;">Email *</label>
            <input type="email" name="contact_email" required
                   style="width:100%;background:var(--bg-raised);border:1px solid var(--line-s);color:var(--text);padding:11px 14px;font-family:var(--font-b);font-size:14px;border-radius:0;outline:none;transition:border-color .2s;"
                   onfocus="this.style.borderColor='var(--y-bd)'" onblur="this.style.borderColor='var(--line-s)'">
          </div>
        </div>

        <div style="margin-bottom:14px;">
          <label style="display:block;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--text-3);margin-bottom:7px;">Temat</label>
          <select name="contact_subject"
                  style="width:100%;background:var(--bg-raised);border:1px solid var(--line-s);color:var(--text);padding:11px 14px;font-family:var(--font-b);font-size:14px;border-radius:0;outline:none;appearance:none;transition:border-color .2s;"
                  onfocus="this.style.borderColor='var(--y-bd)'" onblur="this.style.borderColor='var(--line-s)'">
            <option>Pytanie o produkt</option>
            <option>Status zamówienia</option>
            <option>Zwrot / reklamacja</option>
            <option>Wsparcie techniczne</option>
            <option>Inne</option>
          </select>
        </div>

        <div style="margin-bottom:22px;">
          <label style="display:block;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--text-3);margin-bottom:7px;">Wiadomość *</label>
          <textarea name="contact_message" required rows="6"
                    style="width:100%;background:var(--bg-raised);border:1px solid var(--line-s);color:var(--text);padding:11px 14px;font-family:var(--font-b);font-size:14px;border-radius:0;outline:none;resize:vertical;transition:border-color .2s;"
                    onfocus="this.style.borderColor='var(--y-bd)'" onblur="this.style.borderColor='var(--line-s)'"></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:15px 24px;font-size:14px;">
          Wyślij wiadomość →
        </button>
      </form>
    </div>

  </div>
</div>

<script>
(function(){
  var w=document.getElementById('contact-speed');
  if(!w)return;
  for(var i=0;i<10;i++){
    var l=document.createElement('div');l.className='speed-line';
    l.style.cssText='top:'+(5+Math.random()*90)+'%;width:'+(60+Math.random()*250)+'px;animation-duration:'+(1.5+Math.random()*3)+'s;animation-delay:'+(Math.random()*5)+'s;opacity:'+(0.1+Math.random()*0.35)+';';
    w.appendChild(l);
  }
})();
</script>

<?php get_footer(); ?>
