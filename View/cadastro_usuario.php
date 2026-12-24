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
          <p class="cl-login09__sub">Cadastrar Usuário</p>
         <?php if(isset($_SESSION['session_cadastro_limpo'])) { ?>
             <div class="alert alert-danger" role="alert">
         <?=  $_SESSION['session_cadastro_limpo'] ;?>
          </div>
         <?php unset($_SESSION['session_cadastro_limpo']); } ?>
         <!-- // -->
            <?php if(isset($_SESSION['session_usuario_existe'])) { ?>
             <div class="alert alert-danger" role="alert">
         <?=  $_SESSION['session_usuario_existe'] ;?>
          </div>
         <?php unset($_SESSION['session_usuario_existe']); } ?>
           <!-- // -->
            <?php if(isset($_SESSION['session_senha_diferente'])) { ?>
             <div class="alert alert-danger" role="alert">
         <?=  $_SESSION['session_senha_diferente'] ;?>
          </div>
         <?php unset($_SESSION['session_senha_diferente']); } ?>
            </div>
            
          <form class="cl-login09__form" action="../Controller/controlerUsusario.php" method="post">
            <div class="cl-login09__field" data-field>
              <input class="cl-login09__input" id="cl-login09-email" name="nome_usuario" type="text" placeholder="Usuário *">
            </div>
            <div class="cl-login09__field" data-field>
              <input class="cl-login09__input" id="cl-login09-email" name="cpf_usuario" type="text" placeholder="Cpf Apenas números *" maxlength="11">
            </div>
            <div class="cl-login09__field" data-field>
              <input class="cl-login09__input" id="cl-login09-email" name="email_usuario" type="text" placeholder="E-mail *">
            </div>
              <div class="cl-login09__field" data-field>
              <select class="cl-login09__input" id="cl-login09-email" name="nivel_usuario" type="text">
              <option> --  Selecione uma opção * --</option>
                <option>Admin</option>
                <option>usuário</option>
            </select>
            </div>
              <div class="cl-login09__field" data-field>
              <input class="cl-login09__input" id="cl-login09-email" name="telefone_usuario" type="text" placeholder="Telefone *">
            </div>
            <div class="cl-login09__field" data-field>
                <input class="cl-login09__input" id="cl-login09-pw" name="senha_usuario" type="password" placeholder="Senha *">
              </div>
               <div class="cl-login09__field" data-field>
                <input class="cl-login09__input" id="cl-login09-pw" name="confirma_senha" type="password" placeholder="confirmar Senha *">
              </div>
            </div>

            <button class="btn btn-success" type="submit" name="cadatraUsurioInicial" id="btn-login">Cadastrar</button>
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
