CREATE DATABASE IF NOT EXISTS loja CHARACTER SET utf8mb4;
USE loja;

CREATE TABLE IF NOT EXISTS produtos (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100)  NOT NULL,
    categoria  VARCHAR(50)   NOT NULL,
    preco      DECIMAL(10,2) NOT NULL,
    quantidade INT           NOT NULL
);
