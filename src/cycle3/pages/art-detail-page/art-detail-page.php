<?php
/**
 * art-detail-page.php
 * -------------------
 * Purpose: Display detailed information about a specific artwork.
 * Fetches artwork data from the database including images, artist info,
 * tags, and categories.
 */

require_once '../../inc/session.inc.php';
require_once '../../inc/dbconn.inc.php';
require_once '../../inc/csrf.inc.php';
require_once '../../inc/url.inc.php';
require_once '../../inc/flash.inc.php';

// normalize_image_url is provided by inc/url.inc.php

// Get artwork ID from URL
$artwork_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Check if this is a preview mode (for admin dashboard reports iframe)
$isPreviewMode = isset($_GET['preview']) && $_GET['preview'] === '1';

// Fetch artwork details with artist information
$sql = "SELECT 
            a.id,
            a.title,
            a.description,
            a.type,
            a.location,
            a.condition_notes,
            a.latitude,
            a.longitude,
            a.created_at,
            a.updated_at,
            art.id as artist_id,
            art.name as artist_name,
            art.biography as artist_bio,
            art.country as artist_country,
            art.website as artist_website,
            art.instagram as artist_instagram,
            u.email as artist_email
        FROM artworks a
        LEFT JOIN artists art ON a.artist_id = art.id
        LEFT JOIN users u ON art.id = u.id
        WHERE a.id = ?
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $artwork_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$artwork = null;
if ($result && mysqli_num_rows($result) > 0) {
    $artwork = mysqli_fetch_assoc($result);
}

// If no artwork found, redirect to browse page
if (!$artwork) {
    header("Location: ../browse-art-list/browse-art-list.php");
    exit;
}

// Fetch artwork images
$images_sql = "SELECT url, alt_text, sort_order 
               FROM artwork_images 
               WHERE artwork_id = ? 
               ORDER BY sort_order ASC";
$img_stmt = mysqli_prepare($conn, $images_sql);
mysqli_stmt_bind_param($img_stmt, "i", $artwork_id);
mysqli_stmt_execute($img_stmt);
$img_result = mysqli_stmt_get_result($img_stmt);

$images = [];
if ($img_result && mysqli_num_rows($img_result) > 0) {
    while ($img = mysqli_fetch_assoc($img_result)) {
        $images[] = [
      'url' => normalize_image_url($img['url']),
            'alt' => htmlspecialchars($img['alt_text'] ?? $artwork['title'])
        ];
    }
}

// If no images, use placeholder
if (empty($images)) {
    $images[] = [
        'url' => 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=',
        'alt' => htmlspecialchars($artwork['title'])
    ];
}

// Determine if gallery controls should be shown (deduplicate by URL)
$unique_urls = array_values(array_unique(array_map(function($img){ return $img['url']; }, $images)));
$has_multiple_images = count($unique_urls) > 1;

// Fetch artwork tags
$tags_sql = "SELECT name FROM artwork_tags WHERE artwork_id = ? ORDER BY name";
$tags_stmt = mysqli_prepare($conn, $tags_sql);
mysqli_stmt_bind_param($tags_stmt, "i", $artwork_id);
mysqli_stmt_execute($tags_stmt);
$tags_result = mysqli_stmt_get_result($tags_stmt);

$tags = [];
if ($tags_result && mysqli_num_rows($tags_result) > 0) {
    while ($tag = mysqli_fetch_assoc($tags_result)) {
        $tags[] = htmlspecialchars($tag['name']);
    }
}

// Fetch artwork categories
$cat_sql = "SELECT name FROM artwork_categories WHERE artwork_id = ? ORDER BY name";
$cat_stmt = mysqli_prepare($conn, $cat_sql);
mysqli_stmt_bind_param($cat_stmt, "i", $artwork_id);
mysqli_stmt_execute($cat_stmt);
$cat_result = mysqli_stmt_get_result($cat_stmt);

$categories = [];
if ($cat_result && mysqli_num_rows($cat_result) > 0) {
    while ($cat = mysqli_fetch_assoc($cat_result)) {
        $categories[] = htmlspecialchars($cat['name']);
    }
}

// Prepare data for JavaScript
$artwork_data = [
    'id' => $artwork['id'],
    'title' => htmlspecialchars($artwork['title']),
    'description' => htmlspecialchars($artwork['description'] ?? ''),
    'type' => htmlspecialchars($artwork['type'] ?? 'Unknown'),
    'location' => htmlspecialchars($artwork['location'] ?? ''),
    'condition' => htmlspecialchars($artwork['condition_notes'] ?? 'No condition notes available'),
    'period' => derivePeriodFromDate($artwork['created_at']),
    'artist' => htmlspecialchars($artwork['artist_name'] ?? 'Unknown Artist'),
    'artistId' => $artwork['artist_id'] ?? 0,
    'artistBio' => htmlspecialchars($artwork['artist_bio'] ?? 'No biography available'),
    'artistLocation' => htmlspecialchars($artwork['artist_country'] ?? ''),
    'coords' => [
        'lat' => (float)($artwork['latitude'] ?? -33.8688),
        'lng' => (float)($artwork['longitude'] ?? 151.2093)
    ],
    'images' => array_column($images, 'url'),
    'tags' => $tags,
    'categories' => $categories
];

$artwork_json = json_encode($artwork_data);

// Has the current user already reported this artwork?
$hasReported = false;
if (isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] === true && !empty($_SESSION['user_id'])) {
  $uid = (int)($_SESSION['user_id'] ?? 0);
  if ($uid && $artwork_id) {
    if ($stmtRep = mysqli_prepare($conn, "SELECT id FROM artwork_reports WHERE artwork_id = ? AND reporter_id = ? LIMIT 1")) {
      mysqli_stmt_bind_param($stmtRep, 'ii', $artwork_id, $uid);
      mysqli_stmt_execute($stmtRep);
      mysqli_stmt_store_result($stmtRep);
      $hasReported = mysqli_stmt_num_rows($stmtRep) > 0;
      mysqli_stmt_close($stmtRep);
    }
  }
}

// Helper function to derive period from date
function derivePeriodFromDate($dateStr) {
    if (!$dateStr) return 'Contemporary';
    $timestamp = strtotime($dateStr);
    if (!$timestamp) return 'Contemporary';
    $year = date('Y', $timestamp);
    
    if ($year < 1900) return 'Ancient';
    if ($year < 1980) return 'Historic';
    return 'Contemporary (c. ' . $year . ')';
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title><?php echo htmlspecialchars($artwork['title']); ?> - Artwork Detail</title>
    <!--
      art-detail-page: single-artwork detail view.
      - Loads shared CSS + component CSS (navbar/footer) then page CSS.
      - Page script (`art-detail-page.js`) reads and writes specific DOM
        hooks documented inline below (IDs and classes). See JS for
        behaviour: gallery, map, and artist-card interactions.
    -->
    <link rel="stylesheet" href="../../shared/css/variables.css" />
    <link rel="stylesheet" href="../../shared/css/reset.css" />
    <link rel="stylesheet" href="../../shared/css/typography.css" />
    <link rel="stylesheet" href="../../shared/css/utilities.css" />

    <?php if (!$isPreviewMode): ?>
    <link rel="stylesheet" href="../../components/navbar/navbar.css" />
    <link rel="stylesheet" href="../../components/footer/footer.css" />
    <?php endif; ?>

    <link rel="stylesheet" href="art-detail-page.css" />
    <?php if ($isPreviewMode): ?>
    <style>
      /* Preview mode: hide navigation and action buttons */
      .page-header .back-to-gallery,
      .page-header .save-wrapper,
      .report-section,
      #navbar-placeholder,
      #footer-placeholder {
        display: none !important;
      }
      /* Adjust header spacing */
      .page-header {
        padding-top: 1rem;
      }
      .header-bar {
        justify-content: center;
      }
      body {
        background: #f9f9f9;
      }
    </style>
    <?php endif; ?>
  </head>
  <body<?php if ($isPreviewMode) echo ' class="preview-mode"'; ?>>
    <?php if (!$isPreviewMode): ?>
    <div id="navbar-placeholder" class="navbar"></div>
    <?php endif; ?>
    <?php displayFlashMessages(); ?>
    <header class="page-header">
      <div class="container">
        <?php if (!$isPreviewMode): ?>
        <a
          class="back-to-gallery"
          href="../browse-art-list/browse-art-list.php"
          >← Back to gallery</a
        >
        <?php endif; ?>
        <?php 
          $isLoggedIn = isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] === true && !empty($_SESSION['user_id']);
          $csrf = generateCSRFToken();
          $myCollections = [];
          if ($isLoggedIn) {
            $uid = (int)($_SESSION['user_id'] ?? 0);
            if ($uid && isset($conn) && $conn) {
              if ($stmtCols = mysqli_prepare($conn, "SELECT id, title FROM collections WHERE owner_id = ? ORDER BY created_at DESC")) {
                mysqli_stmt_bind_param($stmtCols, 'i', $uid);
                mysqli_stmt_execute($stmtCols);
                $resCols = mysqli_stmt_get_result($stmtCols);
                if ($resCols) { while ($row = mysqli_fetch_assoc($resCols)) { $myCollections[] = $row; } }
                mysqli_stmt_close($stmtCols);
              }
            }
          }
        ?>
        <div class="header-bar">
          <h2 class="site-title"><?php echo htmlspecialchars($artwork['title']); ?></h2>
          <?php if (!$isPreviewMode): ?>
          <div class="save-wrapper">
            <?php if ($isLoggedIn): ?>
              <button type="button" id="openSaveModal" class="save-action" aria-haspopup="dialog" aria-controls="saveModal" aria-expanded="false">
                <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
                <span class="save-label">Save</span>
              </button>
            <?php else: ?>
              <a class="save-action" href="../login/login.php?redirect=<?php echo urlencode('../art-detail-page/art-detail-page.php?id=' . $artwork_id); ?>" aria-label="Sign in to save">
                <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
                <span class="save-label">Save</span>
              </a>
            <?php endif; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </header>
    <?php if ($isLoggedIn && !$isPreviewMode): ?>
    <!-- Save Modal -->
    <div class="modal" id="saveModal" role="dialog" aria-modal="true" aria-labelledby="saveModalTitle" aria-hidden="true">
      <div class="modal__backdrop" data-close="modal"></div>
      <div class="modal__content">
        <header class="modal__header">
          <h3 id="saveModalTitle">Save to a collection</h3>
          <button class="modal__close" type="button" aria-label="Close" data-close="modal">×</button>
        </header>
        <form method="POST" action="../artist-collections/add_item.inc.php" class="modal__body">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
          <input type="hidden" name="artwork_id" value="<?php echo (int)$artwork['id']; ?>">
          <input type="hidden" name="return_to" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI'] ?? './art-detail-page.php'); ?>">
          <?php if (!empty($myCollections)): ?>
          <label id="collection_listbox_label" class="label">Add to existing</label>
          <div class="listbox" id="collection_listbox_container">
            <input type="hidden" id="collection_id_input" name="collection_id" value="">
            <button type="button" id="collection_listbox_button" class="listbox-button placeholder" aria-labelledby="collection_listbox_label" aria-haspopup="listbox" aria-expanded="false">
              <span class="listbox-button__text">Select a collection…</span>
              <svg class="listbox-button__chevron" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="collection_listbox" class="listbox-popover" role="listbox" tabindex="-1" aria-labelledby="collection_listbox_label" hidden>
              <?php foreach ($myCollections as $i => $c): $cid=(int)$c['id']; $ct=htmlspecialchars($c['title']); ?>
              <div id="lbopt-<?php echo $cid; ?>" class="listbox-option" role="option" aria-selected="false" data-value="<?php echo $cid; ?>" data-label="<?php echo $ct; ?>"><?php echo $ct; ?></div>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="or">or</div>
          <?php endif; ?>
          <label for="collection_title" class="label">Create new</label>
          <input id="collection_title" name="collection_title" type="text" maxlength="500" placeholder="e.g. My Favourites" />
          <div class="modal__actions">
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
        </form>
      </div>
    </div>
    <?php endif; ?>
    <main class="container art-page">
      <section class="content">
  <article class="gallery<?php echo $has_multiple_images ? '' : ' single'; ?>" data-images-count="<?php echo count($unique_urls); ?>">
          <div class="gallery-stage">
            <?php if ($has_multiple_images): ?>
            <button class="gallery-nav prev" aria-label="Previous image">‹</button>
            <?php endif; ?>
            <img
              class="gallery-image"
              src="<?php echo $images[0]['url']; ?>"
              alt="<?php echo $images[0]['alt']; ?>"
            />
            <?php if ($has_multiple_images): ?>
            <button class="gallery-nav next" aria-label="Next image">›</button>
            <?php endif; ?>
          </div>
          <!-- Populated by the gallery script: small buttons representing each
      image. Dots are given aria-labels and the container is
      aria-hidden to avoid redundant announcements. -->
          <?php if ($has_multiple_images): ?>
          <div class="gallery-dots" aria-hidden="true"></div>
          <?php endif; ?>
        </article>

        <?php if (!$isPreviewMode): ?>
        <section class="report-artwork">
          <?php if ($isLoggedIn): ?>
            <?php if ($hasReported): ?>
              <button type="button" class="report-link" id="reportedIndicator" disabled aria-disabled="true" title="You have already reported this artwork">
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4 4v16"/>
                  <path d="M4 4h11l-2 3 2 3H4"/>
                </svg>
                <span>Reported</span>
              </button>
            <?php else: ?>
              <button class="report-link" type="button" id="openReportModal" aria-haspopup="dialog" aria-controls="reportModal" aria-expanded="false">
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4 4v16"/>
                  <path d="M4 4h11l-2 3 2 3H4"/>
                </svg>
                <span>Report this artwork</span>
              </button>
            <?php endif; ?>
          <?php else: ?>
            <a class="report-link" href="../login/login.php?redirect=<?php echo urlencode('../art-detail-page/art-detail-page.php?id=' . $artwork_id . '&report=1'); ?>" aria-label="Sign in to report this artwork">
              <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4v16"/>
                <path d="M4 4h11l-2 3 2 3H4"/>
              </svg>
              <span>Report this artwork</span>
            </a>
          <?php endif; ?>
        </section>
        <?php endif; // End preview mode check for report section ?>

        <?php if ($isLoggedIn && !$hasReported && !$isPreviewMode): ?>
        <!-- Report Modal -->
        <div class="modal" id="reportModal" role="dialog" aria-modal="true" aria-labelledby="reportModalTitle" aria-hidden="true">
          <div class="modal__backdrop" data-close="report-modal"></div>
          <div class="modal__content">
            <header class="modal__header">
              <h3 id="reportModalTitle">Report this artwork</h3>
              <button class="modal__close" type="button" aria-label="Close" data-close="report-modal">×</button>
            </header>
            <form id="reportForm" class="modal__body" method="post" action="./report-artwork.php" novalidate>
              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
              <input type="hidden" name="artwork_id" value="<?php echo (int)$artwork['id']; ?>">

              <label for="report_reason" class="label">Reason</label>
              <select id="report_reason" name="reason" required>
                <option value="" selected disabled>Select a reason…</option>
                <option value="inappropriate">Inappropriate</option>
                <option value="copyright_violation">Copyright violation</option>
                <option value="spam">Spam</option>
                <option value="other">Other</option>
              </select>

              <label for="report_description" class="label">Description <span id="descOptional" class="help">(optional)</span></label>
              <textarea id="report_description" name="description" rows="4" placeholder="Provide details if needed…"></textarea>
              <div class="help" id="descHelp">If you choose Other, please describe the issue briefly.</div>

              <div class="modal__actions">
                <button type="button" class="btn" data-close="report-modal">Cancel</button>
                <button type="submit" id="reportSubmitBtn" class="btn btn-primary">Submit report</button>
              </div>
              <p id="reportFeedback" class="muted" role="status" aria-live="polite" style="margin-top:8px"></p>
            </form>
          </div>
        </div>
        <?php endif; ?>

        <div class="desc-artist">
          <article class="description">
            <h3>Description</h3>
            <div>
              <p class="desc-text" id="descText"><?php echo nl2br(htmlspecialchars($artwork['description'] ?? 'No description available')); ?></p>
            </div>
            <div class="artwork-details">
              <dl>
                <div class="row">
                  <dt>Art type</dt>
                  <dd id="artType"><?php echo htmlspecialchars($artwork['type'] ?? 'Unknown'); ?></dd>
                </div>
                <div class="row">
                  <dt>Estimated period</dt>
                  <dd id="estimatedPeriod"><?php echo $artwork_data['period']; ?></dd>
                </div>
                <div class="row">
                  <dt>Condition notes</dt>
                  <dd id="conditionNotes"><?php echo htmlspecialchars($artwork['condition_notes'] ?? 'No condition notes available'); ?></dd>
                </div>
              </dl>
            </div>
          </article>

          <div class="artist-card-wrapper">
            <div class="artist-card">
              <img
                class="avatar"
                src="<?php echo htmlspecialchars(normalize_image_url('src/cycle3/shared/assets/avater.png')); ?>"
                alt="Artist avatar"
              />
              <div class="artist-info">
                <h4 class="artist-name"><?php echo htmlspecialchars($artwork['artist_name'] ?? 'Unknown Artist'); ?></h4>
                <p class="muted artist-location">
                  <?php echo htmlspecialchars($artwork['artist_country'] ?? 'Location unknown'); ?>
                </p>
                <div class="artist-actions">
                  <a
                    class="btn"
                    id="viewProfile"
                    href="../artist-profile/profile-public.php?id=<?php echo (int)($artwork['artist_id'] ?? 0); ?>"
                    aria-label="View artist profile"
                  >
                    View Profile
                  </a>
                </div>
              </div>
              <p class="bio">
                <?php echo nl2br(htmlspecialchars($artwork['artist_bio'] ?? 'No biography available')); ?>
              </p>
            </div>
          </div>
        </div>

        <article class="location">
          <h3>Location</h3>
          <!-- Map placeholder: `data-lat` and `data-lng` are read by
               `art-detail-page.js`. The script tries to load Leaflet
               dynamically and render a marker at these coordinates. -->
          <div
            id="map"
            class="map"
            data-lat="<?php echo $artwork['latitude'] ?? -33.8688; ?>"
            data-lng="<?php echo $artwork['longitude'] ?? 151.2093; ?>"
            aria-label="Map showing artwork location"
          ></div>
        </article>
      </section>
    </main>

    <?php if (!$isPreviewMode): ?>
    <div id="footer-placeholder" class="footer"></div>
    <?php endif; ?>
    
    <!-- Inject artwork data from PHP -->
    <script>
        // Artwork data from database
        window.ARTWORK_DATA = <?php echo $artwork_json; ?>;
        <?php if ($isPreviewMode): ?>
        // Preview mode: skip component loading
        window.IS_PREVIEW_MODE = true;
        <?php endif; ?>
    </script>
    
    <?php if (!$isPreviewMode): ?>
    <script type="module" src="../../shared/js/loadComponents.js"></script>
    <?php endif; ?>
    <script src="art-detail-page.js"></script>
    <?php if ($isLoggedIn && !$hasReported): ?>
    <script>
      // Report modal open/close handlers
      (function reportModalInit(){
        const trigger = document.getElementById('openReportModal');
        const m = document.getElementById('reportModal');
        if(!trigger || !m) return;
        const open = () => { m.setAttribute('aria-hidden','false'); m.classList.add('open'); trigger.setAttribute('aria-expanded','true'); };
        const close = () => { m.setAttribute('aria-hidden','true'); m.classList.remove('open'); trigger.setAttribute('aria-expanded','false'); };
        trigger.addEventListener('click', open);
        m.addEventListener('click', (e)=>{ if(e.target && e.target.getAttribute('data-close')==='report-modal') close(); });
        m.querySelectorAll('[data-close="report-modal"]').forEach(el=> el.addEventListener('click', close));
        document.addEventListener('keydown', (e)=>{ if(e.key==='Escape' && m.classList.contains('open')) close(); });

        // Auto-open modal if redirected from login with report=1 parameter
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('report') === '1') {
          open();
          // Clean up URL without refreshing page
          const cleanUrl = window.location.pathname + '?id=' + urlParams.get('id');
          window.history.replaceState({}, document.title, cleanUrl);
        }
      })();

      // Report form validation + AJAX submit
      (function reportFormInit(){
        const form = document.getElementById('reportForm');
        const submitBtn = document.getElementById('reportSubmitBtn');
        const reasonSel = document.getElementById('report_reason');
        const desc = document.getElementById('report_description');
        const feedback = document.getElementById('reportFeedback');
        if(!form) return;

        function setBusy(b){ if(!submitBtn) return; submitBtn.disabled = !!b; submitBtn.textContent = b ? 'Submitting…' : 'Submit report'; }
        function showMsg(msg, ok){ if(!feedback) return; feedback.textContent = msg||''; feedback.style.color = ok ? '#2e7d32' : '#d32f2f'; }

        // Toggle optional/required hint when reason changes
        function updateDescHint(){
          const hint = document.getElementById('descOptional');
          if (!hint) return;
          if (reasonSel && reasonSel.value === 'other') {
            hint.textContent = '(required)'; hint.classList.add('error');
          } else {
            hint.textContent = '(optional)'; hint.classList.remove('error');
          }
        }
        if (reasonSel) {
          function syncReasonPlaceholder(){
            reasonSel.classList.toggle('placeholder', !reasonSel.value);
          }
          reasonSel.addEventListener('change', ()=>{ updateDescHint(); syncReasonPlaceholder(); });
          updateDescHint();
          syncReasonPlaceholder();
        }

        form.addEventListener('submit', async (e)=>{
          e.preventDefault();
          showMsg('', true);
          // Frontend validation
          const reason = reasonSel && reasonSel.value ? String(reasonSel.value) : '';
          const description = (desc && desc.value || '').trim();
          if(!reason){ showMsg('Please select a reason.', false); (reasonSel && reasonSel.focus()); return; }
          if(reason === 'other' && description.length === 0){ showMsg('Please provide a description for "Other".', false); (desc && desc.focus()); return; }

          try {
            setBusy(true);
            const formData = new FormData(form);
            const res = await fetch('./report-artwork.php', { method: 'POST', body: formData, credentials: 'same-origin' });
            const data = await res.json().catch(()=>({success:false,error:'Unexpected response'}));
            if(!res.ok || !data || data.success !== true){
              const err = (data && (data.error||data.message)) || 'Failed to submit report.';
              showMsg(err, false);
              setBusy(false);
              return;
            }

            // Success: close modal, disable further reports, show inline thank you
            showMsg('Thank you. Your report has been submitted.', true);
            setTimeout(()=>{
              const modal = document.getElementById('reportModal');
              if(modal){ modal.classList.remove('open'); modal.setAttribute('aria-hidden','true'); }
              const section = document.querySelector('.report-artwork');
              if(section){
                section.innerHTML = '<button type="button" class="report-link" disabled aria-disabled="true" title="You have already reported this artwork">\
                  <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">\
                    <path d="M4 4v16"/>\
                    <path d="M4 4h11l-2 3 2 3H4"/>\
                  </svg>\
                  <span>Reported</span>\
                </button>';
              }
            }, 500);
          } catch(err){
            showMsg('Network error. Please try again.', false);
          } finally {
            setBusy(false);
          }
        });
      })();
    </script>
    <?php endif; ?>
    <script>
      (function saveModalInit(){
        const btn = document.getElementById('openSaveModal');
        const m = document.getElementById('saveModal');
        if(!btn || !m) return;
        const open = () => { m.setAttribute('aria-hidden','false'); m.classList.add('open'); btn.setAttribute('aria-expanded','true'); };
        const close = () => { m.setAttribute('aria-hidden','true'); m.classList.remove('open'); btn.setAttribute('aria-expanded','false'); };
        btn.addEventListener('click', open);
        m.addEventListener('click', (e)=>{ if(e.target && e.target.getAttribute('data-close')==='modal') close(); });
        m.querySelectorAll('[data-close="modal"]').forEach(el=> el.addEventListener('click', close));
        document.addEventListener('keydown', (e)=>{ if(e.key==='Escape' && m.classList.contains('open')) close(); });
      })();
    </script>
    <script>
      // Accessible custom listbox for Save modal (replaces native select)
      (function initSaveListbox(){
        const btn = document.getElementById('collection_listbox_button');
        const pop = document.getElementById('collection_listbox');
        const hidden = document.getElementById('collection_id_input');
        const newTitle = document.getElementById('collection_title');
        if(!btn || !pop) return;

        const text = btn.querySelector('.listbox-button__text');
        let activeIndex = -1;
        const options = Array.from(pop.querySelectorAll('.listbox-option'));

        function open(){
          pop.hidden = false; pop.classList.add('open');
          btn.setAttribute('aria-expanded','true');
          pop.focus({preventScroll:true});
          document.addEventListener('click', onDocClick, true);
        }
        function close(){
          pop.hidden = true; pop.classList.remove('open');
          btn.setAttribute('aria-expanded','false');
          document.removeEventListener('click', onDocClick, true);
        }
        function onDocClick(e){ if(!pop.contains(e.target) && !btn.contains(e.target)) close(); }

        function setActive(idx){
          if(idx < 0 || idx >= options.length) return;
          activeIndex = idx;
          options.forEach((el,i)=> el.classList.toggle('active', i===idx));
          pop.setAttribute('aria-activedescendant', options[idx].id);
          options[idx].scrollIntoView({block:'nearest'});
        }
        function choose(idx){
          if(idx < 0 || idx >= options.length) return;
          const el = options[idx];
          options.forEach(o=> o.setAttribute('aria-selected','false'));
          el.setAttribute('aria-selected','true');
          const val = el.getAttribute('data-value');
          const label = el.getAttribute('data-label') || el.textContent;
          if(hidden) hidden.value = val || '';
          if(text) text.textContent = label || '';
          btn.classList.remove('placeholder');
          if(newTitle) newTitle.value = '';
          close();
          btn.focus();
        }

        btn.addEventListener('click', ()=>{
          if(pop.hidden) open(); else close();
        });
        btn.addEventListener('keydown', (e)=>{
          if(e.key === 'Enter' || e.key === ' ' || e.key === 'ArrowDown'){
            e.preventDefault();
            if(pop.hidden){ open(); }
            if(options.length){ setActive(activeIndex === -1 ? 0 : activeIndex); }
          }
        });

        pop.addEventListener('click', (e)=>{
          const el = e.target.closest('.listbox-option');
          if(!el) return;
          const idx = options.indexOf(el);
          if(idx !== -1) choose(idx);
        });

        pop.addEventListener('keydown', (e)=>{
          if(e.key === 'Escape'){ e.preventDefault(); close(); btn.focus(); return; }
          if(e.key === 'ArrowDown'){ e.preventDefault(); setActive(Math.min(options.length-1, activeIndex+1)); return; }
          if(e.key === 'ArrowUp'){ e.preventDefault(); setActive(Math.max(0, activeIndex-1)); return; }
          if(e.key === 'Home'){ e.preventDefault(); setActive(0); return; }
          if(e.key === 'End'){ e.preventDefault(); setActive(options.length-1); return; }
          if(e.key === 'Enter' || e.key === ' '){ e.preventDefault(); choose(activeIndex === -1 ? 0 : activeIndex); return; }
        });

        // Initialize first active and placeholder state
        if(options.length){ setActive(0); }
        if(hidden && !hidden.value){ btn.classList.add('placeholder'); }
      })();
    </script>
    <script>
      (function ensureFooterLogo() {
        const logoPath = "<?php echo htmlspecialchars(normalize_image_url('src/cycle3/shared/assets/logo.webp')); ?>";
        function setLogo() {
          const footer = document.getElementById("footer-placeholder");
          if (!footer) return false;
          // Find existing img
          let img = footer.querySelector("img.footer__logo");
          if (img) {
            img.src = logoPath;
            img.style.display = "";
            return true;
          }
          const branding = footer.querySelector(".footer__branding") || footer;
          img = document.createElement("img");
          img.className = "footer__logo";
          img.alt = "Logo";
          img.src = logoPath;
          branding.insertBefore(img, branding.firstChild);
          return true;
        }

        let tries = 0;
        const max = 30;
        const id = setInterval(() => {
          tries++;
          if (setLogo() || tries >= max) clearInterval(id);
        }, 150);
      })();
    </script>
  </body>
</html>

<!-- #-# START COMMENT BLOCK #-#
//AI Tool used
//ton0005's Link 1
//Gave structure to build upon and translation of ideas into code
//#-# END COMMENT BLOCK #-# -->