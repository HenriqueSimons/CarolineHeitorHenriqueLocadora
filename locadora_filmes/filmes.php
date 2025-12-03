<?php
require 'conexao.php';
session_start();
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }

$q = $_GET['q'] ?? '';
if($q) {
    $stmt = $pdo->prepare('SELECT * FROM filmes WHERE titulo LIKE ? ORDER BY titulo');
    $stmt->execute(['%'.$q.'%']);
} else {
    $stmt = $pdo->query('SELECT * FROM filmes ORDER BY titulo');
}
$filmes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Filmes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head><body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="d-flex justify-content-between mb-3">
    <h4>Filmes</h4>
    <div>
      <a class="btn btn-success" href="filme_form.php">Novo Filme</a>
    </div>
  </div>

  <form class="mb-3" method="GET">
    <div class="input-group">
      <input name="q" value="<?= htmlspecialchars($q) ?>" class="form-control" placeholder="Pesquisar título...">
      <button class="btn btn-outline-secondary">Pesquisar</button>
    </div>
  </form>

  <table class="table table-hover">
    <thead><tr><th>Título</th><th>Gênero</th><th>Ano</th><th>Disponível</th><th>Alugados</th><th>Ações</th></tr></thead>
    <tbody>
      <?php foreach($filmes as $f): ?>
      <tr>
        <td><?= htmlspecialchars($f['titulo']) ?></td>
        <td><?= htmlspecialchars($f['genero']) ?></td>
        <td><?= $f['ano'] ?></td>
        <td><?= $f['quantidade'] ?></td>
        <td><?= $f['rented'] ?></td>
        <td>
          <a class="btn btn-sm btn-primary" href="filme_form.php?id=<?= $f['id'] ?>">Editar</a>
          <a class="btn btn-sm btn-warning" href="movimentar.php?id=<?= $f['id'] ?>">Movimentar</a>
          <a class="btn btn-sm btn-danger" href="filme_delete.php?id=<?= $f['id'] ?>" onclick="return confirm('Excluir?')">Excluir</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script src="assets/js/app.js"></script>
</body></html>