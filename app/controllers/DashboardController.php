<?php
defined('APP_NAME') or die('Acesso negado.');

class DashboardController {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function index(): void {
        // Cards de totais
        $totais = $this->db->query("
            SELECT
                COALESCE(SUM(CASE WHEN tipo='credito' THEN valor ELSE 0 END),0) AS total_credito,
                COALESCE(SUM(CASE WHEN tipo='debito'  THEN valor ELSE 0 END),0) AS total_debito,
                COALESCE(SUM(CASE WHEN tipo='credito' THEN valor ELSE -valor END),0) AS saldo
            FROM movimentacoes
        ")->fetch();

        $mensal = $this->db->query("
            SELECT
                COALESCE(SUM(CASE WHEN tipo='credito' THEN valor ELSE 0 END),0) AS credito_mes,
                COALESCE(SUM(CASE WHEN tipo='debito'  THEN valor ELSE 0 END),0) AS debito_mes,
                COALESCE(SUM(CASE WHEN tipo='credito' THEN valor ELSE -valor END),0) AS saldo_mes
            FROM movimentacoes
            WHERE MONTH(data_mov)=MONTH(CURDATE()) AND YEAR(data_mov)=YEAR(CURDATE())
        ")->fetch();

        // Categorias para autocomplete
        $categorias = $this->db->query("SELECT id, nome FROM categorias WHERE ativo=1 ORDER BY nome")->fetchAll();

        $flash = getFlash();
        require __DIR__ . '/../views/dashboard/index.php';
    }

    // AJAX — listar movimentações com filtros e paginação
    public function listar(): void {
        $pagina   = max(1, (int)($_GET['pagina'] ?? 1));
        $por_pag  = 20;
        $offset   = ($pagina - 1) * $por_pag;
        $busca    = trim($_GET['busca']    ?? '');
        $cat      = trim($_GET['cat']      ?? '');
        $data_ini = trim($_GET['data_ini'] ?? '');
        $data_fim = trim($_GET['data_fim'] ?? '');
        $tipo     = trim($_GET['tipo']     ?? '');

        $where  = ['1=1'];
        $params = [];

        if ($busca) {
            $where[]  = '(m.descricao LIKE :busca OR m.valor LIKE :busca2)';
            $params[':busca']  = '%'.$busca.'%';
            $params[':busca2'] = '%'.$busca.'%';
        }
        if ($cat) {
            $where[]        = 'c.nome LIKE :cat';
            $params[':cat'] = '%'.$cat.'%';
        }
        if ($data_ini) {
            $where[]            = 'm.data_mov >= :data_ini';
            $params[':data_ini'] = $data_ini;
        }
        if ($data_fim) {
            $where[]            = 'm.data_mov <= :data_fim';
            $params[':data_fim'] = $data_fim;
        }
        if ($tipo) {
            $where[]         = 'm.tipo = :tipo';
            $params[':tipo'] = $tipo;
        }

        $sql_where = implode(' AND ', $where);

        // Total de registros
        $stmt_count = $this->db->prepare("
            SELECT COUNT(*) FROM movimentacoes m
            JOIN categorias c ON c.id = m.categoria_id
            WHERE $sql_where
        ");
        $stmt_count->execute($params);
        $total = (int)$stmt_count->fetchColumn();

        // Registros da página
        $stmt = $this->db->prepare("
            SELECT m.id, m.tipo, m.descricao, m.valor, m.data_mov, m.observacao,
                   c.nome AS categoria, u.nome AS usuario_nome
            FROM movimentacoes m
            JOIN categorias c ON c.id = m.categoria_id
            JOIN usuarios   u ON u.id = m.usuario_id
            WHERE $sql_where
            ORDER BY m.id DESC
            LIMIT $por_pag OFFSET $offset
        ");
        $stmt->execute($params);
        $movs = $stmt->fetchAll();

        // Calcular saldo acumulado em PHP (muito mais rápido que subquery correlacionada)
        $todos = $this->db->query("SELECT id, tipo, valor FROM movimentacoes ORDER BY id ASC")->fetchAll();
        $saldos = [];
        $acc = 0;
        foreach ($todos as $t) {
            $acc += $t['tipo'] === 'credito' ? (float)$t['valor'] : -(float)$t['valor'];
            $saldos[$t['id']] = $acc;
        }
        foreach ($movs as &$m) {
            $m['saldo_acumulado'] = $saldos[$m['id']] ?? 0;
        }
        unset($m);

        jsonResponse([
            'movs'       => $movs,
            'total'      => $total,
            'pagina'     => $pagina,
            'por_pag'    => $por_pag,
            'total_pag'  => ceil($total / $por_pag),
        ]);
    }

    // AJAX — salvar movimentação
    public function salvar(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['erro' => 'Método inválido'], 405); }

        $tipo         = $_POST['tipo']         ?? '';
        $descricao    = trim($_POST['descricao'] ?? '');
        $valor        = str_replace(['.', ','], ['', '.'], $_POST['valor'] ?? '0');
        $categoria    = trim($_POST['categoria'] ?? '');
        $data_mov     = $_POST['data_mov']     ?? date('Y-m-d');
        $observacao   = trim($_POST['observacao'] ?? '');

        if (!in_array($tipo, ['credito','debito']) || empty($descricao) || (float)$valor <= 0 || empty($categoria)) {
            jsonResponse(['erro' => 'Preencha todos os campos obrigatórios.'], 422);
        }

        // Busca ou cria categoria automaticamente
        $stmt = $this->db->prepare("SELECT id FROM categorias WHERE nome = :nome LIMIT 1");
        $stmt->execute([':nome' => $categoria]);
        $cat = $stmt->fetch();

        if ($cat) {
            $cat_id = $cat['id'];
        } else {
            $ins = $this->db->prepare("INSERT INTO categorias (nome) VALUES (:nome)");
            $ins->execute([':nome' => $categoria]);
            $cat_id = $this->db->lastInsertId();
        }

        $stmt = $this->db->prepare("
            INSERT INTO movimentacoes (tipo, descricao, valor, categoria_id, data_mov, observacao, usuario_id)
            VALUES (:tipo, :descricao, :valor, :cat_id, :data_mov, :observacao, :uid)
        ");
        $stmt->execute([
            ':tipo'      => $tipo,
            ':descricao' => $descricao,
            ':valor'     => (float)$valor,
            ':cat_id'    => $cat_id,
            ':data_mov'  => $data_mov,
            ':observacao'=> $observacao ?: null,
            ':uid'       => $_SESSION['usuario_id'],
        ]);

        $id = $this->db->lastInsertId();

        // Retorna totais atualizados
        $totais = $this->getTotais();
        jsonResponse(['sucesso' => true, 'id' => $id, 'totais' => $totais]);
    }

    // AJAX — buscar movimentação para editar
    public function buscar(): void {
        $id   = (int)($_GET['id'] ?? 0);
        $stmt = $this->db->prepare("
            SELECT m.*, c.nome AS categoria
            FROM movimentacoes m
            JOIN categorias c ON c.id = m.categoria_id
            WHERE m.id = ? LIMIT 1
        ");
        $stmt->execute([$id]);
        $mov = $stmt->fetch();
        jsonResponse($mov ?: []);
    }

    // AJAX — atualizar movimentação (só admin)
    public function atualizar(): void {
        if (!isAdmin()) { jsonResponse(['erro' => 'Sem permissão'], 403); }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['erro' => 'Método inválido'], 405); }

        $id           = (int)($_POST['id'] ?? 0);
        $tipo         = $_POST['tipo']         ?? '';
        $descricao    = trim($_POST['descricao'] ?? '');
        $valor        = str_replace(['.', ','], ['', '.'], $_POST['valor'] ?? '0');
        $categoria    = trim($_POST['categoria'] ?? '');
        $data_mov     = $_POST['data_mov']     ?? date('Y-m-d');
        $observacao   = trim($_POST['observacao'] ?? '');

        if (!in_array($tipo, ['credito','debito']) || empty($descricao) || (float)$valor <= 0 || empty($categoria)) {
            jsonResponse(['erro' => 'Preencha todos os campos obrigatórios.'], 422);
        }

        // Busca ou cria categoria
        $stmt = $this->db->prepare("SELECT id FROM categorias WHERE nome = :nome LIMIT 1");
        $stmt->execute([':nome' => $categoria]);
        $cat = $stmt->fetch();
        if ($cat) {
            $cat_id = $cat['id'];
        } else {
            $ins = $this->db->prepare("INSERT INTO categorias (nome) VALUES (:nome)");
            $ins->execute([':nome' => $categoria]);
            $cat_id = $this->db->lastInsertId();
        }

        $stmt = $this->db->prepare("
            UPDATE movimentacoes SET tipo=:tipo, descricao=:descricao, valor=:valor,
            categoria_id=:cat_id, data_mov=:data_mov, observacao=:observacao
            WHERE id=:id
        ");
        $stmt->execute([
            ':tipo'       => $tipo,
            ':descricao'  => $descricao,
            ':valor'      => (float)$valor,
            ':cat_id'     => $cat_id,
            ':data_mov'   => $data_mov,
            ':observacao' => $observacao ?: null,
            ':id'         => $id,
        ]);

        jsonResponse(['sucesso' => true, 'totais' => $this->getTotais()]);
    }

    // AJAX — excluir (só admin)
    public function excluir(): void {
        if (!isAdmin()) { jsonResponse(['erro' => 'Sem permissão'], 403); }
        $id = (int)($_GET['id'] ?? 0);
        $this->db->prepare("DELETE FROM movimentacoes WHERE id=?")->execute([$id]);
        jsonResponse(['sucesso' => true, 'totais' => $this->getTotais()]);
    }

    // AJAX — totais para atualizar cards
    public function totais(): void {
        jsonResponse($this->getTotais());
    }

    private function getTotais(): array {
        $t = $this->db->query("
            SELECT
                COALESCE(SUM(CASE WHEN tipo='credito' THEN valor ELSE 0 END),0) AS total_credito,
                COALESCE(SUM(CASE WHEN tipo='debito'  THEN valor ELSE 0 END),0) AS total_debito,
                COALESCE(SUM(CASE WHEN tipo='credito' THEN valor ELSE -valor END),0) AS saldo
            FROM movimentacoes
        ")->fetch();

        $m = $this->db->query("
            SELECT COALESCE(SUM(CASE WHEN tipo='credito' THEN valor ELSE -valor END),0) AS saldo_mes
            FROM movimentacoes
            WHERE MONTH(data_mov)=MONTH(CURDATE()) AND YEAR(data_mov)=YEAR(CURDATE())
        ")->fetch();

        return array_merge($t, $m);
    }
}
