<?php

    require_once 'loginController.php';
    $email = $_POST['email'];
    $senha = $_POST['senha'];
   
    

    $usuario = new LoginController($email, $senha);

    $sucesso = $usuario->logar();

if ($sucesso) {
    header('Location: ../perfil.php');
    exit;
} else {
    header('Location: ../login.php');
    exit;
}

