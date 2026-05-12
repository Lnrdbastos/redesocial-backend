<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Feed - Minha Rede Social</title>
</head>
<body>
    <h1>Bem-vindo, <?= session()->get('userName') ?>!</h1>
    
    <nav>
        <ul>
            <li><a href="<?= url_to('FeedController::index') ?>">Feed</a></li>
            <li><a href="#">Perfil</a></li>
            <li><a href="<?= url_to('AuthController::logout') ?>" style="color: red;">Sair da Conta</a></li>
        </ul>
    </nav>

    <main>
        <h3>Feed de Postagens</h3>
        <p>Conteúdo da sua rede social aqui...</p>
    </main>
</body>
</html>