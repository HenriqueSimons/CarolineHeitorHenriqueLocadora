<?php
require 'conexao.php';
session_start();
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$id = $_GET['id'] ?? null;
$customer = null;
if($id){
    $stmt = $pdo->prepare('SELECT * FROM customers WHERE id = ?');
    $stmt->execute([$id]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
}
if($_POST){
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    if(!$name){ $error = 'Nome é obrigatório'; }
    else {
        if($id){
            $stmt = $pdo->prepare('UPDATE customers SET name=?, phone=?, email=? WHERE id=?');
            $stmt->execute([$name,$phone,$email,$id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO customers (name,phone,email) VALUES (?,?,?)');
            $stmt->execute([$name,$phone,$email]);
        }
        header('Location: customers.php'); exit;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Form Cliente</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet"></head><body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="card p-3">
    <h4><?= $customer ? 'Editar Cliente' : 'Novo Cliente' ?></h4>
    <?php if(!empty($error)) echo '<div class="alert alert-danger">'.htmlspecialchars($error).'</div>'; ?>
    <form method="POST" novalidate>
      <div class="mb-2"><label class="form-label">Nome</label><input name="name" required class="form-control" value="<?= htmlspecialchars($customer['name'] ?? '') ?>"></div>
      <div class="mb-2"><label class="form-label">Telefone</label><input name="phone" class="form-control" value="<?= htmlspecialchars($customer['phone'] ?? '') ?>"></div>
      <div class="mb-2"><label class="form-label">Email</label><input name="email" type="email" class="form-control" value="<?= htmlspecialchars($customer['email'] ?? '') ?>"></div>
      <div class="d-flex gap-2"><button class="btn btn-primary">Salvar</button><a class="btn btn-secondary" href="customers.php">Voltar</a></div>
    </form>
  </div>
</div>
<script src="assets/js/app.js"></script>
</body></html>