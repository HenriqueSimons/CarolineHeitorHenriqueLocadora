<?php
require 'conexao.php';
session_start();
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$id = $_GET['id'] ?? null;
$filme = null;
if($id){
    $stmt = $pdo->prepare('SELECT * FROM filmes WHERE id = ?');
    $stmt->execute([$id]);
    $filme = $stmt->fetch(PDO::FETCH_ASSOC);
}
if($_POST){
    $titulo = trim($_POST['titulo']);
    $genero = trim($_POST['genero']);
    $ano = (int)($_POST['ano']?:0);
    $quant = (int)($_POST['quantidade']?:0);
    if(!$titulo){ $error = 'Título é obrigatório'; }
    else {
        if($id){
            $stmt = $pdo->prepare('UPDATE filmes SET titulo=?, genero=?, ano=?, quantidade=? WHERE id=?');
            $stmt->execute([$titulo,$genero,$ano,$quant,$id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO filmes (titulo,genero,ano,quantidade) VALUES (?,?,?,?)');
            $stmt->execute([$titulo,$genero,$ano,$quant]);
        }
        header('Location: filmes.php'); exit;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Formulário Filme</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head><body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="card p-3">
    <h4><?= $filme ? 'Editar Filme' : 'Novo Filme' ?></h4>
    <?php if(!empty($error)) echo '<div class="alert alert-danger">'.htmlspecialchars($error).'</div>'; ?>
    <form method="POST" novalidate>
      <div class="mb-2"><label class="form-label">Título</label><input name="titulo" required class="form-control" value="<?= htmlspecialchars($filme['titulo'] ?? '') ?>"></div>
      <div class="mb-2"><label class="form-label">Gênero</label><input name="genero" class="form-control" value="<?= htmlspecialchars($filme['genero'] ?? '') ?>"></div>
      <div class="mb-2"><label class="form-label">Ano</label><input name="ano" type="number" class="form-control" value="<?= htmlspecialchars($filme['ano'] ?? '') ?>"></div>
      <div class="mb-2"><label class="form-label">Quantidade</label><input name="quantidade" type="number" min="0" class="form-control" value="<?= htmlspecialchars($filme['quantidade'] ?? 0) ?>"></div>
      <div class="d-flex gap-2"><button class="btn btn-primary">Salvar</button><a class="btn btn-secondary" href="filmes.php">Voltar</a></div>
    </form>
  </div>
</div>
<script src="assets/js/app.js"></script>
<footer class="app-footer text-center py-3 mt-4 border-top small text-muted">
  CHH Locadora &middot; Sistema interno de controle de locações &middot; <?php echo date('Y'); ?> <br> &middot; Feito por: Caroline, Heitor e Henrique;
</footer>
</body>
</html>