-- Create database
CREATE DATABASE user_db;

USE user_db;

-- Create users table
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Example insert
INSERT INTO users (username, email, password)
VALUES ('testuser', 'test@example.com', '12345');