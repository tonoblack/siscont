<?php
defined('APP_NAME') or die('Acesso negado.');

// ============================================================
// app/controllers/AuthController.php
// ============================================================

class AuthController {

    public function index(): void {
        if (isset($_SESSION['usuario_id'])) redirect('dashboard');
        $flash = getFlash();
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->index(); return; }

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if (empty($email) || empty($senha)) {
            flash('Preencha e-mail e senha.', 'danger');
            redirect('login');
        }

        $db   = Database::getInstance();
        $stmt = $db->prepare("SELECT id, nome, email, senha, perfil, ativo FROM usuarios WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($senha, $user['senha'])) {
            flash('E-mail ou senha incorretos.', 'danger');
            redirect('login');
        }

        if (!$user['ativo']) {
            flash('Usuário inativo. Contate o administrador.', 'warning');
            redirect('login');
        }

        $_SESSION['usuario_id']    = $user['id'];
        $_SESSION['nome']          = $user['nome'];
        $_SESSION['email']         = $user['email'];
        $_SESSION['perfil']        = $user['perfil'];
        $_SESSION['last_activity'] = time();

        redirect('dashboard');
    }

    public function logout(): void {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    }
}
