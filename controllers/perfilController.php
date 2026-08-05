<?php
    require_once __DIR__ . '/../config/conexao.php';

    class PerfilController{

    private $id;
    private $nome;
    private $email;
    private $senhaNova;
    private $confirmarSenha;
    private $senhaAtual;
    
  
    

    public function __construct($id ){
        
        $this->id = $id;
        
       
    }

    public function buscarDados(){

        $sql = "Select * from tb_usuario where id = ? ";
        $stmt = Conexao::conectar()->prepare($sql);
        $stmt->execute([$this->id]);
        return $stmt->fetch();
    }
    public function atualizarDados($nome, $email){
        $this->nome = $nome;
        $this->email = $email;

        $sql = " update tb_usuario set nome = ?, email = ? where id = ?";
        $stmt = Conexao::conectar()->prepare($sql);
        return $stmt->execute([$this->nome, $this->email, $this->id]);
        
    }

    public function atualizarFoto($arquivo){
        $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
        $novoNome = $this->id . '.' . $extensao;

        $destino = __DIR__ . '/../assets/uploads/' . $novoNome;

        move_uploaded_file($arquivo['tmp_name'], $destino);

        $sql = "update tb_usuario set foto = ? where id = ?";
        $stmt = Conexao::conectar()->prepare($sql);
        return $stmt->execute([$novoNome, $this->id]);

    }

    public function validarSenha($senhaNova, $confirmarSenha){
        $this->senhaNova = $senhaNova;
        $this->confirmarSenha = $confirmarSenha;

        if ($this->senhaNova !== $this->confirmarSenha){
            return false;
        }
        return true;
    }

    public function compararSenha($senhaAtual, $usuario){
        $this->senhaAtual = $senhaAtual;

        return password_verify($this->senhaAtual, $usuario['senha']);
    }

    public function atualizarSenha($senhaNova){

        $this->senhaNova = $senhaNova;
        $senhaHash = password_hash($senhaNova, PASSWORD_DEFAULT);
   

        $sql = " update tb_usuario set senha = ? where id = ?";
        $stmt = Conexao::conectar()->prepare($sql);
        return $stmt->execute([$senhaHash, $this->id]);


    }

  public function trocarSenha($senhaAtual, $senhaNova, $confirmarSenha){

    $usuario = $this->buscarDados();
    session_start();

    if (!$this->compararSenha($senhaAtual, $usuario)) {
        $_SESSION['erroSenha'] = 'Senha atual incorreta';
        return false;
    } else if (!$this->validarSenha($senhaNova, $confirmarSenha)) {
        $_SESSION['erroSenha'] = 'As senhas novas não coincidem';
        return false;
    }

    $this->atualizarSenha($senhaNova);
    return true;

}



    


}