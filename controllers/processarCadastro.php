
<?php

    require_once 'cadastroController.php';
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $confirmarSenha = $_POST['confirmar_senha'];

    $usuario = new CadastroController($nome, $email, $senha, $confirmarSenha);

    $sucesso = $usuario->cadastrar();

if ($sucesso) {
    header('Location: ../login.php');
    exit;
}else {
    header('Location: ../cadastro.php');
    exit;
}
