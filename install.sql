CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','visiteur') DEFAULT 'visiteur'
);

INSERT IGNORE INTO users (username,password,role)
VALUES ('admin', SHA2('admin123',256), 'admin'),
       ('visiteur', SHA2('visiteur123',256), 'visiteur');

CREATE TABLE IF NOT EXISTS championnats (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS equipes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  championnat_id INT,
  FOREIGN KEY (championnat_id) REFERENCES championnats(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS matchs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  championnat_id INT,
  equipe1_id INT,
  equipe2_id INT,
  score1 INT DEFAULT NULL,
  score2 INT DEFAULT NULL,
  FOREIGN KEY (championnat_id) REFERENCES championnats(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS classement (
  id INT AUTO_INCREMENT PRIMARY KEY,
  equipe_id INT,
  championnat_id INT,
  points INT DEFAULT 0,
  victoires INT DEFAULT 0,
  defaites INT DEFAULT 0,
  nuls INT DEFAULT 0,
  buts_marques INT DEFAULT 0,
  buts_encaisses INT DEFAULT 0,
  FOREIGN KEY (equipe_id) REFERENCES equipes(id) ON DELETE CASCADE,
  FOREIGN KEY (championnat_id) REFERENCES championnats(id) ON DELETE CASCADE
);
