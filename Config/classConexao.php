<?php

class Conexao {

    private $host = "127.0.0.1";
    private $dbname = "db_crud_usuarios2627";
    private $usuario = "root";
    private $senha = "";

    public function conectar() {

        try {

            $config = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4", $this->usuario, $this->senha
            );
            $config->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $config;

        } catch (PDOException $e) {

            die("Erro na conexão: " . $e->getMessage());

        }
    }
}
?>