<?php
require 'conexao.php';
session_start();
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }

$from = $_GET['from'] ?? date('Y-m-d', strtotime('-30 days'));
$to = $_GET['to'] ?? date('Y-m-d');

$stmt = $pdo->prepare("SELECT r.*, f.titulo as movie_title, c.name as customer_name
                       FROM rentals r
                       LEFT JOIN filmes f ON r.movie_id = f.id
                       LEFT JOIN customers c ON r.customer_id = c.id
                       WHERE date(r.rent_date) BETWEEN ? AND ?
                       ORDER BY r.rent_date DESC");
$stmt->execute([$from, $to]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Histórico</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet"></head><body>
<?php include 'navbar.php'; ?>
<div class="container">
  <h4>Histórico de aluguéis</h4>
  <form class="row g-2 mb-3">
    <div class="col-auto"><input type="date" name="from" value="<?= htmlspecialchars($from) ?>" class="form-control"></div>
    <div class="col-auto"><input type="date" name="to" value="<?= htmlspecialchars($to) ?>" class="form-control"></div>
    <div class="col-auto"><button class="btn btn-outline-primary">Filtrar</button></div>
  </form>
  <table class="table table-sm">
    <thead><tr><th>Filme</th><th>Cliente</th><th>Aluguel</th><th>Devolução</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach($rows as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['movie_title']) ?></td>
        <td><?= htmlspecialchars($r['customer_name']) ?></td>
        <td><?= $r['rent_date'] ?></td>
        <td><?= $r['return_date'] ?></td>
        <td><?= $r['status'] ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script src="assets/js/app.js"></script>
</body></html>