<?php
defined('APP_NAME') or die('Acesso negado.');

// Essa view é chamada via AJAX e também diretamente
// Extrai variáveis de $dados
$linhas    = $dados['linhas']    ?? [];
$totais    = $dados['totais']    ?? [];
$tipo_rel  = $dados['tipo_rel']  ?? 'extrato';
$ini_fmt   = isset($data_ini) ? dataBR($data_ini) : '';
$fim_fmt   = isset($data_fim) ? dataBR($data_fim) : '';
?>

<div id="conteudo-relatorio">

<?php if ($tipo_rel === 'extrato'): ?>
  <div class="row mb-3">
    <div class="col-md-4">
      <div class="small-box bg-success">
        <div class="inner"><h4><?= moeda($totais['credito']) ?></h4><p>Total Créditos</p></div>
        <div class="icon"><i class="fas fa-arrow-up"></i></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="small-box bg-danger">
        <div class="inner"><h4><?= moeda($totais['debito']) ?></h4><p>Total Débitos</p></div>
        <div class="icon"><i class="fas fa-arrow-down"></i></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="small-box <?= $totais['saldo']>=0?'bg-primary':'bg-warning' ?>">
        <div class="inner"><h4><?= moeda($totais['saldo']) ?></h4><p>Saldo</p></div>
        <div class="icon"><i class="fas fa-wallet"></i></div>
      </div>
    </div>
  </div>
  <table class="table table-bordered table-sm table-striped">
    <thead class="thead-dark">
      <tr><th>Data</th><th>Tipo</th><th>Descrição</th><th>Categoria</th><th>Usuário</th><th>Valor</th></tr>
    </thead>
    <tbody>
    <?php foreach ($linhas as $l): ?>
    <tr>
      <td><?= dataBR($l['data_mov']) ?></td>
      <td><span class="badge badge-<?= $l['tipo']==='credito'?'success':'danger' ?>"><?= $l['tipo']==='credito'?'Crédito':'Débito' ?></span></td>
      <td><?= htmlspecialchars($l['descricao']) ?></td>
      <td><?= htmlspecialchars($l['categoria']) ?></td>
      <td><?= htmlspecialchars($l['usuario_nome']) ?></td>
      <td class="text-right text-<?= $l['tipo']==='credito'?'success':'danger' ?> font-weight-bold">
        <?= $l['tipo']==='credito'?'+':'-' ?><?= moeda($l['valor']) ?>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if(empty($linhas)): ?>
    <tr><td colspan="6" class="text-center text-muted">Nenhum lançamento no período.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>

<?php elseif ($tipo_rel === 'saldo'): ?>
  <div class="row">
    <div class="col-md-3"><div class="info-box bg-secondary">
      <div class="info-box-content"><span class="info-box-text">Saldo Anterior</span>
        <span class="info-box-number"><?= moeda($dados['saldo_anterior']) ?></span></div>
    </div></div>
    <div class="col-md-3"><div class="info-box bg-success">
      <div class="info-box-content"><span class="info-box-text">Créditos no Período</span>
        <span class="info-box-number"><?= moeda($totais['credito']) ?></span></div>
    </div></div>
    <div class="col-md-3"><div class="info-box bg-danger">
      <div class="info-box-content"><span class="info-box-text">Débitos no Período</span>
        <span class="info-box-number"><?= moeda($totais['debito']) ?></span></div>
    </div></div>
    <div class="col-md-3"><div class="info-box <?= $totais['saldo']>=0?'bg-primary':'bg-warning' ?>">
      <div class="info-box-content"><span class="info-box-text">Saldo Final</span>
        <span class="info-box-number"><?= moeda($dados['saldo_anterior'] + $totais['saldo']) ?></span></div>
    </div></div>
  </div>

<?php elseif ($tipo_rel === 'categoria'): ?>
  <table class="table table-bordered table-sm table-striped">
    <thead class="thead-dark">
      <tr><th>Categoria</th><th>Tipo</th><th>Lançamentos</th><th class="text-right">Total</th></tr>
    </thead>
    <tbody>
    <?php foreach ($linhas as $l): ?>
    <tr>
      <td><?= htmlspecialchars($l['categoria']) ?></td>
      <td><span class="badge badge-<?= $l['tipo']==='credito'?'success':'danger' ?>"><?= $l['tipo']==='credito'?'Crédito':'Débito' ?></span></td>
      <td><?= $l['qtd'] ?></td>
      <td class="text-right font-weight-bold"><?= moeda($l['total']) ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot class="thead-light">
      <tr>
        <th colspan="3">Total Créditos / Débitos</th>
        <th class="text-right"><?= moeda($totais['credito']) ?> / <?= moeda($totais['debito']) ?></th>
      </tr>
      <tr>
        <th colspan="3">Saldo</th>
        <th class="text-right <?= $totais['saldo']>=0?'text-success':'text-danger' ?>"><?= moeda($totais['saldo']) ?></th>
      </tr>
    </tfoot>
  </table>

<?php elseif ($tipo_rel === 'comparativo'): ?>
  <table class="table table-bordered table-sm table-striped">
    <thead class="thead-dark">
      <tr><th>Mês</th><th class="text-right">Créditos</th><th class="text-right">Débitos</th><th class="text-right">Saldo</th></tr>
    </thead>
    <tbody>
    <?php foreach ($linhas as $l): ?>
    <tr>
      <td><?= $l['mes_label'] ?></td>
      <td class="text-right text-success"><?= moeda($l['credito']) ?></td>
      <td class="text-right text-danger"><?= moeda($l['debito']) ?></td>
      <td class="text-right font-weight-bold <?= $l['saldo']>=0?'text-primary':'text-warning' ?>"><?= moeda($l['saldo']) ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot class="thead-light">
      <tr>
        <th>TOTAL</th>
        <th class="text-right text-success"><?= moeda($totais['credito']) ?></th>
        <th class="text-right text-danger"><?= moeda($totais['debito']) ?></th>
        <th class="text-right"><?= moeda($totais['saldo']) ?></th>
      </tr>
    </tfoot>
  </table>
<?php endif; ?>

</div><!-- #conteudo-relatorio -->
