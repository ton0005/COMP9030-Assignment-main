CREATE TABLE users (
  id            BIGINT AUTO_INCREMENT PRIMARY KEY,
  email         VARCHAR(255) UNIQUE NOT NULL,
  password_hash TEXT NOT NULL,
  full_name     VARCHAR(255) NOT NULL,
  mobile        VARCHAR(20),
  address       TEXT,
  bio           TEXT,
  avatar_url    TEXT,
  is_admin BOOLEAN NOT NULL DEFAULT FALSE,
  request_artist_role BOOLEAN NOT NULL DEFAULT FALSE, -- new column for pending artist role requests
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE artists (
id BIGINT PRIMARY KEY,
name VARCHAR(255) NOT NULL,
biography TEXT,
website VARCHAR(255),
instagram VARCHAR(255),
twitter VARCHAR(255),
country VARCHAR(100),
birth_date DATE,
death_date DATE,
request_status ENUM('pending','approved','rejected') DEFAULT 'pending', -- new column for request status
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
FOREIGN KEY (id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE artworks (
  id               BIGINT AUTO_INCREMENT PRIMARY KEY,
  title            VARCHAR(500) NOT NULL,
  description      TEXT,
  type             VARCHAR(100),
  artist_id        BIGINT NOT NULL,
  location         VARCHAR(255),
  condition_notes  TEXT,
  latitude         DECIMAL(10,8),
  longitude        DECIMAL(11,8),
  location_notes   TEXT,
  sensitivity_level ENUM('level-1','level-2','level-3','level-4') NOT NULL DEFAULT 'level-2',
  created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_artworks_artist
    FOREIGN KEY (artist_id) REFERENCES artists(id) ON DELETE RESTRICT
);

CREATE TABLE artwork_images (
  id          BIGINT AUTO_INCREMENT PRIMARY KEY,
  artwork_id  BIGINT NOT NULL,
  url         TEXT NOT NULL,
  alt_text    TEXT,
  sort_order  INT DEFAULT 0,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (artwork_id) REFERENCES artworks(id) ON DELETE CASCADE
);

CREATE TABLE artwork_categories (
  id           BIGINT AUTO_INCREMENT PRIMARY KEY,
  artwork_id   BIGINT NOT NULL,
  name         VARCHAR(255) NOT NULL,
  description  TEXT,
  parent_id    BIGINT NULL,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_artwork_name (artwork_id, name),
  CONSTRAINT fk_ac_artwork
    FOREIGN KEY (artwork_id) REFERENCES artworks(id) ON DELETE CASCADE,
  CONSTRAINT fk_ac_parent
    FOREIGN KEY (parent_id) REFERENCES artwork_categories(id) ON DELETE SET NULL
);

CREATE TABLE artwork_tags (
  id          BIGINT AUTO_INCREMENT PRIMARY KEY,
  artwork_id  BIGINT NOT NULL,
  name        VARCHAR(255) NOT NULL,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_artwork_tag (artwork_id, name),
  INDEX idx_name (name),
  CONSTRAINT fk_at_artwork
    FOREIGN KEY (artwork_id) REFERENCES artworks(id) ON DELETE CASCADE
);

CREATE TABLE submissions (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  submitter_id BIGINT NOT NULL,
  artwork_id BIGINT NOT NULL,
  submission_status ENUM('Submitted', 'Draft') DEFAULT 'Submitted',
  approval_status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
  date_submitted TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_submissions_artwork
    FOREIGN KEY (artwork_id) REFERENCES artworks(id) ON DELETE CASCADE,
  CONSTRAINT fk_submissions_submitter
    FOREIGN KEY (submitter_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE collections (
  id          BIGINT AUTO_INCREMENT PRIMARY KEY,
  owner_id    BIGINT NOT NULL,
  title       VARCHAR(500) NOT NULL,
  description TEXT,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE collection_items (
  collection_id BIGINT NOT NULL,
  artwork_id    BIGINT NOT NULL,
  position      INT,
  added_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (collection_id, artwork_id),
  FOREIGN KEY (collection_id) REFERENCES collections(id) ON DELETE CASCADE,
  FOREIGN KEY (artwork_id) REFERENCES artworks(id) ON DELETE CASCADE
);

-- Reports submitted by users against artworks
-- Supports: reason dropdown, optional description (required if reason = 'other'),
-- disabling duplicate reports per user/artwork, and admin review workflow.
CREATE TABLE artwork_reports (
  id            BIGINT AUTO_INCREMENT PRIMARY KEY,
  artwork_id    BIGINT NOT NULL,
  reporter_id   BIGINT NOT NULL,
  reason        ENUM('inappropriate','copyright_violation','spam','other') NOT NULL,
  description   TEXT NULL,
  status        ENUM('pending','under_review','resolved','dismissed') NOT NULL DEFAULT 'pending',
  admin_notes   TEXT NULL,
  reviewed_by   BIGINT NULL,
  reviewed_at   TIMESTAMP NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  -- Prevent the same user from reporting the same artwork more than once
  UNIQUE KEY uq_artwork_reports_unique_reporter (artwork_id, reporter_id),
  INDEX idx_artwork_reports_status (status),
  INDEX idx_artwork_reports_created (created_at),
  CONSTRAINT fk_ar_artwork
    FOREIGN KEY (artwork_id) REFERENCES artworks(id) ON DELETE CASCADE,
  CONSTRAINT fk_ar_reporter
    FOREIGN KEY (reporter_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_ar_reviewed_by
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
  -- Note: CHECK constraints require MySQL 8.0.16+ to be enforced. They may be parsed but ignored on older versions.
  CHECK (reason <> 'other' OR (description IS NOT NULL AND description <> ''))
);

-- Convenience view for admin dashboards: includes artwork title and reporter details
CREATE OR REPLACE VIEW v_artwork_reports AS
SELECT
  ar.id,
  ar.artwork_id,
  a.title              AS artwork_title,
  ar.reporter_id,
  u.full_name          AS reporter_name,
  u.email              AS reporter_email,
  ar.reason,
  ar.description,
  ar.status,
  ar.admin_notes,
  ar.reviewed_by,
  admin.full_name      AS reviewed_by_name,
  ar.reviewed_at,
  ar.created_at,
  ar.updated_at
FROM artwork_reports ar
JOIN artworks a ON a.id = ar.artwork_id
JOIN users u ON u.id = ar.reporter_id
LEFT JOIN users admin ON admin.id = ar.reviewed_by;

-- one-time migration for existing DB
CREATE TABLE IF NOT EXISTS contact_messages (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(191) NOT NULL,
  subject VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  latitude DECIMAL(10,8) NULL,
  longitude DECIMAL(11,8) NULL,
  handled TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_contact_created (created_at),
  INDEX idx_contact_email (email)
);

CREATE TABLE IF NOT EXISTS sensitive_regions (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name            VARCHAR(255) NOT NULL,
  type            ENUM('sacred-site','cultural-boundary','restricted-area','indigenous-land','ceremonial-ground','other') NOT NULL DEFAULT 'other',
  description     TEXT,
  geometry_type   ENUM('point','circle','polygon') NOT NULL,
  latitude        DECIMAL(10,7) NULL,
  longitude       DECIMAL(10,7) NULL,
  radius_km       DECIMAL(8,2) NULL,
  polygon_geojson JSON NULL,
  sensitivity     ENUM('level-1','level-2','level-3','level-4') NOT NULL DEFAULT 'level-2',
  auto_apply      TINYINT(1) NOT NULL DEFAULT 0,
  override_allowed TINYINT(1) NOT NULL DEFAULT 0,
  active          TINYINT(1) NOT NULL DEFAULT 1,
  affected_artworks INT UNSIGNED NOT NULL DEFAULT 0,
  added_date      DATE NOT NULL DEFAULT (CURRENT_DATE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Text snapshots (title/description/details) per artwork/version
CREATE TABLE IF NOT EXISTS artwork_versions (
  id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  artwork_id   BIGINT UNSIGNED NOT NULL,
  version_no   INT UNSIGNED NOT NULL,     -- 1,2,3... per artwork
  source       ENUM('create','edit','rollback') NOT NULL DEFAULT 'edit',
  title        VARCHAR(500) NOT NULL,
  description  TEXT NOT NULL,
  details      TEXT NOT NULL,
  edited_by    BIGINT UNSIGNED NOT NULL,  -- users.id
  edited_name  VARCHAR(120) NOT NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_art_ver (artwork_id, version_no),
  KEY idx_art_created (artwork_id, created_at)
);

-- Optional coarse audit log of admin actions
CREATE TABLE IF NOT EXISTS admin_audit_log (
  id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  actor_id     BIGINT UNSIGNED NOT NULL,
  actor_name   VARCHAR(120) NOT NULL,
  action       VARCHAR(60) NOT NULL,     -- e.g. artwork.update, artwork.rollback
  entity_type  VARCHAR(30) NOT NULL,     -- 'artwork'
  entity_id    BIGINT UNSIGNED NOT NULL, -- artwork_id
  meta_json    JSON NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_entity (entity_type, entity_id, created_at)
);

