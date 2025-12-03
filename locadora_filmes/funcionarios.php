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
    $senha    = $_POST['senha']  ?? '';
    $senha2   = $_POST['senha2'] ?? '';

    if ($nome === '')   $erros[] = 'Nome é obrigatório.';
    if ($email === '')  $erros[] = 'E-mail é obrigatório.';
    if ($senha === '')  $erros[] = 'Senha é obrigatória.';

    if ($senha !== '' && strlen($senha) < 6) {
        $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
    }
    if ($senha !== $senha2) {
        $erros[] = 'As senhas não conferem.';
    }

    
    if ($email !== '') {
        $stmt = $pdo->prepare("SELECT id FROM usuario WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erros[] = 'Já existe um usuário com este e-mail.';
        }
    }

    if (empty($erros)) {
        $hash = password_hash($senha, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO usuario (nome, cpf, telefone, endereco, email, senha, tipo)
            VALUES (?, ?, ?, ?, ?, ?, 'funcionario')
        ");
        $stmt->execute([$nome, $cpf, $telefone, $endereco, $email, $hash]);

        $sucesso = 'Funcionário cadastrado com sucesso.';

        
        $nome = $cpf = $telefone = $endereco = $email = '';
    }
}

$stmt = $pdo->query("
    SELECT id, nome, email
    FROM usuario
    WHERE tipo = 'funcionario'
    ORDER BY nome
");
$funcionarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Funcionários - CHH Locadora</title>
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
        <li class="nav-item"><a class="nav-link" href="locacoes_list.php">Locações</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Novo cliente</a></li>
        <li class="nav-item"><a class="nav-link active" href="funcionarios.php">Funcionários</a></li>
      </ul>
      <span class="navbar-text me-3">
        Olá, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuário') ?>
      </span>
      <a class="btn btn-outline-light btn-sm" href="logout.php">Sair</a>
    </div>
  </div>
</nav>

<div class="container">
  <h1 class="h3 mb-4">Funcionários</h1>

  <?php if (!empty($sucesso)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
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

  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title mb-3">Cadastrar novo funcionário</h5>

      <form method="POST" class="row g-3" novalidate>
        <div class="col-md-6">
          <label class="form-label">Nome *</label>
          <input type="text" name="nome" class="form-control"
                 value="<?= htmlspecialchars($nome) ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">E-mail *</label>
          <input type="email" name="email" class="form-control"
                 value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">CPF</label>
          <input type="text" name="cpf" class="form-control"
                 value="<?= htmlspecialchars($cpf) ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label">Telefone</label>
          <input type="text" name="telefone" class="form-control"
                 value="<?= htmlspecialchars($telefone) ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label">Senha *</label>
          <div class="password-wrapper">
            <input type="password" name="senha" id="senha" class="form-control" required>
            <span class="toggle-password" data-target="senha" title="Clique para ver/ocultar a senha">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </span>
          </div>
        </div>

        <div class="col-md-8">
          <label class="form-label">Endereço</label>
          <input type="text" name="endereco" class="form-control"
                 value="<?= htmlspecialchars($endereco) ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label">Confirmar senha *</label>
          <div class="password-wrapper">
            <input type="password" name="senha2" id="senha2" class="form-control" required>
            <span class="toggle-password" data-target="senha2" title="Clique para ver/ocultar a senha">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </span>
          </div>
        </div>

        <div class="col-12">
          <button class="btn btn-success">Cadastrar funcionário</button>
        </div>
      </form>
    </div>
  </div>

  <h5 class="mb-3">Funcionários cadastrados</h5>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>E-mail</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($funcionarios)): ?>
          <tr><td colspan="3">Nenhum funcionário cadastrado.</td></tr>
        <?php else: ?>
          <?php foreach ($funcionarios as $f): ?>
            <tr>
              <td><?= $f['id'] ?></td>
              <td><?= htmlspecialchars($f['nome']) ?></td>
              <td><?= htmlspecialchars($f['email']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// mostra/oculta senha nos campos com o olhinho
document.querySelectorAll('.toggle-password').forEach(function (icon) {
  icon.addEventListener('click', function () {
    const targetId = this.getAttribute('data-target');
    const input = document.getElementById(targetId);
    if (!input) return;

    if (input.type === 'password') {
      input.type = 'text';
    } else {
      input.type = 'password';
    }
  });
});
</script>

<footer class="app-footer text-center py-3 mt-4 border-top small text-muted">
  CHH Locadora &middot; Sistema interno de controle de locações &middot; <?php echo date('Y'); ?> <br>
  &middot; Feito por: Caroline, Heitor e Henrique;
</footer>

</body>
</html>
