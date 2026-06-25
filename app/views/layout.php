<?php
defined('APP_NAME') or die('Acesso negado.');

$_saldoRapido = null;
try {
    $_db = Database::getInstance();
    $_saldoRapido = $_db->query("
        SELECT COALESCE(SUM(CASE WHEN tipo='credito' THEN valor ELSE -valor END),0) AS saldo
        FROM movimentacoes
    ")->fetchColumn();
} catch(Exception $e) {}

$_initials = strtoupper(substr($_SESSION['nome'] ?? 'U', 0, 1));
$_isAdmin  = isAdmin();
$_page     = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle ?? 'Painel') ?> — <?= APP_NAME ?></title>
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/siscont.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<!-- HEADER -->
<nav class="main-header navbar navbar-expand">
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars"></i>
      </a>
    </li>
  </ul>

  <div class="header-breadcrumb d-none d-sm-flex">
    <i class="fas fa-home" style="font-size:11px;"></i>
    <span class="sep">/</span>
    <?php if (isset($breadcrumb)): ?>
      <span><?= htmlspecialchars($breadcrumb) ?></span>
      <span class="sep">/</span>
    <?php endif; ?>
    <span class="current"><?= htmlspecialchars($pageTitle ?? '') ?></span>
  </div>

  <div class="header-right">
    <?php if ($_saldoRapido !== null): ?>
    <div class="header-saldo d-none d-md-flex">
      <span class="label">Saldo</span>
      <span class="value <?= $_saldoRapido < 0 ? 'negativo' : '' ?>">
        <?= moeda((float)$_saldoRapido) ?>
      </span>
    </div>
    <div class="header-divider d-none d-md-block"></div>
    <?php endif; ?>

    <div class="dropdown">
      <a href="#" class="header-user d-flex align-items-center text-decoration-none"
         data-toggle="dropdown">
        <div class="avatar"><?= $_initials ?></div>
        <div class="info d-none d-sm-block ml-2">
          <span class="name"><?= htmlspecialchars($_SESSION['nome'] ?? '') ?></span>
          <span class="role"><?= $_isAdmin ? 'Administrador' : 'Usuário' ?></span>
        </div>
        <i class="fas fa-chevron-down ml-2" style="font-size:10px;color:var(--sc-muted);"></i>
      </a>
      <div class="dropdown-menu dropdown-menu-right shadow-sm"
           style="min-width:200px;border:1px solid var(--sc-border);border-radius:8px;padding:6px;">
        <div style="padding:8px 14px 10px;border-bottom:1px solid var(--sc-border);margin-bottom:4px;">
          <div style="font-size:13px;font-weight:700;color:var(--sc-navy);"><?= htmlspecialchars($_SESSION['nome'] ?? '') ?></div>
          <div style="font-size:11px;color:var(--sc-muted);"><?= htmlspecialchars($_SESSION['email'] ?? '') ?></div>
        </div>
        <a class="dropdown-item" href="<?= BASE_URL ?>/index.php?page=logout"
           style="font-size:13px;color:var(--sc-red);border-radius:6px;padding:7px 12px;">
          <i class="fas fa-sign-out-alt mr-2"></i>Sair
        </a>
      </div>
    </div>

    <div class="header-divider d-none d-sm-block"></div>
    <a href="<?= BASE_URL ?>/index.php?page=logout" class="btn-logout d-none d-sm-flex">
      <i class="fas fa-sign-out-alt"></i><span>Sair</span>
    </a>
  </div>
</nav>

<!-- SIDEBAR -->
<aside class="main-sidebar elevation-0">
  <?php $_emp = getEmpresa(); ?>
  <a href="<?= BASE_URL ?>/index.php" class="brand-link text-decoration-none">
    <?php if(!empty($_emp['logo_url'])): ?>
    <img src="<?= htmlspecialchars($_emp['logo_url']) ?>" alt="Logo"
         style="height:32px;width:32px;object-fit:contain;border-radius:4px;margin-left:8px;flex-shrink:0;">
    <?php else: ?>
    <div class="brand-icon-wrap"><i class="fas fa-coins"></i></div>
    <?php endif; ?>
    <div>
      <span class="brand-text"><?= htmlspecialchars($_emp['nome'] ?: APP_NAME) ?></span>
      <span class="brand-tagline">Financeiro</span>
    </div>
  </a>

  <div class="sidebar">
    <div class="sidebar-user-panel">
      <div class="user-avatar"><i class="fas fa-user"></i></div>
      <div class="user-info">
        <span class="user-name"><?= htmlspecialchars($_SESSION['nome'] ?? '') ?></span>
        <span class="user-role <?= $_isAdmin ? 'admin' : 'user' ?>">
          <?= $_isAdmin ? 'Administrador' : 'Usuário' ?>
        </span>
      </div>
    </div>

    <nav class="mt-2 pb-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

        <li class="nav-header">Caixa</li>

        <li class="nav-item">
          <a href="<?= BASE_URL ?>/index.php?page=caixa"
             class="nav-link <?= $_page==='caixa'?'active':'' ?>">
            <div class="nav-icon" style="color:#fdcb6e;"><i class="fas fa-cash-register"></i></div>
            <p>Caixa</p>
            <?php if(CaixaController::caixaAberto()): ?>
            <span class="badge badge-success ml-auto">Aberto</span>
            <?php else: ?>
            <span class="badge badge-danger ml-auto">Fechado</span>
            <?php endif; ?>
          </a>
        </li>

        <li class="nav-header">Menu Principal</li>

        <li class="nav-item">
          <a href="<?= BASE_URL ?>/index.php?page=dashboard"
             class="nav-link <?= $_page==='dashboard'?'active':'' ?>">
            <div class="nav-icon nav-icon-dashboard"><i class="fas fa-tachometer-alt"></i></div>
            <p>Dashboard</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= BASE_URL ?>/index.php?page=movimentacoes"
             class="nav-link <?= $_page==='movimentacoes'?'active':'' ?>">
            <div class="nav-icon nav-icon-movs"><i class="fas fa-exchange-alt"></i></div>
            <p>Movimentações</p>
          </a>
        </li>

        <?php if ($_isAdmin): ?>
        <li class="nav-header">Configurações</li>

        <li class="nav-item">
          <a href="<?= BASE_URL ?>/index.php?page=categorias"
             class="nav-link <?= $_page==='categorias'?'active':'' ?>">
            <div class="nav-icon nav-icon-cats"><i class="fas fa-tags"></i></div>
            <p>Categorias</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= BASE_URL ?>/index.php?page=usuarios"
             class="nav-link <?= $_page==='usuarios'?'active':'' ?>">
            <div class="nav-icon nav-icon-users"><i class="fas fa-users"></i></div>
            <p>Usuários</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= BASE_URL ?>/index.php?page=empresa"
             class="nav-link <?= $_page==='empresa'?'active':'' ?>">
            <div class="nav-icon nav-icon-empresa"><i class="fas fa-building"></i></div>
            <p>Empresa</p>
          </a>
        </li>
        <?php endif; ?>

        <li class="nav-header">Análise</li>

        <li class="nav-item">
          <a href="<?= BASE_URL ?>/index.php?page=relatorios"
             class="nav-link <?= $_page==='relatorios'?'active':'' ?>">
            <div class="nav-icon nav-icon-relat"><i class="fas fa-chart-bar"></i></div>
            <p>Relatórios</p>
          </a>
        </li>

      </ul>
    </nav>

    <div class="sidebar-footer"><?= APP_NAME ?> v<?= APP_VERSION ?></div>
  </div>
</aside>

<!-- CONTEÚDO -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <?php $flash = getFlash(); if ($flash): ?>
      <div class="alert alert-<?= $flash['tipo'] ?> alert-dismissible fade show mt-3">
        <?php $ic=['success'=>'check-circle','danger'=>'times-circle','warning'=>'exclamation-triangle','info'=>'info-circle']; ?>
        <i class="fas fa-<?= $ic[$flash['tipo']]??'info-circle' ?> mr-2"></i>
        <?= htmlspecialchars($flash['msg']) ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
      </div>
      <?php endif; ?>
      <h1><?= htmlspecialchars($pageTitle ?? '') ?></h1>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <?= $content ?? '' ?>
    </div>
  </section>
</div>

<!-- FOOTER -->
<footer class="main-footer">
  <div class="footer-brand">
    <i class="fas fa-coins mr-1" style="color:var(--sc-accent);"></i><?= APP_NAME ?>
    Todos os Dereitos Reservados by <a href="" target="_blank">Antonio Guachalla | Tono Black | OffLink</a>
  </div>
  <div style="font-size:11.5px;color:var(--sc-muted);">
    <?= date('d/m/Y H:i') ?> &nbsp;|&nbsp;
    <strong><?= htmlspecialchars($_SESSION['nome'] ?? '') ?></strong>
  </div>
  <div class="footer-links">
    <a href="<?= BASE_URL ?>/index.php?page=dashboard">Dashboard</a>
    <a href="<?= BASE_URL ?>/index.php?page=relatorios">Relatórios</a>
    <?php if($_isAdmin): ?>
    <a href="<?= BASE_URL ?>/index.php?page=usuarios">Usuários</a>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>/index.php?page=logout" style="color:var(--sc-red);">Sair</a>
  </div>
</footer>

</div><!-- /.wrapper -->

<script src="<?= ASSETS_URL ?>/plugins/jquery/jquery.min.js"></script>
<script src="<?= ASSETS_URL ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= ASSETS_URL ?>/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= ASSETS_URL ?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= ASSETS_URL ?>/plugins/sweetalert2/sweetalert2.min.js"></script>
<script src="<?= ASSETS_URL ?>/dist/js/adminlte.min.js"></script>
<script src="<?= ASSETS_URL ?>/js/siscont.js"></script>
<script>
function confirmarDelete(href, msg) {
  if (confirm(msg || "Confirmar exclusao?")) {
    window.location.href = href;
  }
}
</script>
<?= $extraJs ?? '' ?>
</body>
</html>
