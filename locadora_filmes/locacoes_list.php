<?php
require 'conexao.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}


$filtro = $_GET['status'] ?? 'todas';
$permitidos = ['todas', 'ativas', 'atrasadas', 'devolvidas'];
if (!in_array($filtro, $permitidos, true)) {
    $filtro = 'todas';
}


$flash_success = $_SESSION['flash_success'] ?? '';
$flash_error   = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);


$stmt = $pdo->query("
    SELECT 
        l.id,
        l.id_usuario,
        l.id_filme,
        l.data_locacao,
        l.data_prevista_devolucao,
        l.data_devolucao,
        l.valor,
        u.nome   AS cliente_nome,
        u.email  AS cliente_email,
        f.titulo AS filme_titulo
    FROM locacoes l
    JOIN usuario u ON u.id = l.id_usuario
    JOIN filmes  f ON f.id = l.id_filme
    ORDER BY l.data_locacao DESC
");

$locacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);


$hoje = new DateTime('now');
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Locações - CHH Locadora</title>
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
  <h1 class="h3 mb-3">Locações</h1>

  <?php if ($flash_success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($flash_success) ?></div>
  <?php endif; ?>

  <?php if ($flash_error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($flash_error) ?></div>
  <?php endif; ?>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <p class="mb-0">Listagem de todas as locações realizadas.</p>
    <a href="locacoes_nova.php" class="btn btn-success">+ Nova locação</a>
  </div>

  <!-- FILTROS POR STATUS -->
  <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <span class="small text-muted me-2">Filtrar por status:</span>
    <a href="locacoes_list.php?status=todas"
       class="btn btn-sm <?= $filtro === 'todas' ? 'btn-primary' : 'btn-outline-primary' ?>">
      Todas
    </a>
    <a href="locacoes_list.php?status=ativas"
       class="btn btn-sm <?= $filtro === 'ativas' ? 'btn-success' : 'btn-outline-success' ?>">
      Ativas
    </a>
    <a href="locacoes_list.php?status=atrasadas"
       class="btn btn-sm <?= $filtro === 'atrasadas' ? 'btn-danger' : 'btn-outline-danger' ?>">
      Atrasadas
    </a>
    <a href="locacoes_list.php?status=devolvidas"
       class="btn btn-sm <?= $filtro === 'devolvidas' ? 'btn-secondary' : 'btn-outline-secondary' ?>">
      Devolvidas
    </a>
  </div>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Cliente</th>
          <th style="min-width: 260px;">Filme</th>
          <th style="white-space: nowrap;">Data locação</th>
          <th style="white-space: nowrap;">Prevista devolução</th>
          <th style="white-space: nowrap;">Data devolução</th>
          <th>Status</th>
          <th style="width: 260px; text-align: center;">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (empty($locacoes)) :
        ?>
          <tr><td colspan="8">Nenhuma locação cadastrada.</td></tr>
        <?php
        else:
          foreach ($locacoes as $loc):

            $rowClass    = '';
            $statusLabel = '';
            $badgeClass  = 'badge bg-secondary';
            $statusTipo  = ''; 

            $dataLocStr  = $loc['data_locacao'] ? date('d/m/Y', strtotime($loc['data_locacao'])) : '-';
            $dataPrevStr = $loc['data_prevista_devolucao'] ? date('d/m/Y', strtotime($loc['data_prevista_devolucao'])) : '-';
            $dataDevStr  = $loc['data_devolucao'] ? date('d/m/Y', strtotime($loc['data_devolucao'])) : '-';

            if (!empty($loc['data_devolucao'])) {
                $statusLabel = 'Devolvida';
                $badgeClass  = 'badge bg-secondary';
                $statusTipo  = 'devolvidas';
            } else {
                $dataPrev = $loc['data_prevista_devolucao'] ? new DateTime($loc['data_prevista_devolucao']) : null;

                if ($dataPrev && $dataPrev < $hoje) {
                    $statusLabel = 'Atrasada';
                    $badgeClass  = 'badge bg-danger';
                    $rowClass    = 'table-danger';
                    $statusTipo  = 'atrasadas';
                } else {
                    $statusLabel = 'Ativa no prazo';
                    $badgeClass  = 'badge bg-success';
                    $statusTipo  = 'ativas';
                }
            }

            
            if ($filtro !== 'todas' && $statusTipo !== $filtro) {
                continue;
            }
        ?>
            <tr class="<?= $rowClass ?>">
              <td><?= $loc['id'] ?></td>
              <td>
                <?= htmlspecialchars($loc['cliente_nome']) ?><br>
                <small class="text-muted"><?= htmlspecialchars($loc['cliente_email']) ?></small>
              </td>
              <td><?= htmlspecialchars($loc['filme_titulo']) ?></td>
              <td><?= $dataLocStr ?></td>
              <td><?= $dataPrevStr ?></td>
              <td><?= $dataDevStr ?></td>
              <td>
                <span class="<?= $badgeClass ?>">
                  <?= $statusLabel ?>
                </span>
              <td class="text-end">
  <div class="acoes-botoes">
    <a href="locacoes_recibo.php?id=<?= $loc['id'] ?>"
       class="btn btn-outline-secondary btn-sm">
      Recibo
    </a>
    <?php if (empty($loc['data_devolucao'])): ?>
      <a href="locacoes_renovar.php?id=<?= $loc['id'] ?>" 
         class="btn btn-warning btn-sm">
        Renovar +7 dias
      </a>
      <a href="locacoes_devolver.php?id=<?= $loc['id'] ?>" 
         class="btn btn-success btn-sm">
        Registrar devolução
      </a>
    <?php endif; ?>
  </div>
</td>
            </tr>
        <?php
          endforeach;

          
          if ($filtro !== 'todas') {
              $temAlguma = false;
              foreach ($locacoes as $loc) {
                  $temAlguma = true; break;
              }
          }
        endif;
        ?>
      </tbody>
    </table>
  </div>
</div>

<footer class="app-footer text-center py-3 mt-4 border-top small text-muted">
  CHH Locadora &middot; Sistema interno de controle de locações &middot; <?php echo date('Y'); ?> <br> &middot; Feito por: Caroline, Heitor e Henrique;
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
