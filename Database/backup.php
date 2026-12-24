
<?php
session_start();
include_once __DIR__. '/../Config/classConexao.php';
include_once __DIR__. '/../Models/classBackup.php';

try {

    $conexao = new Conexao();

    $pdo = $conexao->conectar();

    $backup = new Backup($pdo);

    $arquivo = $backup->gerarBackup();
     basename($arquivo);
 $_SESSION['backup'] = "Backup realizado com sucesso!";
     header('location: ../View/usuarios.php');

} catch (Throwable $e) {

    echo "Erro ao gerar backup: " . $e->getMessage();

}
?>