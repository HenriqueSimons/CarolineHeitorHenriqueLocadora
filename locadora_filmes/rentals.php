<?php
require 'conexao.php';
session_start();
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }

$stmt = $pdo->query("SELECT r.*, f.titulo as movie_title, c.name as customer_name, u.name as user_name
                     FROM rentals r
                     LEFT JOIN filmes f ON r.movie_id = f.id
                     LEFT JOIN customers c ON r.customer_id = c.id
                     LEFT JOIN users u ON r.rented_by = u.id
                     ORDER BY r.rent_date DESC");
$rentals = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Aluguéis</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet"></head><body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="d-flex justify-content-between mb-3">
    <h4>Aluguéis</h4>
    <a class="btn btn-success" href="rental_form.php">Registrar aluguel</a>
  </div>
  <table class="table">
    <thead><tr><th>Filme</th><th>Cliente</th><th>Data aluguel</th><th>Devolução prevista</th><th>Status</th><th>Ações</th></tr></thead>
    <tbody>
      <?php foreach($rentals as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['movie_title']) ?></td>
        <td><?= htmlspecialchars($r['customer_name']) ?></td>
        <td><?= $r['rent_date'] ?></td>
        <td><?= $r['due_date'] ?></td>
        <td><?= $r['status'] ?></td>
        <td>
          <?php if($r['status'] === 'rented'): ?>
            <a class="btn btn-sm btn-warning" href="rental_return.php?id=<?= $r['id'] ?>" onclick="return confirm('Confirmar devolução?')">Devolver</a>
          <?php else: ?>
            <span class="small-muted">Devolvido em <?= $r['return_date'] ?></span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script src="assets/js/app.js"></script>
</body></html>