-- Cria o banco de dados
CREATE DATABASE IF NOT EXISTS moviestar;
-- Acessa o banco de dados
USE moviestar;

-- Criando os usuarios
CREATE TABLE users (
	id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    lastname VARCHAR(100),
    email VARCHAR(200),
    password VARCHAR(200),
    image VARCHAR(200),
    token VARCHAR(200),
    bio TEXT
);

-- Criando a parte dos filmes 
CREATE TABLE movies (
	id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    description TEXT,
    image VARCHAR(200),
    trailer VARCHAR(150),
    category VARCHAR(50),
    length VARCHAR(50),
    users_id INT(11) UNSIGNED,
    FOREIGN KEY(users_id) REFERENCES users(id)
);

-- Criando a parte de avaliações dos filmes
CREATE TABLE reviews (
	id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rating INT,
    review TEXT,
    users_id INT(11) UNSIGNED,
    movies_id INT(11) UNSIGNED,
    FOREIGN KEY(users_id) REFERENCES users(id),
    FOREIGN KEY(movies_id) REFERENCES movies(id)
);