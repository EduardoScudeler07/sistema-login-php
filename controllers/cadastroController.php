
<?php

   require_once __DIR__ . '/../config/conexao.php';
 
    class CadastroController{

    private $nome;
    private $email;
    private $senha;
    private $confirmarSenha;

    public function __construct($nome, $email, $senha, $confirmarSenha){
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = $senha;
        $this->confirmarSenha = $confirmarSenha;
    }


    public function cadastrar(){
        session_start();

    if(!$this->validarSenha()){
            $_SESSION['erro'] = 'A senha está incorreta';
            return false;
        } else if ($this->emailExiste()){
             $_SESSION['erro'] = 'O email já esta cadastrado';
            return false;
        }

        $this->inserir();
        return true;

       

    
    }

    public function validarSenha(){
        
    if ($this->senha !== $this->confirmarSenha) {
        return false;
    }

    return true;

        
    }

    public function emailExiste(){

        $sql = "Select * from tb_usuario where email = ?";
        $stmt = Conexao::conectar()->prepare($sql);
        $stmt->execute([$this->email]);
        if($stmt->fetch()) {
            return true;
        }
            return false;


    }

    public function inserir(){

        $senha = $this->senha;
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "insert into tb_usuario (nome, email, senha) values (?, ?, ?)";
        $stmt = Conexao::conectar()->prepare($sql);
        $stmt->execute([$this->nome, $this->email, $senhaHash]);



    }

}
