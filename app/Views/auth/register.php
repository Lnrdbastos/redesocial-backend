<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Rede Social</title>
</head>
<body>
    <h2>Criar Nova Conta</h2>

    <form action="<?= url_to('AuthController::store') ?>" method="post">
        <?= csrf_field() ?>
        <div>
            <label>Nome:</label>
            <input type="text" name="nome" required minlength="3">
        </div>
        <div>
            <label>E-mail:</label>
            <input type="email" name="email" required>
        </div>
        <div>
            <label>Senha:</label>
            <input type="password" name="senha" required minlength="6">
        </div>
        <button type="submit">Cadastrar</button>
    </form>
    <p>Já tem conta? <a href="<?= url_to('AuthController::login') ?>">Faça login</a></p>
</body>
</html>