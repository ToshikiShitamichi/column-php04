CREATE DATABASE IF NOT EXISTS p2p_sample CHARACTER SET utf8mb4;
USE p2p_sample;

DROP TABLE IF EXISTS users_table;

CREATE TABLE users_table (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(128) NOT NULL,
  password VARCHAR(128) NOT NULL,
  is_admin INT NOT NULL DEFAULT 0,
  deleted_at DATETIME DEFAULT NULL
);

INSERT INTO users_table (username, password, is_admin, deleted_at) VALUES
('admin',   'P@ssw0rd_2026!', 1, NULL),
('user01',  'sakura0401',     0, NULL),
('user02',  'tanuki2020',     0, NULL),
('user03',  'hello-php',      0, NULL),
('olduser', 'oldpass000',     0, '2026-06-01 09:00:00');
