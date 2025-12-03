<?php
require 'conexao.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}


$totalClientes = (int) $pdo->query("SELECT COUNT(*) FROM usuario WHERE tipo = 'cliente'")->fetchColumn();
$totalFilmes   = (int) $pdo->query("SELECT COUNT(*) FROM filmes")->fetchColumn();
$totalLocacoes = (int) $pdo->query("SELECT COUNT(*) FROM locacoes")->fetchColumn();

 
$locacoesAtivas = (int) $pdo->query("
    SELECT COUNT(*) FROM locacoes
    WHERE data_devolucao IS NULL
")->fetchColumn();


$locacoesAtrasadas = (int) $pdo->query("
    SELECT COUNT(*) FROM locacoes
    WHERE data_devolucao IS NULL
      AND data_prevista_devolucao < NOW()
")->fetchColumn();

 
$ativasNoPrazo = max($locacoesAtivas - $locacoesAtrasadas, 0);
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Dashboard - CHH Locadora</title>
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
           style="height: 45px; width: auto;">
      <span>CHH Locadora</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="filmes_list.php">Filmes</a></li>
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
  <h1 class="h3 mb-4">Dashboard</h1>

  <!-- CARDS RESUMO -->
  <div class="row g-3 mb-4">
    <div class="col-md-3">
      <div class="card text-bg-primary">
        <div class="card-body">
          <h5 class="card-title mb-1">Clientes</h5>
          <p class="display-6 mb-0"><?= $totalClientes ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-bg-success">
        <div class="card-body">
          <h5 class="card-title mb-1">Filmes cadastrados</h5>
          <p class="display-6 mb-0"><?= $totalFilmes ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-bg-warning">
        <div class="card-body">
          <h5 class="card-title mb-1">Locações ativas</h5>
          <p class="display-6 mb-0"><?= $locacoesAtivas ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-bg-danger">
        <div class="card-body">
          <h5 class="card-title mb-1">Locações atrasadas</h5>
          <p class="display-6 mb-0"><?= $locacoesAtrasadas ?></p>
        </div>
      </div>
    </div>
  </div>


  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card text-bg-secondary">
        <div class="card-body">
          <h5 class="card-title mb-1">Total de locações</h5>
          <p class="display-6 mb-0"><?= $totalLocacoes ?></p>
        </div>
      </div>
    </div>
  </div>


  <h4 class="mt-4">Resumo de locações ativas</h4>
  <hr>

  <div class="my-4 d-flex justify-content-center">
    <div style="max-width: 650px; width: 100%;">
      <canvas id="graficoLocacoes" style="width: 100%; height: 380px;"></canvas>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  const ctx = document.getElementById('graficoLocacoes').getContext('2d');

  const ativasNoPrazo = <?= $ativasNoPrazo ?>;
  const atrasadas      = <?= $locacoesAtrasadas ?>;

  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Ativas no prazo', 'Atrasadas'],
      datasets: [{
        data: [ativasNoPrazo, atrasadas],
        backgroundColor: ['#3b82f6', '#f97373']
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom'
        },
        title: {
          display: true,
          text: 'Distribuição das locações ativas'
        }
      }
    }
  });
</script>
<footer class="app-footer text-center py-3 mt-4 border-top small text-muted">
  CHH Locadora &middot; Sistema interno de controle de locações &middot; <?php echo date('Y'); ?> <br> &middot; Feito por: Caroline, Heitor e Henrique;
</footer>
</body>
</html>
