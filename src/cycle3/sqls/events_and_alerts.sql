-- Event-driven notifications: core tables
-- Run this after db.sql

CREATE TABLE IF NOT EXISTS events (
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  type          VARCHAR(80) NOT NULL, -- e.g. submission.submitted, artwork.reported, user.role_changed
  actor_id      BIGINT UNSIGNED NULL, -- user who triggered the event
  entity_type   VARCHAR(40) NOT NULL, -- e.g. 'artwork','user','submission'
  entity_id     BIGINT UNSIGNED NOT NULL,
  payload_json  JSON NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_events_type_created (type, created_at),
  KEY idx_events_entity (entity_type, entity_id, created_at),
  KEY idx_events_actor (actor_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admin_alert_prefs (
  admin_id       BIGINT NOT NULL,
  event_type     VARCHAR(80) NOT NULL,
  notify_email   TINYINT(1) NOT NULL DEFAULT 0,
  notify_in_app  TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (admin_id, event_type),
  CONSTRAINT fk_admin_alert_prefs_admin
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS notifications (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id    BIGINT NOT NULL,
  event_id    BIGINT UNSIGNED NOT NULL,
  channel     ENUM('in_app','email') NOT NULL,
  status      ENUM('pending','sent','read','failed') NOT NULL DEFAULT 'pending',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  read_at     TIMESTAMP NULL,
  CONSTRAINT fk_notifications_admin
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_event
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
  KEY idx_notifications_admin_status (admin_id, status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
