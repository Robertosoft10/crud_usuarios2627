<?php 
include_once __DIR__. '/../Templet/header.php';
?>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <div id="btn-titulo">
                        <h1 class="mt-4"></h1>
                         </div>
                        <div class="row">
                            <div class="col-lg-8">
                            <h3 class="page-header">Usuários</h3>
                        </div>
                         <div class="col-lg-4" id="novo-usuario">
                          
                            <a href="cadastro.php"><button class="btn btn-success"><i class="fa fa-plus"></i> Novo Usuário</button></a>
                         
                        </div>
                        <?php if(isset($_SESSION['session_cadastro'])) { ?>
                              <div class="alert alert-success" role="alert">
                           <?=  $_SESSION['session_cadastro'] ;?>
                            </div>
                            <?php unset($_SESSION['session_cadastro']); } ?>
                            <!-- fim alert-->
                              <?php if(isset($_SESSION['session_atualiza'])) { ?>
                              <div class="alert alert-success" role="alert">
                           <?=  $_SESSION['session_atualiza'] ;?>
                            </div>
                            <?php unset($_SESSION['session_atualiza']); } ?>
                            <!-- fim alert-->
                              <?php if(isset($_SESSION['session_atualiza_erro'])) { ?>
                              <div class="alert alert-danger" role="alert">
                           <?=  $_SESSION['session_atualiza_erro'] ;?>
                            </div>
                            <?php unset($_SESSION['session_atualiza_erro']); } ?>
                            <!-- fim alert-->
                              <?php if(isset($_SESSION['session_delete'])) { ?>
                              <div class="alert alert-success" role="alert">
                           <?=  $_SESSION['session_delete'] ;?>
                            </div>
                            <?php unset($_SESSION['session_delete']); } ?>
                            <!-- fim alert-->
                              <!-- fim alert-->
                              <?php if(isset($_SESSION['usuarioLogado'])) { ?>
                              <div class="alert alert-success" role="alert">
                           <?=  $_SESSION['usuarioLogado'] ;?>
                            </div>
                            <?php unset($_SESSION['usuarioLogado']); } ?>
                            <!-- fim alert-->
                             <!-- fim alert-->
                              <?php if(isset($_SESSION['backup'])) { ?>
                              <div class="alert alert-success" role="alert">
                           <?=  $_SESSION['backup'] ;?>
                            </div>
                            <?php unset($_SESSION['backup']); } ?>
                        <div class="border rounded-3 overflow-auto">
                                <table class="table table-hover">
                                <thead>
                                    <tr>
                                    <th>ID</th>
                                    <th>Usuário</th>
                                    <th>Data/Cadastro</th>
                                    <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    include_once __DIR__ . '/../Models/classUsuario.php';
                                    $usuario = new Usuario();
                                    $dados = $usuario->listar();
                                    foreach ($dados as $usuario):
                                    ?>
                                    <tr>
                                    <th scope="row"><?= htmlspecialchars($usuario['id_usuario']);?></th>
                                    <td><?= htmlspecialchars($usuario['nome_usuario']);?></td>
                                    <?php 
                                    $dataBanco = $usuario['data_cadastro'];
                                    $data = (new DateTimeImmutable($dataBanco))->format('d/m/Y');
                                    ?>
                                    <td><?= htmlspecialchars($data);?></td>
                                    <td id="btn-tabela">
                                        <a href="detalhe.php?id_usuario=<?= $usuario['id_usuario'];?>" class="btn btn-primary"><i class="fa fa-folder-open"></i></a>
                                        <a href="editar.php?id_usuario=<?= $usuario['id_usuario'];?>" class="btn btn-warning"><i class="fa fa-pencil"></i></a>
                                    <button class="btn btn-danger" onclick="openModal('dv-modal<?= $usuario['id_usuario'];?>')"><i class="fa fa-trash"></i></button>
                                    <div id="dv-modal<?= $usuario['id_usuario'];?>" class="modal">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <div class="icone">
                                                !
                                            </div>
                                        <p id="texto-modal">Deseja realmene excluir este registro?</p>
                                         <a href="../Controller/controlerUsusario.php?id_usuario=<?= $usuario['id_usuario'];?>">
                                       <button class="btn btn-success col-lg-3"> <i class="fa fa-check"></i> Excluir</button></a>
                                          <button type="button" onclick="closeModal('dv-modal<?= $usuario['id_usuario'];?>')" class="btn btn-danger col-lg-3"> <i class="fa fa-remove"></i> Cancelar</button>
                                        </div>
                                    </div>
                                    </div>            
                                    </td>
                                    </tr>
                                    <?php endforeach ;?>
                                </tbody>
                                </table>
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
