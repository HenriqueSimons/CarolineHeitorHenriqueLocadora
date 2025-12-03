<?php
require 'conexao.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    
    $stmt = $pdo->prepare("DELETE FROM filmes WHERE id = ?");
    $stmt->execute([$id]);

    header('Location: filmes_list.php?msg=Filme excluído com sucesso.');
    exit;
}

header('Location: filmes_list.php?msg=Filme não encontrado.');
exit;
