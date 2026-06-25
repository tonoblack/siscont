<?php
defined('APP_NAME') or die('Acesso negado.');
$pageTitle = 'Controle de Caixa';
ob_start();
?>

<div class="row">

<!-- Painel principal -->
<div class="col-md-7">

  <?php if ($caixa): ?>
  <!-- Caixa aberto -->
  <div class="card card-outline card-success">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-lock-open mr-2 text-success"></i>Caixa Aberto</h3>
    </div>
    <div class="card-body">
      <div class="row text-center mb-3">
        <div class="col-6">
          <div style="font-size:11px;text-transform:uppercase;color:var(--sc-muted);">Saldo Inicial</div>
          <div style="font-size:22px;font-weight:800;color:var(--sc-accent);"><?= moeda($caixa['saldo_inicial']) ?></div>
        </div>
        <div class="col-6">
          <div style="font-size:11px;text-transform:uppercase;color:var(--sc-muted);">Aberto em</div>
          <div style="font-size:16px;font-weight:700;color:var(--sc-navy);"><?= date('d/m/Y H:i', strtotime($caixa['aberto_em'])) ?></div>
        </div>
      </div>
      <hr>
      <?php if (isAdmin()): ?>
      <form method="post" action="<?= BASE_URL ?>/index.php?page=caixa&action=fechar"
            onsubmit="return confirm('Confirmar fechamento do caixa? Esta ação vai gerar o resumo do período.')">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <p class="text-muted" style="font-size:13px;">
          <i class="fas fa-info-circle mr-1"></i>
          O fechamento é opcional. Você pode fechar o caixa para gerar um resumo do período e abrir um novo depois.
        </p>
        <button type="submit" class="btn btn-warning btn-block">
          <i class="fas fa-lock mr-1"></i>Fechar Caixa e Gerar Resumo
        </button>
      </form>
      <?php endif; ?>
    </div>
  </div>
  <?php else: ?>
  <!-- Abertura de caixa -->
  <div class="card card-outline card-primary">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-cash-register mr-2"></i>Abertura de Caixa</h3>
    </div>
    <div class="card-body">
      <div class="alert alert-info">
        <i class="fas fa-info-circle mr-2"></i>
        Nenhum caixa aberto. Para utilizar o sistema, informe o saldo inicial e abra o caixa.
      </div>
      <form method="post" action="<?= BASE_URL ?>/index.php?page=caixa&action=abrir">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <div class="form-group">
          <label>Saldo Inicial (R$)</label>
          <input type="text" name="saldo_inicial" id="saldoInicial" class="form-control form-control-lg"
                 placeholder="0,00 (pode ser negativo)" required>
          <small class="text-muted">Informe 0,00 se não houver saldo inicial.</small>
        </div>
        <button type="submit" class="btn btn-success btn-lg btn-block">
          <i class="fas fa-lock-open mr-2"></i>Abrir Caixa
        </button>
      </form>
    </div>
  </div>
  <?php endif; ?>

  <?php if (isAdmin() && ($_SESSION['usuario_id'] ?? 0) === 1): ?>
  <!-- Reset do sistema -->
  <div class="card card-outline card-danger mt-3">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-exclamation-triangle mr-2 text-danger"></i>Zona de Perigo — Reset do Sistema</h3>
    </div>
    <div class="card-body">
      <p class="text-danger font-weight-bold">Esta ação é irreversível! Serão apagados:</p>
      <ul style="font-size:13px;">
        <li>Todas as movimentações</li>
        <li>Todas as categorias</li>
        <li>Saldo inicial e histórico do caixa</li>
        <li>Histórico de relatórios</li>
      </ul>
      <p class="text-muted" style="font-size:12px;"><strong>Usuários e dados da empresa serão mantidos.</strong></p>
      <form method="post" action="<?= BASE_URL ?>/index.php?page=caixa&action=reset">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <div class="form-group">
          <label>Digite <strong>RESETAR</strong> para confirmar</label>
          <input type="text" name="confirma" class="form-control" placeholder="RESETAR" autocomplete="off">
        </div>
        <button type="submit" class="btn btn-danger btn-block">
          <i class="fas fa-trash mr-1"></i>Resetar Sistema
        </button>
      </form>
    </div>
  </div>
  <?php endif; ?>

</div>

<!-- Histórico de caixas -->
<div class="col-md-5">
  <div class="card card-outline card-secondary">
    <div class="card-header"><h3 class="card-title">Histórico de Caixas</h3></div>
    <div class="card-body p-0">
      <table class="table table-sm table-striped mb-0">
        <thead><tr><th>Abertura</th><th>Saldo Ini.</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($historico as $h): ?>
        <tr>
          <td><small><?= date('d/m/Y', strtotime($h['aberto_em'])) ?></small></td>
          <td><small><?= moeda($h['saldo_inicial']) ?></small></td>
          <td>
            <span class="badge badge-<?= $h['status']==='aberto'?'success':'secondary' ?>">
              <?= $h['status']==='aberto'?'Aberto':'Fechado' ?>
            </span>
          </td>
          <td>
            <?php
            $fech = (new CaixaController())->getFechamentoByCaixa($h['id']);
            if ($fech):
            ?>
            <a href="<?= BASE_URL ?>/index.php?page=caixa&action=imprimir&id=<?= $fech['id'] ?>"
               target="_blank" class="btn btn-xs btn-info">
              <i class="fas fa-print"></i>
            </a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($historico)): ?>
        <tr><td colspan="4" class="text-center text-muted py-3">Nenhum caixa registrado.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</div>

<?php $content = ob_get_clean(); ?>
<?php $extraJs = '<script>
$(function(){
  $("#saldoInicial").on("input", function(){
    var raw = this.value;
    var neg = raw.indexOf("-") === 0;
    var v = raw.replace(/[^0-9]/g,"");
    if(!v){ this.value = neg ? "-" : ""; return; }
    v = (parseInt(v)/100).toFixed(2);
    v = v.replace(".",",").replace(/\B(?=(\d{3})+(?!\d))/g,".");
    this.value = (neg ? "-" : "") + v;
  });
});
</script>'; ?>
<?php require __DIR__ . '/../layout.php'; ?>
