<?php
session_start(); ?>


<!doctype html>
<html lang="pt-br">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <link rel="stylesheet" href="assets/css/style.css">

    <title>Sistema de Login</title>
</head>

<body>

    <div class="container vh-100">
        <div class="row justify-content-center align-items-center h-100">
            <div class="col-md-6">
                <div class="inicio">
                    <h3 class="text-light ">Entrar</h3>

                    <p class="text-secondary">
                        Use o e-mail cadastrado para acessar sua conta
                    </p>
                    <form action="controllers/processarLogin.php" method="post">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="text" id="email" name="email" class="form-control mb-2" placeholder="voce@email.com">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" id="senha" name="senha" class="form-control mb-3" placeholder="*****">

                        <?php if (isset($_SESSION['erro'])): ?>
                            <div class="alert alert-custom " role="alert">
                                <?= $_SESSION['erro'] ?>
                            </div>
                            <?php unset($_SESSION['erro']); ?>
                        <?php endif; ?>

                        <button type="submit" class="btn btn-warning btn-login1">Entrar</button>
                        <a href="index.php" class="btn text-light btn-login2">Voltar</a>

                        <p class="text-secondary text-center mt-1">Ainda não tem conta? <a href="cadastro.php" class="link_login">Cadastre-se</a></p>
                    </form>




                </div>
            </div>
        </div>
    </div>





</body>

</html>