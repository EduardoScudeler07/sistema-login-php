<?php
    require_once __DIR__ . '/../config/conexao.php';

    class LoginController{


    
    private $email;
    private $senha;
    

    public function __construct($email, $senha){
        
        $this->email = $email;
        $this->senha = $senha;
       
    }

    public function buscarUsuario(){

        $sql = "Select * from tb_usuario where email = ? ";
        $stmt = Conexao::conectar()->prepare($sql);
        $stmt->execute([$this->email]);
        return $stmt->fetch();
    }

    public function compararSenha($usuario){
        return password_verify($this->senha, $usuario['senha']);
    }

    public function salvarSessao($usuario){

        session_start();

        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];

    }

    public function logar(){

     $usuario = $this->buscarUsuario();   
      session_start();
      if(!$usuario){
            $_SESSION['erro'] = 'O email é diferente';
            return false;
        } else if (!$this->compararSenha($usuario)){
            $_SESSION['erro'] = 'A senha está incorreta';
            return false;
            
        }
        $this->salvarSessao($usuario);
        return true;

    }


}