CREATE DATABASE IF NOT EXISTS XablauCompany DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
USE XablauCompany;
DROP TABLE IF EXISTS jogo;
CREATE TABLE jogo(
    id int AUTO_INCREMENT PRIMARY KEY,
    nome varchar(50) NOT NULL,
    genero varchar(30) NOT NULL,
    preco decimal(9,2) NOT NULL,
    plataforma varchar(30) NOT NULL,
    UNIQUE INDEX unq_jogo__nome(nome)
)ENGINE=INNODB;

INSERT INTO jogo(nome, genero, preco, plataforma)
VALUES
('The Witcher 3', 'RPG', 99.90, 'PC'),
('God of War', 'Ação', 199.90, 'PlayStation'),
('Hades', 'Roguelike', 74.99, 'Nintendo'),
('Red Dead Redemption 2', 'Mundo aberto', 199.99, 'PC');