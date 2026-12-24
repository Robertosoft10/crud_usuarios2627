<?php 
include_once __DIR__. '/../Templet/header.php';
?>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Cadastrar novo usuário</h1>
                        <div class="row">
                            <?php if(isset($_SESSION['session_cadastro_limpo'])) { ?>
                        <div class="alert alert-danger" role="alert">
                           <?=  $_SESSION['session_cadastro_limpo'] ;?>
                            </div>
                            <?php unset($_SESSION['session_cadastro_limpo']); } ?>
                            <!-- fim alert-->
                             <?php if(isset($_SESSION['session_usuario_existe'])) { ?>
                          <div class="alert alert-danger" role="alert">
                           <?=  $_SESSION['session_usuario_existe'] ;?>
                            </div>
                            <?php unset($_SESSION['session_usuario_existe']); } ?>
                            <!-- fim alert-->
                             <?php if(isset($_SESSION['session_senha_diferente'])) { ?>
                              <div class="alert alert-danger" role="alert">
                           <?=  $_SESSION['session_senha_diferente'] ;?>
                            </div>
                            <?php unset($_SESSION['session_senha_diferente']); } ?>
                            <!-- fim alert-->
                           
                        <div class="border rounded-3 overflow-auto">
                              <form action="../Controller/controlerUsusario.php" method="post">
                            <div class="form-group">
                                <label> <strong>Nome de Usuário: *</strong> </label>
                                <input type="text" class="form-control" name="nome_usuario">
                            </div>
                              <div class="form-group">
                                <label> <strong>Cpf do Usuário: *</strong> </label>
                                <input type="text" class="form-control" placeholder="Apenas números"  name="cpf_usuario"  maxlength="11">
                            </div>
                             <div class="form-group">
                                <label> <strong>E-mail: *</strong> </label>
                                <input type="email" class="form-control"  name="email_usuario">
                            </div>
                             <div class="form-group">
                                <label> <strong>Nível: *</strong> </label>
                                <select type="text" class="form-control"  name="nivel_usuario">
                                    <option></option>
                                    <option>Admin</option>
                                    <option>usuário</option>
                                </select>
                            </div>
                             <div class="form-group">
                                <label> <strong>Telefone:</strong> </label>
                                <input type="text" class="form-control"  name="telefone_usuario">
                            </div>
                             <div class="form-group">
                                <label> <strong>Senha: *</strong> </label>
                                <input type="password" class="form-control"  name="senha_usuario">
                            </div>
                             <div class="form-group">
                                <label> <strong>Confirmar Senha: *</strong> </label>
                                <input type="password" class="form-control"  name="confirma_senha">
                            </div>
                          <br>
                            <button name="cadastro" type="submit" class="btn btn-success"> <i class="fa fa-save"></i>  Salvar Usuário</button>
                            <br><br>
                            </form>
                        </div>
                            </div>
                        </div>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                   
                </footer>
            </div>
        </div>
             <?php 
include_once __DIR__ .'/../Templet/footer.php';
?>
    </body>
</html>
