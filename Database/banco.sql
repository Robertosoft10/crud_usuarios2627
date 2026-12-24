CREATE DATABASE db_crud_usuarios2627;
USE db_crud_usuarios2627;


CREATE TABLE tb_usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome_usuario VARCHAR(150) NOT NULL,
    cpf_usuario VARCHAR(150),
    email_usuario VARCHAR(150) NOT NULL,
    nivel_usuario VARCHAR(150) NOT NULL,
    telefone_usuario VARCHAR(20),
    senha_usuario VARCHAR(150),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);