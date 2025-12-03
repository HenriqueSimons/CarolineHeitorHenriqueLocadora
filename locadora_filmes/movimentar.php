<?php
require 'conexao.php';
session_start();
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$id = $_GET['id'] ?? null;
if(!$id) { header('Location: filmes.php'); exit; }
$stmt = $pdo->prepare('SELECT * FROM filmes WHERE id = ?');
$stmt->execute([$id]);
$filme = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$filme){ header('Location: filmes.php'); exit; }

if($_POST){
    $tipo = $_POST['tipo'];
    $qtd = max(0, (int)$_POST['qtd']);
    if($tipo === 'entrada'){
        $stmt = $pdo->prepare('UPDATE filmes SET quantidade = quantidade + ? WHERE id = ?');
        $stmt->execute([$qtd,$id]);
    } else {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('UPDATE filmes SET quantidade = CASE WHEN quantidade - ? >= 0 THEN quantidade - ? ELSE 0 END, rented = rented + ? WHERE id = ?');
        $stmt->execute([$qtd,$qtd,$qtd,$id]);
        $pdo->commit();
    }
    header('Location: filmes.php'); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Movimentar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet"></head><body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="card p-3">
    <h4>Movimentar - <?= htmlspecialchars($filme['titulo']) ?></h4>
    <p class="small-muted">Disponível: <?= $filme['quantidade'] ?> | Alugados: <?= $filme['rented'] ?></p>
    <form method="POST">
      <div class="mb-2">
        <label class="form-label">Tipo</label>
        <select name="tipo" class="form-select">
          <option value="entrada">Entrada</option>
          <option value="saida">Saída (alugar)</option>
        </select>
      </div>
      <div class="mb-2">
        <label class="form-label">Quantidade</label>
        <input name="qtd" type="number" min="1" value="1" class="form-control" required>
      </div>
      <button class="btn btn-warning">Aplicar</button>
      <a class="btn btn-secondary" href="filmes.php">Voltar</a>
    </form>
  </div>
</div>
<script src="assets/js/app.js"></script>
</body></html>