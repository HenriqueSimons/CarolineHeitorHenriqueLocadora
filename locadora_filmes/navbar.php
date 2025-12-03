<?php if(!isset($_SESSION)) session_start(); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Locadora</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="filmes.php">Filmes</a></li>
        <li class="nav-item"><a class="nav-link" href="customers.php">Clientes</a></li>
        <li class="nav-item"><a class="nav-link" href="rentals.php">Aluguéis</a></li>
        <li class="nav-item"><a class="nav-link" href="history.php">Histórico</a></li>
      </ul>
      <span class="navbar-text text-light me-3">Olá, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Visitante') ?></span>
      <a class="btn btn-outline-light btn-sm" href="logout.php">Sair</a>
    </div>
  </div>
</nav>