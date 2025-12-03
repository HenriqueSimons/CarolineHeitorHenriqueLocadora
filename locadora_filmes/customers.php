<?php
require 'conexao.php';
session_start();
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$stmt = $pdo->query('SELECT * FROM customers ORDER BY name');
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Clientes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head><body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="d-flex justify-content-between mb-3">
    <h4>Clientes</h4>
    <a class="btn btn-success" href="customer_form.php">Novo Cliente</a>
  </div>
  <table class="table table-striped">
    <thead><tr><th>Nome</th><th>Telefone</th><th>Email</th><th>Ações</th></tr></thead>
    <tbody>
      <?php foreach($customers as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['name']) ?></td>
        <td><?= htmlspecialchars($c['phone']) ?></td>
        <td><?= htmlspecialchars($c['email']) ?></td>
        <td>
          <a class="btn btn-sm btn-primary" href="customer_form.php?id=<?= $c['id'] ?>">Editar</a>
          <a class="btn btn-sm btn-danger" href="customer_delete.php?id=<?= $c['id'] ?>" onclick="return confirm('Excluir?')">Excluir</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script src="assets/js/app.js"></script>
</body></html>