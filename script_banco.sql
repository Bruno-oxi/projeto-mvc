CREATE DATABASE IF NOT EXISTS biblioteca
DEFAULT CHARACTER SET = 'utf8mb4';
USE biblioteca;

CREATE TABLE autores (id_autor INT AUTO_INCREMENT PRIMARY kEY, nome VARCHAR(150) NOT NULL, nacionalidade VARCHAR(100) NOT NULL, data_nascimento DATE NOT NULL);

CREATE TABLE livros (id_livro INT AUTO_INCREMENT PRIMARY KEY, id_autor INT, titulo VARCHAR(200) NOT NULL, isbn VARCHAR(20) NOT NULL, ano_publicacao YEAR, editora VARCHAR(100), quantidade INT, descricao TEXT, FOREIGN KEY (id_autor) REFERENCES autores(id_autor));

CREATE TABLE leitores (id_leitor INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(150) NOT NULL, cpf VARCHAR(14), email VARCHAR(150), telefone VARCHAR(20), data_cadastro DATE);

CREATE TABLE emprestimo (id_emprestimo INT AUTO_INCREMENT PRIMARY KEY, id_livro INT, id_leitor INT, data_emprestimo DATE, data_prevista DATE, data_devolucao DATE, statu VARCHAR(20), FOREIGN KEY (id_livro) REFERENCES livros(id_livro), FOREIGN KEY (id_leitor) REFERENCES leitores(id_leitor));

CREATE TABLE usuarios (id_usuario INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(100), logins VARCHAR(50), senha VARCHAR(255));

INSERT INTO usuarios(nome, logins, senha) VALUES("abc","abc",123);