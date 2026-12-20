CREATE DATABASE IF NOT EXISTS ecosmart CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecosmart;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  category ENUM('Plastic','Paper','Metal','Organic','E-waste','Mixed waste') NOT NULL,
  location VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  status ENUM('Pending','In Progress','Resolved') NOT NULL DEFAULT 'Pending',
  points INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_reports_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- After registering your account, make it an admin with:
-- UPDATE users SET role='admin' WHERE email='your-email@example.com';
