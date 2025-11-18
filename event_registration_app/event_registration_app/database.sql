CREATE DATABASE IF NOT EXISTS event_db;
USE event_db;

CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  location VARCHAR(150),
  event_date DATE,
  event_time TIME,
  capacity INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS registrations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  event_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- sample events
INSERT INTO events (title, description, location, event_date, event_time, capacity) VALUES
('Intro to PHP & MySQL', 'Hands-on workshop covering basics of PHP and MySQL.', 'Room A - Tech Hub', '2025-12-05', '10:00:00', 50),
('Web Design Crash Course', 'Design beautiful responsive pages using Bootstrap 5.', 'Room B - Design Lab', '2025-12-12', '14:30:00', 40),
('Data Visualization with JS', 'Learn to make interactive charts using Chart.js.', 'Room C - Analytics', '2026-01-10', '11:00:00', 35);
