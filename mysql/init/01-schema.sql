CREATE TABLE IF NOT EXISTS visits (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  visited_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  note       VARCHAR(255) NOT NULL
);

INSERT INTO visits (note) VALUES ('inicjalizacja z init-skryptu');