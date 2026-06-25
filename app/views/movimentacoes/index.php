<?php
defined('APP_NAME') or die('Acesso negado.');
$pageTitle = 'Movimentações';
ob_start();
?>

<div class="card card-outline card-primary">
  <div class="card-header">
    <h3 class="card-title">Listagem de Movimentações</h3>
    <div class="card-tools">
      <a href="<?= BASE_URL ?>/index.php?page=movimentacoes&action=create" class="btn btn-success btn-sm">
        <i class="fas fa-plus"></i> Nova Movimentação
      </a>
    </div>
  </div>

  <!-- Filtros -->
  <div class="card-body border-bottom pb-3">
    <form method="get" action="<?= BASE_URL ?>/index.php" class="form-inline flex-wrap" style="gap:8px;">
      <input type="hidden" name="page" value="movimentacoes">

      <select name="tipo" class="form-control form-control-sm">
        <option value="">Todos os tipos</option>
        <option value="credito" <?= ($filtros['tipo']==='credito')?'selected':'' ?>>Crédito</option>
        <option value="debito"  <?= ($filtros['tipo']==='debito') ?'selected':'' ?>>Débito</option>
      </select>

      <select name="categoria_id" class="form-control form-control-sm">
        <option value="">Todas categorias</option>
        <?php foreach ($cats as $cat): ?>
        <option value="<?= $cat['id'] ?>" <?= $filtros['categoria_id']==$cat['id']?'selected':'' ?>>
          <?= htmlspecialchars($cat['nome']) ?>
        </option>
        <?php endforeach; ?>
      </select>

      <input type="date" name="data_ini" value="<?= $filtros['data_ini'] ?>" class="form-control form-control-sm">
      <input type="date" name="data_fim" value="<?= $filtros['data_fim'] ?>" class="form-control form-control-sm">
      <input type="text" name="busca" value="<?= htmlspecialchars($filtros['busca']) ?>"
             class="form-control form-control-sm" placeholder="Buscar descrição...">

      <button type="submit" class="btn btn-primary btn-sm">
        <i class="fas fa-search"></i> Filtrar
      </button>
      <a href="<?= BASE_URL ?>/index.php?page=movimentacoes" class="btn btn-secondary btn-sm">
        <i class="fas fa-times"></i> Limpar
      </a>
    </form>
  </div>

  <!-- Tabela -->
  <div class="card-body p-0">
    <table id="tabMovs" class="table table-sm mb-0">
      <thead class="thead-light">
        <tr>
          <th style="width:95px;">Data</th>
          <th>Categoria</th>
          <th>Descrição</th>
          <th style="width:120px;" class="text-success">Crédito</th>
          <th style="width:120px;" class="text-danger">Débito</th>
          <th style="width:120px;">Saldo</th>
          <th style="width:90px;">Usuário</th>
          <?php if(isAdmin()): ?><th style="width:80px;">Ações</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
      <?php
      // Calcular saldo acumulado eficientemente
      $db = Database::getInstance();
      $todos = $db->query("SELECT id, tipo, valor FROM movimentacoes ORDER BY id ASC")->fetchAll();
      $saldos = [];
      $acc = 0;
      foreach ($todos as $t) {
          $acc += $t['tipo'] === 'credito' ? (float)$t['valor'] : -(float)$t['valor'];
          $saldos[$t['id']] = $acc;
      }
      ?>
      <?php foreach ($movs as $m): ?>
      <?php
        $cred  = $m['tipo'] === 'credito';
        $saldo = $saldos[$m['id']] ?? 0;
        $del_url = BASE_URL.'/index.php?page=movimentacoes&action=delete&id='.$m['id'].'&csrf_token='.csrf_token();
      ?>
      <tr class="<?= $cred ? 'row-credito' : 'row-debito' ?>">
        <td><small><?= dataBR($m['data_mov']) ?></small></td>
        <td><span class="badge-cat"><?= htmlspecialchars($m['categoria']) ?></span></td>
        <td><?= htmlspecialchars($m['descricao']) ?></td>
        <td class="font-weight-bold text-success">
          <?= $cred ? 'R$ '.number_format($m['valor'],2,',','.') : '' ?>
        </td>
        <td class="font-weight-bold text-danger">
          <?= !$cred ? 'R$ '.number_format($m['valor'],2,',','.') : '' ?>
        </td>
        <td style="font-size:12px;">
          <span style="display:block;font-size:9px;opacity:0.5;line-height:1;">saldo</span>
          <span class="font-weight-bold <?= $saldo >= 0 ? 'text-primary' : 'text-danger' ?>">
            R$ <?= number_format(abs($saldo),2,',','.') ?>
            <?= $saldo < 0 ? '<small>(neg)</small>' : '' ?>
          </span>
        </td>
        <td><small class="text-muted"><?= htmlspecialchars($m['usuario_nome']) ?></small></td>
        <?php if(isAdmin()): ?>
        <td>
          <a href="<?= BASE_URL ?>/index.php?page=movimentacoes&action=edit&id=<?= $m['id'] ?>"
             class="btn btn-xs btn-warning mr-1">
            <i class="fas fa-edit"></i>
          </a>
          <button type="button" class="btn btn-xs btn-danger"
                  onclick="confirmarDelete('<?= $del_url ?>','Excluir esta movimentação?')">
            <i class="fas fa-trash"></i>
          </button>
        </td>
        <?php endif; ?>
      </tr>
      <?php endforeach; ?>
      <?php if(empty($movs)): ?>
      <tr><td colspan="8" class="text-center text-muted py-4">Nenhuma movimentação encontrada.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php $extraJs = '<script>
$(function(){
  $("#tabMovs").DataTable({
    language: dtLang,
    order: [],
    pageLength: 20,
    columnDefs: [{ orderable: false, targets: "_all" }]
  });
});
</script>'; ?>
<?php require __DIR__ . '/../layout.php'; ?>
