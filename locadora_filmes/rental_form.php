<?php
require 'conexao.php';
session_start();
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$movies = $pdo->query('SELECT * FROM filmes ORDER BY titulo')->fetchAll(PDO::FETCH_ASSOC);
$customers = $pdo->query('SELECT * FROM customers ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);

if($_POST){
    $movie_id = (int)$_POST['movie_id'];
    $customer_id = (int)$_POST['customer_id'];
    $due_date = $_POST['due_date'];
    $notes = trim($_POST['notes'] ?? '');
    $stmt = $pdo->prepare('SELECT quantidade FROM filmes WHERE id = ?');
    $stmt->execute([$movie_id]);
    $m = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$m || $m['quantidade'] <= 0) { $error = 'Filme sem estoque disponível'; }
    else {
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO rentals (movie_id,customer_id,rented_by,rent_date,due_date,notes) VALUES (?,?,?,?,?,?)')
            ->execute([$movie_id,$customer_id,$_SESSION['user_id'],date('Y-m-d H:i:s'),$due_date,$notes]);
        $pdo->prepare('UPDATE filmes SET quantidade = quantidade - 1, rented = rented + 1 WHERE id = ?')->execute([$movie_id]);
        $pdo->commit();
        header('Location: rentals.php'); exit;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Novo Aluguel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet"></head><body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="card p-3">
    <h4>Novo aluguel</h4>
    <?php if(!empty($error)) echo '<div class="alert alert-danger">'.htmlspecialchars($error).'</div>'; ?>
    <form method="POST" novalidate>
      <div class="mb-2"><label class="form-label">Filme</label>
        <select name="movie_id" class="form-select" required>
          <?php foreach($movies as $m) echo '<option value="'.$m['id'].'">'.htmlspecialchars($m['titulo']).' (Disponível: '.$m['quantidade'].')</option>'; ?>
        </select>
      </div>
      <div class="mb-2"><label class="form-label">Cliente</label>
        <select name="customer_id" class="form-select" required>
          <?php foreach($customers as $c) echo '<option value="'.$c['id'].'">'.htmlspecialchars($c['name']).'</option>'; ?>
        </select>
      </div>
      <div class="mb-2"><label class="form-label">Data de devolução prevista</label>
        <input name="due_date" type="datetime-local" class="form-control" required></div>
      <div class="mb-2"><label class="form-label">Observações</label>
        <textarea name="notes" class="form-control"></textarea></div>
      <div class="d-flex gap-2"><button class="btn btn-primary">Registrar</button><a class="btn btn-secondary" href="rentals.php">Voltar</a></div>
    </form>
  </div>
</div>
<script src="assets/js/app.js"></script>
</body></html>