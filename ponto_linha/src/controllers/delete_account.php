<?php
session_start();

require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /ponto_linha/public/login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$user_id]);

    session_unset();
    session_destroy();

    header("Location: /ponto_linha/public/login.html");
    exit;

} catch (PDOException $e) {
    echo "Erro ao excluir conta: " . $e->getMessage();
}