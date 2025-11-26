<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /ponto_linha/public/login.html");
    exit;
}

if (!isset($_POST['id'])) {
    die("ID inválido");
}

$project_id = intval($_POST['id']);
$user_id = intval($_SESSION['user_id']);

try {
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = :id AND user_id = :user_id");
    $stmt->execute([
        ':id' => $project_id,
        ':user_id' => $user_id
    ]);

    header("Location: /ponto_linha/src/views/projects.php");
    exit;

} catch (Exception $e) {
    die("Erro ao excluir: " . $e->getMessage());
}