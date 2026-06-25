<?php defined('APP_NAME') or die('Acesso negado.'); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title><?= APP_NAME ?> — Relatório</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, sans-serif; font-size: 11px; color: #222; padding: 20px; }
    .header { text-align: center; margin-bottom: 16px; border-bottom: 2px solid #333; padding-bottom: 10px; }
    .header h2 { font-size: 18px; }
    .header p  { font-size: 11px; color: #555; }
    .badges { display: flex; gap: 16px; margin-bottom: 16px; flex-wrap: wrap; }
    .badge-box { border: 1px solid #ccc; border-radius: 4px; padding: 8px 16px; text-align: center; min-width: 120px; }
    .badge-box .label { font-size: 10px; color: #666; }
    .badge-box .value { font-size: 16px; font-weight: bold; }
    .text-success { color: #28a745; }
    .text-danger  { color: #dc3545; }
    .text-primary { color: #007bff; }
    .text-warning { color: #fd7e14; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background: #343a40; color: #fff; padding: 5px 8px; text-align: left; }
    td { padding: 4px 8px; border-bottom: 1px solid #eee; }
    tr:nth-child(even) td { background: #f8f8f8; }
    tfoot td, tfoot th { background: #f0f0f0; font-weight: bold; border-top: 2px solid #333; }
    .text-right { text-align: right; }
    .footer { margin-top: 20px; font-size: 10px; color: #888; text-align: right; }
    @media print {
      .no-print { display: none !important; }
      @page { margin: 15mm; }
    }
  </style>
</head>
<body>

<div class="no-print" style="margin-bottom:12px;">
  <button onclick="window.print()" style="padding:6px 16px;background:#dc3545;color:#fff;border:none;border-radius:4px;cursor:pointer;font-size:13px;">
    🖨️ Imprimir / Salvar PDF
  </button>
  <button onclick="window.close()" style="padding:6px 16px;background:#6c757d;color:#fff;border:none;border-radius:4px;cursor:pointer;font-size:13px;margin-left:8px;">
    Fechar
  </button>
</div>

<div class="header">
  <?php $emp = getEmpresa(); ?>
  <?php if(!empty($emp['logo_url'])): ?>
  <img src="<?= htmlspecialchars($emp['logo_url']) ?>" alt="Logo" style="max-height:60px;margin-bottom:8px;">
  <br>
  <?php endif; ?>
  <h2><?= htmlspecialchars($emp['nome'] ?: APP_NAME) ?></h2>
  <?php if(!empty($emp['cnpj'])): ?><p style="margin:2px 0;font-size:11px;">CNPJ: <?= htmlspecialchars($emp['cnpj']) ?></p><?php endif; ?>
  <?php if(!empty($emp['endereco'])): ?><p style="margin:2px 0;font-size:11px;"><?= htmlspecialchars($emp['endereco']) ?><?= !empty($emp['cidade']) ? ' — '.$emp['cidade'] : '' ?></p><?php endif; ?>
  <?php if(!empty($emp['whatsapp']) || !empty($emp['telefone'])): ?>
  <p style="margin:2px 0;font-size:11px;">
    <?= !empty($emp['whatsapp']) ? 'WhatsApp: '.htmlspecialchars($emp['whatsapp']) : '' ?>
    <?= !empty($emp['telefone']) ? ' | Tel: '.htmlspecialchars($emp['telefone']) : '' ?>
  </p>
  <?php endif; ?>
  <hr style="margin:10px 0;border-color:#ccc;">
  <p>
    <strong>Relatório:</strong>
    <?php
      $nomes = ['extrato'=>'Extrato de Lançamentos','saldo'=>'Saldo do Período','categoria'=>'Por Categoria','comparativo'=>'Comparativo Mensal'];
      echo $nomes[$tipo] ?? ucfirst($tipo);
    ?>
    &nbsp;&nbsp;|&nbsp;&nbsp;
    <strong>Período:</strong> <?= dataBR($data_ini) ?> a <?= dataBR($data_fim) ?>
    &nbsp;&nbsp;|&nbsp;&nbsp;
    <strong>Gerado em:</strong> <?= date('d/m/Y H:i') ?>
    &nbsp;&nbsp;|&nbsp;&nbsp;
    <strong>Por:</strong> <?= htmlspecialchars($_SESSION['nome']) ?>
  </p>
</div>

<?php
// Reutiliza a view de resultado (sem o wrapper Ajax)
$linhas   = $dados['linhas']   ?? [];
$totais   = $dados['totais']   ?? [];
$tipo_rel = $dados['tipo_rel'] ?? $tipo;
?>

<?php if ($tipo_rel === 'extrato'): ?>
<div class="badges">
  <div class="badge-box"><div class="label">Total Créditos</div><div class="value text-success"><?= moeda($totais['credito']) ?></div></div>
  <div class="badge-box"><div class="label">Total Débitos</div><div class="value text-danger"><?= moeda($totais['debito']) ?></div></div>
  <div class="badge-box"><div class="label">Saldo</div><div class="value <?= $totais['saldo']>=0?'text-primary':'text-warning' ?>"><?= moeda($totais['saldo']) ?></div></div>
</div>
<table>
  <thead><tr><th>Data</th><th>Tipo</th><th>Descrição</th><th>Categoria</th><th>Usuário</th><th class="text-right">Valor</th></tr></thead>
  <tbody>
  <?php foreach ($linhas as $l): ?>
  <tr>
    <td><?= dataBR($l['data_mov']) ?></td>
    <td><?= $l['tipo']==='credito'?'Crédito':'Débito' ?></td>
    <td><?= htmlspecialchars($l['descricao']) ?></td>
    <td><?= htmlspecialchars($l['categoria']) ?></td>
    <td><?= htmlspecialchars($l['usuario_nome']) ?></td>
    <td class="text-right <?= $l['tipo']==='credito'?'text-success':'text-danger' ?>">
      <?= $l['tipo']==='credito'?'+':'-' ?><?= moeda($l['valor']) ?>
    </td>
  </tr>
  <?php endforeach; ?>
  </tbody>
  <tfoot>
    <tr><td colspan="5"><strong>TOTAL CRÉDITOS</strong></td><td class="text-right text-success"><?= moeda($totais['credito']) ?></td></tr>
    <tr><td colspan="5"><strong>TOTAL DÉBITOS</strong></td><td class="text-right text-danger"><?= moeda($totais['debito']) ?></td></tr>
    <tr><td colspan="5"><strong>SALDO</strong></td><td class="text-right <?= $totais['saldo']>=0?'text-primary':'text-warning' ?>"><?= moeda($totais['saldo']) ?></td></tr>
  </tfoot>
</table>

<?php elseif ($tipo_rel === 'saldo'): ?>
<div class="badges">
  <div class="badge-box"><div class="label">Saldo Anterior</div><div class="value"><?= moeda($dados['saldo_anterior']) ?></div></div>
  <div class="badge-box"><div class="label">Créditos</div><div class="value text-success"><?= moeda($totais['credito']) ?></div></div>
  <div class="badge-box"><div class="label">Débitos</div><div class="value text-danger"><?= moeda($totais['debito']) ?></div></div>
  <div class="badge-box"><div class="label">Saldo Final</div><div class="value <?= ($dados['saldo_anterior']+$totais['saldo'])>=0?'text-primary':'text-warning' ?>"><?= moeda($dados['saldo_anterior']+$totais['saldo']) ?></div></div>
</div>

<?php elseif ($tipo_rel === 'categoria'): ?>
<table>
  <thead><tr><th>Categoria</th><th>Tipo</th><th>Lançamentos</th><th class="text-right">Total</th></tr></thead>
  <tbody>
  <?php foreach ($linhas as $l): ?>
  <tr>
    <td><?= htmlspecialchars($l['categoria']) ?></td>
    <td><?= $l['tipo']==='credito'?'Crédito':'Débito' ?></td>
    <td><?= $l['qtd'] ?></td>
    <td class="text-right"><?= moeda($l['total']) ?></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
  <tfoot>
    <tr><td colspan="3">Total Créditos</td><td class="text-right text-success"><?= moeda($totais['credito']) ?></td></tr>
    <tr><td colspan="3">Total Débitos</td><td class="text-right text-danger"><?= moeda($totais['debito']) ?></td></tr>
    <tr><td colspan="3">Saldo</td><td class="text-right"><?= moeda($totais['saldo']) ?></td></tr>
  </tfoot>
</table>

<?php elseif ($tipo_rel === 'comparativo'): ?>
<table>
  <thead><tr><th>Mês</th><th class="text-right">Créditos</th><th class="text-right">Débitos</th><th class="text-right">Saldo</th></tr></thead>
  <tbody>
  <?php foreach ($linhas as $l): ?>
  <tr>
    <td><?= $l['mes_label'] ?></td>
    <td class="text-right text-success"><?= moeda($l['credito']) ?></td>
    <td class="text-right text-danger"><?= moeda($l['debito']) ?></td>
    <td class="text-right <?= $l['saldo']>=0?'text-primary':'text-warning' ?>"><?= moeda($l['saldo']) ?></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
  <tfoot>
    <tr><td><strong>TOTAL</strong></td>
      <td class="text-right text-success"><?= moeda($totais['credito']) ?></td>
      <td class="text-right text-danger"><?= moeda($totais['debito']) ?></td>
      <td class="text-right"><?= moeda($totais['saldo']) ?></td>
    </tr>
  </tfoot>
</table>
<?php endif; ?>

<div class="footer">
  Gerado pelo <?= APP_NAME ?> | <?= date('d/m/Y H:i:s') ?>
</div>

</body>
</html>
