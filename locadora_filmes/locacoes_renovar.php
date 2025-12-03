<?php
require 'conexao.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['flash_error'] = 'Locação inválida.';
    header('Location: locacoes_list.php');
    exit;
}


$stmt = $pdo->prepare("
    SELECT id, data_prevista_devolucao, data_devolucao
    FROM locacoes
    WHERE id = ?
");
$stmt->execute([$id]);
$locacao = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$locacao) {
    $_SESSION['flash_error'] = 'Locação não encontrada.';
    header('Location: locacoes_list.php');
    exit;
}


if (!empty($locacao['data_devolucao'])) {
    $_SESSION['flash_error'] = 'Não é possível renovar uma locação já devolvida.';
    header('Location: locacoes_list.php');
    exit;
}


$stmt = $pdo->prepare("
    UPDATE locacoes
    SET data_prevista_devolucao = DATE_ADD(data_prevista_devolucao, INTERVAL 7 DAY)
    WHERE id = ?
");
$stmt->execute([$id]);

$_SESSION['flash_success'] = 'Locação renovada por mais 7 dias.';
header('Location: locacoes_list.php');
exit;
