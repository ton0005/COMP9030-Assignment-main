INSERT INTO users (email, password_hash, full_name, mobile, address, bio, avatar_url, is_admin, request_artist_role)
VALUES (
    'admin@flinders.edu.au',
    SHA2('Pass123', 256),
    'Admin User',
    '0112345678',
    '123 Admin St, Adelaide, SA',
    'Administrator',
    NULL,
    TRUE,
    FALSE
   ),
  (
    'user1@flinders.edu.au',
    SHA2('Pass123', 256),
    'John Harry',
    '0212345678',
    '456 User Rd, Adelaide, SA',
    'IT Manager. Ensures smooth platform operation and security.',
    NULL,
    TRUE,
    FALSE
  ),
  (
    'artist1@flinders.edu.au',
    SHA2('Pass123', 256),
    'Allira Warragul',
    '0312345678',
    '789 Artist Ln, Adelaide, SA',
    'Indigenous artist and cultural singer from Tanami, Northern Territory. Works on traditional songs and visual artwork.',
    NULL,
    FALSE,
    TRUE
  ),
  (
    'artist2@flinders.edu.au',
    SHA2('Pass123', 256),
    'Kelly Yunupingu',
    '0412345678',
    '456 Artist Rd, Adelaide, SA',
    'Indigenous Artist from Nhulunbuy, Northern Territory. Paints on canvas and attends art gatherings.',
    NULL,
    FALSE,
    TRUE
  ),
  (
    'artist3@flinders.edu.au',
    SHA2('Pass123', 256),
    'Bouddi Dazza',
    '0512345678',
    '759 Artist Ln, Adelaide, SA',
    'Contemporary visual artist and cultural singer from Kununurra, Western Australia.',
    NULL,
    FALSE,
    TRUE
  ),
  (
    'artist4@flinders.edu.au',
    SHA2('Pass123', 256),
    'Hiroshi Akihiko',
    '0612345678',
    '123 Artist St, Adelaide, SA',
    'Photography enthusiast and cultural tourist with strong interest in ancient Aboriginal art.',
    NULL,
    FALSE,
    TRUE
  ),
  (
    'artist7@flinders.edu.au',
    SHA2('Pass123', 256),
    'Robert Edwards',
    '0712345678',
    '123 Artist St, Adelaide, SA',
    'Retired Art Teacher. Travels to indigenous art centres and galleries. Supports Indigenous artists.',
    NULL,
    FALSE,
    TRUE
  ),
  (
    'artist8@flinders.edu.au',
    SHA2('Pass123', 256),
    'Michael Jordan',
    '0812345678',
    '123 Artist St, Adelaide, SA',
    'Retired professional basketball and baseball player of National Basketball Association (NBA).',
    NULL,
    FALSE,
    TRUE
  );
