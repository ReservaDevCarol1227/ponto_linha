<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/user.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        header("Location: /ponto_linha/public/login.html?error=invalid");
        exit;
    }

    $user = new User($pdo);
    $loggedUser = $user->login($email, $password);

    if ($loggedUser) {
        $_SESSION['user_id'] = $loggedUser['id'];
        $_SESSION['user_name'] = $loggedUser['name'];
        $_SESSION['user_email'] = $loggedUser['email'];

        header("Location: /ponto_linha/src/views/calculator.php");
        exit;
    } else {
        header("Location: /ponto_linha/public/login.html?error=empty");
        exit;
    }
}
