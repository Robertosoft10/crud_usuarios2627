<?php 
session_start(); 
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Usuários</title>
  
  	<link rel="stylesheet" href="../Bootstrap/login/css/style.css">
     <link href="../Bootstrap/style.css" rel="stylesheet" />
     <link href="../Bootstrap/css/styles.css" rel="stylesheet" />
</head>
<body>
  <div class="cl-login09">
    <header class="cl-login09__bar">
      <a class="cl-login09__brand" href="" aria-label="Corely admin console home">
      <span class="cl-login09__brand-sub">Sistema</span>
      </a>
      <a class="cl-login09__status" href="">
        <span class="cl-login09__status-dot" aria-hidden="true"></span>
        Admin Usuários
      </a>
    </header>

    <main class="cl-login09__main">
      <section class="cl-login09__card" aria-labelledby="cl-login09-title">
        <div data-view>
            <div id="nome-sistema">
          <h1 class="cl-login09__title" id="cl-login09-title">Sistema <br>Adminstrador de Usuários</h1>
          <p class="cl-login09__sub">Atualizar senha do usuário</p>
         <?php
         include_once __DIR__. '/../Models/classUsuario.php';
    if (isset($_POST['buscar_usuario'])) {
        $email_usuario = trim($_POST['email_usuario'] ?? '');
        $cpf_usuario = trim($_POST['cpf_usuario'] ?? '');
        if ($email_usuario == '' && $cpf_usuario == '') {
           $_SESSION['session_campos_limpo'] = "Informe o e-mail ou CPF para pesquisar!";
               header('location: atualizar_senha.php');

        } else {

            $usuario = new Usuario();

            $dados = $usuario->buscarUsuario($email_usuario, $cpf_usuario);

            if (count($dados) > 0) {

                echo '<div class="alert alert-success" role="alert">
                Usuário encontrado!
                      </div>';
          
                foreach ($dados as $linha) {
                  
                    echo 'ID: '. htmlspecialchars($linha['id_usuario']) .'<br>';
                    echo 'Usuário: '. htmlspecialchars($linha['nome_usuario']) .'<br>';
                    echo 'Cpf: '. htmlspecialchars($linha['cpf_usuario']) . '<br>';
                    echo 'E-mail: '. htmlspecialchars($linha['email_usuario']) . '<br>';
                  
                }
            } else {
                $_SESSION['session_busca_erro'] = "Nenhum usuário encontrado! Verifique os dados informados";
               header('location: atualizar_senha.php');

            }
        }
    }
    ?>

            </div>
          <form class="cl-login09__form" action="../Controller/controlerUsusario.php" method="post">
              <input type="hidden" class="form-control" name="id_usuario" value="<?= htmlspecialchars($linha['id_usuario']) ?>">
           
            <div class="cl-login09__field" data-field>
              <input class="cl-login09__input" id="cl-login09-email" name="senha_usuario" type="password" placeholder="Digite sua nova senha *">
            </div>

            <div class="cl-login09__field" data-field>
              <div class="cl-login09__pw">
                <input class="cl-login09__input" id="cl-login09-pw" name="confirma_senha" type="password" placeholder="Confirmar sua nova senha *">
              </div>
            </div>
            <button class="btn btn-success" name="atualizarSenha" type="submit" id="btn-login">Salvar</button>
          </form>
            <div class="cl-login09__row">
                  <a class="cl-login09__link" href="/../crud_usuarios2627/index.php" id="link-index">Voltar</a>
              </div>
        </div>

    </main>
  </div>
	<script src="Bootstrap/login/js/snippet.js"></script>
</body>
</html>
