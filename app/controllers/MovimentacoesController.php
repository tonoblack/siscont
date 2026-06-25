<?php
defined('APP_NAME') or die('Acesso negado.');

// ============================================================
// app/controllers/MovimentacoesController.php
// ============================================================

class MovimentacoesController {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function index(): void {
        $filtros = $this->getFiltros();
        $movs    = $this->buscar($filtros);
        $cats    = $this->db->query("SELECT id, nome FROM categorias WHERE ativo=1 ORDER BY nome")->fetchAll();
        $flash   = getFlash();
        require __DIR__ . '/../views/movimentacoes/index.php';
    }

    public function create(): void {
        $cats  = $this->db->query("SELECT id, nome FROM categorias WHERE ativo=1 ORDER BY nome")->fetchAll();
        $flash = getFlash();
        require __DIR__ . '/../views/movimentacoes/form.php';
    }

    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('movimentacoes'); }
        csrf_verify();

        $tipo         = $_POST['tipo']         ?? '';
        $descricao    = trim($_POST['descricao'] ?? '');
        $valor        = str_replace(['.',',' ], ['','.'], $_POST['valor'] ?? '0');
        $categoria_id = (int)($_POST['categoria_id'] ?? 0);
        $data_mov     = $_POST['data_mov']     ?? '';
        $observacao   = trim($_POST['observacao'] ?? '');

        if (!in_array($tipo, ['credito','debito']) || empty($descricao) || $valor <= 0 || !$categoria_id || !$data_mov) {
            flash('Preencha todos os campos obrigatórios.', 'danger');
            redirect('movimentacoes', 'create');
        }

        $stmt = $this->db->prepare("
            INSERT INTO movimentacoes (tipo, descricao, valor, categoria_id, data_mov, observacao, usuario_id)
            VALUES (:tipo, :descricao, :valor, :categoria_id, :data_mov, :observacao, :usuario_id)
        ");
        $stmt->execute([
            ':tipo'         => $tipo,
            ':descricao'    => $descricao,
            ':valor'        => $valor,
            ':categoria_id' => $categoria_id,
            ':data_mov'     => $data_mov,
            ':observacao'   => $observacao ?: null,
            ':usuario_id'   => $_SESSION['usuario_id'],
        ]);

        flash('Movimentação registrada com sucesso!');
        redirect('movimentacoes');
    }

    public function edit(): void {
        apenasAdmin();
        $id  = (int)($_GET['id'] ?? 0);
        $mov = $this->getById($id);
        if (!$mov) { flash('Movimentação não encontrada.','danger'); redirect('movimentacoes'); }
        $cats  = $this->db->query("SELECT id, nome FROM categorias WHERE ativo=1 ORDER BY nome")->fetchAll();
        $flash = getFlash();
        require __DIR__ . '/../views/movimentacoes/form.php';
    }

    public function update(): void {
        apenasAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('movimentacoes'); }
        csrf_verify();

        $id           = (int)($_POST['id'] ?? 0);
        $tipo         = $_POST['tipo']         ?? '';
        $descricao    = trim($_POST['descricao'] ?? '');
        $valor        = str_replace(['.',',' ], ['','.'], $_POST['valor'] ?? '0');
        $categoria_id = (int)($_POST['categoria_id'] ?? 0);
        $data_mov     = $_POST['data_mov']     ?? '';
        $observacao   = trim($_POST['observacao'] ?? '');

        if (!in_array($tipo, ['credito','debito']) || empty($descricao) || $valor <= 0 || !$categoria_id || !$data_mov) {
            flash('Preencha todos os campos obrigatórios.', 'danger');
            redirect('movimentacoes', 'edit', ['id' => $id]);
        }

        $stmt = $this->db->prepare("
            UPDATE movimentacoes SET tipo=:tipo, descricao=:descricao, valor=:valor,
            categoria_id=:categoria_id, data_mov=:data_mov, observacao=:observacao
            WHERE id=:id
        ");
        $stmt->execute([
            ':tipo'         => $tipo,
            ':descricao'    => $descricao,
            ':valor'        => $valor,
            ':categoria_id' => $categoria_id,
            ':data_mov'     => $data_mov,
            ':observacao'   => $observacao ?: null,
            ':id'           => $id,
        ]);

        flash('Movimentação atualizada!');
        redirect('movimentacoes');
    }

    public function delete(): void {
        apenasAdmin();
        csrf_verify();
        $id = (int)($_GET['id'] ?? 0);
        $this->db->prepare("DELETE FROM movimentacoes WHERE id=?")->execute([$id]);
        flash('Movimentação excluída.');
        redirect('movimentacoes');
    }

    // AJAX — categorias por tipo
    public function categoriasPorTipo(): void {
        $tipo = $_GET['tipo'] ?? '';
        $stmt = $this->db->prepare("SELECT id, nome FROM categorias WHERE tipo=? AND ativo=1 ORDER BY nome");
        $stmt->execute([$tipo]);
        jsonResponse($stmt->fetchAll());
    }

    // --------------------------------------------------------
    private function getFiltros(): array {
        return [
            'tipo'         => $_GET['tipo']         ?? '',
            'categoria_id' => (int)($_GET['categoria_id'] ?? 0),
            'data_ini'     => $_GET['data_ini']     ?? '',
            'data_fim'     => $_GET['data_fim']     ?? '',
            'busca'        => trim($_GET['busca']   ?? ''),
        ];
    }

    private function buscar(array $f): array {
        $where  = ['1=1'];
        $params = [];

        if ($f['tipo'])         { $where[] = 'm.tipo=?';          $params[] = $f['tipo']; }
        if ($f['categoria_id']) { $where[] = 'm.categoria_id=?';  $params[] = $f['categoria_id']; }
        if ($f['data_ini'])     { $where[] = 'm.data_mov>=?';     $params[] = $f['data_ini']; }
        if ($f['data_fim'])     { $where[] = 'm.data_mov<=?';     $params[] = $f['data_fim']; }
        if ($f['busca'])        { $where[] = 'm.descricao LIKE ?'; $params[] = '%'.$f['busca'].'%'; }

        $sql  = "SELECT m.*, c.nome AS categoria, u.nome AS usuario_nome
                 FROM movimentacoes m
                 JOIN categorias c ON c.id=m.categoria_id
                 JOIN usuarios   u ON u.id=m.usuario_id
                 WHERE " . implode(' AND ', $where) . "
                 ORDER BY m.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    private function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM movimentacoes WHERE id=? LIMIT 1");
        $stmt->execute([$id]);
        $r = $stmt->fetch();
        return $r ?: null;
    }
}
