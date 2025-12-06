<?php
// Contact Us — saves to contact_messages via contact_process.inc.php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../../inc/csrf.inc.php';
require_once __DIR__ . '/../../inc/flash.inc.php';


function esc(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$csrf = generateCSRFToken();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Us</title>

  <!-- Global styles/components -->
  <link rel="stylesheet" href="../../shared/css/reset.css">
  <link rel="stylesheet" href="../../shared/css/variables.css">
  <link rel="stylesheet" href="../../shared/css/typography.css">
  <link rel="stylesheet" href="../../components/navbar/navbar.css">
  <link rel="stylesheet" href="../../components/footer/footer.css">

  <!-- Page styles -->
  <link rel="stylesheet" href="./contact-us.css">
</head>
<body>
  <div id="navbar-placeholder"></div>

  <main class="main contact" aria-labelledby="page-title">
    <h1 id="page-title" class="sr-only">Contact Us</h1>

    <!-- Flash messages -->
    <div class="flash" aria-live="polite"><?php displayFlashMessages(); ?></div>

    <section class="contact-wrap">
      <!-- Left: form -->
      <article class="card">
        <h2>Send us a message</h2>
        <form id="contactForm" method="POST" action="./contact_process.inc.php" novalidate>
          <input type="hidden" name="_token" value="<?php echo esc($csrf); ?>">

          <label class="label" for="name">Name</label>
          <input id="name" name="name" type="text" required maxlength="80" autocomplete="name" />

          <label class="label" for="email">Email</label>
          <input id="email" name="email" type="email" required maxlength="191" autocomplete="email" />

          <label class="label" for="subject">Subject</label>
          <input id="subject" name="subject" type="text" required maxlength="120" />

          <label class="label" for="message">Message</label>
          <textarea id="message" name="message" rows="5" required maxlength="2000"
            placeholder="How can we help?"></textarea>

          <!-- Hidden lat/lng (the map script updates these) -->
          <input type="hidden" id="latitude"  name="latitude"  value="">
          <input type="hidden" id="longitude" name="longitude" value="">

          <div class="form-actions">
            <button type="submit" class="btn btn-primary">Send</button>
          </div>

          <p id="formErrors" class="error" aria-live="polite"></p>
        </form>
      </article>

      <!-- Right: map/info (unchanged) -->
      <article class="card">
        <h2>Reach us</h2>
        <p class="muted">Find our location or drag the marker to share a nearby spot.</p>
        <div id="map" class="map" aria-label="Map showing our location"></div>
        <p class="muted small">Dragging the marker updates the hidden coordinates sent with your message.</p>
      </article>
    </section>
  </main>

  <div id="footer-placeholder"></div>

  <script type="module" src="../../shared/js/loadComponents.js"></script>
  <script src="./contact-us.js" defer></script>
</body>
</html>


<!-- /* #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 1 & Link 2
Provided ideas  that aligned with html file
#-# END COMMENT BLOCK #-# */ -->
