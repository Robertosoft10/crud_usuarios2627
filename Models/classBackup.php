
<?php

class Backup {

    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function gerarBackup() {

        $pasta = __DIR__ . "/../backups/";

        if (!is_dir($pasta)) {
            mkdir($pasta, 0750, true);
        }

        $arquivo = $pasta . "backup_" .
                   date("Y-m-d_H-i-s") . ".sql";

        $sql = "";

        // Recuperar todas as tabelas
        $consulta = $this->pdo->query("SHOW TABLES");

        $tabelas = $consulta->fetchAll(PDO::FETCH_COLUMN);

        foreach ($tabelas as $tabela) {

            $sql .= "\n\n-- Tabela: $tabela\n";

            $create = $this->pdo->query(
                "SHOW CREATE TABLE `$tabela`"
            )->fetch(PDO::FETCH_ASSOC);

            $sql .= "DROP TABLE IF EXISTS `$tabela`;\n";
            $sql .= $create['Create Table'] . ";\n\n";

            // Recuperar registros
            $dados = $this->pdo->query(
                "SELECT * FROM `$tabela`"
            );

            while ($linha = $dados->fetch(PDO::FETCH_ASSOC)) {

                $colunas = array_map(
                    fn($coluna) => "`$coluna`",
                    array_keys($linha)
                );

                $valores = array_map(
                    fn($valor) => $valor === null
                        ? "NULL"
                        : $this->pdo->quote((string)$valor),
                    array_values($linha)
                );

                $sql .= "INSERT INTO `$tabela` (" .
                        implode(", ", $colunas) .
                        ") VALUES (" .
                        implode(", ", $valores) .
                        ");\n";
            }
        }

        // Salvar arquivo SQL
        if (file_put_contents($arquivo, $sql, LOCK_EX) === false) {
            throw new RuntimeException("Erro ao salvar backup.");
        }

        return $arquivo;
    }
}
?>