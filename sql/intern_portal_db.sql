-- sql/intern_portal_db.sql
CREATE DATABASE IF NOT EXISTS intern_portal_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE intern_portal_db;

-- users: id, name, email, password, role
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('intern','admin') NOT NULL DEFAULT 'intern',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- tasks: id, title, description, assigned_to, status, deadline
CREATE TABLE IF NOT EXISTS tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  assigned_to INT,
  status VARCHAR(50) DEFAULT 'pending',
  deadline DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- daily_logs: id, intern_id, date, task_id, progress, remarks
CREATE TABLE IF NOT EXISTS daily_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  intern_id INT NOT NULL,
  date DATE NOT NULL,
  task_id INT NOT NULL,
  progress INT NOT NULL DEFAULT 0,
  remarks TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (intern_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE
);

-- Insert a default admin
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@interns.local', '$2y$10$uV.0vUVgqXo0a6qXc5W2QOWB7a6z6Fq0B1wH1Cz0nWgJ/2V9cXKq6', 'admin');
-- password above is hashed value for 'admin123' (use change in production)
