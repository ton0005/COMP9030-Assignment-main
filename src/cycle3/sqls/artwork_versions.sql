-- ===== artwork_versions: 3 sample snapshots =====
INSERT INTO artwork_versions
  (artwork_id, version_no, source, title, description, details, edited_by, edited_name)
VALUES
  (42, 1, 'create',
   'Tjukurrpa: Sunset Story',
   'Approved baseline text for the artwork.',
   'Medium: Painting; Location: Central Desert.',
   1, 'Admin User'),
  (43, 1, 'create',
   'River Country Stories',
   'Initial approved copy.',
   'Medium: Painting; Location: Arnhem Land.',
   2, 'Curator Jane'),
  (44, 1, 'create',
   'Mimi Spirits on Bark',
   'First approved version.',
   'Medium: Bark Painting; Location: Kakadu.',
   1, 'Admin User');