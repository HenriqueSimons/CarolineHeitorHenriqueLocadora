<?php
require 'conexao.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? ''); 

if ($email === '' || $senha === '') {
    $_SESSION['login_erro'] = 'Informe e-mail e senha.';
    header('Location: login.php');
    exit;
}



$stmt = $pdo->prepare("
    SELECT id, nome
    FROM usuario
    WHERE email = ?
      AND tipo = 'funcionario'
    LIMIT 1
");
$stmt->execute([$email]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario) {
    $_SESSION['user_id']   = $usuario['id'];
    $_SESSION['user_name'] = $usuario['nome'];

    header('Location: dashboard.php');
    exit;
} else {
    $_SESSION['login_erro'] = 'E-mail ou senha inválidos.';
    header('Location: login.php');
    exit;
}
