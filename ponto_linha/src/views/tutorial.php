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
    <title>Tutorial</title>
    <link rel="stylesheet" href="ponto_linha/public/assets/css/style.css">
</head>
<body>
    <header>
        <img src="/ponto_linha/public/assets/img/ponto_linha_logo.png" alt="Logo">
        <h1>Ponto&Linha</h1>
        <link rel="stylesheet" href="/ponto_linha/public/assets/css/style.css">
    </header>

    <nav>
        <a href="/ponto_linha/src/views/calculator.php">Calculadora</a>
        <a href="/ponto_linha/src/views/projects.php">Projetos</a>
        <a href="/ponto_linha/src/views/tutorial.php" class="active">Tutorial</a>
        <a href="/ponto_linha/src/views/config.php">Configurações</a>
    </nav>

    <main>
        <h2>Tutorial da calculadora</h2>
    </main>

    <footer>
        <p>Seu crochê, com mais cálculo, carinho e confiança!</p>
        <p>&copy; Ponto&Linha</p>
    </footer>
</body>
</html>