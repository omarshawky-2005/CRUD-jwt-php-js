CREATE DATABASE test1;
USE test1;

CREATE TABLE users (
    id INT  PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100),
    password VARCHAR(255)
);

CREATE TABLE tasks (
    id INT  PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255),
    description TEXT,
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);