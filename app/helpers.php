<?php
defined('APP_NAME') or die('Acesso negado.');

// ============================================================
// app/helpers.php
// ============================================================

function redirect(string $page, string $action = 'index', array $extra = []): void {
    $params = array_merge(['page' => $page, 'action' => $action], $extra);
    $qs = http_build_query($params);
    header("Location: " . BASE_URL . "/index.php?$qs");
    exit;
}

function jsonResponse(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function apenasAdmin(): void {
    if (($_SESSION['perfil'] ?? '') !== 'admin') {
        redirect('dashboard');
    }
}

function usuarioLogado(): array {
    return [
        'id'     => $_SESSION['usuario_id'] ?? 0,
        'nome'   => $_SESSION['nome']        ?? '',
        'perfil' => $_SESSION['perfil']      ?? '',
        'email'  => $_SESSION['email']       ?? '',
    ];
}

function isAdmin(): bool {
    return ($_SESSION['perfil'] ?? '') === 'admin';
}

function moeda(float $valor): string {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

function dataBR(string $data): string {
    return date('d/m/Y', strtotime($data));
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(): void {
    $token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('Token inválido.');
    }
}

function flash(string $msg, string $tipo = 'success'): void {
    $_SESSION['flash'] = ['msg' => $msg, 'tipo' => $tipo];
}

function getFlash(): ?array {
    if (!isset($_SESSION['flash'])) return null;
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}

function sanitize(string $val): string {
    return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8');
}

// Cache da empresa para evitar queries repetidas
function getEmpresa(): array {
    static $emp = null;
    if ($emp === null) {
        try {
            $db  = Database::getInstance();
            $emp = $db->query("SELECT * FROM empresa LIMIT 1")->fetch();
            if (!$emp) $emp = ['nome'=>'','whatsapp'=>'','telefone'=>'','email'=>'','endereco'=>'','cidade'=>'','cnpj'=>'','logo_url'=>''];
        } catch(Exception $e) {
            $emp = ['nome'=>'','whatsapp'=>'','telefone'=>'','email'=>'','endereco'=>'','cidade'=>'','cnpj'=>'','logo_url'=>''];
        }
    }
    return $emp;
}
