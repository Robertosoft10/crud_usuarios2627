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
                        <h1 class="mt-4">Detalhes usuário</h1>
                        <div class="row">
                        <div class="border rounded-3 overflow-auto">
                             <strong> ID: </strong> <?= htmlspecialchars($dados['id_usuario']) ?><br>
                              <strong> Usuário: </strong> <?= htmlspecialchars($dados['nome_usuario']) ?><br>
                              <?php
                               $cpf = $dados['cpf_usuario'];

                                $um     = substr($cpf, 0, 3);
                                $dois   = substr($cpf, 3, 3);
                                $tres   = substr($cpf, 6, 3);
                                $quatro = substr($cpf, 9, 2);
                                 $cpf_formatado = "$um.$dois.$tres-$quatro";
                                ?>
                               <strong>  Cpf:</strong> <?= htmlspecialchars($cpf_formatado) ?><br>
                                <strong> E-mail:</strong> <?= htmlspecialchars($dados['email_usuario']) ?><br>
                                <strong> Telefone:</strong> <?= htmlspecialchars($dados['telefone_usuario']) ?><br>
                                <strong> Nível:</strong> <?= htmlspecialchars($dados['nivel_usuario']) ?><br>
                                <?php
                                 $dataBanco = $dados['data_cadastro'];
                                $data = (new DateTimeImmutable($dataBanco))->format('d/m/Y');
                                ?>
                                <strong> Data/Cadastro:</strong> <?= $data; ?><br>
                               <hr>
                               <a href="editar.php?id_usuario=<?= $dados['id_usuario'];?>" class="btn btn-warning"><i class="fa fa-pencil"></i> Editar</a>
                                <button class="btn btn-danger" onclick="openModal('dv-modal<?= $dados['id_usuario'];?>')"><i class="fa fa-trash"></i> Excluir</button>
                                    <div id="dv-modal<?= $dados['id_usuario'];?>" class="modal">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <div class="icone">
                                                !
                                            </div>
                                        <p id="texto-modal">Deseja realmene excluir este registro?</p>
                                         <a href="../Controller/controlerUsusario.php?id_usuario=<?= $dados['id_usuario'];?>">
                                       <button class="btn btn-success col-lg-3"> <i class="fa fa-check"></i> Excluir</button></a>
                                          <button type="button" onclick="closeModal('dv-modal<?= $dados['id_usuario'];?>')" class="btn btn-danger col-lg-3"> <i class="fa fa-remove"></i> Cancelar</button>
                                        </div>
                                    </div>
                                    </div>            
                        <br>  <br>        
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
