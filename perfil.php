<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require_once "controllers/perfilController.php";

$perfil = new PerfilController($_SESSION['id']);
$dadosUsuario = $perfil->buscarDados();

?>


<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <link rel="stylesheet" href="assets/css/style.css">

    <title>Sistema de Login - Perfil</title>
</head>

<body>

    <div class="container vh-100">
        <div class="row justify-content-center align-items-center h-100">
            <div class="col-md-6 col-lg-5">
                <div class="inicio perfil-card">

                    <h3 class="text-light mt-1">Meu perfil</h3>

                    <p class="text-secondary">
                        Estes são os dados da sua conta neste dispositivo.
                    </p>

                    <div class="d-flex justify-content-center align-items-center my-4">
                        <div class="avatar-circle  d-flex justify-content-center align-items-center">
                            <?php if (!empty($dadosUsuario['foto'])): ?>
                                <img src="assets/uploads/<?= $dadosUsuario['foto'] ?>" alt="Foto de perfil" class="avatar-img">
                            <?php else: ?>
                                <span><?= strtoupper(substr($dadosUsuario['nome'], 0, 1)) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- MODO VISUALIZAÇÃO -->
                    <div id="visualizacao" style="display: <?= isset($_SESSION['erroSenha']) ? 'none' : 'block' ?>;">

                        <div class="info-box mb-4">
                            <div class="info-row d-flex align-items-center justify-content-between">
                                <span class="info-label">Nome</span>
                                <span class="info-value"><?= $dadosUsuario['nome'] ?></span>
                            </div>
                            <div class="info-row d-flex align-items-center justify-content-between">
                                <span class="info-label">E-mail</span>
                                <span class="info-value"><?= $dadosUsuario['email'] ?></span>
                            </div>
                            <div class="info-row d-flex align-items-center justify-content-between">
                                <span class="info-label">Último acesso</span>
                                <span class="info-value highlight">Sem registro de acesso</span>
                            </div>
                        </div>

                        <button type="button" class="btn btn-warning btn-perfil mb-3" onclick="mostrarEdicao()">Editar perfil</button>

                        <button type="button" class="btn btn-outline-perfil mb-3" onclick="mostrarSenha()">Alterar senha</button>

                        <a href="logout.php" class="btn btn-outline-perfil mb-3">Sair da conta</a>
                        <a href="index.php" class="link-voltar">Voltar ao início</a>

                    </div>

                    <!-- MODO EDIÇÃO -->
                    <div id="edicao" style="display: none;">

                        <form action="controllers/processarEdicao.php" method="post" enctype="multipart/form-data">

                            <label for="foto" class="form-label">Foto (Opcional)</label>
                            <input name="foto" id="foto" type="file" class="form-control mb-2">

                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" id="nome" name="nome" class="form-control mb-2" value="<?= $dadosUsuario['nome'] ?>">

                            <label for="email" class="form-label">E-mail</label>
                            <input type="text" id="email" name="email" class="form-control mb-3" value="<?= $dadosUsuario['email'] ?>">

                            <button type="submit" class="btn btn-warning btn-edicao mb-2">Salvar alterações</button>

                            <button type="button" class="btn text-light btn-block" onclick="cancelarEdicao()">Cancelar</button>

                        </form>

                    </div>

                    <!-- MODO ALTERAR SENHA -->
                    <div id="senha" style="display: <?= isset($_SESSION['erroSenha']) ? 'block' : 'none' ?>;">

                        <form action="controllers/processarTrocaSenha.php" method="post">

                            <label for="senhaAtual" class="form-label">Senha atual</label>
                            <input type="password" id="senhaAtual" name="senha_atual" class="form-control mb-2" placeholder="*****">

                            <label for="novaSenha" class="form-label">Nova senha</label>
                            <input type="password" id="novaSenha" name="senha_nova" class="form-control mb-2" placeholder="*****">

                            <label for="confirmarSenha" class="form-label">Confirmar nova senha</label>
                            <input type="password" id="confirmarSenha" name="confirmar_senha" class="form-control mb-3" placeholder="*****">

                            <?php if (isset($_SESSION['erroSenha'])): ?>
                                <div class="alert alert-custom" role="alert">
                                    <?= $_SESSION['erroSenha'] ?>
                                </div>
                                <?php unset($_SESSION['erroSenha']); ?>
                            <?php endif; ?>

                            <button type="submit" class="btn btn-warning btn-edicao mb-2">Salvar nova senha</button>

                            <button type="button" class="btn text-light btn-block" onclick="cancelarSenha()">Cancelar</button>

                        </form>

                    </div>


                </div>
            </div>
        </div>
    </div>

    <script>
        function mostrarEdicao() {
            document.getElementById('visualizacao').style.display = 'none';
            document.getElementById('senha').style.display = 'none';
            document.getElementById('edicao').style.display = 'block';
        }

        function cancelarEdicao() {
            document.getElementById('edicao').style.display = 'none';
            document.getElementById('visualizacao').style.display = 'block';
        }

        function mostrarSenha() {
            document.getElementById('visualizacao').style.display = 'none';
            document.getElementById('edicao').style.display = 'none';
            document.getElementById('senha').style.display = 'block';
        }

        function cancelarSenha() {
            document.getElementById('senha').style.display = 'none';
            document.getElementById('visualizacao').style.display = 'block';
        }
    </script>

</body>

</html>