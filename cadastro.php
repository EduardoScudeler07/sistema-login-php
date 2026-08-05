<?php session_start(); ?>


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
                    <h3 class="text-light ">Cadastro</h3>

                    <p class="text-secondary">
                        Leva menos de um minuto. A foto é opcional
                    </p>
                    <form action="controllers/processarCadastro.php" method="post">

                        <label for="nome" class="form-label">Nome</label>
                        <input name="nome" id="nome" type="text" class="form-control mb-2" placeholder="Seu nome completo">
                        <label for="email" class="form-label ">E-mail</label>
                        <input name="email" id="email" type="text" class="form-control mb-2" placeholder="voce@email.com">
                        <label for="senha" class="form-label ">Senha</label>
                        <input name="senha" id="senha" type="password" class="form-control mb-2" placeholder="*****">
                        <label for="confirmar_senha" class="form-label ">Confirmar senha</label>
                        <input name="confirmar_senha" id="confirmar_senha" type="password" class="form-control mb-3" placeholder="*****">
                        <?php if (isset($_SESSION['erro'])): ?>
                            <div class="alert alert-custom " role="alert">
                                <?= $_SESSION['erro'] ?>
                            </div>
                            <?php unset($_SESSION['erro']); ?>
                        <?php endif; ?>


                        <button type="submit" class="btn btn-warning btn-cadastro1">Criar conta</button>
                        <a href="index.php" class="btn text-light btn-cadastro2">Voltar</a>

                        <p class="text-secondary text-center mt-1">Já tem conta? <a href="login.php" class="link_login">Entrar</a></p>
                    </form>


                </div>
            </div>
        </div>
    </div>





</body>

</html>