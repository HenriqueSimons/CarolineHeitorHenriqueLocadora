<?php
require 'conexao.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$erros = [];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editando = $id > 0;


$titulo        = '';
$genero        = '';
$classificacao = '';
$ano           = '';
$estoque       = '';
$valor_locacao = '';
$capa          = null;


if ($editando) {
    $stmt = $pdo->prepare("SELECT * FROM filmes WHERE id = ?");
    $stmt->execute([$id]);
    $filme = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$filme) {
        header('Location: filmes_list.php?msg=Filme não encontrado.');
        exit;
    }

    $titulo        = $filme['titulo'];
    $genero        = $filme['genero'];
    $classificacao = $filme['classificacao'] ?? '';
    $ano           = $filme['ano'];
    $estoque       = $filme['estoque'];
    $valor_locacao = $filme['valor_locacao'];
    $capa          = $filme['capa'];
}

// TRATAMENTO DO FORMULÁRIO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id            = (int)($_POST['id'] ?? 0);
    $titulo        = trim($_POST['titulo'] ?? '');
    $genero        = trim($_POST['genero'] ?? '');
    $classificacao = trim($_POST['classificacao'] ?? '');
    $ano           = trim($_POST['ano'] ?? '');
    $estoque       = trim($_POST['estoque'] ?? '');
    $valor_locacao = trim($_POST['valor_locacao'] ?? '');
    $capa          = $_POST['capa_atual'] ?? null; 

    // VALIDAÇÕES
    if ($titulo === '') {
        $erros[] = 'O título é obrigatório.';
    }
    if ($estoque === '' || !is_numeric($estoque)) {
        $erros[] = 'Informe um estoque numérico.';
    }
    if ($ano !== '' && !ctype_digit($ano)) {
        $erros[] = 'Ano deve ser numérico (ex: 2025).';
    }
    if ($valor_locacao !== '' && !is_numeric(str_replace(',', '.', $valor_locacao))) {
        $erros[] = 'Valor de locação deve ser numérico.';
    }

    
    if (empty($erros)) {
        if (!empty($_FILES['capa']['name']) && $_FILES['capa']['error'] === UPLOAD_ERR_OK) {
            $tmpName  = $_FILES['capa']['tmp_name'];
            $origName = basename($_FILES['capa']['name']);
            $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

            $extsPermitidas = ['jpg','jpeg','png','gif','webp'];
            if (!in_array($ext, $extsPermitidas)) {
                $erros[] = 'Formato de imagem inválido. Use jpg, png, gif ou webp.';
            } else {
                $novoNome = 'capa_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
                $destino  = __DIR__ . '/imagens/' . $novoNome;

                if (move_uploaded_file($tmpName, $destino)) {
                    $capa = $novoNome;
                } else {
                    $erros[] = 'Falha ao fazer upload da imagem.';
                }
            }
        }
    }

    
    if (empty($erros)) {
        $anoInt     = $ano !== '' ? (int)$ano : null;
        $estoqueInt = (int)$estoque;
        $valorFloat = $valor_locacao !== '' ? (float)str_replace(',', '.', $valor_locacao) : null;

        if ($id > 0) {
            
            $stmt = $pdo->prepare("
                UPDATE filmes
                   SET titulo        = ?,
                       genero        = ?,
                       classificacao = ?,
                       ano           = ?,
                       estoque       = ?,
                       valor_locacao = ?,
                       capa          = ?
                 WHERE id = ?
            ");
            $stmt->execute([
                $titulo,
                $genero,
                $classificacao,
                $anoInt,
                $estoqueInt,
                $valorFloat,
                $capa,
                $id
            ]);

            header('Location: filmes_list.php?msg=Filme atualizado com sucesso.');
            exit;
        } else {
            
            $stmt = $pdo->prepare("
                INSERT INTO filmes (titulo, genero, classificacao, ano, estoque, valor_locacao, capa)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $titulo,
                $genero,
                $classificacao,
                $anoInt,
                $estoqueInt,
                $valorFloat,
                $capa
            ]);

            header('Location: filmes_list.php?msg=Filme cadastrado com sucesso.');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title><?= $editando ? 'Editar filme' : 'Novo filme' ?> - CHH Locadora</title>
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
  <h1 class="h3 mb-3"><?= $editando ? 'Editar filme' : 'Novo filme' ?></h1>

  <?php if (!empty($erros)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($erros as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="row g-3">
    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
    <input type="hidden" name="capa_atual" value="<?= htmlspecialchars($capa ?? '') ?>">

    <div class="col-md-6">
      <label class="form-label">Título *</label>
      <input type="text" name="titulo" class="form-control" required
             value="<?= htmlspecialchars($titulo) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label">Gênero</label>
      <input type="text" name="genero" class="form-control"
             value="<?= htmlspecialchars($genero) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label">Classificação</label>
      <select name="classificacao" class="form-control">
        <option value="">Selecione</option>
        <option value="L"  <?= $classificacao === 'L'  ? 'selected' : '' ?>>L</option>
        <option value="10" <?= $classificacao === '10' ? 'selected' : '' ?>>10</option>
        <option value="12" <?= $classificacao === '12' ? 'selected' : '' ?>>12</option>
        <option value="14" <?= $classificacao === '14' ? 'selected' : '' ?>>14</option>
        <option value="16" <?= $classificacao === '16' ? 'selected' : '' ?>>16</option>
        <option value="18" <?= $classificacao === '18' ? 'selected' : '' ?>>18</option>
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">Ano</label>
      <input type="text" name="ano" class="form-control"
             placeholder="2025"
             value="<?= htmlspecialchars($ano) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label">Estoque *</label>
      <input type="number" name="estoque" class="form-control" min="0" required
             value="<?= htmlspecialchars($estoque) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label">Valor locação (R$)</label>
      <input type="text" name="valor_locacao" class="form-control"
             placeholder="10,00"
             value="<?= $valor_locacao !== '' && $valor_locacao !== null
                      ? htmlspecialchars(str_replace('.', ',', $valor_locacao))
                      : '' ?>">
    </div>

    <div class="col-md-6">
      <label class="form-label">Capa do filme (imagem)</label>
      <input type="file" name="capa" class="form-control" accept="image/*">
      <?php if (!empty($capa)): ?>
        <small class="text-muted d-block mt-1">
          Capa atual:
          <img src="imagens/<?= htmlspecialchars($capa) ?>" alt="Capa"
               style="height:60px; object-fit:cover; border-radius:4px;">
        </small>
      <?php endif; ?>
    </div>

    <div class="col-12 d-flex gap-2 mt-3">
      <button class="btn btn-primary"><?= $editando ? 'Salvar alterações' : 'Cadastrar' ?></button>
      <a href="filmes_list.php" class="btn btn-secondary">Voltar</a>
    </div>
  </form>
</div>

<footer class="app-footer text-center py-3 mt-4 border-top small text-muted">
  CHH Locadora &middot; Sistema interno de controle de locações &middot; <?php echo date('Y'); ?> <br>
  · Feito por: Caroline, Heitor e Henrique ·
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
