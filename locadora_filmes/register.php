<?php
require 'conexao.php';
session_start();


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$erros = [];
$sucesso = '';
$nome = $cpf = $telefone = $endereco = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome'] ?? '');
    $cpf      = trim($_POST['cpf'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');
    $email    = trim($_POST['email'] ?? '');

    if ($nome === '')  $erros[] = 'Nome é obrigatório.';
    if ($email === '') $erros[] = 'E-mail é obrigatório.';

    
    if ($email !== '') {
        $stmt = $pdo->prepare("SELECT id FROM usuario WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erros[] = 'Já existe um usuário com este e-mail.';
        }
    }

    if (empty($erros)) {
        
        $hash = password_hash('cliente123', PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO usuario (nome, cpf, telefone, endereco, email, senha, tipo)
            VALUES (?, ?, ?, ?, ?, ?, 'cliente')
        ");
        $stmt->execute([$nome, $cpf, $telefone, $endereco, $email, $hash]);

        $sucesso = 'Cliente cadastrado com sucesso.';
        
        $nome = $cpf = $telefone = $endereco = $email = '';
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Novo cliente - CHH Locadora</title>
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
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="filmes_list.php">Filmes</a></li>
        <li class="nav-item"><a class="nav-link" href="locacoes_list.php">Locações</a></li>
        <li class="nav-item"><a class="nav-link active" href="register.php">Novo cliente</a></li>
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
  <h1 class="h3 mb-4">Clientes <small class="text-muted">/ novo cliente</small></h1>

  <?php if (!empty($sucesso)): ?>
    <div class="alert alert-success">
      <?= htmlspecialchars($sucesso) ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($erros)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($erros as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="POST" class="row g-3" novalidate>
    <div class="col-md-6">
      <label class="form-label">Nome completo *</label>
      <input name="nome" class="form-control" required
             value="<?= htmlspecialchars($nome) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label">CPF</label>
      <input name="cpf" class="form-control"
             placeholder="000.000.000-00"
             value="<?= htmlspecialchars($cpf) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label">Telefone</label>
      <input name="telefone" class="form-control"
             placeholder="(00) 00000-0000"
             value="<?= htmlspecialchars($telefone) ?>">
    </div>

    <div class="col-md-8">
      <label class="form-label">Endereço</label>
      <input name="endereco" class="form-control"
             placeholder="Rua, número, bairro, cidade"
             value="<?= htmlspecialchars($endereco) ?>">
    </div>

    <div class="col-md-4">
      <label class="form-label">E-mail *</label>
      <input name="email" type="email" class="form-control" required
             value="<?= htmlspecialchars($email) ?>">
    </div>

    <div class="col-12 d-flex gap-2 mt-2">
      <button class="btn btn-success">Cadastrar</button>
      <a href="dashboard.php" class="btn btn-secondary">Voltar</a>
    </div>
  </form>

  <p class="small text-muted mt-3">
    Tela de uso interno: funcionários cadastram aqui os clientes da locadora.
  </p>
</div>
<footer class="app-footer text-center py-3 mt-4 border-top small text-muted">
  CHH Locadora &middot; Sistema interno de controle de locações &middot; <?php echo date('Y'); ?> <br> &middot; Feito por: Caroline, Heitor e Henrique;
</footer>
</body>
</html>
