CREATE DATABASE IF NOT EXISTS udoma_survey
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE udoma_survey;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS survey_responses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  store_address VARCHAR(255) NOT NULL,
  visit_frequency VARCHAR(80) NOT NULL,
  main_reason VARCHAR(120) NOT NULL,
  assortment_rating TINYINT NOT NULL,
  price_rating TINYINT NOT NULL,
  staff_rating TINYINT NOT NULL,
  cleanliness_rating TINYINT NOT NULL,
  speed_rating TINYINT NOT NULL,
  favorite_department VARCHAR(120) NOT NULL,
  would_recommend TINYINT NOT NULL,
  comment TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_survey_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (name, email, password_hash, role)
VALUES
('Администратор', 'admin@udoma.ru', '$2y$12$by1XTHA1PEKbQj9etswEMOEBPD7DGt.gXwrIIqXAsDcXqp7ae59ZC', 'admin')
ON DUPLICATE KEY UPDATE email = email;
