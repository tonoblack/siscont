<?php
defined('APP_NAME') or die('Acesso negado.');
$editando  = isset($mov);
$pageTitle = $editando ? 'Editar Movimentação' : 'Nova Movimentação';
$action    = $editando ? 'update' : 'store';
ob_start();
?>

<div class="row justify-content-center">
<div class="col-md-8">
<div class="card card-outline card-<?= $editando ? 'warning' : 'success' ?>">
  <div class="card-header">
    <h3 class="card-title"><?= $pageTitle ?></h3>
  </div>
  <form method="post" action="<?= BASE_URL ?>/index.php?page=movimentacoes&action=<?= $action ?>">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <?php if ($editando): ?>
    <input type="hidden" name="id" value="<?= $mov['id'] ?>">
    <?php endif; ?>

    <div class="card-body">

      <!-- Tipo: Crédito / Débito -->
      <div class="form-group">
        <label>Tipo *</label>
        <div class="d-flex gap-2">
          <div class="custom-control custom-radio mr-4">
            <input class="custom-control-input" type="radio" name="tipo" id="tipo_credito"
                   value="credito" <?= (!$editando || $mov['tipo']==='credito') ? 'checked' : '' ?> required>
            <label class="custom-control-label" for="tipo_credito"
                   style="text-transform:none;font-size:14px;font-weight:600;color:#00997c;">
              <i class="fas fa-arrow-up mr-1"></i> Crédito (Entrada)
            </label>
          </div>
          <div class="custom-control custom-radio">
            <input class="custom-control-input" type="radio" name="tipo" id="tipo_debito"
                   value="debito" <?= ($editando && $mov['tipo']==='debito') ? 'checked' : '' ?> required>
            <label class="custom-control-label" for="tipo_debito"
                   style="text-transform:none;font-size:14px;font-weight:600;color:#d63031;">
              <i class="fas fa-arrow-down mr-1"></i> Débito (Saída)
            </label>
          </div>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-8">
          <label>Descrição *</label>
          <input type="text" name="descricao" class="form-control"
                 value="<?= htmlspecialchars($mov['descricao'] ?? '') ?>"
                 placeholder="Ex: Pagamento fornecedor" required maxlength="255">
        </div>
        <div class="form-group col-md-4">
          <label>Data *</label>
          <input type="date" name="data_mov" class="form-control"
                 value="<?= $mov['data_mov'] ?? date('Y-m-d') ?>" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-4">
          <label>Valor (R$) *</label>
          <input type="text" name="valor" id="valorInput" class="form-control money"
                 value="<?= isset($mov['valor']) ? number_format($mov['valor'], 2, ',', '.') : '' ?>"
                 placeholder="0,00" required>
        </div>
        <div class="form-group col-md-8">
          <label>Categoria *</label>
          <select name="categoria_id" class="form-control" required>
            <option value="">— Selecione —</option>
            <?php foreach ($cats as $c): ?>
            <option value="<?= $c['id'] ?>"
                    <?= ($editando && $mov['categoria_id'] == $c['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['nome']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label>Observação</label>
        <textarea name="observacao" class="form-control" rows="2"
                  placeholder="Informações adicionais..."><?= htmlspecialchars($mov['observacao'] ?? '') ?></textarea>
      </div>

    </div>
    <div class="card-footer d-flex">
      <button type="submit" class="btn btn-<?= $editando ? 'warning' : 'success' ?>">
        <i class="fas fa-save mr-1"></i><?= $editando ? 'Atualizar' : 'Registrar' ?>
      </button>
      <a href="<?= BASE_URL ?>/index.php?page=movimentacoes" class="btn btn-secondary ml-2">
        <i class="fas fa-times mr-1"></i>Cancelar
      </a>
    </div>
  </form>
</div>
</div>
</div>

<?php $content = ob_get_clean(); ?>
<?php $extraJs = <<<'JS'
<script>
$(function(){
  $("#valorInput").on("input", function(){
    var v = this.value.replace(/\D/g,"");
    if(!v){ this.value=""; return; }
    v = (parseInt(v)/100).toFixed(2);
    this.value = v.replace(".",",").replace(/\B(?=(\d{3})+(?!\d))/g,".");
  });
});
</script>
JS; ?>
<?php require __DIR__ . '/../layout.php'; ?>
