-- ===== admin_audit_log: 3 sample actions =====
INSERT INTO admin_audit_log
  (actor_id, actor_name, action, entity_type, entity_id, meta_json)
VALUES
  (1, 'Admin User', 'artwork.update', 'artwork', 42,
   JSON_OBJECT('version_no', 1, 'source', 'create')),
  (2, 'Curator Jane', 'artwork.update', 'artwork', 43,
   JSON_OBJECT('version_no', 1, 'source', 'create')),
  (1, 'Admin User', 'artwork.update', 'artwork', 44,
   JSON_OBJECT('version_no', 1, 'source', 'create'));