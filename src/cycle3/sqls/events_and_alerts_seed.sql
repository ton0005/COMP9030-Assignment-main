-- Seed data for Event-Driven Alerts feature
-- Run after: db.sql, events_and_alerts.sql, users-data.sql (and optionally artworks/submissions seeds)
-- Purpose:
--  1) Provide sensible default alert preferences for all existing admins
--  2) Insert a handful of sample events for testing
--  3) Fan-out notifications (in-app/email) for those events based on preferences

START TRANSACTION;

-- 1) Default alert preferences for ALL admins
--    - submission.created      -> in-app only
--    - submission.submitted    -> in-app + email
--    - artwork.reported        -> in-app + email
--    - user.role_changed       -> in-app only
-- Note: INSERT IGNORE keeps any existing custom prefs intact
INSERT IGNORE INTO admin_alert_prefs (admin_id, event_type, notify_email, notify_in_app)
SELECT u.id AS admin_id, et.event_type,
       CASE WHEN et.event_type IN ('artwork.reported','submission.submitted') THEN 1 ELSE 0 END AS notify_email,
       1 AS notify_in_app
FROM users u
JOIN (
  SELECT 'submission.created'   AS event_type UNION ALL
  SELECT 'submission.submitted' AS event_type UNION ALL
  SELECT 'artwork.reported'     AS event_type UNION ALL
  SELECT 'user.role_changed'    AS event_type
) AS et
WHERE u.is_admin = TRUE;

-- Helpful variables for creating realistic sample events
SET @admin_id := (SELECT id FROM users WHERE is_admin = TRUE ORDER BY id LIMIT 1);
SET @any_user := (SELECT id FROM users WHERE is_admin = FALSE ORDER BY id LIMIT 1);
SET @any_artwork := (SELECT id FROM artworks ORDER BY id LIMIT 1);
-- If there are no submissions yet, this can be NULL; we still insert events below as examples
SET @any_submission := (SELECT id FROM submissions ORDER BY id LIMIT 1);
SET @target_user := (SELECT id FROM users WHERE is_admin = FALSE ORDER BY id LIMIT 1);

-- 2) Sample events (one per key event type)
-- 2.a) A user reports an artwork
INSERT INTO events (type, actor_id, entity_type, entity_id, payload_json, created_at)
VALUES (
  'artwork.reported',
  @any_user,
  'artwork',
  COALESCE(@any_artwork, 1),
  JSON_OBJECT(
    'artwork_id', COALESCE(@any_artwork, 1),
    'reporter_id', @any_user,
    'reason', 'spam',
    'description', 'Seeded test report'
  ),
  NOW()
);

-- 2.b) A submission is created (draft)
INSERT INTO events (type, actor_id, entity_type, entity_id, payload_json, created_at)
VALUES (
  'submission.created',
  @any_user,
  'submission',
  COALESCE(@any_submission, 1),
  JSON_OBJECT(
    'submission_id', COALESCE(@any_submission, 1),
    'submitter_id', @any_user,
    'submission_status', 'Draft',
    'approval_status', 'Pending'
  ),
  NOW()
);

-- 2.c) A submission is submitted
INSERT INTO events (type, actor_id, entity_type, entity_id, payload_json, created_at)
VALUES (
  'submission.submitted',
  @any_user,
  'submission',
  COALESCE(@any_submission, 1),
  JSON_OBJECT(
    'submission_id', COALESCE(@any_submission, 1),
    'submitter_id', @any_user,
    'submission_status', 'Submitted',
    'approval_status', 'Pending'
  ),
  NOW()
);

-- 2.d) An admin changes a user's role
INSERT INTO events (type, actor_id, entity_type, entity_id, payload_json, created_at)
VALUES (
  'user.role_changed',
  @admin_id,
  'user',
  @target_user,
  JSON_OBJECT(
    'user_id', @target_user,
    'from_role', 'user',
    'to_role', 'artist'
  ),
  NOW()
);

-- 3) Fan-out notifications for the events we just created based on admin preferences
--    Avoid duplicates if re-run by left joining existing notifications

-- In-app notifications
INSERT INTO notifications (admin_id, event_id, channel, status, created_at)
SELECT p.admin_id, e.id, 'in_app', 'pending', NOW()
FROM admin_alert_prefs p
JOIN events e ON e.type = p.event_type
LEFT JOIN notifications n
  ON n.admin_id = p.admin_id AND n.event_id = e.id AND n.channel = 'in_app'
WHERE p.notify_in_app = 1
  AND e.created_at >= NOW() - INTERVAL 1 HOUR
  AND n.id IS NULL;

-- Email notifications (queued as 'pending' — processed by application mail sender)
INSERT INTO notifications (admin_id, event_id, channel, status, created_at)
SELECT p.admin_id, e.id, 'email', 'pending', NOW()
FROM admin_alert_prefs p
JOIN events e ON e.type = p.event_type
LEFT JOIN notifications n
  ON n.admin_id = p.admin_id AND n.event_id = e.id AND n.channel = 'email'
WHERE p.notify_email = 1
  AND e.created_at >= NOW() - INTERVAL 1 HOUR
  AND n.id IS NULL;

COMMIT;

-- Optional quick checks (uncomment to inspect)
-- SELECT * FROM admin_alert_prefs ORDER BY admin_id, event_type;
-- SELECT e.id, e.type, e.entity_type, e.entity_id, e.created_at FROM events e ORDER BY e.id DESC LIMIT 10;
-- SELECT admin_id, event_id, channel, status FROM notifications ORDER BY id DESC LIMIT 20;