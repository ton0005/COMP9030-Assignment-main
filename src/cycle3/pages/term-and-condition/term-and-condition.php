<?php

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Terms and Conditions - Indigenous Art Atlas</title>

  <!-- Global styles -->
  <link rel="stylesheet" href="../../shared/css/reset.css">
  <link rel="stylesheet" href="../../shared/css/variables.css">
  <link rel="stylesheet" href="../../shared/css/typography.css">
  <link rel="stylesheet" href="../../shared/css/utilities.css">

  <!-- Components -->
  <link rel="stylesheet" href="../../components/navbar/navbar.css">
  <link rel="stylesheet" href="../../components/footer/footer.css">

  <!-- Page styles -->
  <link rel="stylesheet" href="./term-and-condition.css">
</head>
<body>
  <div id="navbar-placeholder"></div>

  <main class="main page-terms" aria-labelledby="page-title">
    <section class="terms-wrap">
      <h1 id="page-title">Terms and Conditions</h1>

      <p class="lead">These Terms and Conditions govern your use of the Indigenous Art Atlas website. By accessing or using the site you agree to be bound by these terms.</p>

  <h2>Use of Content</h2>
  <p>The content published on Indigenous Art Atlas (text, images, audio, location data) is provided for informational, educational, and cultural purposes. You may view, share (with attribution), and link to material on the site for non-commercial purposes. Commercial reuse (including printing, resale, or use in paid products or services) requires written permission from the rights-holder and, where applicable, the artist or community.</p>

  <h2>User Contributions & License</h2>
  <p>When you submit content (images, descriptions, corrections, or metadata) you confirm you have the rights to submit it. By submitting content you grant Indigenous Art Atlas a worldwide, non-exclusive, royalty-free, irrevocable license to use, reproduce, adapt, publish and display that content on the site and affiliated project channels for the purpose of operating, promoting, and improving the service. You retain ownership of your content. We reserve the right to remove or refuse content that violates these terms.</p>

  <h2>Privacy (embedded)</h2>
  <p>We collect the personal information you provide directly (for example: name, email address, profile information, image files, and any location data you choose to share). We use this information to operate the site, communicate with you, moderate contributions, and comply with legal obligations.</p>
  <p>Where location information is culturally sensitive, we may store less precise coordinates or withhold detailed site data to respect community protocols. We do not sell your personal information. We may share limited information with third-party providers for hosting, analytics, and content delivery; these providers are contractually restricted from using data for other purposes.</p>
  <p>You can request access to, correction of, or deletion of personal data you submitted by contacting us via the Contact page. We will respond within a reasonable timeframe and retain information only as long as necessary for service operation, legal compliance, or to enforce our agreements.</p>

  <h2>Moderation, Takedown & Copyright</h2>
  <p>We moderate user-submitted content and may remove material that is unlawful, infringing, culturally sensitive without permission, or otherwise in breach of these terms. If you believe content on the site infringes your copyright, provide a written notice including the allegedly infringing material, proof of ownership, and contact information to the address listed on the Contact page; we will investigate and take appropriate action.</p>

  <h2>Limitation of Liability</h2>
  <p>To the fullest extent permitted by law, Indigenous Art Atlas, its officers, contributors and partners exclude liability for any loss or damage arising from use of the site, including loss caused by errors, omissions, interruptions, or reliance on content. This limitation does not apply where liability cannot be limited under applicable law.</p>

  <h2>Account Security & Acceptable Use</h2>
  <p>If you create an account you are responsible for maintaining the confidentiality of your credentials and for all activity under your account. You must not use the site to submit spam, malicious content, hate speech, or material that breaches cultural protocols. We may suspend or terminate accounts that breach these rules.</p>

  <h2>Changes to Terms</h2>
  <p>We may update these Terms and Conditions occasionally. When changes are material we will provide notice on the site. Continued use of the site after changes are posted constitutes acceptance of the updated terms. If you do not agree you should stop using the service and may request removal of your personal data as described above.</p>
    </section>

    <aside class="terms-aside" aria-labelledby="aside-title">
      <div class="contact-box">
        <h3 id="aside-title">Help & Feedback</h3>
        <p>If you have questions about these terms, please get in touch.</p>
        <a class="btn btn-primary" href="../contact-us/contact-us.php">Contact Us</a>
      </div>
    </aside>
  </main>

  <div id="footer-placeholder"></div>

  <script type="module" src="../../shared/js/loadComponents.js"></script>
  <script type="module" src="./term-and-condition.js"></script>

  <script>
    (function ensureFooterLogo() {
      const logoPath = '/src/cycle3/shared/assets/logo.webp';
      function setLogo() {
        const footer = document.getElementById('footer-placeholder');
        if (!footer) return false;
        let img = footer.querySelector('img.footer__logo');
        if (img) { img.src = logoPath; img.style.display = ''; return true; }
        const branding = footer.querySelector('.footer__branding') || footer;
        img = document.createElement('img');
        img.className = 'footer__logo';
        img.alt = 'Logo';
        img.src = logoPath;
        branding.insertBefore(img, branding.firstChild);
        return true;
      }
      let tries = 0; const max = 30;
      const id = setInterval(() => { tries++; if (setLogo() || tries >= max) clearInterval(id); }, 150);
    })();
  </script>
</body>
</html>
