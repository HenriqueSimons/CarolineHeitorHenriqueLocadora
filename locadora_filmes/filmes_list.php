<?php
require 'conexao.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}


$busca = trim($_GET['busca'] ?? '');


if ($busca !== '') {
    $like = '%' . $busca . '%';

    $stmt = $pdo->prepare("
        SELECT id, titulo, genero, classificacao, ano, estoque, valor_locacao, capa
        FROM filmes
        WHERE titulo LIKE ? 
           OR genero LIKE ?
           OR classificacao LIKE ?
        ORDER BY id DESC
    ");
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $pdo->query("
        SELECT id, titulo, genero, classificacao, ano, estoque, valor_locacao, capa
        FROM filmes
        ORDER BY id DESC
    ");
}

$filmes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Filmes - CHH Locadora</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Fonte Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap + CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
      <img src="assets/img/logo_chh2.png" alt="CHH Locadora"
           class="logo-chh me-2"
           style="height: 45px; width: auto;">
      <span>CHH Locadora</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link active" href="filmes_list.php">Filmes</a></li>
        <li class="nav-item"><a class="nav-link" href="locacoes_list.php">Locações</a></li>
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
  <h1 class="h3 mb-4">Filmes</h1>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <p class="mb-0">Catálogo de filmes cadastrados no sistema.</p>
    <a href="filmes_form.php" class="btn btn-success">+ Novo filme</a>
  </div>

  <!-- BUSCA -->
  <form class="row g-2 mb-3" method="get" action="filmes_list.php">
    <div class="col-md-4 col-sm-6">
      <input
        type="text"
        name="busca"
        class="form-control"
        placeholder="Buscar por título, gênero ou classificação"
        value="<?= htmlspecialchars($busca) ?>"
      >
    </div>
    <div class="col-auto">
      <button class="btn btn-primary" type="submit">Buscar</button>
    </div>
    <?php if ($busca !== ''): ?>
      <div class="col-auto">
        <a href="filmes_list.php" class="btn btn-outline-secondary">
          Limpar
        </a>
      </div>
    <?php endif; ?>
  </form>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Capa</th>
          <th style="min-width: 260px;">Título</th>
          <th>Gênero</th>
          <th style="white-space: nowrap;">Classificação</th>
          <th>Ano</th>
          <th>Estoque</th>
          <th style="white-space: nowrap;">Valor locação (R$)</th>
          <th style="width: 180px;">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($filmes)): ?>
          <tr><td colspan="9">Nenhum filme encontrado.</td></tr>
        <?php else: ?>
          <?php foreach ($filmes as $f): ?>
            <tr>
              <td><?= $f['id'] ?></td>
              <td>
                <?php if (!empty($f['capa'])): ?>
                  <img src="imagens/<?= htmlspecialchars($f['capa']) ?>"
                       alt="Capa"
                       style="height: 60px; object-fit: cover;">
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($f['titulo']) ?></td>
              <td><?= htmlspecialchars($f['genero']) ?></td>
              <td><?= htmlspecialchars($f['classificacao']) ?></td>
              <td><?= htmlspecialchars($f['ano']) ?></td>
              <td><?= htmlspecialchars($f['estoque']) ?></td>
              <td><?= number_format((float)$f['valor_locacao'], 2, ',', '.') ?></td>
              <td>
                <div class="d-inline-flex gap-2">
                  <a href="filmes_form.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-primary">
                    Editar
                  </a>
                  <a href="filme_delete.php?id=<?= $f['id'] ?>"
                     class="btn btn-sm btn-danger"
                     onclick="return confirm('Tem certeza que deseja excluir este filme?');">
                    Excluir
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<footer class="app-footer text-center py-3 mt-4 border-top small text-muted">
  CHH Locadora &middot; Sistema interno de controle de locações &middot; <?php echo date('Y'); ?>
  <br>
  · Feito por: Caroline, Heitor e Henrique ·
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
