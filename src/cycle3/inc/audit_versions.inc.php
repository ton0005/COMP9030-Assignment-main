<?php
// Snapshots title + description only (no `details`)
function snapshot_artwork_text(mysqli $conn, int $artworkId, array $who, string $source = 'edit'): int {
  // Get current text from artworks
  $q = $conn->prepare("SELECT title, description FROM artworks WHERE id=?");
  $q->bind_param('i', $artworkId);
  $q->execute();
  $cur = $q->get_result()->fetch_assoc();
  $q->close();
  if (!$cur) return 0;

  // Next version number
  $q = $conn->prepare("SELECT COALESCE(MAX(version_no),0)+1 FROM artwork_versions WHERE artwork_id=?");
  $q->bind_param('i', $artworkId);
  $q->execute();
  $q->bind_result($nextVer);
  $q->fetch(); $q->close();

  $editedBy   = (int)($who['user_id'] ?? 0);
  $editedName = (string)($who['full_name'] ?? 'Unknown');

  // Insert snapshot (store empty string for details to satisfy NOT NULL column)
  $ins = $conn->prepare("
    INSERT INTO artwork_versions
      (artwork_id, version_no, source, title, description, details, edited_by, edited_name)
    VALUES (?,?,?,?,?,?,?,?)
  ");
  $empty = '';
  // types: i i s s s s i s
  $ins->bind_param(
    'iissssis',
    $artworkId, $nextVer, $source,
    $cur['title'], $cur['description'], $empty,
    $editedBy, $editedName
  );
  $ok = $ins->execute();
  $ins->close();

  if ($ok) {
    if ($log = $conn->prepare("
      INSERT INTO admin_audit_log (actor_id, actor_name, action, entity_type, entity_id, meta_json)
      VALUES (?,?,?,?,?, JSON_OBJECT('version_no', ?, 'source', ?))
    ")) {
      $action='artwork.update'; $etype='artwork';
      $log->bind_param('isssisi', $editedBy, $editedName, $action, $etype, $artworkId, $nextVer, $source);
      $log->execute(); $log->close();
    }
  }
  return $ok ? (int)$nextVer : 0;
}

// Rollback title + description only (no `details`)
function rollback_to_version(mysqli $conn, int $artworkId, int $versionNo, array $who): bool {
  // Get snapshot
  $q = $conn->prepare("
    SELECT title, description
    FROM artwork_versions
    WHERE artwork_id=? AND version_no=?
  ");
  $q->bind_param('ii', $artworkId, $versionNo);
  $q->execute();
  $ver = $q->get_result()->fetch_assoc();
  $q->close();
  if (!$ver) return false;

  $conn->begin_transaction();
  try {
    // If your artworks table DOES NOT have updated_at, remove that part
    $u = $conn->prepare("UPDATE artworks SET title=?, description=?, updated_at=NOW() WHERE id=?");
    $u->bind_param('ssi', $ver['title'], $ver['description'], $artworkId);
    $u->execute();
    $u->close();

    // Add a new snapshot that reflects the rollback result
    snapshot_artwork_text($conn, $artworkId, $who, 'rollback');

    if ($log = $conn->prepare("
      INSERT INTO admin_audit_log (actor_id, actor_name, action, entity_type, entity_id, meta_json)
      VALUES (?,?,?,?,?, JSON_OBJECT('rolled_to', ?))
    ")) {
      $actorId   = (int)($who['user_id'] ?? 0);
      $actorName = (string)($who['full_name'] ?? 'Admin');
      $action='artwork.rollback'; $etype='artwork';
      $log->bind_param('isssii', $actorId, $actorName, $action, $etype, $artworkId, $versionNo);
      $log->execute(); $log->close();
    }

    $conn->commit(); return true;
  } catch (Throwable $e) {
    $conn->rollback(); throw $e; // let API show the exact error
  }
}


// <!-- #-# START COMMENT BLOCK #-#
// AI Tool used
// isla0107's Link 2
// Provided efficiency in repetitive tasks and formatting assistance.
// #-# END COMMENT BLOCK #-# -->