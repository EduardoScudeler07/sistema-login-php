<?php
session_start();
require_once 'perfilController.php';
$nome = $_POST['nome'];
$email = $_POST['email'];

$usuario = new PerfilController($_SESSION['id']);

$sucesso = $usuario->atualizarDados($nome, $email);

if ($_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
    $usuario->atualizarFoto($_FILES['foto']);
}

if ($sucesso) {
    header('Location: ../perfil.php');
    exit;
}
