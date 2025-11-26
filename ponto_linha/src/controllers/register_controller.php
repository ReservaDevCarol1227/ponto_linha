<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/user.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        header("Location: /ponto_linha/public/register.html?error=empty");
        exit;
    }

    $user = new User($pdo);

    $existing = $user->findByEmail($email);
    if ($existing) {
        header("Location: /ponto_linha/public/register.html?error=email_exists");
        exit;
    }

    if ($user->create($name, $email, $password)) {
        header("Location: /ponto_linha/public/login.html?success=1");
        exit;
    } else {
        header("Location: /ponto_linha/public/register.html?error=failed");
        exit;
    }
}