<?php
defined('APP_NAME') or die('Acesso negado.');
$pageTitle = 'Dados da Empresa';
ob_start();
?>

<div class="row justify-content-center">
<div class="col-md-8">
<div class="card card-outline card-primary">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-building mr-2"></i>Informações da Empresa</h3>
  </div>
  <form method="post" action="<?= BASE_URL ?>/index.php?page=empresa&action=update">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <div class="card-body">

      <div class="form-row">
        <div class="form-group col-md-8">
          <label>Nome da Empresa *</label>
          <input type="text" name="nome" class="form-control"
                 value="<?= htmlspecialchars($empresa['nome']) ?>" required maxlength="150"
                 placeholder="Nome completo da empresa">
        </div>
        <div class="form-group col-md-4">
          <label>CNPJ</label>
          <input type="text" name="cnpj" class="form-control"
                 value="<?= htmlspecialchars($empresa['cnpj'] ?? '') ?>"
                 placeholder="00.000.000/0000-00" maxlength="20">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-4">
          <label><i class="fab fa-whatsapp text-success mr-1"></i>WhatsApp</label>
          <input type="text" name="whatsapp" class="form-control"
                 value="<?= htmlspecialchars($empresa['whatsapp'] ?? '') ?>"
                 placeholder="(00) 00000-0000" maxlength="20">
        </div>
        <div class="form-group col-md-4">
          <label><i class="fas fa-phone mr-1"></i>Telefone</label>
          <input type="text" name="telefone" class="form-control"
                 value="<?= htmlspecialchars($empresa['telefone'] ?? '') ?>"
                 placeholder="(00) 0000-0000" maxlength="20">
        </div>
        <div class="form-group col-md-4">
          <label><i class="fas fa-envelope mr-1"></i>E-mail</label>
          <input type="email" name="email" class="form-control"
                 value="<?= htmlspecialchars($empresa['email'] ?? '') ?>"
                 placeholder="contato@empresa.com" maxlength="150">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-8">
          <label><i class="fas fa-map-marker-alt mr-1"></i>Endereço</label>
          <input type="text" name="endereco" class="form-control"
                 value="<?= htmlspecialchars($empresa['endereco'] ?? '') ?>"
                 placeholder="Rua, número, bairro" maxlength="255">
        </div>
        <div class="form-group col-md-4">
          <label>Cidade</label>
          <input type="text" name="cidade" class="form-control"
                 value="<?= htmlspecialchars($empresa['cidade'] ?? '') ?>"
                 placeholder="Cidade - UF" maxlength="100">
        </div>
      </div>

      <div class="form-group">
        <label><i class="fas fa-image mr-1"></i>URL do Logo <small class="text-muted">(link de imagem)</small></label>
        <input type="url" name="logo_url" class="form-control"
               value="<?= htmlspecialchars($empresa['logo_url'] ?? '') ?>"
               placeholder="https://...">
      </div>

      <?php if (!empty($empresa['logo_url'])): ?>
      <div class="mb-3">
        <img src="<?= htmlspecialchars($empresa['logo_url']) ?>" alt="Logo"
             style="max-height:80px;border-radius:6px;border:1px solid var(--sc-border);padding:4px;">
      </div>
      <?php endif; ?>

    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-success">
        <i class="fas fa-save mr-1"></i>Salvar Dados
      </button>
    </div>
  </form>
</div>
</div>
</div>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layout.php'; ?>
