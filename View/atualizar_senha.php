<?php session_start(); ?>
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
         <?php if(isset($_SESSION['session_campos_limpo'])) { ?>
             <div class="alert alert-danger" role="alert">
         <?=  $_SESSION['session_campos_limpo'] ;?>
          </div>
         <?php unset($_SESSION['session_campos_limpo']); } ?>

         <?php if(isset($_SESSION['session_busca_erro'])) { ?>
             <div class="alert alert-danger" role="alert">
         <?=  $_SESSION['session_busca_erro'] ;?>
          </div>
         <?php unset($_SESSION['session_busca_erro']); } ?>

         <?php if(isset($_SESSION['session_senha_diferente'])) { ?>
             <div class="alert alert-danger" role="alert">
         <?=  $_SESSION['session_senha_diferente'] ;?>
          </div>
         <?php unset($_SESSION['session_senha_diferente']); } ?>
            </div>
            
          <form class="cl-login09__form" action="buscar_usuario.php" method="post">
            <div class="cl-login09__field" data-field>
              <label for="">Informe o e-mail do usuário: *</label>
              <input class="cl-login09__input" id="cl-login09-email" name="email_usuario" type="text">
            </div>

            <div class="cl-login09__field" data-field>
              <label>Informe o cpf do usuário: * </label>
              <div class="cl-login09__pw">
                <input class="cl-login09__input" id="cl-login09-pw" name="cpf_usuario" type="text" placeholder="Apenas números" maxlength="11">
              </div>
            </div>
            <button class="btn btn-success" name="buscar_usuario" type="submit" id="btn-login">Enviar</button>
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
