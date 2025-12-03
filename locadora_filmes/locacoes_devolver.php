<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'conexao.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: locacoes_list.php?msg=Locação não encontrada.');
    exit;
}


$stmt = $pdo->prepare("SELECT * FROM locacoes WHERE id = ?");
$stmt->execute([$id]);
$locacao = $stmt->fetch();

if (!$locacao) {
    header('Location: locacoes_list.php?msg=Locação não encontrada.');
    exit;
}

if ($locacao['data_devolucao'] !== null) {
    header('Location: locacoes_list.php?msg=Esta locação já foi devolvida.');
    exit;
}

try {
    $pdo->beginTransaction();

    
    $stmt = $pdo->prepare("UPDATE locacoes SET data_devolucao = NOW() WHERE id = ?");
    $stmt->execute([$id]);

    
    $stmt = $pdo->prepare("UPDATE filmes SET estoque = estoque + 1 WHERE id = ?");
    $stmt->execute([$locacao['id_filme']]);

    $pdo->commit();

    header('Location: locacoes_list.php?msg=Devolução registrada com sucesso.');
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: locacoes_list.php?msg=Erro ao registrar devolução.');
    exit;
}
