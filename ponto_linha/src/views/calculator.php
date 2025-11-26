<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: /ponto_linha/public/login.html");
    exit;
}

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora</title>
    <link rel="stylesheet" href="/ponto_linha/public/assets/css/style.css">
</head>
<body>
    <header>
        <img src="/ponto_linha/public/assets/img/ponto_linha_logo.png" alt="Logo">
        <h1>Ponto&Linha</h1>
    </header>

    <nav>
        <a href="/ponto_linha/src/views/calculator.php" class="active">Calculadora</a>
        <a href="/ponto_linha/src/views/projects.php">Projetos</a>
        <a href="/ponto_linha/src/views/tutorial.php">Tutorial</a>
        <a href="/ponto_linha/src/views/config.php">Configurações</a>
    </nav>

    <main>
        <h2>Calculadora de Crochê</h2>

        <form id="project">
            <label>Escolha a agulha:</label>
            <select name="crochet_hook" required>
                <option value="3.0">3.0mm</option>
                <option value="3.5">3.5mm</option>
                <option value="4.0">4.0mm</option>
                <option value="4.5">4.5mm</option>
                <option value="5.0">5.0mm</option>
                <option value="5.5">5.5mm</option>
                <option value="6.0">6.0mm</option>
                <option value="6.5">6.5mm</option>
            </select>

            <p>Quantidade de pontos:</p>

            <label>Correntinha:</label>
            <input type="number" name="corr" value="0"><br>

            <label>Ponto baixíssimo:</label>
            <input type="number" name="pbx" value="0"><br>

            <label>Ponto baixo:</label>
            <input type="number" name="pb" value="0"><br>

            <label>Meio ponto alto:</label>
            <input type="number" name="mpa" value="0"><br>

            <label>Ponto alto:</label>
            <input type="number" name="pa" value="0"><br>

            <label>Ponto duplo alto:</label>
            <input type="number" name="pad" value="0"><br>

            <button type="submit">Calcular</button>
        </form>

        <div id="result">
            <p>Preencha os campos e clique em calcular.</p>
        </div>

        <button id="open-save" style="display:none;">Salvar Projeto</button>
    </main>

    <dialog id="popup-save">
        <form id="popup-form">
            <h3>Salvar Projeto</h3>

            <label>Nome do projeto:</label>
            <input type="text" id="popup-name" required><br>

            <button type="submit">Salvar</button>
            <button type="button" onclick="closePopup()">Cancelar</button>
        </form>
    </dialog>

    <footer>
        <p>Seu crochê, com mais cálculo, carinho e confiança!</p>
        <p>&copy; Ponto&Linha</p>
    </footer>

    <script src="../../public/assets/js/script.js"></script>
</body>
</html>