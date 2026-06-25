<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Fechamento de Caixa</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, sans-serif; font-size: 12px; color: #222; padding: 20px; }
    .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 12px; margin-bottom: 16px; }
    .header h2 { font-size: 20px; }
    .header p  { font-size: 11px; color: #555; margin-top: 4px; }
    .resumo { display: flex; gap: 16px; margin-bottom: 16px; flex-wrap: wrap; }
    .box { border: 1px solid #ccc; border-radius: 4px; padding: 10px 16px; text-align: center; flex: 1; min-width: 120px; }
    .box .label { font-size: 10px; color: #777; text-transform: uppercase; }
    .box .valor { font-size: 18px; font-weight: 800; margin-top: 2px; }
    .text-success { color: #28a745; }
    .text-danger  { color: #dc3545; }
    .text-primary { color: #007bff; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th { background: #343a40; color: #fff; padding: 6px 10px; text-align: left; font-size: 11px; }
    td { padding: 5px 10px; border-bottom: 1px solid #eee; font-size: 12px; }
    .footer { margin-top: 24px; font-size: 10px; color: #999; text-align: center; border-top: 1px solid #eee; padding-top: 10px; }
    .no-print { margin-bottom: 16px; }
    @media print { .no-print { display: none; } @page { margin: 15mm; } }
  </style>
</head>
<body>

<div class="no-print">
  <button onclick="window.print()" style="padding:6px 16px;background:#28a745;color:#fff;border:none;border-radius:4px;cursor:pointer;margin-right:8px;">
    Imprimir / Salvar PDF
  </button>
  <button onclick="window.close()" style="padding:6px 16px;background:#6c757d;color:#fff;border:none;border-radius:4px;cursor:pointer;">
    Fechar
  </button>
</div>

<?php
$emp = getEmpresa();
$r   = $fechamento['resumo'];
?>

<div class="header">
  <h2><?= htmlspecialchars($emp['nome'] ?: APP_NAME) ?></h2>
  <?php if ($emp['cnpj']): ?><p>CNPJ: <?= htmlspecialchars($emp['cnpj']) ?></p><?php endif; ?>
  <?php if ($emp['endereco']): ?><p><?= htmlspecialchars($emp['endereco']) ?><?= $emp['cidade'] ? ' — '.$emp['cidade'] : '' ?></p><?php endif; ?>
  <h3 style="margin-top:10px;font-size:16px;">Resumo de Fechamento de Caixa</h3>
  <p>
    Aberto em: <?= date('d/m/Y H:i', strtotime($fechamento['aberto_em'])) ?>
    &nbsp;|&nbsp;
    Fechado em: <?= date('d/m/Y H:i', strtotime($fechamento['fechado_em'])) ?>
    &nbsp;|&nbsp;
    Por: <?= htmlspecialchars($fechamento['fechado_nome']) ?>
  </p>
</div>

<!-- Totais -->
<div class="resumo">
  <div class="box">
    <div class="label">Saldo Inicial</div>
    <div class="valor"><?= moeda($fechamento['saldo_inicial']) ?></div>
  </div>
  <div class="box">
    <div class="label">Total Créditos</div>
    <div class="valor text-success"><?= moeda($fechamento['total_credito']) ?></div>
  </div>
  <div class="box">
    <div class="label">Total Débitos</div>
    <div class="valor text-danger"><?= moeda($fechamento['total_debito']) ?></div>
  </div>
  <div class="box">
    <div class="label">Saldo Final</div>
    <div class="valor <?= $fechamento['saldo_final'] >= 0 ? 'text-primary' : 'text-danger' ?>">
      <?= moeda($fechamento['saldo_final']) ?>
    </div>
  </div>
  <div class="box">
    <div class="label">Total Movimentações</div>
    <div class="valor"><?= $r['total_mov'] ?? 0 ?></div>
  </div>
</div>

<!-- Por categoria -->
<?php if (!empty($r['por_categoria'])): ?>
<table>
  <thead>
    <tr><th>Categoria</th><th>Tipo</th><th>Qtd</th><th style="text-align:right">Total</th></tr>
  </thead>
  <tbody>
  <?php foreach ($r['por_categoria'] as $cat): ?>
  <tr>
    <td><?= htmlspecialchars($cat['nome']) ?></td>
    <td><?= $cat['tipo']==='credito' ? 'Crédito' : 'Débito' ?></td>
    <td><?= $cat['qtd'] ?></td>
    <td style="text-align:right;font-weight:700;"><?= moeda($cat['total']) ?></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<div class="footer">
  <?= APP_NAME ?> — Gerado em <?= date('d/m/Y H:i:s') ?>
</div>

</body>
</html>
