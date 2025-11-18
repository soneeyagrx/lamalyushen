-- Database: boltride
CREATE DATABASE IF NOT EXISTS boltride;
USE boltride;

-- Drop table if exists
DROP TABLE IF EXISTS users;

-- Create 'users' table
CREATE TABLE users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert a test user
-- Password: 123456
INSERT INTO users (fullname, email, password) 
VALUES (
    'User', 
    'user@gmail.com', 
    'usertext'
);
