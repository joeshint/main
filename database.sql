CREATE DATABASE staarrdec;
USE staarrdec;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255),
    role VARCHAR(50)
);

CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    year INT,
    content TEXT
);

CREATE TABLE cmi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department VARCHAR(100),
    indicator VARCHAR(255),
    value INT,
    year INT
);
