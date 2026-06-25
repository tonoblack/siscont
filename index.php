<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/Database.php';

session_name(SESSION_NAME);
session_start();

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
    session_unset(); session_destroy(); session_start();
}
if (isset($_SESSION['usuario_id'])) {
    $_SESSION['last_activity'] = time();
}

spl_autoload_register(function ($class) {
    $file = __DIR__ . '/app/controllers/' . $class . '.php';
    if (file_exists($file)) require_once $file;
});

require_once __DIR__ . '/app/helpers.php';

$page   = $_GET['page']   ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

$rotasPublicas = ['login'];

if (!isset($_SESSION['usuario_id']) && !in_array($page, $rotasPublicas)) {
    redirect('login');
}

// Verifica caixa aberto para páginas que precisam
$paginasLivres = ['login','logout','caixa','empresa','usuarios'];
if (isset($_SESSION['usuario_id']) && !in_array($page, $paginasLivres)) {
    require_once __DIR__ . '/app/controllers/CaixaController.php';
    if (!CaixaController::caixaAberto()) {
        flash('Por favor, abra o caixa antes de continuar.', 'warning');
        redirect('caixa');
    }
}

switch ($page) {
    case 'login':          (new AuthController())->$action();           break;
    case 'dashboard':      (new DashboardController())->$action();      break;
    case 'movimentacoes':  (new MovimentacoesController())->$action();  break;
    case 'categorias':     (new CategoriasController())->$action();     break;
    case 'categorias_ajax':(new CategoriasController())->criarAjax();  break;
    case 'usuarios':       apenasAdmin(); (new UsuariosController())->$action(); break;
    case 'empresa':        (new EmpresaController())->$action();        break;
    case 'caixa':          (new CaixaController())->$action();          break;
    case 'relatorios':     (new RelatoriosController())->$action();     break;
    case 'logout':         (new AuthController())->logout();            break;
    default:               (new DashboardController())->index();
}
