<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (getenv('CODESPACES') === 'true' || getenv('MYSQL_HOST')) {
    // CODESPACE
    require_once($_SERVER['DOCUMENT_ROOT'] . "/cycle3/inc/dbconn.inc.php");
    require_once($_SERVER['DOCUMENT_ROOT'] . "/cycle3/inc/session.inc.php");
    require_once($_SERVER['DOCUMENT_ROOT'] . "/cycle3/inc/csrf.inc.php");
    require_once($_SERVER['DOCUMENT_ROOT'] . "/cycle3/inc/flash.inc.php");
} else {
    // LOCALHOST
    require_once __DIR__ . '/../../inc/dbconn.inc.php';
    require_once __DIR__ . '/../../inc/session.inc.php';
    require_once __DIR__ . '/../../inc/csrf.inc.php';
    require_once __DIR__ . '/../../inc/flash.inc.php';
}

// ---- auth/user id (adapt this to your project) ----
function current_user_id(): int {
  return (int)($_SESSION['user_id'] ?? $_SESSION['uid'] ?? 0);
}
$uid = current_user_id();
if ($uid <= 0) {
  header('Location: /cycle3/index.php');
  exit;
}

// Fetch my collections
$collections = [];
$sql = "
  SELECT c.id, c.title, c.description, c.created_at,
         (SELECT COUNT(*) FROM collection_items ci WHERE ci.collection_id = c.id) AS item_count
  FROM collections c
  WHERE c.owner_id = ?
  ORDER BY c.created_at DESC
";
if ($stmt = $conn->prepare($sql)) {
  $stmt->bind_param('i', $uid);
  $stmt->execute();
  if ($res = $stmt->get_result()) $collections = $res->fetch_all(MYSQLI_ASSOC);
  $stmt->close();
}

function esc(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$csrf = generateCSRFToken();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>My Collections</title>

  <link rel="stylesheet" href="../../shared/css/reset.css">
  <link rel="stylesheet" href="../../shared/css/variables.css">
  <link rel="stylesheet" href="../../shared/css/typography.css">
  <link rel="stylesheet" href="../../shared/css/utilities.css">
  <link rel="stylesheet" href="../../components/navbar/navbar.css">
  <link rel="stylesheet" href="../../components/footer/footer.css">
  <link rel="stylesheet" href="../../components/sidebar/sidebar.css">
  <link rel="stylesheet" href="./artist-collections.css">
</head>
<body class="dashboard-page">
  <div id="navbar-placeholder"></div>
  <div id="sidebar-placeholder"></div>

  <main class="main collections" aria-labelledby="page-title">
    <h1 id="page-title">My Collections</h1>
    <p class="muted">Create and organise sets of favourite artworks.</p>

    <div class="toolbar">
      <input type="search" class="search" placeholder="Search collections…" aria-label="Search collections">
      <button id="openNewCollection" class="btn btn-primary">+ New Collection</button>
    </div>

    <div class="flash" aria-live="polite"><?php displayFlashMessages(); ?></div>

    <section class="collections-grid" role="list">
      <?php if (!$collections): ?>
        <article class="empty card" role="note">
          <h3>No collections yet</h3>
          <p>Create your first collection to start organising favourite artworks.</p>
          <button type="button" class="btn btn-primary" id="openNewFromEmpty">Create a Collection</button>
        </article>
      <?php else: foreach ($collections as $c): ?>
        <article class="collection card" role="listitem" data-id="<?php echo (int)$c['id']; ?>">
          <div class="thumbs" aria-hidden="true">
            <div class="cell"></div><div class="cell"></div><div class="cell"></div>
            <div class="cell"></div><div class="cell"></div><div class="cell"></div>
          </div>
          <div class="meta">
            <h3 class="title"><?php echo esc($c['title']); ?></h3>
            <div class="row">
              <span class="count"><?php echo (int)$c['item_count']; ?> items</span>
            </div>
          </div>

          <!-- CRUD Buttons -->

          <div class="actions">
            <!-- <a class="btn" href="/artist/collections/view.php?id=<?= (int)$c['id'] ?>">Open</a> -->
            <a class="btn" href="view.php?id=<?= (int)$c['id'] ?>">Open</a>
            <button type="button" class="btn" onclick="renameCollection(<?= (int)$c['id'] ?>,'<?= esc($c['title']) ?>')">Edit</button>
            <button type="button" class="btn btn-danger" onclick="deleteCollection(<?= (int)$c['id'] ?>)">Delete</button>
          </div>


        </article>
      <?php endforeach; endif; ?>
    </section>

    <!-- New Collection Modal -->
    <form class="modal" id="newCollectionModal" method="POST"
          action="/cycle3/pages/artist-collections/collections_process.inc.php"
          aria-hidden="true">
      <input type="hidden" name="_token" value="<?php echo esc($csrf); ?>">
      <input type="hidden" name="_action" value="create">

      <div class="modal__content" role="dialog" aria-modal="true" aria-labelledby="newCollectionTitle">
        <header class="modal__header">
          <h2 id="newCollectionTitle">New Collection</h2>
          <button type="button" class="close" id="closeNewCollection" aria-label="Close">×</button>
        </header>

        <div class="modal__body">
          <label class="label" for="colName">Name</label>
          <input id="colName" name="title" type="text" required maxlength="500" placeholder="e.g. My Favourite Murals" />

          <label class="label" for="colDesc">Description</label>
          <textarea id="colDesc" name="description" rows="3" maxlength="1000" placeholder="What is this collection about?"></textarea>

          <!-- Visual-only extras (not persisted in schema) -->
          <fieldset class="vis">
            <legend class="label">Visibility</legend>
            <label class="radio"><input type="radio" name="visibility" value="private" checked> Private</label>
            <label class="radio"><input type="radio" name="visibility" value="public"> Public</label>
          </fieldset>

          <div class="dropzone" aria-hidden="true">Drag &amp; drop or click to browse</div>
        </div>

        <footer class="modal__actions">
          <button type="button" class="btn" id="cancelNewCollection">Cancel</button>
          <button type="submit" class="btn btn-primary">Create</button>
        </footer>
      </div>
    </form>

    <!-- Hidden action form for rename/delete -->
    <form id="collectionsAction" method="POST"
          action="/cycle3/pages/artist-collections/collections_process.inc.php" hidden>
      <input type="hidden" name="_token" value="<?php echo esc($csrf); ?>">
      <input type="hidden" name="_action" value="">
      <input type="hidden" name="collection_id" value="">
      <input type="hidden" name="title" value="">
    </form>
  </main>

  <script>
    (function() {
      const openA = document.getElementById('openNewCollection');
      const openB = document.getElementById('openNewFromEmpty');
      const modal  = document.getElementById('newCollectionModal');
      const close  = document.getElementById('closeNewCollection');
      const cancel = document.getElementById('cancelNewCollection');

      function show(){ modal.setAttribute('aria-hidden','false'); }
      function hide(){ modal.setAttribute('aria-hidden','true'); }
      openA && openA.addEventListener('click', show);
      openB && openB.addEventListener('click', show);
      close && close.addEventListener('click', hide);
      cancel && cancel.addEventListener('click', hide);

      const form = document.getElementById('collectionsAction');
      function set(name, val){ const el = form.elements[name]; if (el) el.value = val; }
      window.renameCollection = function(id, currentTitle){
        const t = prompt('New name:', currentTitle || '');
        if(!t) return;
        set('_action','rename'); set('collection_id', id); set('title', t); form.submit();
      };
      window.deleteCollection = function(id){
        if(!confirm('Delete this collection?')) return;
        set('_action','delete'); set('collection_id', id); form.submit();
      };
    })();
  </script>

  <script type="module" src="../../shared/js/loadComponents.js"></script>
  <script type="module" src="./artist-collections.js"></script>
</body>
</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 1 and Link 2
Provided efficiency in repetitive tasks and formatting assistance.
#-# END COMMENT BLOCK #-# -->