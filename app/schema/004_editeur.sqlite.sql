CREATE TABLE site_drafts (
  kind TEXT NOT NULL,
  slot TEXT NOT NULL,
  value TEXT NULL,
  updated_at TEXT NOT NULL,
  PRIMARY KEY (kind, slot)
);
CREATE TABLE site_history (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  created_at TEXT NOT NULL,
  items TEXT NOT NULL
);
