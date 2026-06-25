<?php
defined('APP_NAME') or die('Acesso negado.');
$pageTitle = 'Categorias';
ob_start();
?>

<div class="row">
<div class="col-md-8">
<div class="card card-outline card-primary">
  <div class="card-header"><h3 class="card-title">Categorias Cadastradas</h3></div>
  <div class="card-body p-0">
    <table id="tabCats" class="table table-hover table-striped">
      <thead class="thead-light">
        <tr><th>#</th><th>Nome</th><th>Status</th><th>Cadastrado em</th><th>Acoes</th></tr>
      </thead>
      <tbody>
      <?php foreach ($cats as $c): ?>
      <?php
        $del_url = BASE_URL.'/index.php?page=categorias&action=delete&id='.$c['id'].'&csrf_token='.csrf_token();
        $del_msg = 'Excluir a categoria ' . addslashes($c['nome']) . '?';
      ?>
      <tr>
        <td><?= $c['id'] ?></td>
        <td><strong><?= htmlspecialchars($c['nome']) ?></strong></td>
        <td>
          <span class="badge badge-<?= $c['ativo'] ? 'success' : 'secondary' ?>">
            <?= $c['ativo'] ? 'Ativa' : 'Inativa' ?>
          </span>
        </td>
        <td><?= dataBR($c['criado_em']) ?></td>
        <td>
          <button type="button" class="btn btn-xs btn-warning btn-editar-cat"
                  data-id="<?= $c['id'] ?>"
                  data-nome="<?= htmlspecialchars($c['nome']) ?>"
                  data-ativo="<?= $c['ativo'] ?>">
            <i class="fas fa-edit"></i> Editar
          </button>
          <button type="button" class="btn btn-xs btn-danger"
                  onclick="confirmarDelete('<?= $del_url ?>','<?= $del_msg ?>')">
            <i class="fas fa-trash"></i>
          </button>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($cats)): ?>
      <tr class="table-empty"><td colspan="5">Nenhuma categoria cadastrada ainda.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</div>

<div class="col-md-4">
<div class="card card-outline card-success">
  <div class="card-header"><h3 class="card-title">Nova Categoria</h3></div>
  <form method="post" action="<?= BASE_URL ?>/index.php?page=categorias&action=store">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <div class="card-body">
      <div class="form-group">
        <label>Nome *</label>
        <input type="text" name="nome" class="form-control" required maxlength="100"
               placeholder="Ex: Vendas, Aluguel...">
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-success btn-block">
        <i class="fas fa-plus"></i> Criar Categoria
      </button>
    </div>
  </form>
</div>
</div>
</div>

<!-- Modal editar -->
<div class="modal fade" id="modalEditCat">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Categoria</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span style="color:#fff;">&times;</span>
        </button>
      </div>
      <form method="post" action="<?= BASE_URL ?>/index.php?page=categorias&action=update">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <input type="hidden" name="id" id="editCatId">
        <div class="modal-body">
          <div class="form-group">
            <label>Nome *</label>
            <input type="text" name="nome" id="editCatNome" class="form-control" required maxlength="100">
          </div>
          <div class="custom-control custom-switch mt-2">
            <input type="checkbox" name="ativo" id="editCatAtivo" class="custom-control-input" value="1">
            <label class="custom-control-label" for="editCatAtivo"
                   style="text-transform:none;font-size:13px;font-weight:500;">
              Categoria ativa
            </label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-warning">
            <i class="fas fa-save"></i> Salvar
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php $extraJs = '<script>
$(function(){
  $("#tabCats").DataTable({language:dtLang, order:[[0,"desc"]]});
  $(document).on("click",".btn-editar-cat",function(){
    var d=$(this).data();
    $("#editCatId").val(d.id);
    $("#editCatNome").val(d.nome);
    $("#editCatAtivo").prop("checked",d.ativo==1);
    $("#modalEditCat").modal("show");
  });
});
</script>'; ?>
<?php require __DIR__ . '/../layout.php'; ?>
