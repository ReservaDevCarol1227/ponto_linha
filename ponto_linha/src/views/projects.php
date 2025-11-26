<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: /ponto_linha/public/login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY id DESC");
$sql->execute([$user_id]);
$projects = $sql->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projetos</title>
    <link rel="stylesheet" href="/ponto_linha/public/assets/css/style.css">
</head>

<body>
    <header>
        <img src="/ponto_linha/public/assets/img/ponto_linha_logo.png" alt="Logo">
        <h1>Ponto&Linha</h1>
    </header>

    <nav>
        <a href="/ponto_linha/src/views/calculator.php">Calculadora</a>
        <a href="/ponto_linha/src/views/projects.php" class="active">Projetos</a>
        <a href="/ponto_linha/src/views/tutorial.php">Tutorial</a>
        <a href="/ponto_linha/src/views/config.php">Configurações</a>
    </nav>

    <main>
        <h2>Seus Projetos</h2>

        <?php if (!$projects): ?>
            <p>Nenhum projeto salvo ainda.</p>

        <?php else: ?>
            <table border="1" cellpadding="8">
                <tr>
                    <th>Nome</th>
                    <th>Tempo Estimado</th>
                    <th>Agulha</th>
                    <th>Metros</th>
                    <th>Ações</th>
                </tr>

                <?php foreach ($projects as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['project_name']) ?></td>
                        <td><?= htmlspecialchars($p['estimated_time']) ?></td>
                        <td><?= htmlspecialchars($p['hook_size']) ?> mm</td>
                        <td><?= htmlspecialchars($p['estimated_meters']) ?> m</td>
                        <td>
                            <form action="/ponto_linha/src/controllers/delete_project.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir?');">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button type="submit" style="background:red;color:white;">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </main>

    <footer>
        <p>Seu crochê, com mais cálculo, carinho e confiança!</p>
        <p>&copy; Ponto&Linha</p>
    </footer>
</body>

</html>