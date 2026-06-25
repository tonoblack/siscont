<?php
defined('APP_NAME') or die('Acesso negado.');
$pageTitle = 'Usuarios';
ob_start();
?>

<div class="row">
<div class="col-md-8">
<div class="card card-outline card-primary">
  <div class="card-header"><h3 class="card-title">Usuarios Cadastrados</h3></div>
  <div class="card-body p-0">
    <table id="tabUsers" class="table table-hover table-striped">
      <thead class="thead-light">
        <tr><th>#</th><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Status</th><th>Desde</th><th>Acoes</th></tr>
      </thead>
      <tbody>
      <?php foreach ($users as $u): ?>
      <?php
        $del_url = BASE_URL.'/index.php?page=usuarios&action=delete&id='.$u['id'].'&csrf_token='.csrf_token();
        $del_msg = 'Excluir usuario ' . addslashes($u['nome']) . '?';
      ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['nome']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><span class="badge badge-<?= $u['perfil']==='admin'?'danger':'info' ?>"><?= ucfirst($u['perfil']) ?></span></td>
        <td><span class="badge badge-<?= $u['ativo']?'success':'secondary' ?>"><?= $u['ativo']?'Ativo':'Inativo' ?></span></td>
        <td><?= dataBR($u['criado_em']) ?></td>
        <td>
          <button type="button" class="btn btn-xs btn-warning btn-editar-user"
            data-id="<?= $u['id'] ?>"
            data-nome="<?= htmlspecialchars($u['nome']) ?>"
            data-email="<?= htmlspecialchars($u['email']) ?>"
            data-perfil="<?= $u['perfil'] ?>"
            data-ativo="<?= $u['ativo'] ?>">
            <i class="fas fa-edit"></i>
          </button>
          <?php if ($u['id'] !== 1): ?>
          <button type="button" class="btn btn-xs btn-danger"
                  onclick="confirmarDelete('<?= $del_url ?>','<?= $del_msg ?>')">
            <i class="fas fa-trash"></i>
          </button>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</div>

<div class="col-md-4">
<div class="card card-outline card-success">
  <div class="card-header"><h3 class="card-title">Novo Usuario</h3></div>
  <form method="post" action="<?= BASE_URL ?>/index.php?page=usuarios&action=store">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <div class="card-body">
      <div class="form-group">
        <label>Nome *</label>
        <input type="text" name="nome" class="form-control" required maxlength="100">
      </div>
      <div class="form-group">
        <label>E-mail *</label>
        <input type="email" name="email" class="form-control" required maxlength="150">
      </div>
      <div class="form-group">
        <label>Senha *</label>
        <input type="password" name="senha" class="form-control" required minlength="6">
      </div>
      <div class="form-group">
        <label>Perfil *</label>
        <select name="perfil" class="form-control" required>
          <option value="usuario">Usuario</option>
          <option value="admin">Admin</option>
        </select>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-success btn-block"><i class="fas fa-user-plus"></i> Criar</button>
    </div>
  </form>
</div>
</div>
</div>

<!-- Modal editar -->
<div class="modal fade" id="modalEditUser">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Usuario</h5>
        <button type="button" class="close" data-dismiss="modal"><span style="color:#fff;">&times;</span></button>
      </div>
      <form method="post" action="<?= BASE_URL ?>/index.php?page=usuarios&action=update">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <input type="hidden" name="id" id="editUserId">
        <div class="modal-body">
          <div class="form-group"><label>Nome</label>
            <input type="text" name="nome" id="editUserNome" class="form-control" required>
          </div>
          <div class="form-group"><label>E-mail</label>
            <input type="email" name="email" id="editUserEmail" class="form-control" required>
          </div>
          <div class="form-group"><label>Nova Senha <small class="text-muted">(deixe em branco para manter)</small></label>
            <input type="password" name="senha" class="form-control" minlength="6">
          </div>
          <div class="form-group"><label>Perfil</label>
            <select name="perfil" id="editUserPerfil" class="form-control">
              <option value="usuario">Usuario</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <div class="custom-control custom-checkbox">
            <input type="checkbox" name="ativo" id="editUserAtivo" class="custom-control-input" value="1">
            <label class="custom-control-label" for="editUserAtivo">Ativo</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-warning">Atualizar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php $extraJs = '<script>
$(function(){
  $("#tabUsers").DataTable({language:dtLang, order:[[0,"desc"]]});
  $(document).on("click",".btn-editar-user",function(){
    var d=$(this).data();
    $("#editUserId").val(d.id);
    $("#editUserNome").val(d.nome);
    $("#editUserEmail").val(d.email);
    $("#editUserPerfil").val(d.perfil);
    $("#editUserAtivo").prop("checked",d.ativo==1);
    $("#modalEditUser").modal("show");
  });
});
</script>'; ?>
<?php require __DIR__ . '/../layout.php'; ?>
