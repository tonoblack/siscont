<?php
defined('APP_NAME') or die('Acesso negado.');

// ============================================================
// app/controllers/RelatoriosController.php
// ============================================================

class RelatoriosController {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Tela principal com filtros
    public function index(): void {
        $cats  = $this->db->query("SELECT id,nome FROM categorias WHERE ativo=1 ORDER BY nome")->fetchAll();
        $hist  = $this->historico(10);
        $flash = getFlash();
        require __DIR__ . '/../views/relatorios/index.php';
    }

    // Gerar relatório — retorna HTML puro (sem layout) para o AJAX
    public function gerar(): void {
        $tipo     = $_GET['tipo']         ?? 'extrato';
        $data_ini = $_GET['data_ini']     ?? date('Y-m-01');
        $data_fim = $_GET['data_fim']     ?? date('Y-m-d');
        $cat_id   = (int)($_GET['cat_id'] ?? 0);

        $filtros = compact('tipo','data_ini','data_fim','cat_id');
        $dados   = $this->executarConsulta($tipo, $data_ini, $data_fim, $cat_id);

        // Salva histórico
        $this->salvarHistorico($tipo, $filtros, count($dados['linhas'] ?? $dados));

        // Retorna só o HTML do resultado, sem layout
        header('Content-Type: text/html; charset=utf-8');
        require __DIR__ . '/../views/relatorios/resultado.php';
        exit;
    }

    // Exportar PDF via Imagick ou fallback HTML para print
    public function pdf(): void {
        $tipo     = $_GET['tipo']         ?? 'extrato';
        $data_ini = $_GET['data_ini']     ?? date('Y-m-01');
        $data_fim = $_GET['data_fim']     ?? date('Y-m-d');
        $cat_id   = (int)($_GET['cat_id'] ?? 0);

        $filtros = compact('tipo','data_ini','data_fim','cat_id');
        $dados   = $this->executarConsulta($tipo, $data_ini, $data_fim, $cat_id);

        // Salva histórico também ao exportar PDF
        $this->salvarHistorico($tipo . '_pdf', $filtros, count($dados['linhas'] ?? $dados));

        // Usa view de impressão — o JS faz window.print() automaticamente
        require __DIR__ . '/../views/relatorios/pdf.php';
    }

    // Histórico de relatórios gerados
    public function historico_page(): void {
        $hist  = $this->historico(50);
        $flash = getFlash();
        require __DIR__ . '/../views/relatorios/historico.php';
    }

    // --------------------------------------------------------
    // CONSULTAS
    // --------------------------------------------------------
    public function executarConsulta(string $tipo, string $data_ini, string $data_fim, int $cat_id): array {
        switch ($tipo) {
            case 'saldo':       return $this->qSaldo($data_ini, $data_fim);
            case 'categoria':   return $this->qCategoria($data_ini, $data_fim, $cat_id);
            case 'comparativo': return $this->qComparativo($data_ini, $data_fim);
            default:            return $this->qExtrato($data_ini, $data_fim, $cat_id);
        }
    }

    private function qExtrato(string $ini, string $fim, int $cat_id): array {
        $where  = ['m.data_mov BETWEEN :ini AND :fim'];
        $params = [':ini' => $ini, ':fim' => $fim];
        if ($cat_id) { $where[] = 'm.categoria_id=:cat'; $params[':cat'] = $cat_id; }

        $stmt = $this->db->prepare("
            SELECT m.id, m.tipo, m.descricao, m.valor, m.data_mov, m.observacao,
                   c.nome AS categoria, u.nome AS usuario_nome
            FROM movimentacoes m
            JOIN categorias c ON c.id=m.categoria_id
            JOIN usuarios   u ON u.id=m.usuario_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY m.data_mov, m.id
        ");
        $stmt->execute($params);
        $linhas = $stmt->fetchAll();

        $totais = [
            'credito' => array_sum(array_column(array_filter($linhas, fn($r)=>$r['tipo']==='credito'), 'valor')),
            'debito'  => array_sum(array_column(array_filter($linhas, fn($r)=>$r['tipo']==='debito'),  'valor')),
        ];
        $totais['saldo'] = $totais['credito'] - $totais['debito'];

        return ['linhas' => $linhas, 'totais' => $totais, 'tipo_rel' => 'extrato'];
    }

    private function qSaldo(string $ini, string $fim): array {
        $stmt = $this->db->prepare("
            SELECT
                COALESCE(SUM(CASE WHEN tipo='credito' THEN valor ELSE 0 END),0) AS credito,
                COALESCE(SUM(CASE WHEN tipo='debito'  THEN valor ELSE 0 END),0) AS debito,
                COALESCE(SUM(CASE WHEN tipo='credito' THEN valor ELSE -valor END),0) AS saldo
            FROM movimentacoes WHERE data_mov BETWEEN :ini AND :fim
        ");
        $stmt->execute([':ini'=>$ini,':fim'=>$fim]);
        $totais = $stmt->fetch();

        // Saldo acumulado até início do período
        $stmtAnt = $this->db->prepare("
            SELECT COALESCE(SUM(CASE WHEN tipo='credito' THEN valor ELSE -valor END),0) AS saldo_anterior
            FROM movimentacoes WHERE data_mov < :ini
        ");
        $stmtAnt->execute([':ini'=>$ini]);
        $anterior = $stmtAnt->fetchColumn();

        return ['totais' => $totais, 'saldo_anterior' => $anterior, 'linhas' => [$totais], 'tipo_rel' => 'saldo'];
    }

    private function qCategoria(string $ini, string $fim, int $cat_id): array {
        $where  = ['m.data_mov BETWEEN :ini AND :fim'];
        $params = [':ini'=>$ini,':fim'=>$fim];
        if ($cat_id) { $where[] = 'm.categoria_id=:cat'; $params[':cat']=$cat_id; }

        $stmt = $this->db->prepare("
            SELECT c.nome AS categoria, c.tipo,
                   COUNT(*) AS qtd,
                   SUM(m.valor) AS total
            FROM movimentacoes m
            JOIN categorias c ON c.id=m.categoria_id
            WHERE " . implode(' AND ', $where) . "
            GROUP BY c.id, c.nome, c.tipo
            ORDER BY c.tipo, total DESC
        ");
        $stmt->execute($params);
        $linhas = $stmt->fetchAll();

        $totais = [
            'credito' => array_sum(array_column(array_filter($linhas,fn($r)=>$r['tipo']==='credito'),'total')),
            'debito'  => array_sum(array_column(array_filter($linhas,fn($r)=>$r['tipo']==='debito'),'total')),
        ];
        $totais['saldo'] = $totais['credito'] - $totais['debito'];

        return ['linhas' => $linhas, 'totais' => $totais, 'tipo_rel' => 'categoria'];
    }

    private function qComparativo(string $ini, string $fim): array {
        $stmt = $this->db->prepare("
            SELECT
                DATE_FORMAT(data_mov,'%Y-%m') AS mes,
                DATE_FORMAT(data_mov,'%m/%Y') AS mes_label,
                SUM(CASE WHEN tipo='credito' THEN valor ELSE 0 END) AS credito,
                SUM(CASE WHEN tipo='debito'  THEN valor ELSE 0 END) AS debito,
                SUM(CASE WHEN tipo='credito' THEN valor ELSE -valor END) AS saldo
            FROM movimentacoes
            WHERE data_mov BETWEEN :ini AND :fim
            GROUP BY mes ORDER BY mes
        ");
        $stmt->execute([':ini'=>$ini,':fim'=>$fim]);
        $linhas = $stmt->fetchAll();

        $totais = [
            'credito' => array_sum(array_column($linhas,'credito')),
            'debito'  => array_sum(array_column($linhas,'debito')),
            'saldo'   => array_sum(array_column($linhas,'saldo')),
        ];

        return ['linhas' => $linhas, 'totais' => $totais, 'tipo_rel' => 'comparativo'];
    }

    // --------------------------------------------------------
    private function salvarHistorico(string $tipo, array $filtros, int $total): void {
        $stmt = $this->db->prepare("
            INSERT INTO relatorios_historico (usuario_id, tipo, filtros, total_linhas)
            VALUES (:uid, :tipo, :filtros, :total)
        ");
        $stmt->execute([
            ':uid'     => $_SESSION['usuario_id'],
            ':tipo'    => $tipo,
            ':filtros' => json_encode($filtros),
            ':total'   => $total,
        ]);
    }

    private function historico(int $limit): array {
        $stmt = $this->db->prepare("
            SELECT r.*, u.nome AS usuario_nome
            FROM relatorios_historico r
            JOIN usuarios u ON u.id=r.usuario_id
            ORDER BY r.gerado_em DESC LIMIT $limit
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
