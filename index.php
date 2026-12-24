<?php session_start(); ?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Usuários</title>
  
  	<link rel="stylesheet" href="Bootstrap/login/css/style.css">
     <link href="Bootstrap/style.css" rel="stylesheet" />
     <link href="Bootstrap/css/styles.css" rel="stylesheet" />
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
          <p class="cl-login09__sub">Login</p>
         <?php if(isset($_SESSION['loginErro'])) { ?>
             <div class="alert alert-danger" role="alert">
         <?=  $_SESSION['loginErro'] ;?>
          </div>
         <?php unset($_SESSION['loginErro']); } ?>

         <?php if(isset($_SESSION['session_cadastro'])) { ?>
             <div class="alert alert-success" role="alert">
         <?=  $_SESSION['session_cadastro'] ;?>
          </div>
         <?php unset($_SESSION['session_cadastro']); } ?>
            </div>

             <?php if(isset($_SESSION['novaSenha'])) { ?>
             <div class="alert alert-success" role="alert">
         <?=  $_SESSION['novaSenha'] ;?>
          </div>
         <?php unset($_SESSION['novaSenha']); } ?>

          <?php if(isset($_SESSION['novaSenhaErro'])) { ?>
             <div class="alert alert-danger" role="alert">
         <?=  $_SESSION['novaSenhaErro'] ;?>
          </div>
         <?php unset($_SESSION['novaSenhaErro']); } ?>
            </div>
            
          <form class="cl-login09__form" action="Config/login.php" method="post">
            <div class="cl-login09__field" data-field>
              <input class="cl-login09__input" id="cl-login09-email" name="nome_usuario" type="text" placeholder="Usuário">
            </div>

            <div class="cl-login09__field" data-field>
            
              <div class="cl-login09__pw">
                <input class="cl-login09__input" id="cl-login09-pw" name="senha_usuario" type="password" placeholder="Senha">
              </div>
            </div>

            <button class="btn btn-success" type="submit" id="btn-login">Entrar</button>
          </form>
            <div class="cl-login09__row">
                <a class="cl-login09__link" href="View/cadastro_usuario.php" id="link-index">Cadastro</a>
                  <a class="cl-login09__link" href="View/atualizar_senha.php" id="link-index">Esqueceu a senha?</a>
              </div>
        </div>

    </main>
  </div>
	<script src="Bootstrap/login/js/snippet.js"></script>
</body>
</html>
