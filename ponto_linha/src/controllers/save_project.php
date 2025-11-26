<?php
session_start();
require_once __DIR__ . '/../config/db.php';

header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Usuário não autenticado."]);
    exit;
}

$user_id = intval($_SESSION['user_id']);

$project_name = trim($_POST['name'] ?? '');
$estimated_time = trim($_POST['time'] ?? '');
$hook_size = trim($_POST['hook'] ?? '');
$estimated_meters = trim($_POST['meters'] ?? '');

if ($project_name === '') {
    echo json_encode(["error" => "Nome do projeto é obrigatório."]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO projects (user_id, project_name, estimated_time, hook_size, estimated_meters)
        VALUES (:user_id, :project_name, :estimated_time, :hook_size, :estimated_meters)
    ");

    $ok = $stmt->execute([
        ':user_id' => $user_id,
        ':project_name' => $project_name,
        ':estimated_time' => $estimated_time,
        ':hook_size' => $hook_size,
        ':estimated_meters' => $estimated_meters
    ]);

    if ($ok) {
        echo json_encode(["message" => "Projeto salvo com sucesso!"]);
    } else {
        echo json_encode(["error" => "Erro ao salvar no banco de dados."]);
    }
} catch (Exception $e) {

    echo json_encode(["error" => "Exceção ao salvar: " . $e->getMessage()]);
}