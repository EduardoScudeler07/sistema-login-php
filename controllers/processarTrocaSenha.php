<?php
session_start();
require_once 'perfilController.php';
$senhaAtual = $_POST['senha_atual'];
$senhaNova = $_POST['senha_nova'];
$confirmarSenha = $_POST['confirmar_senha'];

$usuario = new PerfilController($_SESSION['id']);

$sucesso = $usuario->trocarSenha($senhaAtual, $senhaNova, $confirmarSenha);


if ($sucesso) {
    header('Location: ../perfil.php');
    exit;
}else {
    header('Location: ../perfil.php');
    exit;
}
