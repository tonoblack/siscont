<?php
defined('APP_NAME') or die('Acesso negado.');
 $pageTitle = 'Relatórios'; ob_start(); ?>

<!-- Formulário de geração -->
<div class="card card-outline card-primary">
  <div class="card-header"><h3 class="card-title">Gerar Relatório</h3></div>
  <div class="card-body">
    <form id="formRelatorio">
      <div class="form-row">
        <div class="form-group col-md-3">
          <label>Tipo de Relatório</label>
          <select name="tipo" id="tipoRel" class="form-control">
            <option value="extrato">Extrato (Lançamentos)</option>
            <option value="saldo">Saldo do Período</option>
            <option value="categoria">Por Categoria</option>
            <option value="comparativo">Comparativo Mensal</option>
          </select>
        </div>
        <div class="form-group col-md-2">
          <label>Data Inicial</label>
          <input type="date" name="data_ini" id="dataIni" class="form-control" value="<?= date('Y-m-01') ?>">
        </div>
        <div class="form-group col-md-2">
          <label>Data Final</label>
          <input type="date" name="data_fim" id="dataFim" class="form-control" value="<?= date('Y-m-d') ?>">
        </div>
        <div class="form-group col-md-3" id="grupoCat">
          <label>Categoria <small class="text-muted">(opcional)</small></label>
          <select name="cat_id" id="catId" class="form-control">
            <option value="">Todas</option>
            <?php foreach ($cats as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group col-md-2 d-flex align-items-end">
          <div class="w-100">
            <button type="button" id="btnGerar" class="btn btn-primary btn-block">
              <i class="fas fa-search"></i> Gerar
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Resultado -->
<div id="resultado" class="d-none">
  <div class="card card-outline card-success">
    <div class="card-header">
      <h3 class="card-title" id="tituloResultado">Resultado</h3>
      <div class="card-tools">
        <a id="btnPdf" href="#" target="_blank" class="btn btn-sm btn-danger">
          <i class="fas fa-file-pdf"></i> Exportar PDF
        </a>
      </div>
    </div>
    <div class="card-body" id="corpoResultado">
      <div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i></div>
    </div>
  </div>
</div>

<!-- Histórico -->
<div class="card card-outline card-secondary">
  <div class="card-header">
    <h3 class="card-title">Histórico de Consultas</h3>
    <div class="card-tools">
      <a href="<?= BASE_URL ?>/index.php?page=relatorios&action=historico_page" class="btn btn-sm btn-secondary">
        Ver tudo
      </a>
    </div>
  </div>
  <div class="card-body p-0">
    <table class="table table-sm table-striped">
      <thead><tr><th>Data</th><th>Tipo</th><th>Período</th><th>Usuário</th><th>Linhas</th></tr></thead>
      <tbody>
      <?php foreach ($hist as $h):
        $f = json_decode($h['filtros'] ?? '{}', true);
      ?>
      <tr>
        <td><?= date('d/m/Y H:i', strtotime($h['gerado_em'])) ?></td>
        <td><?= ucfirst(str_replace('_pdf','',$h['tipo'])) ?></td>
        <td><?= isset($f['data_ini'])?dataBR($f['data_ini']):'—' ?> a <?= isset($f['data_fim'])?dataBR($f['data_fim']):'—' ?></td>
        <td><?= htmlspecialchars($h['usuario_nome']) ?></td>
        <td><?= $h['total_linhas'] ?></td>
      </tr>
      <?php endforeach; ?>
      <?php if(empty($hist)): ?>
      <tr><td colspan="5" class="text-center text-muted">Nenhuma consulta ainda.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php $extraJs = <<<'JSBLOCK'
<script>
$(function(){
  var tiposLabel = {
    extrato:'Extrato de Lançamentos',
    saldo:'Saldo do Período',
    categoria:'Por Categoria',
    comparativo:'Comparativo Mensal'
  };

  // Esconde filtro de categoria no comparativo
  $('#tipoRel').on('change', function(){
    $('#grupoCat').toggle(this.value !== 'comparativo');
  });

  $('#btnGerar').on('click', function(){
    var tipo    = $('#tipoRel').val();
    var dataIni = $('#dataIni').val();
    var dataFim = $('#dataFim').val();
    var catId   = $('#catId').val();

    var url = BASE_URL + '/index.php?page=relatorios&action=gerar&tipo='+tipo+'&data_ini='+dataIni+'&data_fim='+dataFim+'&cat_id='+catId;
    var pdfUrl = BASE_URL + '/index.php?page=relatorios&action=pdf&tipo='+tipo+'&data_ini='+dataIni+'&data_fim='+dataFim+'&cat_id='+catId;

    $('#tituloResultado').text(tiposLabel[tipo]);
    $('#btnPdf').attr('href', pdfUrl);
    $('#corpoResultado').html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');
    $('#resultado').removeClass('d-none');

    // Carrega resultado HTML puro
    $.get(url, function(html){
      if(html && html.trim()) {
        $('#corpoResultado').html(html);
      } else {
        $('#corpoResultado').html('<div class="alert alert-warning">Nenhum dado encontrado.</div>');
      }
    }).fail(function(){
      $('#corpoResultado').html('<div class="alert alert-danger">Erro ao carregar relatório.</div>');
    });
  });
});
</script>
JSBLOCK; ?>
<?php require __DIR__ . '/../layout.php'; ?>
