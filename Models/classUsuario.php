<?php
include_once __DIR__. '/../Config/classConexao.php';

class Usuario {

    private $config;
    public function __construct() {
        $conexao = new Conexao();
        $this->config = $conexao->conectar();
    }

    public function cadastrar(
        $nome_usuario,
        $cpf_usuario,
        $email_usuario,
        $nivel_usuario,
        $telefone_usuario,
        $senha_usuario
        ) {
        $senha_usuario = password_hash($senha_usuario, PASSWORD_DEFAULT);
        $sql = "INSERT INTO tb_usuarios(
        nome_usuario,
        cpf_usuario,
        email_usuario,
        nivel_usuario,
        telefone_usuario,
        senha_usuario
        )VALUES (
        :nome_usuario,
        :cpf_usuario,
        :email_usuario,
        :nivel_usuario, 
        :telefone_usuario,
        :senha_usuario
        )";

        $cadastro = $this->config->prepare($sql);
        return $cadastro->execute([
        ':nome_usuario' => $nome_usuario,
        ':cpf_usuario' => $cpf_usuario,
        ':email_usuario' => $email_usuario,
        ':nivel_usuario' => $nivel_usuario,
        ':telefone_usuario' => $telefone_usuario,
        ':senha_usuario' => $senha_usuario
        ]);
    }

    public function listar() {
        $sql = "SELECT * FROM tb_usuarios ORDER BY id_usuario DESC";
        $lista = $this->config->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id_usuario) {
        $sql = "SELECT * FROM tb_usuarios WHERE id_usuario = :id_usuario";
        $busca = $this->config->prepare($sql);
        $busca->bindValue(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $busca->execute();
        return $busca->fetch(PDO::FETCH_ASSOC);
    }

   public function atualizar($id_usuario, $nome_usuario, $cpf_usuario, $email_usuario,  $nivel_usuario, $telefone_usuario,  $senha_usuario) {
 $senha_usuario = password_hash($senha_usuario, PASSWORD_DEFAULT);
        $sql = "UPDATE tb_usuarios SET
                nome_usuario = :nome_usuario,
                cpf_usuario = :cpf_usuario,
                email_usuario = :email_usuario,
                nivel_usuario = :nivel_usuario,
                telefone_usuario = :telefone_usuario,
                senha_usuario = :senha_usuario
                WHERE id_usuario = :id_usuario";

        $atualiza = $this->config->prepare($sql);

        return $atualiza->execute([
            ':id_usuario' => $id_usuario,
            ':nome_usuario' => $nome_usuario,
            'cpf_usuario' => $cpf_usuario,
            ':email_usuario' => $email_usuario,
            ':nivel_usuario' => $nivel_usuario,
            'telefone_usuario' => $telefone_usuario,
            'senha_usuario' => $senha_usuario
        ]);
    }
    public function pesquisar($pesquisa) {

        $sql = "SELECT * FROM tb_usuarios WHERE nome_usuario LIKE :nome_usuario OR id_usuario = :id_usuario ORDER BY id_usuario DESC";
        $pesquisar = $this->config->prepare($sql);
        $pesquisar->bindValue(":nome_usuario", "%" . $pesquisa . "%",PDO::PARAM_STR);
        $id_usuario = ctype_digit((string)$pesquisa) ? (int) $pesquisa : 0;
        $pesquisar->bindValue(":id_usuario", $id_usuario, PDO::PARAM_INT);
        $pesquisar->execute();
        return $pesquisar->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function excluir($id_usuario) {
        $sql = "DELETE FROM tb_usuarios WHERE id_usuario = :id_usuario";
        $delete = $this->config->prepare($sql);
        $delete->bindValue(':id_usuario', $id_usuario, PDO::PARAM_INT);
        return $delete->execute();
    }

     public function login($nome_usuario, $senha_usuario){
        $sql = "SELECT * FROM tb_usuarios WHERE nome_usuario = :nome_usuario";
        $busca = $this->config->prepare($sql);
        $busca->bindParam(":nome_usuario", $nome_usuario);
        $busca->execute();

        $usuario = $busca->fetch(PDO::FETCH_ASSOC);
        if($usuario && password_verify($senha_usuario, $usuario['senha_usuario'])){
            session_start();
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nome_usuario'] = $usuario['nome_usuario'];
            $_SESSION['cpf_usuario'] = $usuario['cpf_usuario'];
             $_SESSION['email_usuario'] = $usuario['email_usuario'];
            $_SESSION['nivel_usuario'] = $usuario['nivel_usuario'];
            $_SESSION['senha_usuario'] = $usuario['senha_usuario'];
            return true;
        }
        return false;
    }

    public function buscarUsuario($email_usuario, $cpf_usuario) {

        $sql = "SELECT * FROM tb_usuarios WHERE 1=1";

        if (!empty($email_usuario)) {
            $sql .= " AND email_usuario = :email_usuario";
        }

        if (!empty($cpf_usuario)) {
            $sql .= " AND cpf_usuario = :cpf_usuario";
        }

        $resultado = $this->config->prepare($sql);

        if (!empty($email_usuario)) {
            $resultado->bindValue(':email_usuario', $email_usuario);
        }

        if (!empty($cpf_usuario)) {
            $resultado->bindValue(':cpf_usuario', $cpf_usuario);
        }

        $resultado->execute();

        return $resultado->fetchAll(PDO::FETCH_ASSOC);
    }

     public function cadastrarNovaSenha($id_usuario, $senha_usuario){

         $senha_usuario = password_hash($senha_usuario, PASSWORD_DEFAULT);
        $sql = "UPDATE tb_usuarios SET  senha_usuario=:senha_usuario WHERE id_usuario = :id_usuario";
        $redefini = $this->config->prepare($sql);
        $redefini->bindParam(":id_usuario", $id_usuario);
        $redefini->bindParam(":senha_usuario", $senha_usuario);

         if($redefini->execute()){
            return true;
         }
        return false;
        }
        
}

    ?>