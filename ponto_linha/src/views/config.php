<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /ponto_linha/public/login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações</title>
    <link rel="stylesheet" href="/ponto_linha/public/assets/css/style.css">
</head>
<body>
    <header>
        <img src="/ponto_linha/public/assets/img/ponto_linha_logo.png" alt="Logo">
        <h1>Ponto&Linha</h1>
    </header>

    <nav>
        <a href="/ponto_linha/src/views/calculator.php">Calculadora</a>
        <a href="/ponto_linha/src/views/projects.php">Projetos</a>
        <a href="/ponto_linha/src/views/tutorial.php">Tutorial</a>
        <a href="/ponto_linha/src/views/config.php" class="active">Configurações</a>
    </nav>

    <main>
        <h2>Configurações</h2>

        <section>
            <h3>Conta</h3>

            <form action="/ponto_linha/src/controllers/logout.php" method="POST" onsubmit="return confirm('Deseja realmente sair da sua conta?');">
                <button type="submit">Sair da Conta</button>
            </form>

            <form action="/ponto_linha/src/controllers/delete_account.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir sua conta? Esta ação não pode ser desfeita.');">
                <button type="submit" style="color: black">Excluir Conta</button>
            </form>
        </section>
    </main>

    <footer>
        <p>Seu crochê, com mais cálculo, carinho e confiança!</p>
        <p>&copy; Ponto&Linha</p>
    </footer>
</body>
</html>