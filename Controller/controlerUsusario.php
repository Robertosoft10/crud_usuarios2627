<?php
session_start();
include_once __DIR__. '/../Config/Conexao.php';
include_once __DIR__. '/../Models/classUsuario.php';

if(isset($_POST['cadatraUsurioInicial'])){
 if (empty($_POST['nome_usuario']) || empty($_POST['cpf_usuario']) || empty($_POST['email_usuario']) || empty($_POST['nivel_usuario']) || empty($_POST['senha_usuario'])) {
     $_SESSION['session_cadastro_limpo'] = "Cadastro não realizado! Preencha todos os campos obrigatórios *";
      header('location: ../View/cadastro_usuario.php');
     exit();
}

$cpf_usuario = $_POST['cpf_usuario'];
$email_usuario = $_POST['email_usuario'];
$sql = "SELECT cpf_usuario, email_usuario FROM tb_usuarios WHERE cpf_usuario  LIKE '$cpf_usuario'  OR email_usuario  LIKE '$email_usuario'";
$busca = $conexao->prepare($sql);
$busca->execute();  
$resultados = $busca->fetch(PDO::FETCH_ASSOC);
if (!empty($resultados)) {
     $_SESSION['session_usuario_existe'] = "Cadastro não realizado! Cpf ou e-mail informado já possui cadastro neste sitemna ";
     header('location: ../View/cadastro_usuario.php');
     exit();
} 
$senha_usuario = $_POST['senha_usuario'];
$confirma_senha = $_POST['confirma_senha'];
if($confirma_senha != $senha_usuario){
     $_SESSION['session_senha_diferente'] = "Senha não correspondem tente novamente!";
     header('location: ../View/cadastro_usuario.php');
      exit();
}else {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          $usuario = new Usuario();
          $nome_usuario = trim($_POST['nome_usuario'] ?? '');
          $cpf_usuario = trim($_POST['cpf_usuario'] ?? '');
          $email_usuario = trim($_POST['email_usuario'] ?? '');
          $nivel_usuario = trim($_POST['nivel_usuario'] ?? '');
          $telefone_usuario = trim($_POST['telefone_usuario'] ?? '');
          $senha_usuario = trim($_POST['senha_usuario'] ?? '');

    if ($nome_usuario !== '' && filter_var($email_usuario, FILTER_VALIDATE_EMAIL)) {
          $usuario->cadastrar(
          $nome_usuario,
          $cpf_usuario,
          $email_usuario,
          $nivel_usuario,
          $telefone_usuario,
          $senha_usuario
          );
            $_SESSION['session_cadastro'] = "Cadastro realizado com sucesso!";
        header('location: /../crud_usuarios2627/index.php');
        exit;
           }
       }
     }
}

if(isset($_POST['cadastro'])){
  if (empty($_POST['nome_usuario']) || empty($_POST['cpf_usuario']) || empty($_POST['email_usuario']) || empty($_POST['nivel_usuario']) || empty($_POST['senha_usuario'])) {
     $_SESSION['session_cadastro_limpo'] = "Cadastro não realizado! Preencha todos os campos obrigatórios *";
      header('location: ../View/cadastro.php');
     exit();
}

$cpf_usuario = $_POST['cpf_usuario'];
$email_usuario = $_POST['email_usuario'];
$sql = "SELECT cpf_usuario, email_usuario FROM tb_usuarios WHERE cpf_usuario  LIKE '$cpf_usuario'  OR email_usuario  LIKE '$email_usuario'";
$busca = $conexao->prepare($sql);
$busca->execute();  
$resultados = $busca->fetch(PDO::FETCH_ASSOC);
if (!empty($resultados)) {
     $_SESSION['session_usuario_existe'] = "Cadastro não realizado! Cpf ou e-mail informado já possui cadastro neste sitemna ";
      header('location: ../View/cadastro.php');
     exit();
} 
$senha_usuario = $_POST['senha_usuario'];
$confirma_senha = $_POST['confirma_senha'];
if($confirma_senha != $senha_usuario){
     $_SESSION['session_senha_diferente'] = "Senhas não correspondem tente novamente!";
      header('location: ../View/cadastro.php'); 
      exit();
}else {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          $usuario = new Usuario();
          $nome_usuario = trim($_POST['nome_usuario'] ?? '');
          $cpf_usuario = trim($_POST['cpf_usuario'] ?? '');
          $email_usuario = trim($_POST['email_usuario'] ?? '');
          $nivel_usuario = trim($_POST['nivel_usuario'] ?? '');
          $telefone_usuario = trim($_POST['telefone_usuario'] ?? '');
          $senha_usuario = trim($_POST['senha_usuario'] ?? '');

    if ($nome_usuario !== '' && filter_var($email_usuario, FILTER_VALIDATE_EMAIL)) {
          $usuario->cadastrar(
          $nome_usuario,
          $cpf_usuario,
          $email_usuario,
          $nivel_usuario,
          $telefone_usuario,
          $senha_usuario
          );
            $_SESSION['session_cadastro'] = "Cadastro realizado com sucesso!";
        header('location: ../View/usuarios.php');
        exit;
           }
       }
     }
}
if(isset($_POST['atualizar'])){
if($_SERVER["REQUEST_METHOD"] == "POST"  && isset($_POST['id_usuario'])){

          $usuario = new Usuario();
          $id_usuario = trim($_POST['id_usuario'] ?? '');
          $nome_usuario = trim($_POST['nome_usuario'] ?? '');
          $cpf_usuario = trim($_POST['cpf_usuario'] ?? '');
          $email_usuario = trim($_POST['email_usuario'] ?? '');
          $nivel_usuario = trim($_POST['nivel_usuario'] ?? '');
          $telefone_usuario = trim($_POST['telefone_usuario'] ?? '');
          $senha_usuario = trim($_POST['senha_usuario'] ?? '');

    if ($nome_usuario !== '' && filter_var($email_usuario, FILTER_VALIDATE_EMAIL)) {

        $usuario->atualizar(
          $id_usuario,
          $nome_usuario,
          $cpf_usuario,
          $email_usuario,
          $nivel_usuario,
          $telefone_usuario,
          $senha_usuario
          );
          $_SESSION['session_atualiza'] = "Cadastro atualizado com sucesso!";
        header('location: ../View/usuarios.php');
    }else{
     $_SESSION['session_atualiza_erro'] = "Cadastro não atualizado tente novamente!";
        header('location: ../View/usuarios.php');
     exit;
    }
}
}

if(isset($_POST['atualizarSenha'])){

$senha_usuario = $_POST['senha_usuario'];
$confirma_senha = $_POST['confirma_senha'];

if($confirma_senha != $senha_usuario){
     $_SESSION['session_senha_diferente'] = "Senhas não correspondem tente novamente!";
     header('location: /../crud_usuarios2627/index.php');
      exit();
}else {
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_usuario'])){
    $usuario = new Usuario();
    $atualizaSenha = $usuario->cadastrarNovaSenha($_POST['id_usuario'], $_POST['senha_usuario']);
    if($atualizaSenha == true){
        $_SESSION['novaSenha'] = "Nova senha cadastrada com sucesso! <br> Pode acessar o sistema";
      header('location: /../crud_usuarios2627/index.php');
}else{
    $_SESSION['novaSenhaErro'] = "Não foi possível cadastrar nova senha tente novamente!";
       header('location: /../crud_usuarios2627/index.php');
}
}
}
}
if(isset($_GET['id_usuario'])){
$id_usuario = $_GET['id_usuario'];
$usuario = new Usuario();
$id_usuario = filter_input(INPUT_GET, 'id_usuario', FILTER_VALIDATE_INT);

if ($id_usuario) {
    $usuario->excluir($id_usuario);
      $_SESSION['session_delete'] = "Registro deletado com sucesso!";
        header('location: ../View/usuarios.php');
     exit;
}
}
?>