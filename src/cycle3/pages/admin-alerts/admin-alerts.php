<?php
require_once "../../inc/dbconn.inc.php";
require_once "../../inc/session.inc.php";
require_once "../../inc/csrf.inc.php";

if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true || ($_SESSION['role'] ?? '') !== 'admin') {
  header('Location: ../login/login.php');
  exit;
}
$csrf = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Alerts & Notifications</title>
  <link rel="stylesheet" href="../../shared/css/variables.css" />
  <link rel="stylesheet" href="../../shared/css/reset.css" />
  <link rel="stylesheet" href="../../shared/css/typography.css" />
  <link rel="stylesheet" href="../../shared/css/utilities.css" />
  <link rel="stylesheet" href="../../components/navbar/navbar.css" />
  <link rel="stylesheet" href="../../components/sidebar/sidebar.css" />
  <link rel="stylesheet" href="../../components/footer/footer.css" />
  <!-- Dashboard page CSS -->
  <link rel="stylesheet" href="../admin-dashboard/admin-dashboard.css" />
  <!-- Page CSS -->
  <link rel="stylesheet" href="./admin-alerts.css" />
  <script>window.CSRF = "<?= htmlspecialchars($csrf) ?>";</script>
</head>
<body class="dashboard-page">
  <!-- Navbar & Sidebar -->
  <div id="navbar-placeholder"></div>
  <div id="sidebar-placeholder"></div>

  <!-- Main Content -->
  <main class="main admin-dashboard-main-content">
    <h1 class="admin-dashboard-title">Alerts & Notifications</h1>
    <p class="page-intro">Configure which admin events should trigger alerts and review your latest notifications.</p>

    <section class="admin-dashboard-grid-content" aria-label="Alerts configuration and messages">
      <!-- Preferences Card -->
      <article class="box" aria-labelledby="prefs-title">
        <h2 id="prefs-title" class="box-title">Alert Preferences</h2>
        <div class="prefs-grid" id="prefs"></div>
        <div class="actions-row">
          <button class="btn btn-primary" id="saveSelected">Save Selected</button>
        </div>
      </article>

      <!-- Notifications Card -->
      <article class="box" aria-labelledby="notices-title" style="grid-column: 1 / -1;">
        <h2 id="notices-title" class="box-title">In-app Notifications</h2>
        <div id="notices" class="notices-list" role="list"></div>
      </article>
    </section>
  </main>

  <div id="footer-placeholder"></div>

  <!-- Save Success Modal -->
  <div class="modal" id="savePrefsModal" role="dialog" aria-modal="true" aria-labelledby="savePrefsTitle" aria-hidden="true">
    <div class="modal__backdrop" data-close="savePrefsModal"></div>
    <div class="modal__content">
      <header class="modal__header">
        <h3 id="savePrefsTitle">Preferences Saved</h3>
        <button class="modal__close" type="button" aria-label="Close" data-close="savePrefsModal">×</button>
      </header>
      <div class="modal__body">
        <p>Your alert preferences have been updated.</p>
      </div>
      <div class="modal__actions">
        <button class="btn btn-primary" data-close="savePrefsModal" type="button">OK</button>
      </div>
    </div>
  </div>

  <script type="module" src="../../shared/js/loadComponents.js"></script>
  <script>
    const KNOWN_EVENTS = [
      { type: 'submission.created', label: 'New Submission (Draft)' },
      { type: 'submission.submitted', label: 'New Submission (Submitted)' },
      { type: 'artwork.reported', label: 'Artwork Reported' },
      { type: 'user.role_changed', label: 'User Role Changed' }
    ];

    async function loadPrefs(){
      const r = await fetch('./preferences.inc.php');
      const j = await r.json();
      const prefs = new Map((j.prefs||[]).map(p=>[p.event_type, p]));
      const wrap = document.getElementById('prefs');
      wrap.innerHTML = '';
      KNOWN_EVENTS.forEach(e => {
        const p = prefs.get(e.type) || { notify_email: 0, notify_in_app: 1 };
        const row = document.createElement('div'); row.className='prefs-row';
        row.innerHTML = `
          <div class="prefs-row__label">${e.label}</div>
          <label class="prefs-row__option"><input type="checkbox" data-type="${e.type}" data-field="inapp" ${p.notify_in_app==1?'checked':''}/> In-app</label>
          <label class="prefs-row__option"><input type="checkbox" data-type="${e.type}" data-field="email" ${p.notify_email==1?'checked':''}/> Email</label>
        `;
        wrap.appendChild(row);
      });
    }
    async function saveSelected(){
      const checks = document.querySelectorAll('input[type="checkbox"][data-type]');
      const grouped = {};
      checks.forEach(c => {
        const t=c.dataset.type; const f=c.dataset.field; const v=c.checked;
        grouped[t] = grouped[t] || { notify_email:false, notify_in_app:false };
        if (f==='email') grouped[t].notify_email = v; else grouped[t].notify_in_app = v;
      });
      for (const [type, vals] of Object.entries(grouped)){
        const form = new FormData();
        form.set('csrf_token', window.CSRF);
        form.set('event_type', type);
        if (vals.notify_email) form.set('notify_email','1');
        if (vals.notify_in_app) form.set('notify_in_app','1');
        await fetch('./preferences.inc.php', { method:'POST', body: form });
      }
      openModal('savePrefsModal');
    }
    document.getElementById('saveSelected').addEventListener('click', saveSelected);
    loadPrefs();
    async function loadNotices(){
      const r = await fetch('./notifications.inc.php');
      const j = await r.json();
      const box = document.getElementById('notices');
      box.innerHTML = '';
      (j.notifications||[]).forEach(n => {
        const div = document.createElement('div');
        div.className = 'notice';
        const details = buildFriendlyNotice(n);
        div.innerHTML = `
          <div class="notice__content">
            <div class="notice__title-row">
              <div class="notice__title">${details.title}</div>
            </div>
            <div class="meta">${details.meta}</div>
            ${details.body ? `<div class="notice__desc">${details.body}</div>` : ''}
          </div>
        `;
        // Make whole notice clickable and accessible
        if (details.href) div.dataset.href = details.href;
        div.dataset.id = n.id;
        div.setAttribute('role', 'link');
        div.tabIndex = 0;
        // Mark unread notifications so they render with a persistent highlight
        if (n.status !== 'read') div.classList.add('notice--unread');
        box.appendChild(div);
      });
      // Delegate: clicking anywhere on a notice navigates to its target.
      box.addEventListener('click', (e) => {
        // Let normal anchors work as-is
        if (e.target.closest('a')) return;
        const notice = e.target.closest('.notice');
        if (!notice) return;
        const href = notice.dataset.href;
        const id = notice.dataset.id;
        if (href) {
          // Fire-and-forget mark as read (non-blocking)
          if (id) {
            try {
              const form = new FormData();
              form.set('csrf_token', window.CSRF);
              form.set('id', id);
              fetch('./notifications.inc.php', { method:'POST', body: form });
            } catch (_) {}
          }
          window.location.href = href;
        }
      });
      // Keyboard accessibility: Enter/Space to activate
      box.addEventListener('keydown', (e) => {
        if (e.key !== 'Enter' && e.key !== ' ') return;
        const notice = e.target.closest('.notice');
        if (!notice) return;
        e.preventDefault();
        const href = notice.dataset.href;
        if (href) window.location.href = href;
      });
    }
    loadNotices();

    function buildFriendlyNotice(n){
      const typeMap = {
        'submission.created': 'New Submission (Draft)',
        'submission.submitted': 'New Submission (Submitted)',
        'artwork.reported': 'Artwork Reported',
        'user.role_changed': 'User Role Changed'
      };
      const title = typeMap[n.type] || n.type;
      let payload = {};
      try { payload = n.payload_json ? JSON.parse(n.payload_json) : {}; } catch (e) {}
      const meta = `${formatDate(n.created_at)} — status: ${n.status}`;
      let body = '';
      let href = '';
      if (n.type === 'submission.created' || n.type === 'submission.submitted'){
        const sid = payload.submission_id ?? n.entity_id;
        const byName = n.submitter_name ? ` by ${escapeHtml(n.submitter_name)}` : '';
        const artTitle = n.sub_art_title || null;
        const artHref = `../admin-submissions-review/admin-submissions-review.php${artTitle ? `?q=${encodeURIComponent(artTitle)}` : ''}`;
        const artName = artTitle ? ` — <a class="notice__link" href="${artHref}">${escapeHtml(artTitle)}</a>` : '';
        const artistName = n.sub_artist_name ? ` (${escapeHtml(n.sub_artist_name)})` : '';
        const subStatus = payload.submission_status ? ` — ${escapeHtml(payload.submission_status)}` : '';
        body = `Submission #${sid}${byName}${artName}${artistName}${subStatus}`;
        href = artHref || '../admin-submissions-review/admin-submissions-review.php';
      } else if (n.type === 'artwork.reported'){
        const aid = payload.artwork_id ?? n.entity_id;
        const repTitleRaw = n.rep_art_title || null;
        const linkTitleText = repTitleRaw || `Artwork #${aid}`;
        const reportsHref = `../admin-dashboard/reports.php?q=${encodeURIComponent(linkTitleText)}`;
        const artTitle = `<a class="notice__link" href="${reportsHref}">${escapeHtml(linkTitleText)}</a>`;
        const artistName = n.rep_artist_name ? ` (${escapeHtml(n.rep_artist_name)})` : '';
        const byName = n.reporter_name ? ` by ${escapeHtml(n.reporter_name)}` : '';
        const reason = payload.reason ? ` — Reason: ${escapeHtml(payload.reason)}` : '';
        body = `${artTitle}${artistName} reported${byName}${reason}`;
        href = reportsHref;
      } else if (n.type === 'user.role_changed'){
        const targetName = n.target_user_name || `User #${(payload.user_id ?? n.entity_id)}`;
        const userLink = `../admin-user-management/admin-user-management.php${targetName ? `?q=${encodeURIComponent(targetName)}` : ''}`;
        const userNameLink = `<a class="notice__link" href="${userLink}">${escapeHtml(targetName)}</a>`;
        const from = escapeHtml(payload.from_role || 'user');
        const to = escapeHtml(payload.to_role || 'user');
        const actor = n.actor_name ? ` by ${escapeHtml(n.actor_name)}` : '';
        body = `${userNameLink} role changed: ${from} → ${to}${actor}`;
        href = userLink;
      }
      return { title, meta, body, href };
    }

    function formatDate(s){
      try { return new Date(s).toLocaleString(); } catch(e){ return s; }
    }

    function escapeHtml(str){
      if (typeof str !== 'string') return str;
      return str
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
    }

    // Modal helpers (match existing modal patterns)
    function openModal(id){
      const m = document.getElementById(id); if (!m) return;
      m.classList.add('open');
      m.setAttribute('aria-hidden','false');
    }
    function closeModal(id){
      const m = document.getElementById(id); if (!m) return;
      m.classList.remove('open');
      m.setAttribute('aria-hidden','true');
    }
    // Delegate close by data-close
    document.addEventListener('click', (e)=>{
      const id = e.target?.dataset?.close; if (!id) return;
      closeModal(id);
    });
  </script>
</body>
</html>

<!-- #-# START COMMENT BLOCK #-#
//AI Tool used
//ton0005's Link 1
//Gave structure to build upon and translation of ideas into code
//#-# END COMMENT BLOCK #-# -->