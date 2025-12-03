<?php
require 'conexao.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('ID de locação inválido.');
}


$stmt = $pdo->prepare("
    SELECT 
        l.id,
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
    WHERE l.id = ?
");
$stmt->execute([$id]);
$loc = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$loc) {
    die('Locação não encontrada.');
}


$dataLocStr  = $loc['data_locacao'] ? date('d/m/Y', strtotime($loc['data_locacao'])) : '-';
$dataPrevStr = $loc['data_prevista_devolucao'] ? date('d/m/Y', strtotime($loc['data_prevista_devolucao'])) : '-';
$dataDevStr  = $loc['data_devolucao'] ? date('d/m/Y', strtotime($loc['data_devolucao'])) : '-';
$valorStr    = number_format((float)$loc['valor'], 2, ',', '.');
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Recibo de locação #<?= htmlspecialchars($loc['id']) ?> - CHH Locadora</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background: #f4f5f7;
    }
    .recibo-container {
      max-width: 700px;
      margin: 40px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      padding: 32px;
    }
    .recibo-header {
      border-bottom: 1px solid #dee2e6;
      margin-bottom: 16px;
      padding-bottom: 8px;
    }
    .recibo-footer {
      border-top: 1px dashed #adb5bd;
      margin-top: 24px;
      padding-top: 16px;
      font-size: 0.9rem;
      color: #6c757d;
      text-align: center;
    }
    @media print {
      .btn-print, .btn-voltar {
        display: none;
      }
      body {
        background: #fff;
      }
      .recibo-container {
        box-shadow: none;
        margin: 0;
        border-radius: 0;
      }
    }
  </style>
</head>
<body>

<div class="recibo-container">
  <div class="d-flex justify-content-between align-items-center recibo-header">
    <div>
      <h5 class="mb-0">CHH Locadora</h5>
      <small>Sistema interno de controle de locações</small>
    </div>
    <div class="text-end">
      <span class="badge bg-secondary">Recibo de locação #<?= htmlspecialchars($loc['id']) ?></span><br>
      <small>Emitido em <?= date('d/m/Y') ?></small>
    </div>
  </div>

  <h6 class="mt-3">Dados do cliente</h6>
  <p class="mb-2">
    <strong>Nome:</strong> <?= htmlspecialchars($loc['cliente_nome']) ?><br>
    <strong>E-mail:</strong> <?= htmlspecialchars($loc['cliente_email']) ?>
  </p>

  <h6 class="mt-3">Dados do filme</h6>
  <p class="mb-2">
    <strong>Título:</strong> <?= htmlspecialchars($loc['filme_titulo']) ?><br>
    <strong>Valor da locação:</strong> R$ <?= $valorStr ?>
  </p>

  <h6 class="mt-3">Período da locação</h6>
  <p class="mb-2">
    <strong>Data da locação:</strong> <?= $dataLocStr ?><br>
    <strong>Data prevista para devolução:</strong> <?= $dataPrevStr ?><br>
    <strong>Data da devolução:</strong> <?= $dataDevStr ?>
  </p>

  <div class="mt-4">
    <p>Declaro que o cliente acima identificado realizou a locação do filme descrito neste recibo,
       estando ciente dos prazos de devolução e das condições de uso estabelecidas pela CHH Locadora.</p>
  </div>

  <div class="mt-5 d-flex justify-content-between">
    <div class="text-center" style="width: 45%;">
      <div style="border-top: 1px solid #000; margin-bottom: 4px;"></div>
      <small>Assinatura do cliente</small>
    </div>
    <div class="text-center" style="width: 45%;">
      <div style="border-top: 1px solid #000; margin-bottom: 4px;"></div>
      <small>Assinatura do responsável</small>
    </div>
  </div>

  <div class="d-flex justify-content-between mt-4 mb-2">
    <a href="locacoes_list.php" class="btn btn-outline-secondary btn-voltar">Voltar</a>
    <button class="btn btn-primary btn-print" onclick="window.print();">Imprimir</button>
  </div>

  <div class="recibo-footer">
    CHH Locadora &middot; Recibo gerado automaticamente pelo sistema &middot; <?= date('Y') ?>
  </div>
</div>

</body>
</html>
