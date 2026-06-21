-- init.sql: create database and todos table
CREATE DATABASE IF NOT EXISTS php_todo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_todo;

CREATE TABLE IF NOT EXISTS todos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NULL,
  is_done TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
