<?php 
include_once __DIR__. '/../Templet/header.php';
include_once __DIR__. '/../Models/classUsuario.php';
$usuario = new Usuario();
$id_usuario = filter_input(INPUT_GET, 'id_usuario', FILTER_VALIDATE_INT);
$dados = $usuario->buscar($id_usuario);
?>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Editar dados do usuário</h1>
                        <div class="row">
                        <div class="border rounded-3 overflow-auto">
                              <form action="../Controller/controlerUsusario.php" method="post">
                                 <input type="hidden" class="form-control" name="id_usuario" value="<?= htmlspecialchars($dados['id_usuario']) ?>">
                            <div class="form-group">
                                <label> <strong>Nome de Usuário: </strong> </label>
                                <input type="text" class="form-control" name="nome_usuario" value="<?= htmlspecialchars($dados['nome_usuario']) ?>">
                            </div>
                              <div class="form-group">
                                <label> <strong>Cpf do Usuário: </strong> </label>
                                <input type="text" class="form-control" name="cpf_usuario" value="<?= htmlspecialchars($dados['cpf_usuario']) ?>"  maxlength="11" >
                            </div>
                             <div class="form-group">
                                <label> <strong>E-mail: </strong> </label>
                                <input type="email" class="form-control" name="email_usuario" value="<?= htmlspecialchars($dados['email_usuario']) ?>">
                            </div>
                             <div class="form-group">
                                <label> <strong>Nível: </strong> </label>
                                <select type="text" class="form-control" name="nivel_usuario">
                                    <option><?= $dados['nivel_usuario'];?></option>
                                    <option>Admin</option>
                                    <option>usuário</option>
                                </select>
                            </div>
                             <div class="form-group">
                                <label> <strong>Telefone </strong> </label>
                                <input type="text" class="form-control" name="telefone_usuario"  value="<?= htmlspecialchars($dados['telefone_usuario']) ?>">
                            </div>
                             <div class="form-group">
                                <label> <strong>Senha atual ou nova senha: *</strong> </label>
                                <input type="password" class="form-control" name="senha_usuario" required="">
                            </div>
                          <br>
                            <button name="atualizar" type="submit" class="btn btn-success"> <i class="fa fa-save"></i>  Salvar Alterações</button>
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
