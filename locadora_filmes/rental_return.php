<?php
require 'conexao.php';
session_start();
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$id = $_GET['id'] ?? null;
if($id){
    $stmt = $pdo->prepare('SELECT * FROM rentals WHERE id = ?');
    $stmt->execute([$id]);
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if($r && $r['status'] === 'rented'){
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE rentals SET status = ?, return_date = ? WHERE id = ?')->execute(['returned', date('Y-m-d H:i:s'), $id]);
        $pdo->prepare('UPDATE filmes SET quantidade = quantidade + 1, rented = rented - 1 WHERE id = ?')->execute([$r['movie_id']]);
        $pdo->commit();
    }
}
header('Location: rentals.php'); exit;
?>