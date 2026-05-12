<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Rede Social</title>
</head>
<body>
    <h2>Login</h2>

    <?php if (session()->getFlashdata('error')): ?>
        <p style="color: red;"><?= session()->getFlashdata('error') ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('msg')): ?>
        <p style="color: blue;"><?= session()->getFlashdata('msg') ?></p>
    <?php endif; ?>

    <form action="<?= url_to('AuthController::authenticate') ?>" method="post">
        <?= csrf_field() ?>
        <div>
            <label>E-mail:</label>
            <input type="email" name="email" required>
        </div>
        <div>
            <label>Senha:</label>
            <input type="password" name="senha" required>
        </div>
        <button type="submit">Entrar</button>
    </form>
    <p>Não tem conta? <a href="<?= url_to('AuthController::register') ?>">Cadastre-se</a></p>
</body>
</html>