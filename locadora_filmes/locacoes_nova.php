<?php
require 'conexao.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}


$stmtClientes = $pdo->query("
    SELECT id, nome, email
    FROM usuario
    WHERE tipo = 'cliente'
    ORDER BY nome
");
$clientes = $stmtClientes->fetchAll(PDO::FETCH_ASSOC);


$stmtFilmes = $pdo->query("
    SELECT id, titulo, estoque
    FROM filmes
    ORDER BY titulo
");
$filmes = $stmtFilmes->fetchAll(PDO::FETCH_ASSOC);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario = (int)($_POST['id_usuario'] ?? 0);
    $id_filme   = (int)($_POST['id_filme'] ?? 0);
    $dias       = (int)($_POST['dias'] ?? 7);

    if ($id_usuario <= 0 || $id_filme <= 0) {
        $_SESSION['flash_error'] = 'Selecione um cliente e um filme válidos.';
        header('Location: locacoes_nova.php');
        exit;
    }

    if ($dias <= 0) {
        $dias = 7;
    }


    $stmtFilme = $pdo->prepare("SELECT estoque, valor_locacao FROM filmes WHERE id = ?");
    $stmtFilme->execute([$id_filme]);
    $filme = $stmtFilme->fetch(PDO::FETCH_ASSOC);

    if (!$filme) {
        $_SESSION['flash_error'] = 'Filme não encontrado.';
        header('Location: locacoes_nova.php');
        exit;
    }

    
    if ((int)$filme['estoque'] <= 0) {
        $_SESSION['flash_error'] = 'Este filme está sem unidades disponíveis para locação.';
        header('Location: locacoes_nova.php');
        exit;
    }


    $dataLocacao = new DateTime('now');
    $dataPrevista = (clone $dataLocacao)->modify('+' . $dias . ' days');

    
    $stmtInsert = $pdo->prepare("
        INSERT INTO locacoes (id_usuario, id_filme, data_locacao, data_prevista_devolucao, valor)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmtInsert->execute([
        $id_usuario,
        $id_filme,
        $dataLocacao->format('Y-m-d'),
        $dataPrevista->format('Y-m-d'),
        $filme['valor_locacao']
    ]);

   
    $stmtUpdate = $pdo->prepare("UPDATE filmes SET estoque = estoque - 1 WHERE id = ?");
    $stmtUpdate->execute([$id_filme]);

    $_SESSION['flash_success'] = 'Locação registrada com sucesso!';
    header('Location: locacoes_list.php');
    exit;
}


$flash_success = $_SESSION['flash_success'] ?? '';
$flash_error   = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Nova locação - CHH Locadora</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

 
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
      <img src="assets/img/logo_chh2.png" alt="CHH Locadora"
           class="logo-chh me-2"
           style="height: 40px; width: auto;">
      <span>CHH Locadora</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="filmes_list.php">Filmes</a></li>
        <li class="nav-item"><a class="nav-link active" href="locacoes_list.php">Locações</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Novo cliente</a></li>
        <li class="nav-item"><a class="nav-link" href="funcionarios.php">Funcionários</a></li>
      </ul>

      <span class="navbar-text me-3">
        Olá, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuário') ?>
      </span>
      <a class="btn btn-outline-light btn-sm" href="logout.php">Sair</a>
    </div>
  </div>
</nav>

<div class="container">
  <h1 class="h3 mb-4">Nova locação</h1>

  <?php if ($flash_success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($flash_success) ?></div>
  <?php endif; ?>

  <?php if ($flash_error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($flash_error) ?></div>
  <?php endif; ?>

  <form method="post" class="card p-4">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Cliente</label>
        <select name="id_usuario" class="form-select" required>
          <option value="">Selecione...</option>
          <?php foreach ($clientes as $c): ?>
            <option value="<?= $c['id'] ?>">
              <?= htmlspecialchars($c['nome']) ?> (<?= htmlspecialchars($c['email']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Filme</label>
        <select name="id_filme" class="form-select" required>
          <option value="">Selecione...</option>
          <?php foreach ($filmes as $f): ?>
            <option value="<?= $f['id'] ?>">
              <?= htmlspecialchars($f['titulo']) ?> 
              (Estoque: <?= (int)$f['estoque'] ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Dias de locação</label>
        <input type="number" name="dias" class="form-control" value="7" min="1">
        <small class="text-muted">Padrão: 7 dias</small>
      </div>
    </div>

    <div class="mt-4 d-flex justify-content-between">
      <a href="locacoes_list.php" class="btn btn-outline-secondary">Voltar</a>
      <button type="submit" class="btn btn-primary">Confirmar locação</button>
    </div>
  </form>
</div>

<footer class="app-footer text-center py-3 mt-4 border-top small text-muted">
  CHH Locadora &middot; Sistema interno de controle de locações &middot; <?php echo date('Y'); ?> <br> &middot; Feito por: Caroline, Heitor e Henrique;
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
