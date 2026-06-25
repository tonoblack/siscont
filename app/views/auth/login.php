<?php defined('APP_NAME') or die('Acesso negado.'); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?> — Acesso</title>
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/siscont.css">
  <style>
    html, body { height: 100%; margin: 0; }
    .login-page {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #111d33 0%, #1a2a4a 55%, #1a3a5c 100%);
      position: relative;
      overflow: hidden;
    }
    /* Círculos decorativos de fundo */
    .login-page::before,
    .login-page::after {
      content: '';
      position: absolute;
      border-radius: 50%;
      background: rgba(0,184,148,0.06);
      pointer-events: none;
    }
    .login-page::before {
      width: 500px; height: 500px;
      bottom: -150px; right: -100px;
    }
    .login-page::after {
      width: 300px; height: 300px;
      top: -80px; left: -80px;
      background: rgba(9,132,227,0.06);
    }
  </style>
</head>
<body>
<div class="login-page">

  <div style="width:380px;position:relative;z-index:1;">
    <div class="login-card-wrap">

      <div class="login-top-bar"></div>

      <div class="login-logo-area">
        <div class="login-logo-icon">
          <i class="fas fa-coins"></i>
        </div>
        <h1><?= APP_NAME ?></h1>
        <p>Sistema de Controle Financeiro</p>
      </div>

      <div class="login-form-area">

        <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['tipo'] ?>" role="alert" style="margin-bottom:16px;">
          <i class="fas fa-<?= $flash['tipo']==='danger'?'times-circle':'info-circle' ?> mr-2"></i>
          <?= htmlspecialchars($flash['msg']) ?>
        </div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/index.php?page=login&action=login" autocomplete="off">

          <div class="form-group">
            <label for="email">E-mail</label>
            <div class="input-icon-wrap">
              <i class="fas fa-envelope field-icon"></i>
              <input type="email" id="email" name="email" class="form-control"
                     placeholder="seu@email.com" required autofocus autocomplete="username">
            </div>
          </div>

          <div class="form-group">
            <label for="senha">Senha</label>
            <div class="input-icon-wrap" style="position:relative;">
              <i class="fas fa-lock field-icon"></i>
              <input type="password" id="senha" name="senha" class="form-control"
                     placeholder="••••••••" required autocomplete="current-password"
                     style="padding-right:44px!important;">
              <button type="button" id="toggleSenha"
                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--sc-muted);cursor:pointer;padding:0;">
                <i class="fas fa-eye" id="eyeIcon"></i>
              </button>
            </div>
          </div>

          <button type="submit" class="btn-login">
            <i class="fas fa-sign-in-alt mr-2"></i>Entrar no Sistema
          </button>

        </form>

        <div class="login-footer-note">
          <i class="fas fa-shield-alt mr-1"></i>
          Acesso restrito. Apenas usuários autorizados.
        </div>

      </div>
    </div>

    <!-- Versão abaixo do card -->
    <div style="text-align:center;margin-top:16px;font-size:11px;color:rgba(255,255,255,0.3);">
      <?= APP_NAME ?> v<?= APP_VERSION ?>
     <p> Todos os Dereitos Reservados By Antonio Guachalla</p>
     <p> <a href="https://offlink.com.br/jagm/" target="_blank"> Tono Black | OffLink </a></p>
     
    </div>

  </div>

</div>

<script src="<?= ASSETS_URL ?>/plugins/jquery/jquery.min.js"></script>
<script src="<?= ASSETS_URL ?>/dist/js/adminlte.min.js"></script>
<script>
  document.getElementById('toggleSenha').addEventListener('click', function(){
    var inp  = document.getElementById('senha');
    var icon = document.getElementById('eyeIcon');
    if(inp.type === 'password'){
      inp.type = 'text';
      icon.classList.replace('fa-eye','fa-eye-slash');
    } else {
      inp.type = 'password';
      icon.classList.replace('fa-eye-slash','fa-eye');
    }
  });
</script>
</body>
</html>
