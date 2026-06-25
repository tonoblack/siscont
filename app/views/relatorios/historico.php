<?php
defined('APP_NAME') or die('Acesso negado.');
 $pageTitle = 'Histórico de Relatórios'; ob_start(); ?>

<div class="card card-outline card-secondary">
  <div class="card-header">
    <h3 class="card-title">Todas as Consultas Geradas</h3>
    <div class="card-tools">
      <a href="<?= BASE_URL ?>/index.php?page=relatorios" class="btn btn-sm btn-primary">
        <i class="fas fa-arrow-left"></i> Voltar
      </a>
    </div>
  </div>
  <div class="card-body p-0">
    <table id="tabHist" class="table table-striped table-sm">
      <thead class="thead-dark">
        <tr><th>#</th><th>Data/Hora</th><th>Tipo</th><th>Data Inicial</th><th>Data Final</th><th>Categoria</th><th>Usuário</th><th>Linhas</th></tr>
      </thead>
      <tbody>
      <?php foreach ($hist as $h):
        $f = json_decode($h['filtros'] ?? '{}', true);
      ?>
      <tr>
        <td><?= $h['id'] ?></td>
        <td><?= date('d/m/Y H:i', strtotime($h['gerado_em'])) ?></td>
        <td><?= ucfirst(str_replace('_pdf', ' (PDF)', $h['tipo'])) ?></td>
        <td><?= isset($f['data_ini']) ? dataBR($f['data_ini']) : '—' ?></td>
        <td><?= isset($f['data_fim']) ? dataBR($f['data_fim']) : '—' ?></td>
        <td><?= isset($f['cat_id']) && $f['cat_id'] ? $f['cat_id'] : 'Todas' ?></td>
        <td><?= htmlspecialchars($h['usuario_nome']) ?></td>
        <td><?= $h['total_linhas'] ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php $extraJs = '<script>
$(function(){
  $("#tabHist").DataTable({language:dtLang, order:[[1,"desc"]]});
});
</script>'; ?>
<?php require __DIR__ . '/../layout.php'; ?>
